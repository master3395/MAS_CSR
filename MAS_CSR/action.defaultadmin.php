<?php
if (!function_exists('cmsms')) {
    exit;
}

if (!$this->VisibleToAdminUser()) {
    return $this->DisplayErrorPage($id, $params, $returnid, $this->Lang('accessdenied'));
}

if (isset($params['hidedonationssubmit']) && $this->CanManageSettings()) {
    $this->SetPreference('hidedonationstab', $this->GetVersion());
}

if (!empty($params['msg'])) {
    echo $this->ShowMessage($this->Lang((string) $params['msg']));
}
if (!empty($params['err'])) {
    echo $this->ShowErrors($this->Lang((string) $params['err']));
}

$activetab = isset($params['activetab']) ? (string) $params['activetab'] : 'settings';

echo $this->StartTabHeaders();
if ($this->CanManageSettings()) {
    echo $this->SetTabHeader('settings', $this->Lang('settings'), $activetab === 'settings');
    echo $this->SetTabHeader('google', $this->Lang('google_tab'), $activetab === 'google');
}
echo $this->SetTabHeader('snippets', $this->Lang('snippets'), $activetab === 'snippets');
if ($this->CanManageTrustpilotBusiness()) {
    echo $this->SetTabHeader('trustpilot_api', $this->Lang('trustpilot_api_tab'), $activetab === 'trustpilot_api');
}
if ($this->ShowDonationsTab()) {
    echo $this->SetTabHeader('donations', $this->Lang('donationstab'), $activetab === 'donations');
}
echo $this->EndTabHeaders();

echo $this->StartTabContent();

if ($this->CanManageSettings()) {
echo $this->StartTab('google');
$smarty->assign('google_formstart', $this->CreateFormStart($id, 'admin_save_google', $returnid));
$smarty->assign('google_formend', $this->CreateFormEnd());
$smarty->assign('google_submit', $this->CreateInputSubmit($id, 'submit', $this->Lang('submit')));
$smarty->assign('badge_modes', ['auto' => 'auto', 'custom' => 'custom']);
$smarty->assign('badge_positions', [
    'BOTTOM_RIGHT' => 'BOTTOM_RIGHT',
    'BOTTOM_LEFT' => 'BOTTOM_LEFT',
    'TOP_RIGHT' => 'TOP_RIGHT',
    'TOP_LEFT' => 'TOP_LEFT',
]);
echo $this->ProcessTemplate('admin_google.tpl');
echo $this->EndTab();

echo $this->StartTab('settings');
$smarty->assign('formstart', $this->CreateFormStart($id, 'admin_save', $returnid));
$smarty->assign('formend', $this->CreateFormEnd());
$smarty->assign('submit', $this->CreateInputSubmit($id, 'submit', $this->Lang('submit')));

$prefs = [
    'google_merchant_id' => $this->GetPreference('google_merchant_id', '9562960'),
    'google_optin_enabled' => (int) $this->GetPreference('google_optin_enabled', 1),
    'google_badge_enabled' => (int) $this->GetPreference('google_badge_enabled', 1),
    'google_badge_mode' => (string) $this->GetPreference('google_badge_mode', 'auto'),
    'google_badge_position' => (string) $this->GetPreference('google_badge_position', 'BOTTOM_RIGHT'),
    'google_badge_region' => (string) $this->GetPreference('google_badge_region', 'NO'),
    'google_optin_delivery_days' => (int) $this->GetPreference('google_optin_delivery_days', 7),
    'tp_public_enabled' => (int) $this->GetPreference('tp_public_enabled', 1),
    'tp_business_enabled' => (int) $this->GetPreference('tp_business_enabled', 1),
    'tp_api_key' => (string) $this->GetPreference('tp_api_key', ''),
    'tp_business_oauth_token' => (string) $this->GetPreference('tp_business_oauth_token', ''),
    'tp_author_business_user_id' => (string) $this->GetPreference('tp_author_business_user_id', ''),
    'tp_language' => (string) $this->GetPreference('tp_language', 'en'),
    'tp_review_count' => (int) $this->GetPreference('tp_review_count', 3),
    'tp_cache_ttl' => (int) $this->GetPreference('tp_cache_ttl', 300),
    'show_donations_tab' => ($this->GetPreference('hidedonationstab', '') !== $this->GetVersion()) ? 1 : 0,
];
$smarty->assign('prefs', $prefs);
$smarty->assign('roadmap_title', $this->Lang('roadmap_title'));
$smarty->assign('roadmap_mindset', $this->Lang('roadmap_mindset'));
$smarty->assign('title_admin_section', $this->Lang('title_admin_section'));
$smarty->assign('help_admin_section', $this->Lang('help_admin_section'));
$adminSectionItems = [
    lang('main') => 'main',
    lang('content') => 'content',
    lang('layout') => 'layout',
    lang('usersgroups') => 'usersgroups',
    lang('extensions') => 'extensions',
    lang('admin') => 'siteadmin',
    lang('myprefs') => 'myprefs',
];
$smarty->assign(
    'input_admin_section',
    $this->CreateInputDropdown($id, 'mas_csr_admin_section', $adminSectionItems, -1, $this->GetAdminSection())
);
echo $this->ProcessTemplate('admin.tpl');
echo $this->EndTab();
}

