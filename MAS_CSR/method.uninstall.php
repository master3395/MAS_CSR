<?php
if (!function_exists('cmsms')) {
    exit;
}

$this->RemovePermission('Use MAS_CSR');
$this->RemovePermission('Manage MAS_CSR');
$this->RemovePermission('Manage MAS_CSR Trustpilot Business');

$prefs = [
    'google_merchant_id',
    'google_optin_enabled',
    'google_badge_enabled',
    'google_badge_mode',
    'google_badge_position',
    'google_badge_region',
    'google_optin_delivery_days',
    'tp_public_enabled',
    'tp_business_enabled',
    'tp_api_key',
    'tp_business_oauth_token',
    'tp_author_business_user_id',
    'tp_language',
    'tp_review_count',
    'tp_cache_ttl',
    'hidedonationstab',
    'mas_csr_admin_section',
];
foreach ($prefs as $pref) {
    $this->RemovePreference($pref);
}

$this->Audit(0, $this->Lang('friendlyname'), $this->Lang('uninstalled'));

