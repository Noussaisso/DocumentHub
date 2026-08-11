<?php

declare(strict_types=1);
/**
 * Require authenticated user.
 */
function requireLogin(): void
{
    if (!isLogged()) {

        setFlash(
            'error',
            currentLanguage() === 'ar'
                ? 'يجب تسجيل الدخول أولًا.'
                : 'You must log in first.'
        );


        header(
            'Location: ' .
            baseUrl('login.php')
        );

        exit;
    }
}


/**
 * Require administrator.
 */
function requireAdmin(): void
{
    if (!isLogged()) {

        setFlash(
            'error',
            currentLanguage() === 'ar'
                ? 'يجب تسجيل الدخول أولًا.'
                : 'You must log in first.'
        );


        header(
            'Location: ' .
            baseUrl('login.php')
        );

        exit;
    }


    if (!isAdmin()) {

        http_response_code(403);

        exit(
            currentLanguage() === 'ar'
                ? 'ليس لديك صلاحية للوصول إلى هذه الصفحة.'
                : 'You do not have permission to access this page.'
        );
    }
}

