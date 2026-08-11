```php
<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';


if (isLogged()) {

    header(
        'Location: ' .
        baseUrl()
    );

    exit;
}


$error = '';

$email = '';


if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
) {

    $email =
        trim(
            (string)(
                $_POST['email']
                ?? ''
            )
        );

    $password =
        (string)(
            $_POST['password']
            ?? ''
        );


    /*
    |--------------------------------------------------------------------------
    | CSRF
    |--------------------------------------------------------------------------
    */

    if (
        !verifyCsrfToken(
            $_POST['csrf_token']
                ?? null
        )
    ) {

        $error =
            currentLanguage() === 'ar'
                ? 'انتهت صلاحية الطلب. أعد المحاولة.'
                : 'Invalid or expired request. Please try again.';

    } elseif (
        !filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        $error =
            currentLanguage() === 'ar'
                ? 'يرجى إدخال بريد إلكتروني صحيح.'
                : 'Please enter a valid email address.';

    } elseif (
        $password === ''
    ) {

        $error =
            currentLanguage() === 'ar'
                ? 'يرجى إدخال كلمة المرور.'
                : 'Please enter your password.';

    } else {

        $userModel =
            new User();

        $user =
            $userModel->authenticate(
                $email,
                $password
            );


        if ($user === null) {

            /*
             * Keep the message generic.
             * Do not reveal whether the email exists.
             */

            $error =
                currentLanguage() === 'ar'
                    ? 'البريد الإلكتروني أو كلمة المرور غير صحيحة.'
                    : 'Invalid email or password.';

        } else {

            loginUser(
                $user
            );


            $language =
                $user['language']
                ?? 'ar';


            $_SESSION['language'] =
                $language;


            setcookie(
                'language',
                $language,
                [
                    'expires' =>
                        time() +
                        (60 * 60 * 24 * 365),

                    'path' =>
                        '/',

                    'secure' =>
                        !empty(
                            $_SERVER['HTTPS']
                        ),

                    'httponly' =>
                        false,

                    'samesite' =>
                        'Lax'
                ]
            );


            setFlash(
                'success',
                currentLanguage() === 'ar'
                    ? 'مرحبًا بعودتك.'
                    : 'Welcome back.'
            );


            /*
             * Redirect admins to dashboard.
             */

            if (
                ($user['role'] ?? '')
                === 'admin'
            ) {

                header(
                    'Location: ' .
                    baseUrl(
                        'admin/dashboard.php'
                    )
                );

                exit;
            }


            /*
             * Regular users go home.
             */

            header(
                'Location: ' .
                baseUrl()
            );

            exit;
        }
    }
}


$pageTitle =
    currentLanguage() === 'ar'
        ? 'تسجيل الدخول'
        : 'Login';


require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<main class="auth-page">

    <div class="auth-container">

        <div class="auth-card">

            <div class="auth-header">

                <div class="auth-logo">
                    DH
                </div>

                <span class="section-label">
                    Document Hub
                </span>

                <h1>
                    <?= currentLanguage() === 'ar'
                        ? 'مرحبًا بعودتك'
                        : 'Welcome back'
                    ?>
                </h1>

                <p>
                    <?= currentLanguage() === 'ar'
                        ? 'سجل الدخول للوصول إلى حسابك وقوالبك.'
                        : 'Sign in to access your account and templates.'
                    ?>
                </p>

            </div>


            <?php if ($error !== ''): ?>

                <div class="auth-alert error">

                    <?= clean($error) ?>

                </div>

            <?php endif; ?>


            <form
                method="POST"
                action="<?= baseUrl('login.php') ?>"
                class="auth-form"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= clean(
                        csrfToken()
                    ) ?>"
                >


                <div class="form-group">

                    <label for="email">
                        <?= currentLanguage() === 'ar'
                            ? 'البريد الإلكتروني'
                            : 'Email address'
                        ?>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= clean($email) ?>"
                        autocomplete="email"
                        maxlength="190"
                        required
                        autofocus
                    >

                </div>


                <div class="form-group">

                    <div class="password-label">

                        <label for="password">
                            <?= currentLanguage() === 'ar'
                                ? 'كلمة المرور'
                                : 'Password'
                            ?>
                        </label>

                    </div>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="btn btn-primary btn-full btn-large"
                >
                    <?= currentLanguage() === 'ar'
                        ? 'تسجيل الدخول'
                        : 'Login'
                    ?>
                </button>

            </form>


            <div class="auth-footer">

                <?= currentLanguage() === 'ar'
                    ? 'ليس لديك حساب؟'
                    : "Don't have an account?"
                ?>

                <a
                    href="<?= baseUrl('register.php') ?>"
                >
                    <?= currentLanguage() === 'ar'
                        ? 'إنشاء حساب'
                        : 'Create account'
                    ?>
                </a>

            </div>

        </div>

    </div>

</main>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
```
