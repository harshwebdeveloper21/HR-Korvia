<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\AtsApplicationDocumentModel;
use App\Models\AtsApplicationModel;
use App\Models\AtsInvitationModel;
use App\Services\AtsService;
use CodeIgniter\API\ResponseTrait;

class AtsPublicController extends BaseController
{
    use ResponseTrait;

    /**
     * GET /onboarding/(:segment) — Public candidate onboarding form (no login required)
     */
    public function show(string $token)
    {
        $inv = (new AtsInvitationModel())->where('token', $token)->first();
        if (!$inv) {
            return view('ats/public_status', [
                'title'   => 'Invalid Link',
                'heading' => 'Invalid Onboarding Link',
                'message' => 'This registration link is invalid or does not exist.',
                'type'    => 'danger',
            ]);
        }

        if ($inv['status'] === 'expired' || (!empty($inv['expires_at']) && strtotime($inv['expires_at']) < time())) {
            return view('ats/public_status', [
                'title'   => 'Link Expired',
                'heading' => 'Onboarding Link Expired',
                'message' => 'This registration link has expired. Please contact HR for a new invitation.',
                'type'    => 'warning',
            ]);
        }

        if (in_array($inv['status'], ['submitted', 'under_review', 'accepted', 'rejected'], true)) {
            return view('ats/public_status', [
                'title'   => 'Already Submitted',
                'heading' => 'Application Already Submitted',
                'message' => 'Your onboarding application has already been submitted (Status: ' . ucwords(str_replace('_', ' ', $inv['status'])) . ').',
                'type'    => 'info',
            ]);
        }

        $app = (new AtsApplicationModel())->where('invitation_id', (int) $inv['id'])->first();

        return view('ats/public_onboarding', [
            'invitation'  => $inv,
            'application' => $app,
            'token'       => $token,
        ]);
    }

