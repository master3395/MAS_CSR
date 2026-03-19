<?php
if (!function_exists('cmsms')) {
    exit;
}

$current_version = $oldversion;
switch ($current_version) {
    case '1.0.0':
    default:
        break;
}

if ((string) $this->GetPreference('mas_csr_admin_section', '') === '') {
    $this->SetPreference('mas_csr_admin_section', 'content');
}

// Ensure permission set exists for upgraded installs too.
$this->CreatePermission('Use MAS_CSR', 'Use MAS_CSR');
$this->CreatePermission('Manage MAS_CSR', 'Manage MAS_CSR');
$this->CreatePermission(
    'Manage MAS_CSR Trustpilot Business',
    'Manage MAS_CSR Trustpilot Business'
);

$this->Audit(0, $this->Lang('friendlyname'), $this->Lang('upgraded', $this->GetVersion()));

