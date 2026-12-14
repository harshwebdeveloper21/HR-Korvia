<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\AtsApplicationDocumentModel;
use App\Models\AtsApplicationHistoryModel;
use App\Models\AtsApplicationModel;
use App\Models\AtsInvitationModel;
use App\Models\BranchModel;
use App\Models\DepartmentModel;
use App\Models\SalaryGroupModel;
use App\Services\AtsService;
use CodeIgniter\API\ResponseTrait;

class AtsController extends BaseController
{
    use ResponseTrait;

    protected AtsService $atsService;

    public function __construct()
    {
        $this->atsService = new AtsService();
    }

    private function checkHrAdmin(): ?int
    {
        $role = strtolower((string) session()->get('role'));
        $uid  = (int) (session()->get('user_id') ?? session()->get('id') ?? 0);
        if (!in_array($role, ['admin', 'hr', 'branch_admin'], true)) {
            return null;
        }
        return $uid > 0 ? $uid : 1;
    }

    /**
     * GET /ats — ATS Dashboard page
     */
    public function index()
    {
        if (!$this->checkHrAdmin()) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $branches     = (new BranchModel())->where('status', 'active')->findAll();
        $departments  = (new DepartmentModel())->orderBy('department_name', 'ASC')->findAll();
        $designations = $db->table('designation')->orderBy('designation_name', 'ASC')->get()->getResultArray();
        $salaryGroups = (new SalaryGroupModel())->getActiveGroups();
        $managers     = $db->table('users')->select('id, username')->whereIn('role', ['admin', 'hr', 'branch_admin', 'manager'])->get()->getResultArray();

        return view('ats/dashboard', [
            'branches'     => $branches,
            'departments'  => $departments,
            'designations' => $designations,
            'salaryGroups' => $salaryGroups,
            'managers'     => $managers,
        ]);
    }

    /**
     * GET /api/ats/list — Summary counts + filtered candidate list
     */
    public function list()
    {
        if (!$this->checkHrAdmin()) {
            return $this->failForbidden('Unauthorized');
        }

        $db = \Config\Database::connect();

        // Auto-mark expired invitations
        $db->table('ats_invitations')
            ->whereIn('status', ['invitation_sent', 'form_pending', 'correction_requested'])
            ->where('expires_at <', date('Y-m-d H:i:s'))
            ->update(['status' => 'expired']);

        $all = $db->table('ats_invitations')->select('status')->get()->getResultArray();
        $summary = [
            'total'        => count($all),
            'pending'      => 0,
            'submitted'    => 0,
            'under_review' => 0,
            'accepted'     => 0,
            'rejected'     => 0,
        ];
        foreach ($all as $row) {
            $st = $row['status'];
            if (in_array($st, ['invitation_sent', 'form_pending', 'correction_requested'], true)) {
                $summary['pending']++;
            } elseif ($st === 'submitted') {
                $summary['submitted']++;
            } elseif ($st === 'under_review') {
                $summary['under_review']++;
            } elseif ($st === 'accepted') {
                $summary['accepted']++;
            } elseif ($st === 'rejected') {
                $summary['rejected']++;
            }
        }

        $search   = trim((string) ($this->request->getGet('search') ?? ''));
        $status   = trim((string) ($this->request->getGet('status') ?? ''));
        $fromDate = trim((string) ($this->request->getGet('from_date') ?? ''));
        $toDate   = trim((string) ($this->request->getGet('to_date') ?? ''));

        $builder = $db->table('ats_invitations inv')
            ->select('inv.*, d.department_name, des.designation_name, app.id as application_id, app.submitted_at, app.created_employee_id')
            ->join('department d', 'd.id = inv.department_id', 'left')
            ->join('designation des', 'des.id = inv.designation_id', 'left')
            ->join('ats_applications app', 'app.invitation_id = inv.id', 'left')
            ->orderBy('inv.id', 'DESC');

        if ($search !== '') {
            $builder->groupStart()
                ->like('inv.candidate_name', $search)
                ->orLike('inv.candidate_email', $search)
                ->orLike('inv.contact_number', $search)
                ->groupEnd();
        }
        if ($status !== '') {
            $builder->where('inv.status', $status);
        }
        if ($fromDate !== '') {
            $builder->where('DATE(inv.created_at) >=', $fromDate);
        }
        if ($toDate !== '') {
            $builder->where('DATE(inv.created_at) <=', $toDate);
        }

        $rows = $builder->get()->getResultArray();

        return $this->respond([
            'status'  => true,
            'summary' => $summary,
            'data'    => $rows,
        ]);
    }

