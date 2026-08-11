<?php

$user = currentUser();
$currentLang = currentLanguage();
?>

<header class="site-header">

    <nav class="navbar container">

        <a
            href="<?= baseUrl() ?>"
            class="brand"
        >

            <span class="brand-mark">
                DH
            </span>

            <span class="brand-text">
                <strong>Document Hub</strong>
                <small>Documents & Templates</small>
            </span>

        </a>


        <button
            class="mobile-menu-toggle"
            id="mobileMenuToggle"
            type="button"
            aria-label="Menu"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>


        <div
            class="nav-menu"
            id="navMenu"
        >

            <a
                href="<?= baseUrl() ?>"
                class="nav-link"
            >
                <?= clean(__t('home', $translations)) ?>
            </a>


            <a
                href="<?= baseUrl('forms/search.php') ?>"
                class="nav-link"
            >
                <?= clean(__t('templates', $translations)) ?>
            </a>


            <a
                href="#categories"
                class="nav-link"
            >
                <?= clean(__t('categories', $translations)) ?>
            </a>


            <a
                href="#upload-request"
                class="nav-link"
            >
                <?= clean(
                    __t(
                        'upload_request',
                        $translations
                    )
                ) ?>
            </a>


            <a
                href="#contact"
                class="nav-link"
            >
                <?= clean(
                    __t(
                        'contact',
                        $translations
                    )
                ) ?>
            </a>

        </div>


        <div class="nav-actions">

            <div class="language-switcher">

                <a
                    href="?lang=ar"
                    class="<?= $currentLang === 'ar' ? 'active' : '' ?>"
                >
                    AR
                </a>

                <a
                    href="?lang=fr"
                    class="<?= $currentLang === 'fr' ? 'active' : '' ?>"
                >
                    FR
                </a>

                <a
                    href="?lang=en"
                    class="<?= $currentLang === 'en' ? 'active' : '' ?>"
                >
                    EN
                </a>

            </div>


            <?php if ($user): ?>

                <div class="user-menu">

                    <div class="user-avatar">
                        <?= clean(
                            strtoupper(
                                mb_substr(
                                    $user['name'],
                                    0,
                                    1
                                )
                            )
                        ) ?>
                    </div>

                    <span>
                        <?= clean($user['name']) ?>
                    </span>

                    <a
                        href="<?= baseUrl('logout.php') ?>"
                        class="btn btn-small btn-outline"
                    >
                        <?= clean(
                            __t(
                                'logout',
                                $translations
                            )
                        ) ?>
                    </a>

                </div>

            <?php else: ?>

                <a
                    href="<?= baseUrl('login.php') ?>"
                    class="nav-login"
                >
                    <?= clean(
                        __t(
                            'login',
                            $translations
                        )
                    ) ?>
                </a>

                <a
                    href="<?= baseUrl('register.php') ?>"
                    class="btn btn-primary btn-small"
                >
                    <?= clean(
                        __t(
                            'register',
                            $translations
                        )
                    ) ?>
                </a>

            <?php endif; ?>

        </div>

    </nav>

</header>