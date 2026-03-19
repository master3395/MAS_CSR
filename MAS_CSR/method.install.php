<?php
if (!function_exists('cmsms')) {
    exit;
}

$this->CreatePermission('Use MAS_CSR', 'Use MAS_CSR');
$this->CreatePermission('Manage MAS_CSR', 'Manage MAS_CSR');
$this->CreatePermission(
    'Manage MAS_CSR Trustpilot Business',
    'Manage MAS_CSR Trustpilot Business'
);

$this->SetPreference('google_merchant_id', '9562960');
$this->SetPreference('google_optin_enabled', 1);
$this->SetPreference('google_badge_enabled', 1);
$this->SetPreference('google_badge_mode', 'auto');
$this->SetPreference('google_badge_position', 'BOTTOM_RIGHT');
$this->SetPreference('google_badge_region', 'NO');
$this->SetPreference('google_optin_delivery_days', 7);

$this->SetPreference('tp_public_enabled', 1);
$this->SetPreference('tp_business_enabled', 1);
$this->SetPreference('tp_api_key', '');
$this->SetPreference('tp_business_oauth_token', '');
$this->SetPreference('tp_author_business_user_id', '');
$this->SetPreference('tp_language', 'en');
$this->SetPreference('tp_review_count', 3);
$this->SetPreference('tp_cache_ttl', 300);
$this->SetPreference('hidedonationstab', '');
$this->SetPreference('mas_csr_admin_section', 'content');

// Best-effort migration from the legacy module name (same functional keys).
$legacyModule = null;
try {
    $legacyModule = $this->GetModuleInstance('MAS_CustomerServiceReviews');
} catch (Exception $e) {
    $legacyModule = null;
}

if ($legacyModule) {
    $missingSentinel = '__MAS_CSR_PREF_MISSING__';
    $prefsToMigrate = [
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

    foreach ($prefsToMigrate as $prefKey) {
        $val = $legacyModule->GetPreference($prefKey, $missingSentinel);
        if ($val !== $missingSentinel) {
            $this->SetPreference($prefKey, $val);
        }
    }
}

$this->Audit(0, $this->Lang('friendlyname'), $this->Lang('installed', $this->GetVersion()));