    /**
     * POST /api/ats/invite — Send employee invitation
     */
    public function invite()
    {
        $userId = $this->checkHrAdmin();
        if (!$userId) {
            return $this->failForbidden('Unauthorized');
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $name  = trim((string) ($input['candidate_name'] ?? ''));
        $email = trim((string) ($input['candidate_email'] ?? ''));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->failValidationErrors(['candidate_email' => 'Valid candidate name and email are required.']);
        }

        $token     = $this->atsService->generateToken();
        $expiresAt = date('Y-m-d H:i:s', strtotime('+7 days'));

        $invModel = new AtsInvitationModel();
        $invId = $invModel->insert([
            'token'                => $token,
            'candidate_name'       => $name,
            'candidate_email'      => $email,
            'contact_number'       => trim((string) ($input['contact_number'] ?? '')),
            'branch_id'            => !empty($input['branch_id']) ? (int) $input['branch_id'] : null,
            'department_id'        => !empty($input['department_id']) ? (int) $input['department_id'] : null,
            'designation_id'       => !empty($input['designation_id']) ? (int) $input['designation_id'] : null,
            'joining_date'         => !empty($input['joining_date']) ? $input['joining_date'] : null,
            'employment_type'      => trim((string) ($input['employment_type'] ?? 'Full-Time')),
            'reporting_manager_id' => !empty($input['reporting_manager_id']) ? (int) $input['reporting_manager_id'] : null,
            'salary_ctc'           => !empty($input['salary_ctc']) ? (float) $input['salary_ctc'] : null,
            'salary_group_id'      => !empty($input['salary_group_id']) ? (int) $input['salary_group_id'] : null,
            'additional_notes'     => trim((string) ($input['additional_notes'] ?? '')),
            'status'               => 'invitation_sent',
            'expires_at'           => $expiresAt,
            'created_by'           => $userId,
        ]);

        $this->atsService->logHistory((int) $invId, null, 'Invitation Sent', null, 'invitation_sent', 'Invitation emailed to ' . $email, $userId);

        $db     = \Config\Database::connect();
        $branch = !empty($input['branch_id']) ? ($db->table('branches')->where('id', (int) $input['branch_id'])->get()->getRowArray()['name'] ?? '-') : '-';
        $dept   = !empty($input['department_id']) ? ($db->table('department')->where('id', (int) $input['department_id'])->get()->getRowArray()['department_name'] ?? '-') : '-';
        $desg   = !empty($input['designation_id']) ? ($db->table('designation')->where('id', (int) $input['designation_id'])->get()->getRowArray()['designation_name'] ?? '-') : '-';
        $sg     = !empty($input['salary_group_id']) ? ((new SalaryGroupModel())->find((int) $input['salary_group_id'])['group_name'] ?? '-') : '-';
        $ctc    = !empty($input['salary_ctc']) ? '₹' . number_format((float) $input['salary_ctc'], 2) : 'As per offer';

        $metaRows = [
            'Branch'                => $branch,
            'Department'            => $dept,
            'Designation'           => $desg,
            'Employment Type'       => trim((string) ($input['employment_type'] ?? 'Full-Time')),
            'Proposed Joining Date' => !empty($input['joining_date']) ? $input['joining_date'] : 'To be confirmed',
            'Salary / CTC'          => $ctc,
            'Salary Group'          => $sg,
        ];
        if (!empty(trim((string) ($input['additional_notes'] ?? '')))) {
            $metaRows['Additional Notes'] = trim((string) $input['additional_notes']);
        }

        $onboardingUrl = base_url('onboarding/' . $token);
        $this->atsService->sendEmail($email, 'Employment Invitation & Onboarding Registration', [
            'title'         => 'Employment Invitation',
            'heading'       => 'You are Invited to Complete Employee Onboarding',
            'candidateName' => $name,
            'messageBody'   => "We are pleased to invite you to complete your employee onboarding registration. Please review your offer details below and click the button to fill out your details and upload the required documents.",
            'actionUrl'     => $onboardingUrl,
            'actionText'    => 'Complete Employee Registration',
            'expiryNote'    => 'This link will expire on ' . date('d M Y, h:i A', strtotime($expiresAt)) . '.',
            'metaRows'      => $metaRows,
        ]);

        $waNotice = null;
        if (!empty($input['send_whatsapp']) && trim((string) ($input['contact_number'] ?? '')) !== '') {
            try {
                $companyRow  = $db->table('company_logo')->select('company_name')->get()->getRowArray();
                $companyName = trim((string) ($companyRow['company_name'] ?? '')) ?: 'Korvia HR';
                $waMsg       = "Hello {$name},\n\nYou are invited to complete your Employee Onboarding with *{$companyName}*.\n"
                    . "• Branch: {$branch}\n"
                    . "• Department: {$dept}\n"
                    . "• Designation: {$desg}\n"
                    . "• Proposed Joining Date: " . (!empty($input['joining_date']) ? $input['joining_date'] : 'To be confirmed') . "\n\n"
                    . "Complete your registration here:\n{$onboardingUrl}";

                $waRes = (new \App\Libraries\WhatsAppService())->sendDirectMessage(
                    (int) ($input['branch_id'] ?? 0),
                    (string) $input['contact_number'],
                    $waMsg,
                    ['employee_code' => 'ATS-' . $invId, 'template_name' => 'ats_invitation']
                );
                $waNotice = $waRes['status']
                    ? 'WhatsApp invitation also sent.'
                    : ('WhatsApp not sent: ' . ($waRes['message'] ?? 'Bridge disconnected'));
            } catch (\Throwable $e) {
                log_message('error', 'ATS Invite WhatsApp error: ' . $e->getMessage());
                $waNotice = 'WhatsApp skipped due to bridge error.';
            }
        }

        return $this->respondCreated([
            'status'          => true,
            'message'         => 'Invitation sent successfully.',
            'invitation_id'   => $invId,
            'onboarding_url'  => $onboardingUrl,
            'whatsapp_notice' => $waNotice,
        ]);
    }

