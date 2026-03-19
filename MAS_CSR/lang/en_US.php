<?php
$lang['friendlyname'] = 'MAS_CSR';
$lang['moddescription'] = 'Google Customer Reviews (Opt-in + Badge) and Trustpilot integration for CMSMS.';
$lang['roadmap_title'] = 'Roadmap';
$lang['roadmap_mindset'] = 'Next focus: richer telemetry, more widget theming options, and more checkout hooks (SimpleCart thank-you is the first hook). 1.0.0 is the stable base: centralized secrets, granular roles, and front-end tags you can use anywhere.';
$lang['title_admin_section'] = 'Admin section';
$lang['help_admin_section'] = 'Choose the top-level admin menu where this module appears (same idea as Custom Global Settings). <strong>Note:</strong> users with Editor-only access cannot open the Site Admin area.';
$lang['help'] = '<div class="mas-customer-service-reviews-help">'
  .'<h3>Vision: MAS_CSR</h3>'
  .'<p>Built for the next era of storefront trust: one module unifies <strong>Google Customer Reviews</strong> (badge + post-purchase opt-in) and <strong>Trustpilot</strong> (public social proof + optional Business API) in CMS Made Simple. It keeps composable front-end surfaces, stores credentials outside templates, and lines up admin workflows for deeper checkout integration later.</p>'
  .'<h4>Requirements (now)</h4>'
  .'<ul>'
  .'<li>CMSMS 2.2+, PHP 7.4+ (8.x recommended), cURL enabled</li>'
  .'<li>Google: Merchant Center + valid Merchant ID for opt-in/badge</li>'
  .'<li>Trustpilot public: Business Unit ID (optional API key for throughput)</li>'
  .'<li>Trustpilot Business API: OAuth client id/secret + username/password (module storage only)</li>'
  .'</ul>'
  .'<h4>Frontend usage</h4>'
  .'<ul>'
  .'<li><strong>Google Badge</strong>: {MAS_CSR action=\'google_badge\'}</li>'
  .'<li><strong>Google Badge override</strong>: {MAS_CSR action=\'google_badge\' position=\'BOTTOM_LEFT\' region=\'NO\'}</li>'
  .'<li><strong>Trustpilot (global snippet)</strong>: {MAS_CSR action=\'trustpilot_reviews\' mode=\'global\'}</li>'
  .'<li><strong>Trustpilot (page render)</strong>: {MAS_CSR action=\'trustpilot_reviews\' mode=\'page\' language=\'en\'}</li>'
  .'</ul>'
  .'<h4>SimpleCart: thank-you opt-in</h4>'
  .'<p>On <strong>order thank-you</strong>, SimpleCart exposes <code>{$mas_google_optin}</code> when an order id exists; keep it in your thank-you template so the opt-in initializes with real order context (see <em>Snippets</em>).</p>'
  .'<h4>Admin menu</h4>'
  .'<p>Under <strong>Settings</strong>, pick <strong>Admin section</strong> to place the module under Main, Content, Layout, Users &amp; Groups, Extensions, Site Admin, or My Preferences.</p>'
  .'<h4>Admin tabs</h4>'
  .'<ul>'
  .'<li><strong>Settings</strong> (first): admin menu placement, Donations tab visibility</li>'
  .'<li><strong>Google</strong>: Merchant ID, opt-in + badge, placement, region, delivery-date fallback</li>'
  .'<li><strong>Snippets</strong>: copy-ready CMSMS tags</li>'
  .'<li><strong>Trustpilot API</strong>: public rendering + cached reviews + secure Business API (reply, tags, private review)</li>'
  .'<li><strong>Donations</strong>: optional support block</li>'
  .'</ul>'
  .'<h4>Permissions</h4>'
  .'<ul>'
  .'<li><strong>Use MAS_CSR</strong>: open the module admin.</li>'
  .'<li><strong>Manage MAS_CSR</strong>: Settings, Google, Snippets, Donations.</li>'
  .'<li><strong>Manage MAS_CSR Trustpilot Business</strong>: Trustpilot API credentials and business actions.</li>'
  .'</ul>'
  .'<h4>'.$lang['roadmap_title'].'</h4>'
  .'<p>'.$lang['roadmap_mindset'].'</p>'
  .'</div>';
$lang['changelog'] = '<ul>'
  .'<li><strong>1.0.0</strong> (19.03.2026). First public release: Google Customer Reviews (badge + opt-in, merchant ID, region, placement, SimpleCart thank-you hook); Trustpilot public reviews (global + dedicated page, cache, star filter); Trustpilot Business API (OAuth, reply, tags, private review); layout snippets; granular permissions; optional Donations tab with re-show from Settings; configurable admin menu section (Content by default); admin layout with Settings first, a dedicated Google tab, and Trustpilot settings only under Trustpilot API. <em>Planned next:</em> richer telemetry, widget theming, and more checkout hooks.</li>'
  .'</ul>';
$lang['installed'] = 'Module version %s installed.';
$lang['upgraded'] = 'Module version %s upgraded.';
$lang['uninstalled'] = 'Module uninstalled.';
$lang['submit'] = 'Save';
$lang['accessdenied'] = 'Access denied.';
$lang['settings'] = 'Settings';
$lang['google_tab'] = 'Google';
$lang['settingsupdated'] = 'Settings updated successfully.';
$lang['snippets'] = 'Snippets';
$lang['trustpilot_api_tab'] = 'Trustpilot API';
$lang['api_request_done'] = 'Trustpilot API request processed.';
$lang['trustpilot_reviews_title'] = 'Trustpilot Reviews';
$lang['donationstab'] = 'Donations';
$lang['donationstext'] = 'A lot of time and effort has been put into creating this module. Please consider a small donation (5EUR for instance, or what you can spare) using the PayPal button below, especially if you use this module in a commercial context. If you donate more than 30EUR you can have a link to your company on this page, if you wish to. Send me an email about what you would like shown and I will put it in for the next version. Thank you!';
$lang['sponsors'] = 'Current sponsors, thank you for your support!';
$lang['hidedonationssubmit'] = 'Hide donations tab';

$lang['err_invalid_merchant_id'] = 'Google Merchant ID must be numeric.';
$lang['err_missing_tp_token'] = 'Trustpilot Business OAuth token is missing.';
$lang['err_tp_request_failed'] = 'Trustpilot API request failed.';
$lang['err_missing_review_id'] = 'Review ID is required.';
$lang['err_invalid_operation'] = 'Invalid Trustpilot operation.';
$lang['err_missing_reply_fields'] = 'Reply requires author business user id and message.';
$lang['err_missing_tag_value'] = 'Tag value is required.';
$lang['err_tp_business_disabled'] = 'Trustpilot business integration is disabled.';

$lang['help_param_action'] = 'google_badge | google_optin | trustpilot_reviews';
$lang['help_param_mode'] = 'Mode for trustpilot_reviews: global or page';
$lang['help_param_position'] = 'Optional Google badge override position';
$lang['help_param_region'] = 'Optional Google badge region country code';
$lang['help_param_order_id'] = 'Order ID for Google Opt-in';
$lang['help_param_language'] = 'Language for Trustpilot latest reviews API.';

