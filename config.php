<?php
/**
 * Global Business, Contact & SEO Configuration
 * Appliance Repair Knights Ltd.
 */

// Suppress PHP Version exposure in HTTP headers
if (!headers_sent()) {
    header_remove('X-Powered-By');
}
@ini_set('expose_php', 'off');

if (!defined('BUSINESS_NAME')) {
    define('BUSINESS_NAME', 'Appliance Repair Knights Ltd.');
    define('BUSINESS_PHONE', '905-717-8905');
    define('BUSINESS_PHONE_SECONDARY', '437-422-8905');
    define('BUSINESS_EMAIL', 'info@appliancerepairknights.com');
    define('BUSINESS_EMAIL_SECONDARY', 'appliancerepairknights@gmail.com');
    define('BUSINESS_URL', 'https://www.appliancerepairknights.com/');
    define('BUSINESS_MAPS_URL', 'https://www.google.com/maps/place/Appliance+Repair+Knights+Ltd./@43.7836619,-79.5314951,9z/data=!3m1!4b1!4m6!3m5!1s0xe5ee0ed024e04c1:0x1cd11e5ae2d44b97!8m2!3d43.7836619!4d-79.5314952!16s%2Fg%2F11z82qh059');

    // Official Google Business Profile (GMB) Real Verified Reviews
    define('GMB_RATING_VALUE', '5.0');
    define('GMB_REVIEW_COUNT', '21');

    // Dynamic Environment-Aware Base URL (Works across localhost subdirectories and production root)
    $script_dir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
    $clean_dir = preg_replace('#/(locations|services|blog).*$#', '', $script_dir);
    $root = ($clean_dir === '/' || $clean_dir === '\\' || $clean_dir === '.') ? '' : rtrim($clean_dir, '/');
    define('SITE_ROOT', $root);
    define('BASE_URL', $root . '/');
}