    /**
     * GET /ats/review/(:num) — Review application page
     */
    public function review($invitationId)
    {
        if (!$this->checkHrAdmin()) {
            return redirect()->to('/login');
        }

        $inv = (new AtsInvitationModel())->find((int) $invitationId);
        if (!$inv) {
            return redirect()->to('/ats')->with('error', 'Invitation not found.');
        }

        $app = (new AtsApplicationModel())->where('invitation_id', (int) $invitationId)->first();
        $docs = $app ? (new AtsApplicationDocumentModel())->where('application_id', $app['id'])->findAll() : [];
        $history = (new AtsApplicationHistoryModel())->where('invitation_id', (int) $invitationId)->orderBy('id', 'DESC')->findAll();

        return view('ats/review', [
            'invitation'  => $inv,
            'application' => $app,
            'documents'   => $docs,
            'history'     => $history,
        ]);
    }

    /**
     * POST /api/ats/accept/(:num)
     */
    public function accept($invitationId)
    {
        $userId = $this->checkHrAdmin();
        if (!$userId) {
            return $this->failForbidden('Unauthorized');
        }

        $input   = $this->request->getJSON(true) ?? $this->request->getPost();
        $remarks = trim((string) ($input['remarks'] ?? ''));

        $result = $this->atsService->acceptApplication((int) $invitationId, $userId, $remarks);
        if (!$result['status']) {
            return $this->fail($result['message'], 400);
        }

        $inv = (new AtsInvitationModel())->find((int) $invitationId);
        if ($inv) {
            $db   = \Config\Database::connect();
            $dept = !empty($inv['department_id']) ? ($db->table('department')->where('id', (int) $inv['department_id'])->get()->getRowArray()['department_name'] ?? '-') : '-';
            $desg = !empty($inv['designation_id']) ? ($db->table('designation')->where('id', (int) $inv['designation_id'])->get()->getRowArray()['designation_name'] ?? '-') : '-';
            $sg   = !empty($inv['salary_group_id']) ? ((new SalaryGroupModel())->find((int) $inv['salary_group_id'])['group_name'] ?? '-') : '-';
            $ctc  = !empty($inv['salary_ctc']) ? '₹' . number_format((float) $inv['salary_ctc'], 2) : 'As per offer';

            $this->atsService->sendEmail($inv['candidate_email'], 'Congratulations! Welcome Aboard — Onboarding Approved', [
                'title'         => 'Welcome Aboard!',
                'heading'       => 'Congratulations! Your Onboarding is Approved',
                'candidateName' => $inv['candidate_name'],
                'messageBody'   => "We are thrilled to welcome you to our team! Your employee onboarding application has been approved and your employee profile has been created. Here are your onboarding & compensation details:",
                'metaRows'      => [
                    'Employee ID'     => $result['emp_code'],
                    'Department'      => $dept,
                    'Designation'     => $desg,
                    'Employment Type' => $inv['employment_type'] ?? 'Full-Time',
                    'Joining Date'    => $inv['joining_date'] ?: 'To be confirmed',
                    'Salary / CTC'    => $ctc,
                    'Salary Group'    => $sg,
                ],
            ]);
        }

        return $this->respond($result);
    }

