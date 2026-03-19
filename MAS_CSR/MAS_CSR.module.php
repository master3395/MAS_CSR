<?php
if (!defined('CMS_VERSION')) {
    exit;
}

class MAS_CSR extends CMSModule
{
    public function GetName()
    {
        return 'MAS_CSR';
    }

    public function GetFriendlyName()
    {
        return $this->Lang('friendlyname');
    }

    public function GetVersion()
    {
        return '1.0.0';
    }

    public function GetHelp()
    {
        return $this->Lang('help');
    }

    public function GetAuthor()
    {
        return 'master3395';
    }

    public function GetAuthorEmail()
    {
        return 'info [at] newstargeted [dot] com';
    }

    public function GetChangeLog()
    {
        return $this->Lang('changelog');
    }

    public function HasAdmin()
    {
        return true;
    }

    public function IsPluginModule()
    {
        return true;
    }

    /**
     * Top-level admin menu keys (same set as Custom Global Settings / CMSMS core).
     *
     * @return list<string>
     */
    public function GetAllowedAdminSectionKeys()
    {
        return ['main', 'content', 'layout', 'usersgroups', 'extensions', 'siteadmin', 'myprefs'];
    }

    public function GetAdminSection()
    {
        $v = (string) $this->GetPreference('mas_csr_admin_section', 'content');
        return in_array($v, $this->GetAllowedAdminSectionKeys(), true) ? $v : 'content';
    }

    public function GetAdminDescription()
    {
        return $this->Lang('moddescription');
    }

    public function VisibleToAdminUser()
    {
        return $this->CanUseModule();
    }

    public function MinimumCMSVersion()
    {
        return '2.2.10';
    }

    public function GetMinimumPHPVersion()
    {
        return '7.4.0';
    }

    public function CanUseModule()
    {
        return $this->CheckPermission('Use MAS_CSR');
    }

    public function CanManageSettings()
    {
        return $this->CheckPermission('Manage MAS_CSR');
    }

    public function CanManageTrustpilotBusiness()
    {
        return $this->CheckPermission('Manage MAS_CSR Trustpilot Business');
    }

    public function ShowDonationsTab()
    {
        return ($this->GetPreference('hidedonationstab') !== $this->GetVersion());
    }

    public function InitializeFrontend()
    {
        $this->RegisterModulePlugin(true, false);
        $this->RestrictUnknownParams();
        $this->SetParameterType('action', CLEAN_STRING);
        $this->SetParameterType('mode', CLEAN_STRING);
        $this->SetParameterType('position', CLEAN_STRING);
        $this->SetParameterType('region', CLEAN_STRING);
        $this->SetParameterType('order_id', CLEAN_INT);
        $this->SetParameterType('review_id', CLEAN_STRING);
        $this->SetParameterType('message', CLEAN_STRING);
        $this->SetParameterType('language', CLEAN_STRING);
    }

    public function InitializeAdmin()
    {
        $this->CreateParameter('action', 'google_badge', $this->Lang('help_param_action'));
        $this->CreateParameter('mode', 'global', $this->Lang('help_param_mode'));
        $this->CreateParameter('position', '', $this->Lang('help_param_position'));
        $this->CreateParameter('region', '', $this->Lang('help_param_region'));
        $this->CreateParameter('order_id', 0, $this->Lang('help_param_order_id'));
        $this->CreateParameter('language', '', $this->Lang('help_param_language'));
    }

