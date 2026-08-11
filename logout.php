```php
<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';


/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/

logoutUser();


/*
|--------------------------------------------------------------------------
| Start a fresh session for flash message
|--------------------------------------------------------------------------
*/

session_start();

setFlash(
    'success',
    currentLanguage() === 'ar'
        ? 'تم تسجيل الخروج بنجاح.'
        : 'You have been logged out successfully.'
);


header(
    'Location: ' .
    baseUrl('login.php')
);

exit;
```