    /**
     * POST /api/ats/send-welcome/(:num) — Send/resend congratulatory welcome email
     */
    public function sendWelcome($invitationId)
    {
        if (!$this->checkHrAdmin()) {
            return $this->failForbidden('Unauthorized');
        }

        $inv = (new AtsInvitationModel())->find((int) $invitationId);
        if (!$inv || $inv['status'] !== 'accepted') {
            return $this->fail('Only accepted applications can receive the welcome email.', 400);
        }

        $app = (new AtsApplicationModel())->where('invitation_id', (int) $invitationId)->first();
        $db  = \Config\Database::connect();
        $empCode = 'Assigned';
        if (!empty($app['created_employee_id'])) {
            $ui = $db->table('user_info')->where('user_id', (int) $app['created_employee_id'])->get()->getRowArray();
            $empCode = $ui['emp_code'] ?? $ui['employee_id'] ?? ('K-' . str_pad((string) $app['created_employee_id'], 4, '0', STR_PAD_LEFT));
        }

        $dept = !empty($inv['department_id']) ? ($db->table('department')->where('id', (int) $inv['department_id'])->get()->getRowArray()['department_name'] ?? '-') : '-';
        $desg = !empty($inv['designation_id']) ? ($db->table('designation')->where('id', (int) $inv['designation_id'])->get()->getRowArray()['designation_name'] ?? '-') : '-';
        $sg   = !empty($inv['salary_group_id']) ? ((new SalaryGroupModel())->find((int) $inv['salary_group_id'])['group_name'] ?? '-') : '-';
        $ctc  = !empty($inv['salary_ctc']) ? '₹' . number_format((float) $inv['salary_ctc'], 2) : 'As per offer';

        $sent = $this->atsService->sendEmail($inv['candidate_email'], 'Congratulations! Welcome Aboard — Onboarding Approved', [
            'title'         => 'Welcome Aboard!',
            'heading'       => 'Congratulations! Your Onboarding is Approved',
            'candidateName' => $inv['candidate_name'],
            'messageBody'   => "We are thrilled to welcome you to our team! Your employee onboarding application has been approved and your employee profile has been created. Here are your onboarding & compensation details:",
            'metaRows'      => [
                'Employee ID'     => $empCode,
                'Department'      => $dept,
                'Designation'     => $desg,
                'Employment Type' => $inv['employment_type'] ?? 'Full-Time',
                'Joining Date'    => $inv['joining_date'] ?: 'To be confirmed',
                'Salary / CTC'    => $ctc,
                'Salary Group'    => $sg,
            ],
        ]);

        if (!$sent) {
            return $this->fail('Failed to send welcome email.', 500);
        }

        return $this->respond(['status' => true, 'message' => 'Congratulatory welcome email sent to ' . $inv['candidate_email']]);
    }

