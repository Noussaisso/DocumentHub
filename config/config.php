<?php

declare(strict_types=1);
/*
|--------------------------------------------------------------------------
| Application
|--------------------------------------------------------------------------
*/

define(
    'BASE_URL',
    '/DocumentHub'
);

define(
    'APP_NAME',
    'Document Hub'
);

define(
    'MAX_UPLOAD_SIZE',
    10 * 1024 * 1024
);


/*
|--------------------------------------------------------------------------
| Timezone
|--------------------------------------------------------------------------
*/

date_default_timezone_set(
    'Africa/Algiers'
);


/*
|--------------------------------------------------------------------------
| Session security
|--------------------------------------------------------------------------
*/

define(
    'SESSION_NAME',
    'document_hub_session'
);


ini_set(
    'session.use_only_cookies',
    '1'
);

ini_set(
    'session.use_strict_mode',
    '1'
);

ini_set(
    'session.cookie_httponly',
    '1'
);

ini_set(
    'session.cookie_samesite',
    'Lax'
);


/*
 * Enable this when running over HTTPS.
 *
 * For localhost/XAMPP without HTTPS,
 * keep it false.
 */
ini_set(
    'session.cookie_secure',
    '0'
);


session_name(
    SESSION_NAME
);
