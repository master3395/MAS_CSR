<?php
if (!function_exists('cmsms')) {
    exit;
}

if (!$this->VisibleToAdminUser() || !$this->CanManageTrustpilotBusiness()) {
    return $this->DisplayErrorPage($id, $params, $returnid, $this->Lang('accessdenied'));
}

if ((int) $this->GetPreference('tp_business_enabled', 1) !== 1) {
    $this->Redirect($id, 'defaultadmin', $returnid, ['activetab' => 'trustpilot_api', 'err' => 'err_tp_business_disabled']);
}

$op = (string) ($params['op'] ?? '');
$request = [
    'review_id' => (string) ($params['review_id'] ?? ''),
    'message' => (string) ($params['message'] ?? ''),
    'author_business_user_id' => (string) ($params['author_business_user_id'] ?? $this->GetPreference('tp_author_business_user_id', '')),
    'tag_group' => (string) ($params['tag_group'] ?? 'generic'),
    'tag_value' => (string) ($params['tag_value'] ?? ''),
];

$result = $this->executeTrustpilotBusinessAction($op, $request);
$encoded = json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

$this->Redirect(
    $id,
    'defaultadmin',
    $returnid,
    ['activetab' => 'trustpilot_api', 'api_result' => base64_encode((string) $encoded), 'msg' => 'api_request_done']
);