echo $this->StartTab('snippets');
$smarty->assign('snippet_google_badge', "{MAS_CSR action='google_badge'}");
$smarty->assign('snippet_google_badge_custom', "{MAS_CSR action='google_badge' position='BOTTOM_LEFT' region='NO'}");
$smarty->assign('snippet_google_optin', "{MAS_CSR action='google_optin' order_id=\$order_id}");
$smarty->assign('snippet_tp_global', "{MAS_CSR action='trustpilot_reviews' mode='global'}");
$smarty->assign('snippet_tp_page', "{MAS_CSR action='trustpilot_reviews' mode='page' language='en'}");
echo $this->ProcessTemplate('admin_snippets.tpl');
echo $this->EndTab();

if ($this->CanManageTrustpilotBusiness()) {
echo $this->StartTab('trustpilot_api');

$tpPrefs = [
    'tp_public_enabled' => (int) $this->GetPreference('tp_public_enabled', 1),
    'tp_business_enabled' => (int) $this->GetPreference('tp_business_enabled', 1),
    'tp_api_key' => (string) $this->GetPreference('tp_api_key', ''),
    'tp_business_oauth_token' => (string) $this->GetPreference('tp_business_oauth_token', ''),
    'tp_author_business_user_id' => (string) $this->GetPreference('tp_author_business_user_id', ''),
    'tp_language' => (string) $this->GetPreference('tp_language', 'en'),
    'tp_review_count' => (int) $this->GetPreference('tp_review_count', 3),
    'tp_cache_ttl' => (int) $this->GetPreference('tp_cache_ttl', 300),
];
$smarty->assign('prefs', $tpPrefs);
$smarty->assign('trustpilot_formstart', $this->CreateFormStart($id, 'admin_save_trustpilot', $returnid));
$smarty->assign('trustpilot_formend', $this->CreateFormEnd());
$smarty->assign('trustpilot_submit', $this->CreateInputSubmit($id, 'submit', $this->Lang('submit')));

echo $this->ProcessTemplate('admin_trustpilot_settings.tpl');

$smarty->assign('api_form_start', $this->CreateFormStart($id, 'admin_trustpilot_api', $returnid));
$smarty->assign('api_form_end', $this->CreateFormEnd());
$smarty->assign('api_submit', $this->CreateInputSubmit($id, 'submit', $this->Lang('submit')));
$apiResult = '';
if (isset($params['api_result'])) {
    $decoded = base64_decode((string) $params['api_result'], true);
    if ($decoded !== false) {
        $apiResult = $decoded;
    }
}
$smarty->assign('api_last_result', $apiResult);
echo $this->ProcessTemplate('admin_trustpilot_api.tpl');
echo $this->EndTab();
}

if ($this->ShowDonationsTab()) {
echo $this->StartTab('donations');
include dirname(__FILE__) . '/function.donations.php';
echo $this->EndTab();
}

echo $this->EndTabContent();

