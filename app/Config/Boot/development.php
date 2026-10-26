<?php

/*
 |--------------------------------------------------------------------------
 | ERROR DISPLAY
 |--------------------------------------------------------------------------
 | In development, we want to show as many errors as possible to help
 | make sure they don't make it to production. And save us hours of
 | painful debugging.
 |
 | If you set 'display_errors' to '1', CI4's detailed error report will show.
 */
error_reporting(E_ALL);
ini_set('display_errors', '1');

/*
 |--------------------------------------------------------------------------
 | DEBUG BACKTRACES
 |--------------------------------------------------------------------------
 | If true, this constant will tell the error screens to display debug
 | backtraces along with the other error information. If you would
 | prefer to not see this, set this value to false.
 */
defined('SHOW_DEBUG_BACKTRACE') || define('SHOW_DEBUG_BACKTRACE', true);

/*
 |--------------------------------------------------------------------------
 | DEBUG MODE
 |--------------------------------------------------------------------------
 | Debug mode is an experimental flag that can allow changes throughout
 | the system. This will control whether Kint is loaded, and a few other
 | items. It can always be used within your own application too.
 */
defined('CI_DEBUG') || define('CI_DEBUG', true);

/*
 |--------------------------------------------------------------------------
 | FORWARDED BASE URL
 |--------------------------------------------------------------------------
 | A local reverse proxy (cloudflared, ngrok, etc.) keeps the public host in
 | the request. Use that host as baseURL for this request only, so redirects
 | stay on the public address. Direct local requests keep app.baseURL.
 */
$forwardedRemote = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
$forwardedProto  = strtolower(trim(explode(',', (string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''))[0]));
$forwardedHost   = strtolower(trim(explode(',', (string) ($_SERVER['HTTP_X_FORWARDED_HOST'] ?? $_SERVER['HTTP_HOST'] ?? ''))[0]));
$forwardedHostOk = preg_match(
    '/\A(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)*[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?(?::\d{1,5})?\z/',
    $forwardedHost,
) === 1;

if (
    in_array($forwardedRemote, ['127.0.0.1', '::1'], true)
    && in_array($forwardedProto, ['http', 'https'], true)
    && $forwardedHostOk
) {
    $forwardedBaseURL          = $forwardedProto . '://' . $forwardedHost . '/';
    $_ENV['app.baseURL']       = $forwardedBaseURL;
    $_SERVER['app.baseURL']    = $forwardedBaseURL;
    putenv('app.baseURL=' . $forwardedBaseURL);
}
