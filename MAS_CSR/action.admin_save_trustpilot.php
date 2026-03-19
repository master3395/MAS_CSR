<?php
if (!function_exists('cmsms')) {
    exit;
}

if (!$this->VisibleToAdminUser() || !$this->CanManageTrustpilotBusiness()) {
    return $this->DisplayErrorPage($id, $params, $returnid, $this->Lang('accessdenied'));
}

$tpLang = trim((string) ($params['tp_language'] ?? 'en'));
if (!preg_match('/^[A-Za-z\-]{2,8}$/', $tpLang)) {
    $tpLang = 'en';
}

$tpReviewCount = (int) ($params['tp_review_count'] ?? 3);
if ($tpReviewCount < 1) {
    $tpReviewCount = 3;
}
if ($tpReviewCount > 20) {
    $tpReviewCount = 20;
}

$tpCacheTtl = (int) ($params['tp_cache_ttl'] ?? 300);
if ($tpCacheTtl < 30) {
    $tpCacheTtl = 300;
}
if ($tpCacheTtl > 3600) {
    $tpCacheTtl = 3600;
}

$this->SetPreference('tp_public_enabled', isset($params['tp_public_enabled']) ? 1 : 0);
$this->SetPreference('tp_business_enabled', isset($params['tp_business_enabled']) ? 1 : 0);
$this->SetPreference('tp_api_key', trim((string) ($params['tp_api_key'] ?? '')));
$this->SetPreference('tp_business_oauth_token', trim((string) ($params['tp_business_oauth_token'] ?? '')));
$this->SetPreference('tp_author_business_user_id', trim((string) ($params['tp_author_business_user_id'] ?? '')));
$this->SetPreference('tp_language', $tpLang);
$this->SetPreference('tp_review_count', $tpReviewCount);
$this->SetPreference('tp_cache_ttl', $tpCacheTtl);

$this->Redirect(
    $id,
    'defaultadmin',
    $returnid,
    ['activetab' => 'trustpilot_api', 'msg' => 'settingsupdated']
);

