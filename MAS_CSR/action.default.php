<?php
if (!function_exists('cmsms')) {
    exit;
}

$action = isset($params['action']) ? (string) $params['action'] : 'google_badge';

switch ($action) {
    case 'google_optin':
        $orderId = isset($params['order_id']) ? (int) $params['order_id'] : 0;
        if ($orderId > 0) {
            echo $this->RenderGoogleOptInForOrderId($orderId);
        }
        break;

    case 'trustpilot_reviews':
        $mode = isset($params['mode']) ? (string) $params['mode'] : 'global';
        $lang = isset($params['language']) ? (string) $params['language'] : '';
        echo $this->getTrustpilotReviewsHtml($mode, $lang);
        break;

    case 'google_badge':
    default:
        $position = isset($params['position']) ? (string) $params['position'] : '';
        $region = isset($params['region']) ? (string) $params['region'] : '';
        echo $this->getGoogleBadgeHtml($position, $region);
        break;
}

