<?php
if (!function_exists('cmsms')) {
    exit;
}

if (!$this->VisibleToAdminUser()) {
    return;
}

$smarty = cmsms()->GetSmarty();
$smarty->assign('sponsorstext', $this->Lang('sponsors'));
$smarty->assign('donationstext', $this->Lang('donationstext'));
$smarty->assign('formstart', $this->CreateFormStart($id, 'defaultadmin', $returnid));
$smarty->assign('hidesubmit', $this->CreateInputSubmit($id, 'hidedonationssubmit', $this->Lang('hidedonationssubmit')));
$smarty->assign('formend', $this->CreateFormEnd());

echo $this->ProcessTemplate('donations.tpl');

