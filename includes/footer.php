<footer
    class="site-footer"
    id="contact"
>

    <div class="container footer-grid">

        <div class="footer-brand">

            <div class="brand">

                <span class="brand-mark">
                    DH
                </span>

                <span class="brand-text">
                    <strong>Document Hub</strong>
                    <small>Documents & Templates</small>
                </span>

            </div>

            <p>
                <?= currentLanguage() === 'ar'
                    ? 'منصة حديثة للوصول إلى الوثائق والقوالب الجاهزة بسهولة وأمان.'
                    : 'A modern platform for accessing ready-to-use documents and templates easily and securely.'
                ?>
            </p>

        </div>


        <div>

            <h3>
                <?= clean(
                    __t(
                        'categories',
                        $translations
                    )
                ) ?>
            </h3>

            <a href="#categories">
                <?= clean(
                    __t(
                        'administrative',
                        $translations
                    )
                ) ?>
            </a>

            <a href="#categories">
                <?= clean(
                    __t(
                        'legal',
                        $translations
                    )
                ) ?>
            </a>

            <a href="#categories">
                <?= clean(
                    __t(
                        'education',
                        $translations
                    )
                ) ?>
            </a>

            <a href="#categories">
                <?= clean(
                    __t(
                        'business',
                        $translations
                    )
                ) ?>
            </a>

        </div>


        <div>

            <h3>
                Document Hub
            </h3>

            <a href="<?= baseUrl() ?>">
                <?= clean(
                    __t(
                        'home',
                        $translations
                    )
                ) ?>
            </a>

            <a href="<?= baseUrl('forms/search.php') ?>">
                <?= clean(
                    __t(
                        'templates',
                        $translations
                    )
                ) ?>
            </a>

            <a href="<?= baseUrl('register.php') ?>">
                <?= clean(
                    __t(
                        'register',
                        $translations
                    )
                ) ?>
            </a>

        </div>


        <div>

            <h3>
                Contact
            </h3>

            <p>
                support@documenthub.local
            </p>

            <p>
                Document Hub
            </p>

        </div>

    </div>


    <div class="footer-bottom container">

        <span>
            © <?= date('Y') ?> Document Hub
        </span>

        <span>
            Documents. Templates. Simplicity.
        </span>

    </div>

</footer>


<script
    src="<?= baseUrl('assets/js/main.js') ?>"
></script>

</body>

</html>