    /**
     * POST /api/ats/send-whatsapp/(:num) — Send onboarding / welcome / custom WhatsApp message
     */
    public function sendWhatsApp($invitationId)
    {
        if (!$this->checkHrAdmin()) {
            return $this->failForbidden('Unauthorized');
        }

        $inv = (new AtsInvitationModel())->find((int) $invitationId);
        if (!$inv) {
            return $this->failNotFound('Candidate invitation not found.');
        }

        $input        = $this->request->getJSON(true) ?? $this->request->getPost() ?? [];
        $customMobile = trim((string) ($input['mobile'] ?? ''));
        $customMsg    = trim((string) ($input['message'] ?? ''));
        $saveContact  = !empty($input['save_contact']);
        $targetMobile = $customMobile !== '' ? $customMobile : trim((string) ($inv['contact_number'] ?? ''));

        $waSvc = new \App\Libraries\WhatsAppService();
        if ($targetMobile === '' || $waSvc->normalizePhoneNumber($targetMobile) === null) {
            return $this->failValidationErrors(['mobile' => 'Please enter a valid 10-digit Indian or international WhatsApp number.']);
        }

        $db  = \Config\Database::connect();
        $app = (new AtsApplicationModel())->where('invitation_id', (int) $invitationId)->first();

        if ($saveContact && $customMobile !== '') {
            (new AtsInvitationModel())->update((int) $invitationId, ['contact_number' => $customMobile]);
            if (!empty($app['created_employee_id'])) {
                $db->table('user_info')
                    ->where('user_id', (int) $app['created_employee_id'])
                    ->update(['contact_number' => $customMobile]);
            }
        }

        $branchRow   = !empty($inv['branch_id']) ? $db->table('branches')->select('name')->where('id', (int) $inv['branch_id'])->get()->getRowArray() : null;
        $deptRow     = !empty($inv['department_id']) ? $db->table('department')->select('department_name')->where('id', (int) $inv['department_id'])->get()->getRowArray() : null;
        $desgRow     = !empty($inv['designation_id']) ? $db->table('designation')->select('designation_name')->where('id', (int) $inv['designation_id'])->get()->getRowArray() : null;
        $companyRow  = $db->table('company_logo')->select('company_name')->get()->getRowArray();

        $companyName = trim((string) ($companyRow['company_name'] ?? '')) ?: 'Korvia HR';
        $branchName  = trim((string) ($branchRow['name'] ?? '')) ?: '-';
        $deptName    = trim((string) ($deptRow['department_name'] ?? '')) ?: '-';
        $desgName    = trim((string) ($desgRow['designation_name'] ?? '')) ?: '-';
        $empCode     = 'Assigned';
        $empUserId   = (int) ($app['created_employee_id'] ?? 0);

        if ($empUserId > 0) {
            $ui      = $db->table('user_info')->where('user_id', $empUserId)->get()->getRowArray();
            $empCode = trim((string) ($ui['emp_code'] ?? $ui['employee_id'] ?? '')) ?: ('K-' . str_pad((string) $empUserId, 4, '0', STR_PAD_LEFT));
        }

        // Accepted employee with no custom override -> use Settings Onboarding Welcome template (no password)
        if ($customMsg === '' && ($inv['status'] ?? '') === 'accepted' && $empUserId > 0) {
            $waRes = $waSvc->sendOnboardingWelcome([
                'employee_id'   => $empUserId,
                'employee_code' => $empCode,
                'employee_name' => $inv['candidate_name'],
                'company_name'  => $companyName,
                'branch_id'     => (int) ($inv['branch_id'] ?? 0),
                'branch'        => $branchName,
                'department'    => $deptName,
                'joining_date'  => !empty($inv['joining_date']) ? (string) $inv['joining_date'] : date('Y-m-d'),
                'mobile'        => $targetMobile,
                'login_link'    => base_url('/login'),
            ], true);

            if (!empty($waRes['status'])) {
                return $this->respond([
                    'status'     => true,
                    'message'    => 'Welcome WhatsApp sent to ' . $waSvc->normalizePhoneNumber($targetMobile),
                    'message_id' => $waRes['message_id'] ?? null,
                ]);
            }

            return $this->fail($waRes['warning'] ?? 'Failed to send onboarding WhatsApp message.', 400);
        }

        if ($customMsg === '') {
            $onboardingUrl = base_url('onboarding/' . ($inv['token'] ?? ''));
            $joiningText   = !empty($inv['joining_date']) ? $inv['joining_date'] : 'To be confirmed';
            if (($inv['status'] ?? '') === 'accepted') {
                $customMsg = "Congratulations {$inv['candidate_name']}!\n\nWelcome to *{$companyName}*! Your onboarding application is approved.\n"
                    . "• Employee ID: {$empCode}\n"
                    . "• Branch: {$branchName}\n"
                    . "• Department: {$deptName}\n"
                    . "• Designation: {$desgName}\n"
                    . "• Joining Date: {$joiningText}\n\n"
                    . "Sign in to the portal here:\n" . base_url('/login');
            } else {
                $customMsg = "Hello {$inv['candidate_name']},\n\nYou are invited to complete your Employee Onboarding with *{$companyName}*.\n"
                    . "• Branch: {$branchName}\n"
                    . "• Department: {$deptName}\n"
                    . "• Designation: {$desgName}\n"
                    . "• Proposed Joining Date: {$joiningText}\n\n"
                    . "Please complete your registration here:\n{$onboardingUrl}";
            }
        }

        $res = $waSvc->sendDirectMessage((int) ($inv['branch_id'] ?? 0), $targetMobile, $customMsg, [
            'employee_id'   => $empUserId ?: null,
            'employee_code' => $empUserId > 0 ? $empCode : ('ATS-' . (int) $invitationId),
            'template_name' => ($inv['status'] ?? '') === 'accepted' ? 'ats_welcome_whatsapp' : 'ats_invitation_whatsapp',
        ]);

        if (!empty($res['status'])) {
            return $this->respond($res);
        }

        return $this->fail($res['message'] ?? 'Failed to send WhatsApp message.', 400);
    }

