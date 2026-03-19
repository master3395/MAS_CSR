<?php
if (!function_exists('cmsms')) {
    exit;
}

if (!$this->VisibleToAdminUser() || !$this->CanManageSettings()) {
    return $this->DisplayErrorPage($id, $params, $returnid, $this->Lang('accessdenied'));
}

$merchantId = trim((string) ($params['google_merchant_id'] ?? '9562960'));
if (!preg_match('/^\d+$/', $merchantId)) {
    $this->Redirect($id, 'defaultadmin', $returnid, ['activetab' => 'google', 'err' => 'err_invalid_merchant_id']);
}

$badgeMode = (string) ($params['google_badge_mode'] ?? 'auto');
if (!in_array($badgeMode, ['auto', 'custom'], true)) {
    $badgeMode = 'auto';
}

$badgePosition = strtoupper((string) ($params['google_badge_position'] ?? 'BOTTOM_RIGHT'));
$allowedPositions = ['BOTTOM_RIGHT', 'BOTTOM_LEFT', 'TOP_RIGHT', 'TOP_LEFT'];
if (!in_array($badgePosition, $allowedPositions, true)) {
    $badgePosition = 'BOTTOM_RIGHT';
}

$badgeRegion = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', (string) ($params['google_badge_region'] ?? 'NO')), 0, 2));
if ($badgeRegion === '') {
    $badgeRegion = 'NO';
}

$deliveryDays = (int) ($params['google_optin_delivery_days'] ?? 7);
if ($deliveryDays < 1) {
    $deliveryDays = 7;
}

$this->SetPreference('google_merchant_id', $merchantId);
$this->SetPreference('google_optin_enabled', isset($params['google_optin_enabled']) ? 1 : 0);
$this->SetPreference('google_badge_enabled', isset($params['google_badge_enabled']) ? 1 : 0);
$this->SetPreference('google_badge_mode', $badgeMode);
$this->SetPreference('google_badge_position', $badgePosition);
$this->SetPreference('google_badge_region', $badgeRegion);
$this->SetPreference('google_optin_delivery_days', $deliveryDays);

$this->Redirect($id, 'defaultadmin', $returnid, ['activetab' => 'google', 'msg' => 'settingsupdated']);