    /**
     * POST /onboarding/(:segment)/submit — Save draft or submit final application
     */
    public function submit(string $token)
    {
        $invModel = new AtsInvitationModel();
        $inv      = $invModel->where('token', $token)->first();

        if (!$inv) {
            return $this->failNotFound('Invalid onboarding token.');
        }
        if ($inv['status'] === 'expired' || (!empty($inv['expires_at']) && strtotime($inv['expires_at']) < time())) {
            return $this->fail('This onboarding link has expired.', 410);
        }
        if (in_array($inv['status'], ['submitted', 'under_review', 'accepted', 'rejected'], true)) {
            return $this->fail('Application has already been submitted.', 409);
        }

        $isDraft = (int) ($this->request->getPost('is_draft') ?? 0) === 1;

        $personal = [
            'full_name'        => trim((string) ($this->request->getPost('full_name') ?? '')),
            'father_name'      => trim((string) ($this->request->getPost('father_name') ?? '')),
            'dob'              => trim((string) ($this->request->getPost('dob') ?? '')),
            'gender'           => trim((string) ($this->request->getPost('gender') ?? '')),
            'marital_status'   => trim((string) ($this->request->getPost('marital_status') ?? '')),
            'email'            => trim((string) ($this->request->getPost('email') ?? $inv['candidate_email'])),
            'contact_number'   => trim((string) ($this->request->getPost('contact_number') ?? '')),
            'alternate_number' => trim((string) ($this->request->getPost('alternate_number') ?? '')),
        ];

        $bank = [
            'account_holder_name'    => trim((string) ($this->request->getPost('account_holder_name') ?? '')),
            'bank_name'              => trim((string) ($this->request->getPost('bank_name') ?? '')),
            'account_number'         => trim((string) ($this->request->getPost('account_number') ?? '')),
            'confirm_account_number' => trim((string) ($this->request->getPost('confirm_account_number') ?? '')),
            'ifsc_code'              => strtoupper(trim((string) ($this->request->getPost('ifsc_code') ?? ''))),
            'branch_name'            => trim((string) ($this->request->getPost('branch_name') ?? '')),
        ];

        if (!$isDraft) {
            if ($personal['full_name'] === '' || !filter_var($personal['email'], FILTER_VALIDATE_EMAIL)) {
                return $this->failValidationErrors(['full_name' => 'Full name and valid email are required.']);
            }
            if ($personal['contact_number'] === '') {
                return $this->failValidationErrors(['contact_number' => 'Contact number is required.']);
            }
            if ($bank['account_number'] !== '' && $bank['account_number'] !== $bank['confirm_account_number']) {
                return $this->failValidationErrors(['confirm_account_number' => 'Account numbers do not match.']);
            }
            if (trim((string) ($this->request->getPost('signature') ?? '')) === '') {
                return $this->failValidationErrors(['signature' => 'Digital signature is required.']);
            }
        }

        $payload = [
            'invitation_id'       => (int) $inv['id'],
            'personal_info'       => json_encode($personal),
            'address_info'        => json_encode($this->request->getPost('address') ?? []),
            'identity_info'       => json_encode($this->request->getPost('identity') ?? []),
            'employment_info'     => json_encode([
                'department_id'   => $inv['department_id'],
                'designation_id'  => $inv['designation_id'],
                'employment_type' => $inv['employment_type'],
                'joining_date'    => $inv['joining_date'],
                'salary_ctc'      => $inv['salary_ctc'],
            ]),
            'bank_info'           => json_encode($bank),
            'emergency_info'      => json_encode($this->request->getPost('emergency') ?? []),
            'education_info'      => json_encode($this->request->getPost('education') ?? []),
            'previous_employment' => json_encode($this->request->getPost('previous_employment') ?? []),
            'other_info'          => json_encode($this->request->getPost('other') ?? []),
            'declaration_info'    => json_encode([
                'agreed'    => (bool) $this->request->getPost('declaration_agreed'),
                'signature' => trim((string) ($this->request->getPost('signature') ?? '')),
                'signed_at' => date('Y-m-d H:i:s'),
            ]),
            'is_draft'            => $isDraft ? 1 : 0,
            'submitted_at'        => $isDraft ? null : date('Y-m-d H:i:s'),
        ];

        $appModel = new AtsApplicationModel();
        $existing = $appModel->where('invitation_id', (int) $inv['id'])->first();
        if ($existing) {
            $appModel->update($existing['id'], $payload);
            $appId = (int) $existing['id'];
        } else {
            $appId = (int) $appModel->insert($payload);
        }

        // Handle secure document uploads into writable/uploads/ats/{appId}
        $files = $this->request->getFiles();
        if (!empty($files['documents']) && is_array($files['documents'])) {
            $docModel  = new AtsApplicationDocumentModel();
            $uploadDir = WRITEPATH . 'uploads/ats/' . $appId;
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            foreach ($files['documents'] as $docType => $file) {
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move($uploadDir, $newName);
                    $docModel->insert([
                        'application_id' => $appId,
                        'document_type'  => (string) $docType,
                        'original_name'  => $file->getClientName(),
                        'file_path'      => 'uploads/ats/' . $appId . '/' . $newName,
                        'mime_type'      => $file->getClientMimeType(),
                        'file_size'      => $file->getSize(),
                        'created_at'     => date('Y-m-d H:i:s'),
                    ]);
                }
            }
        }

        $oldStatus = $inv['status'];
        $newStatus = $isDraft ? 'form_pending' : 'submitted';
        $invModel->update((int) $inv['id'], ['status' => $newStatus]);

        $atsService = new AtsService();
        $atsService->logHistory((int) $inv['id'], $appId, $isDraft ? 'Draft Saved' : 'Application Submitted', $oldStatus, $newStatus);

        if (!$isDraft) {
            $atsService->sendEmail($personal['email'], 'Onboarding Application Received', [
                'title'         => 'Application Submitted',
                'heading'       => 'Thank You! Your Application is Submitted',
                'candidateName' => $personal['full_name'],
                'messageBody'   => 'We have received your onboarding application. Our HR team will review it and get back to you shortly.',
            ]);
        }

        return $this->respond([
            'status'  => true,
            'message' => $isDraft ? 'Draft saved successfully.' : 'Application submitted successfully!',
        ]);
    }
}
