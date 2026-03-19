<?php
if (!function_exists('cmsms')) {
    exit;
}

if (!$this->VisibleToAdminUser() || !$this->CanManageSettings()) {
    return $this->DisplayErrorPage($id, $params, $returnid, $this->Lang('accessdenied'));
}

$allowed = $this->GetAllowedAdminSectionKeys();
$section = isset($params['mas_csr_admin_section'])
    ? trim((string) $params['mas_csr_admin_section'])
    : (string) $this->GetPreference('mas_csr_admin_section', 'content');
if (!in_array($section, $allowed, true)) {
    $section = 'content';
}
$this->SetPreference('mas_csr_admin_section', $section);

$this->SetPreference(
    'hidedonationstab',
    isset($params['show_donations_tab']) ? '' : $this->GetVersion()
);

$this->Redirect($id, 'defaultadmin', $returnid, ['activetab' => 'settings', 'msg' => 'settingsupdated']);