    /**
     * POST /api/ats/reject/(:num)
     */
    public function reject($invitationId)
    {
        $userId = $this->checkHrAdmin();
        if (!$userId) {
            return $this->failForbidden('Unauthorized');
        }

        $input  = $this->request->getJSON(true) ?? $this->request->getPost();
        $reason = trim((string) ($input['reason'] ?? ''));
        if ($reason === '') {
            return $this->failValidationErrors(['reason' => 'Rejection reason is required.']);
        }

        $invModel = new AtsInvitationModel();
        $appModel = new AtsApplicationModel();
        $inv      = $invModel->find((int) $invitationId);
        if (!$inv) {
            return $this->failNotFound('Invitation not found.');
        }

        $oldStatus = $inv['status'];
        $invModel->update((int) $invitationId, ['status' => 'rejected']);

        $app = $appModel->where('invitation_id', (int) $invitationId)->first();
        if ($app) {
            $appModel->update($app['id'], [
                'reviewed_by'      => $userId,
                'reviewed_at'      => date('Y-m-d H:i:s'),
                'rejection_reason' => $reason,
            ]);
        }

        $this->atsService->logHistory((int) $invitationId, $app['id'] ?? null, 'Application Rejected', $oldStatus, 'rejected', $reason, $userId);

        $this->atsService->sendEmail($inv['candidate_email'], 'Application Status Update', [
            'title'         => 'Application Status Update',
            'heading'       => 'Application Update',
            'candidateName' => $inv['candidate_name'],
            'messageBody'   => "Thank you for your time. Unfortunately, your onboarding application was not approved.\n\nReason: {$reason}",
        ]);

        return $this->respond(['status' => true, 'message' => 'Application rejected.']);
    }