    public function getGoogleBadgeHtml($position = '', $region = '')
    {
        if ((int) $this->GetPreference('google_badge_enabled', 1) !== 1) {
            return '';
        }

        $merchantId = trim((string) $this->GetPreference('google_merchant_id', '9562960'));
        if ($merchantId === '') {
            return '';
        }

        $mode = (string) $this->GetPreference('google_badge_mode', 'auto');
        $cfg = ['merchant_id' => (int) $merchantId];
        if ($position !== '') {
            $cfg['position'] = $this->sanitizeBadgePosition($position);
        } elseif ($mode === 'custom') {
            $cfg['position'] = $this->sanitizeBadgePosition((string) $this->GetPreference('google_badge_position', 'BOTTOM_RIGHT'));
        }

        if ($region !== '') {
            $cfg['region'] = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $region), 0, 2));
        } else {
            $savedRegion = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', (string) $this->GetPreference('google_badge_region', 'NO')), 0, 2));
            if ($savedRegion !== '') {
                $cfg['region'] = $savedRegion;
            }
        }

        $this->smarty->assign('google_badge_config_json', json_encode($cfg, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        return $this->ProcessTemplate('frontend_google_badge.tpl');
    }

    public function getGoogleOptInHtml(array $context)
    {
        if ((int) $this->GetPreference('google_optin_enabled', 1) !== 1) {
            return '';
        }

        $merchantId = (int) $this->GetPreference('google_merchant_id', '9562960');
        $orderId = isset($context['order_id']) ? (string) $context['order_id'] : '';
        $email = isset($context['email']) ? trim((string) $context['email']) : '';
        $countryCode = isset($context['delivery_country']) ? strtoupper((string) $context['delivery_country']) : '';
        $date = isset($context['estimated_delivery_date']) ? (string) $context['estimated_delivery_date'] : '';
        $products = isset($context['products']) && is_array($context['products']) ? $context['products'] : [];

        if ($merchantId <= 0 || $orderId === '' || $email === '' || $countryCode === '' || $date === '') {
            return '';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return '';
        }
        if (!preg_match('/^[A-Z]{2}$/', $countryCode)) {
            return '';
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return '';
        }

        $payload = [
            'merchant_id' => $merchantId,
            'order_id' => $orderId,
            'email' => $email,
            'delivery_country' => $countryCode,
            'estimated_delivery_date' => $date,
        ];
        if (!empty($products)) {
            $payload['products'] = $products;
        }

        $this->smarty->assign('google_optin_payload_json', json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        return $this->ProcessTemplate('frontend_google_optin.tpl');
    }

    public function RenderGoogleOptInForOrderId($orderId)
    {
        $orderId = (int) $orderId;
        if ($orderId <= 0) {
            return '';
        }

        $context = $this->buildOptInContextFromOrder($orderId);
        return $this->getGoogleOptInHtml($context);
    }

    public function getTrustpilotReviewsHtml($mode = 'global', $language = '')
    {
        if ((int) $this->GetPreference('tp_public_enabled', 1) !== 1) {
            return '';
        }

        $reviews = $this->fetchTrustpilotLatestReviews($language);
        $this->smarty->assign('tp_mode', $mode);
        $this->smarty->assign('tp_reviews', $reviews);
        $this->smarty->assign('tp_title', $this->Lang('trustpilot_reviews_title'));
        return $this->ProcessTemplate('frontend_trustpilot_reviews.tpl');
    }

    public function executeTrustpilotBusinessAction($op, array $params)
    {
        $reviewId = isset($params['review_id']) ? trim((string) $params['review_id']) : '';
        if ($reviewId === '') {
            return ['ok' => false, 'error' => $this->Lang('err_missing_review_id')];
        }

        $allowed = [
            'reply_create' => ['method' => 'POST', 'path' => '/v1/private/reviews/%s/reply'],
            'reply_delete' => ['method' => 'DELETE', 'path' => '/v1/private/reviews/%s/reply'],
            'tags_add' => ['method' => 'PUT', 'path' => '/v1/private/reviews/%s/tags'],
            'tags_set' => ['method' => 'POST', 'path' => '/v1/private/reviews/%s/tags'],
            'tags_remove' => ['method' => 'DELETE', 'path' => '/v1/private/reviews/%s/tags'],
            'review_private' => ['method' => 'GET', 'path' => '/v1/private/reviews/%s'],
        ];
        if (!isset($allowed[$op])) {
            return ['ok' => false, 'error' => $this->Lang('err_invalid_operation')];
        }

        $def = $allowed[$op];
        $path = sprintf($def['path'], rawurlencode($reviewId));
        $body = null;
        $query = [];

        if ($op === 'reply_create') {
            $msg = trim((string) ($params['message'] ?? ''));
            $authorBusinessUserId = trim((string) ($params['author_business_user_id'] ?? ''));
            if ($msg === '' || $authorBusinessUserId === '') {
                return ['ok' => false, 'error' => $this->Lang('err_missing_reply_fields')];
            }
            $body = ['authorBusinessUserId' => $authorBusinessUserId, 'message' => $msg];
        } elseif ($op === 'tags_add' || $op === 'tags_set') {
            $group = trim((string) ($params['tag_group'] ?? 'generic'));
            $value = trim((string) ($params['tag_value'] ?? ''));
            if ($value === '') {
                return ['ok' => false, 'error' => $this->Lang('err_missing_tag_value')];
            }
            $body = ['tags' => [['group' => $group, 'value' => $value]]];
        } elseif ($op === 'tags_remove') {
            $query['group'] = trim((string) ($params['tag_group'] ?? 'generic'));
            $query['value'] = trim((string) ($params['tag_value'] ?? ''));
            if ($query['value'] === '') {
                return ['ok' => false, 'error' => $this->Lang('err_missing_tag_value')];
            }
        }

        return $this->trustpilotBusinessRequest($def['method'], $path, $body, $query);
    }

    private function sanitizeBadgePosition($position)
    {
        $position = strtoupper(trim((string) $position));
        $allowed = ['BOTTOM_RIGHT', 'BOTTOM_LEFT', 'TOP_RIGHT', 'TOP_LEFT'];
        if (!in_array($position, $allowed, true)) {
            return 'BOTTOM_RIGHT';
        }
        return $position;
    }

    private function buildOptInContextFromOrder($orderId)
    {
        $db = cmsms()->GetDb();
        $order = $db->GetRow(
            'SELECT order_id, customer_id, delivery_date FROM ' . cms_db_prefix() . 'module_cartms_orders WHERE order_id = ?',
            [$orderId]
        );
        if (!$order) {
            return [];
        }

        $email = '';
        $country = '';
        $mams = $this->GetModuleInstance('MAMS');
        if ($mams) {
            $email = (string) $mams->GetUserPropertyFull('email', $order['customer_id']);
            $country = strtoupper(substr((string) $mams->GetUserPropertyFull('addresscountry', $order['customer_id']), 0, 2));
        }

        $estimatedDate = '';
        if (!empty($order['delivery_date'])) {
            $ts = strtotime((string) $order['delivery_date']);
            if ($ts !== false) {
                $estimatedDate = date('Y-m-d', $ts);
            }
        }
        if ($estimatedDate === '') {
            $fallbackDays = (int) $this->GetPreference('google_optin_delivery_days', 7);
            if ($fallbackDays < 1) {
                $fallbackDays = 7;
            }
            $estimatedDate = date('Y-m-d', strtotime('+' . $fallbackDays . ' day'));
        }

        $products = $db->GetArray(
            'SELECT p.sku AS sku, a.itemnumber AS attr_itemnumber
             FROM ' . cms_db_prefix() . 'module_cartms_order_lines ol
             LEFT JOIN ' . cms_db_prefix() . 'module_sms_products p ON p.product_id = ol.product_id
             LEFT JOIN ' . cms_db_prefix() . 'module_sms_product_attributes a ON a.attribute_id = ol.attribute_id
             WHERE ol.order_id = ?',
            [$orderId]
        );
        $gtins = [];
        if (is_array($products)) {
            foreach ($products as $row) {
                $candidate = isset($row['sku']) ? (string) $row['sku'] : '';
                if ($candidate === '' && isset($row['attr_itemnumber'])) {
                    $candidate = (string) $row['attr_itemnumber'];
                }
                $candidate = preg_replace('/\D+/', '', $candidate);
                if (preg_match('/^(8|12|13|14)\d{7,13}$/', $candidate)) {
                    $gtins[$candidate] = ['gtin' => $candidate];
                }
            }
        }

        return [
            'order_id' => (string) $order['order_id'],
            'email' => $email,
            'delivery_country' => $country,
            'estimated_delivery_date' => $estimatedDate,
            'products' => array_values($gtins),
        ];
    }

    private function fetchTrustpilotLatestReviews($language = '')
    {
        $apiKey = trim((string) $this->GetPreference('tp_api_key', ''));
        if ($apiKey === '') {
            return [];
        }

        $count = (int) $this->GetPreference('tp_review_count', 3);
        if ($count < 1) {
            $count = 3;
        }
        if ($count > 20) {
            $count = 20;
        }

        $lang = trim($language);
        if ($lang === '') {
            $lang = trim((string) $this->GetPreference('tp_language', 'en'));
        }
        if (!preg_match('/^[A-Za-z\-]{2,8}$/', $lang)) {
            $lang = 'en';
        }

        $cacheFile = cms_join_path($this->config['tmp_path'], 'mas_customer_service_reviews_tp_latest.json');
        $ttl = (int) $this->GetPreference('tp_cache_ttl', 300);
        if ($ttl < 30) {
            $ttl = 300;
        }
        if (is_readable($cacheFile) && (time() - (int) @filemtime($cacheFile)) < $ttl) {
            $raw = @file_get_contents($cacheFile);
            $decoded = json_decode((string) $raw, true);
            if (is_array($decoded) && isset($decoded['reviews']) && is_array($decoded['reviews'])) {
                return $decoded['reviews'];
            }
        }

        $url = 'https://api.trustpilot.com/v1/reviews/latest?count=' . (int) $count . '&language=' . rawurlencode($lang);
        $headers = [
            'apikey: ' . $apiKey,
            'Accept: application/json',
            'User-Agent: MAS_CSR/1.0',
        ];

        $result = $this->httpRequest('GET', $url, $headers, null);
        if (!$result['ok']) {
            return [];
        }
        $decoded = json_decode((string) $result['body'], true);
        if (!is_array($decoded) || !isset($decoded['reviews']) || !is_array($decoded['reviews'])) {
            return [];
        }

        @file_put_contents($cacheFile, json_encode($decoded, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        return $decoded['reviews'];
    }

    private function trustpilotBusinessRequest($method, $path, $body = null, array $query = [])
    {
        $token = trim((string) $this->GetPreference('tp_business_oauth_token', ''));
        if ($token === '') {
            return ['ok' => false, 'error' => $this->Lang('err_missing_tp_token')];
        }

        $url = 'https://api.trustpilot.com' . $path;
        if (!empty($query)) {
            $url .= '?' . http_build_query($query);
        }

        $headers = [
            'Authorization: Bearer ' . $token,
            'Accept: application/json',
            'User-Agent: MAS_CSR/1.0',
        ];
        $payload = null;
        if ($body !== null) {
            $headers[] = 'Content-Type: application/json';
            $payload = json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        $result = $this->httpRequest($method, $url, $headers, $payload);
        if (!$result['ok']) {
            return ['ok' => false, 'error' => $this->Lang('err_tp_request_failed'), 'http_code' => $result['status']];
        }

        $decoded = json_decode((string) $result['body'], true);
        return ['ok' => true, 'http_code' => $result['status'], 'data' => is_array($decoded) ? $decoded : ['raw' => $result['body']]];
    }

    private function httpRequest($method, $url, array $headers, $body)
    {
        $method = strtoupper($method);
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            if ($ch === false) {
                return ['ok' => false, 'status' => 0, 'body' => ''];
            }
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 20);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            if ($body !== null && $body !== '') {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
            }
            $response = curl_exec($ch);
            $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $ok = !curl_errno($ch) && $status >= 200 && $status < 300;
            curl_close($ch);
            return ['ok' => $ok, 'status' => $status, 'body' => (string) $response];
        }

        $opts = ['http' => ['method' => $method, 'header' => implode("\r\n", $headers) . "\r\n", 'ignore_errors' => true, 'timeout' => 20]];
        if ($body !== null && $body !== '') {
            $opts['http']['content'] = $body;
        }
        $context = stream_context_create($opts);
        $response = @file_get_contents($url, false, $context);
        $status = 0;
        if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
            $status = (int) $m[1];
        }
        $ok = $response !== false && $status >= 200 && $status < 300;
        return ['ok' => $ok, 'status' => $status, 'body' => (string) $response];
    }
}

