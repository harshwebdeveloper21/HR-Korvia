<?php

namespace App\Controllers;

use App\Services\AdminProductPortalService;
use App\Services\AuthService;

class LegalPolicyController extends BaseController
{
    private function renderPolicy(string $activeKey, string $pageTitle, string $icon): \CodeIgniter\HTTP\ResponseInterface|string
    {
        $authUser = (new AuthService($this->request))->check();
        if (!$authUser) {
            return redirect()->to('/login');
        }

        $service = new AdminProductPortalService();
        $policiesResponse = $service->getLegalPolicies();
        $data = $policiesResponse['data'] ?? [];
        $helpline = $service->getHelpline();

        return view('legal/policy_page', [
            'pageTitle' => $pageTitle,
            'pageIcon'  => $icon,
            'activeKey' => $activeKey,
            'htmlBody'  => (string) ($data[$activeKey] ?? ''),
            'helpline'  => $helpline,
        ]);
    }

    public function terms()
    {
        return $this->renderPolicy('terms_and_conditions', 'Terms & Conditions', 'mdi-file-document-outline');
    }

    public function privacy()
    {
        return $this->renderPolicy('privacy_policy', 'Privacy Policy', 'mdi-shield-account-outline');
    }

    public function refund()
    {
        return $this->renderPolicy('refund_cancellation_policy', 'No Refund & Cancellation Policy', 'mdi-cancel');
    }
}
