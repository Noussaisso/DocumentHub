<?php

declare(strict_types=1);
/*
|--------------------------------------------------------------------------
| Configuration
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';


/*
|--------------------------------------------------------------------------
| Session
|--------------------------------------------------------------------------
*/

if (
    session_status() !== PHP_SESSION_ACTIVE
) {
    session_start();
}


/*
|--------------------------------------------------------------------------
| Classes
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Form.php';
require_once __DIR__ . '/../classes/Category.php';
require_once __DIR__ . '/../classes/Download.php';
require_once __DIR__ . '/../classes/Upload.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';


/*
|--------------------------------------------------------------------------
| Translations
|--------------------------------------------------------------------------
*/

$translations =
    loadLanguage();