    /**
     * POST /api/ats/request-correction/(:num)
     */
    public function requestCorrection($invitationId)
    {
        $userId = $this->checkHrAdmin();
        if (!$userId) {
            return $this->failForbidden('Unauthorized');
        }

        $input   = $this->request->getJSON(true) ?? $this->request->getPost();
        $remarks = trim((string) ($input['remarks'] ?? ''));
        if ($remarks === '') {
            return $this->failValidationErrors(['remarks' => 'Correction details are required.']);
        }

        $invModel = new AtsInvitationModel();
        $inv      = $invModel->find((int) $invitationId);
        if (!$inv) {
            return $this->failNotFound('Invitation not found.');
        }

        $oldStatus = $inv['status'];
        $invModel->update((int) $invitationId, [
            'status'     => 'correction_requested',
            'expires_at' => date('Y-m-d H:i:s', strtotime('+7 days')),
        ]);

        $app = (new AtsApplicationModel())->where('invitation_id', (int) $invitationId)->first();
        $this->atsService->logHistory((int) $invitationId, $app['id'] ?? null, 'Correction Requested', $oldStatus, 'correction_requested', $remarks, $userId);

        $this->atsService->sendEmail($inv['candidate_email'], 'Action Required: Update Your Onboarding Form', [
            'title'         => 'Correction Requested',
            'heading'       => 'Please Update Your Onboarding Information',
            'candidateName' => $inv['candidate_name'],
            'messageBody'   => "HR has requested corrections on your onboarding form:\n\n{$remarks}",
            'actionUrl'     => base_url('onboarding/' . $inv['token']),
            'actionText'    => 'Update Onboarding Form',
        ]);

        return $this->respond(['status' => true, 'message' => 'Correction request sent to candidate.']);
    }

    /**
     * GET /api/ats/document/(:num) — Authorized HR/Admin document download/preview
     */
    public function document($docId)
    {
        if (!$this->checkHrAdmin()) {
            return $this->failForbidden('Unauthorized');
        }

        $doc = (new AtsApplicationDocumentModel())->find((int) $docId);
        if (!$doc || !is_file(WRITEPATH . $doc['file_path'])) {
            return $this->failNotFound('Document not found.');
        }

        return $this->response->download(WRITEPATH . $doc['file_path'], null)->setFileName($doc['original_name']);
    }

    /**
     * DELETE / POST /api/ats/delete/(:num) — Delete an invitation & its application
     */
    public function delete($invitationId)
    {
        if (!$this->checkHrAdmin()) {
            return $this->failForbidden('Unauthorized');
        }

        $invModel = new AtsInvitationModel();
        $inv      = $invModel->find((int) $invitationId);
        if (!$inv) {
            return $this->failNotFound('Invitation not found.');
        }

        $db  = \Config\Database::connect();
        $app = (new AtsApplicationModel())->where('invitation_id', (int) $invitationId)->first();
        if ($app) {
            $db->table('ats_application_documents')->where('application_id', (int) $app['id'])->delete();
            $db->table('ats_applications')->where('id', (int) $app['id'])->delete();
        }
        $db->table('ats_application_history')->where('invitation_id', (int) $invitationId)->delete();
        $invModel->delete((int) $invitationId);

        return $this->respond(['status' => true, 'message' => 'Invitation deleted successfully.']);
    }
}
