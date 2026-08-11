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


$errors = [];

$name = '';
$email = '';
$language = currentLanguage();


if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
) {

    $name =
        trim(
            (string)(
                $_POST['name']
                ?? ''
            )
        );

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

    $passwordConfirmation =
        (string)(
            $_POST['password_confirmation']
            ?? ''
        );

    $language =
        strtolower(
            trim(
                (string)(
                    $_POST['language']
                    ?? 'ar'
                )
            )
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

        $errors[] =
            currentLanguage() === 'ar'
                ? 'انتهت صلاحية الطلب. أعد المحاولة.'
                : 'Invalid or expired request. Please try again.';
    }


    /*
    |--------------------------------------------------------------------------
    | Name
    |--------------------------------------------------------------------------
    */

    if (
        $name === '' ||
        mb_strlen($name) < 2
    ) {

        $errors[] =
            currentLanguage() === 'ar'
                ? 'الاسم يجب أن يحتوي على حرفين على الأقل.'
                : 'Name must contain at least 2 characters.';
    }


    if (
        mb_strlen($name) > 100
    ) {

        $errors[] =
            currentLanguage() === 'ar'
                ? 'الاسم طويل جدًا.'
                : 'Name is too long.';
    }


    /*
    |--------------------------------------------------------------------------
    | Email
    |--------------------------------------------------------------------------
    */

    if (
        !filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
        )
    ) {

        $errors[] =
            currentLanguage() === 'ar'
                ? 'يرجى إدخال بريد إلكتروني صحيح.'
                : 'Please enter a valid email address.';
    }


    /*
    |--------------------------------------------------------------------------
    | Password
    |--------------------------------------------------------------------------
    */

    if (
        strlen($password) < 8
    ) {

        $errors[] =
            currentLanguage() === 'ar'
                ? 'كلمة المرور يجب أن تحتوي على 8 أحرف على الأقل.'
                : 'Password must contain at least 8 characters.';
    }


    if (
        strlen($password) > 72
    ) {

        $errors[] =
            currentLanguage() === 'ar'
                ? 'كلمة المرور طويلة جدًا.'
                : 'Password is too long.';
    }


    if (
        $password !==
        $passwordConfirmation
    ) {

        $errors[] =
            currentLanguage() === 'ar'
                ? 'كلمتا المرور غير متطابقتين.'
                : 'Passwords do not match.';
    }


    /*
    |--------------------------------------------------------------------------
    | Language
    |--------------------------------------------------------------------------
    */

    $allowedLanguages = [
        'ar',
        'fr',
        'en'
    ];

    if (
        !in_array(
            $language,
            $allowedLanguages,
            true
        )
    ) {
        $language = 'ar';
    }


    /*
    |--------------------------------------------------------------------------
    | Create account
    |--------------------------------------------------------------------------
    */

    if (empty($errors)) {

        $userModel =
            new User();


        if (
            $userModel->emailExists(
                $email
            )
        ) {

            $errors[] =
                currentLanguage() === 'ar'
                    ? 'هذا البريد الإلكتروني مستخدم بالفعل.'
                    : 'This email address is already registered.';
        }
    }


    if (empty($errors)) {

        try {

            $userId =
                $userModel->create(
                    $name,
                    $email,
                    $password,
                    $language,
                    'user'
                );


            $user =
                $userModel->findById(
                    $userId
                );


            if ($user) {

                loginUser(
                    $user
                );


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
                        ? 'تم إنشاء حسابك بنجاح.'
                        : 'Your account has been created successfully.'
                );


                header(
                    'Location: ' .
                    baseUrl()
                );

                exit;
            }


        } catch (
            Throwable $e
        ) {

            $errors[] =
                currentLanguage() === 'ar'
                    ? 'حدث خطأ أثناء إنشاء الحساب.'
                    : 'An error occurred while creating your account.';
        }
    }
}


$pageTitle =
    currentLanguage() === 'ar'
        ? 'إنشاء حساب'
        : 'Create Account';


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
                        ? 'إنشاء حساب جديد'
                        : 'Create your account'
                    ?>
                </h1>

                <p>
                    <?= currentLanguage() === 'ar'
                        ? 'أنشئ حسابك للوصول إلى مكتبة القوالب.'
                        : 'Create your account to access the template library.'
                    ?>
                </p>

            </div>


            <?php if (!empty($errors)): ?>

                <div class="auth-alert error">

                    <?php foreach ($errors as $error): ?>

                        <div>
                            <?= clean($error) ?>
                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>


            <form
                method="POST"
                action="<?= baseUrl('register.php') ?>"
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

                    <label for="name">
                        <?= currentLanguage() === 'ar'
                            ? 'الاسم الكامل'
                            : 'Full name'
                        ?>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?= clean($name) ?>"
                        autocomplete="name"
                        maxlength="100"
                        required
                    >

                </div>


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
                    >

                </div>


                <div class="form-group">

                    <label for="password">
                        <?= currentLanguage() === 'ar'
                            ? 'كلمة المرور'
                            : 'Password'
                        ?>
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="72"
                        required
                    >

                    <small>
                        <?= currentLanguage() === 'ar'
                            ? '8 أحرف على الأقل.'
                            : 'At least 8 characters.'
                        ?>
                    </small>

                </div>


                <div class="form-group">

                    <label for="password_confirmation">
                        <?= currentLanguage() === 'ar'
                            ? 'تأكيد كلمة المرور'
                            : 'Confirm password'
                        ?>
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="72"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="language">
                        <?= currentLanguage() === 'ar'
                            ? 'اللغة المفضلة'
                            : 'Preferred language'
                        ?>
                    </label>

                    <select
                        id="language"
                        name="language"
                    >

                        <option
                            value="ar"
                            <?= $language === 'ar'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            العربية
                        </option>

                        <option
                            value="fr"
                            <?= $language === 'fr'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Français
                        </option>

                        <option
                            value="en"
                            <?= $language === 'en'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            English
                        </option>

                    </select>

                </div>


                <button
                    type="submit"
                    class="btn btn-primary btn-full btn-large"
                >
                    <?= currentLanguage() === 'ar'
                        ? 'إنشاء الحساب'
                        : 'Create Account'
                    ?>
                </button>

            </form>


            <div class="auth-footer">

                <?= currentLanguage() === 'ar'
                    ? 'لديك حساب بالفعل؟'
                    : 'Already have an account?'
                ?>

                <a
                    href="<?= baseUrl('login.php') ?>"
                >
                    <?= currentLanguage() === 'ar'
                        ? 'تسجيل الدخول'
                        : 'Login'
                    ?>
                </a>

            </div>

        </div>

    </div>

</main>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
```
