<?php

namespace App\Services;

use App\Models\AtsApplicationDocumentModel;
use App\Models\AtsApplicationHistoryModel;
use App\Models\AtsApplicationModel;
use App\Models\AtsInvitationModel;

class AtsService
{
    public function generateToken(): string
    {
        return bin2hex(random_bytes(32));
    }

    public function logHistory(
        int $invitationId,
        ?int $applicationId,
        string $action,
        ?string $oldStatus,
        ?string $newStatus,
        ?string $remarks = null,
        ?int $performedBy = null
    ): void {
        (new AtsApplicationHistoryModel())->insert([
            'invitation_id'  => $invitationId,
            'application_id' => $applicationId,
            'action'         => $action,
            'old_status'     => $oldStatus,
            'new_status'     => $newStatus,
            'remarks'        => $remarks,
            'performed_by'   => $performedBy,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);
    }

    public function sendEmail(string $to, string $subject, array $viewData): bool
    {
        try {
            $email = \Config\Services::email();
            $email->initialize([
                'protocol'   => 'smtp',
                'SMTPHost'   => 'smtp.hostinger.com',
                'SMTPUser'   => 'erp-support@fableadtechnolabs.com',
                'SMTPPass'   => 'DL$6NIMifoLifsjnLfE4',
                'SMTPPort'   => 465,
                'SMTPCrypto' => 'ssl',
                'mailType'   => 'html',
                'charset'    => 'utf-8',
                'newline'    => "\r\n",
            ]);
            $email->setFrom('erp-support@fableadtechnolabs.com', 'Korvia HR Portal');
            $email->setTo($to);
            $email->setSubject($subject);
            $body = view('mail/ats_notification_mail', $viewData);
            $email->setMessage($body);
            return (bool) $email->send();
        } catch (\Throwable $e) {
            log_message('error', 'ATS Email Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Accept an ATS application inside a DB transaction:
     * 1. Create `users` + `user_info` (using K-XXXX employee ID convention)
     * 2. Create `account_details` (bank details)
     * 3. Create `employee_salary_structures` (salary/CTC + salary_group_id)
     * 4. Mark invitation & application Accepted
     */
    public function acceptApplication(int $invitationId, int $reviewerId, string $remarks = ''): array
    {
        $invModel = new AtsInvitationModel();
        $appModel = new AtsApplicationModel();

        $invitation = $invModel->find($invitationId);
        if (!$invitation) {
            return ['status' => false, 'message' => 'Invitation not found.'];
        }

        $application = $appModel->where('invitation_id', $invitationId)->first();
        if (!$application || (int) $application['is_draft'] === 1) {
            return ['status' => false, 'message' => 'Submitted application not found.'];
        }

        if ($invitation['status'] === 'accepted' || !empty($application['created_employee_id'])) {
            return ['status' => false, 'message' => 'This application has already been accepted.'];
        }

        $personal   = json_decode($application['personal_info'] ?? '{}', true) ?: [];
        $address    = json_decode($application['address_info'] ?? '{}', true) ?: [];
        $employment = json_decode($application['employment_info'] ?? '{}', true) ?: [];
        $bank       = json_decode($application['bank_info'] ?? '{}', true) ?: [];

        $emailAddr = trim((string) ($personal['email'] ?? $invitation['candidate_email']));
        $fullName  = trim((string) ($personal['full_name'] ?? $invitation['candidate_name']));
        $parts     = preg_split('/\s+/', $fullName, 2);
        $firstName = $parts[0] ?? $fullName;
        $lastName  = $parts[1] ?? '';

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Prevent duplicate employee by email
            $existingUser = $db->table('users')->where('email', $emailAddr)->get()->getRowArray();
            if ($existingUser) {
                $db->transRollback();
                return ['status' => false, 'message' => 'An employee with this email already exists.'];
            }

            // Generate next K-XXXX employee code
            $empCodeCol = $db->fieldExists('emp_code', 'user_info')
                ? 'emp_code'
                : ($db->fieldExists('employee_id', 'user_info') ? 'employee_id' : null);
            $maxNum = 0;
            if ($empCodeCol) {
                $lastQuery = $db->table('user_info')->select($empCodeCol)->like($empCodeCol, 'K-', 'after')->get();
                $lastUsers = $lastQuery ? $lastQuery->getResultArray() : [];
                foreach ($lastUsers as $lu) {
                    if (preg_match('/K-0*(\d+)/i', (string) ($lu[$empCodeCol] ?? ''), $m)) {
                        $maxNum = max($maxNum, (int) $m[1]);
                    }
                }
            }
            $empCode = 'K-' . str_pad((string) ($maxNum + 1), 4, '0', STR_PAD_LEFT);

            $now = date('Y-m-d H:i:s');
            $tempPassword = password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);

            $usersCols = array_flip($db->getFieldNames('users'));
            $usersData = array_intersect_key([
                'username'      => $fullName,
                'email'         => $emailAddr,
                'password'      => $tempPassword,
                'role'          => 'employee',
                'status'        => 'active',
                'branch_id'     => $invitation['branch_id'],
                'department_id' => $invitation['department_id'],
                'created_at'    => $now,
                'updated_at'    => $now,
            ], $usersCols);
            if (!$db->table('users')->insert($usersData)) {
                throw new \RuntimeException('Users insert failed: ' . ($db->error()['message'] ?? ''));
            }
            $userId = (int) $db->insertID();

            $salaryCtc = (float) ($employment['salary_ctc'] ?? $invitation['salary_ctc'] ?? 0);

            $userInfoData = [
                'user_id'        => $userId,
                'firstname'      => $firstName,
                'lastname'       => $lastName,
                'email'          => $emailAddr,
                'phone'          => $personal['contact_number'] ?? $invitation['contact_number'],
                'dob'            => !empty($personal['dob']) ? $personal['dob'] : null,
                'gender'         => $personal['gender'] ?? null,
                'address'        => $address['current_address'] ?? null,
                'department_id'  => $invitation['department_id'],
                'designation_id' => $invitation['designation_id'],
                'joining_date'   => $invitation['joining_date'],
                'salary'         => $salaryCtc,
                'created_at'     => $now,
                'updated_at'     => $now,
            ];
            if ($db->fieldExists('emp_code', 'user_info')) {
                $userInfoData['emp_code'] = $empCode;
            }
            if ($db->fieldExists('salary_group_id', 'user_info') && !empty($invitation['salary_group_id'])) {
                $userInfoData['salary_group_id'] = (int) $invitation['salary_group_id'];
            }
            $userInfoCols = array_flip($db->getFieldNames('user_info'));
            $userInfoData = array_intersect_key($userInfoData, $userInfoCols);
            $db->table('user_info')->insert($userInfoData);

            // Bank details -> account_details
            if (!empty($bank['account_number']) && $db->tableExists('account_details')) {
                $accCols  = array_flip($db->getFieldNames('account_details'));
                $accData  = array_intersect_key([
                    'user_id'     => $userId,
                    'acc_in_name' => $bank['account_holder_name'] ?? $fullName,
                    'bank_name'   => $bank['bank_name'] ?? '',
                    'ifsc_code'   => $bank['ifsc_code'] ?? '',
                    'acc_number'  => $bank['account_number'] ?? '',
                    'branch_name' => $bank['branch_name'] ?? '',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ], $accCols);
                $db->table('account_details')->insert($accData);
            }

            // Payroll salary structure -> employee_salary_structures
            if ($db->tableExists('employee_salary_structures')) {
                $essCols = array_flip($db->getFieldNames('employee_salary_structures'));
                $essData = array_intersect_key([
                    'employee_id'     => $userId,
                    'gross_salary'    => $salaryCtc,
                    'salary_group_id' => $invitation['salary_group_id'] ?: null,
                    'salary_type'     => 'fixed_monthly',
                    'formula_mode'    => 'configurable_rules',
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ], $essCols);
                $db->table('employee_salary_structures')->insert($essData);
            }

            $oldStatus = $invitation['status'];
            $invModel->update($invitationId, ['status' => 'accepted']);
            $appModel->update($application['id'], [
                'reviewed_by'         => $reviewerId,
                'reviewed_at'         => $now,
                'internal_remarks'    => $remarks,
                'created_employee_id' => $userId,
            ]);

            $this->logHistory($invitationId, (int) $application['id'], 'Application Accepted', $oldStatus, 'accepted', $remarks, $reviewerId);

            $db->transCommit();
            return [
                'status'      => true,
                'message'     => "Application accepted. Employee {$empCode} created and integrated with Payroll.",
                'employee_id' => $userId,
                'emp_code'    => $empCode,
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['status' => false, 'message' => 'Error accepting application: ' . $e->getMessage()];
        }
    }
}
