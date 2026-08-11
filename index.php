<?php

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle =
    __t(
        'title',
        $translations
    );

$categoryModel = new Category();
$formModel = new Form();

$categories =
    $categoryModel->getAll();

$featuredForms =
    $formModel->getFeatured(6);

$latestForms =
    $formModel->getLatest(8);

$stats =
    $formModel->getStats();

$flash =
    getFlash();

require_once __DIR__ . '/includes/header.php';

require_once __DIR__ . '/includes/navbar.php';
?>


<main>

    <!-- HERO -->

    <section class="hero">

        <div class="hero-background">

            <div class="hero-orb orb-one"></div>
            <div class="hero-orb orb-two"></div>

        </div>


        <div class="container hero-grid">

            <div class="hero-content">

                <div class="hero-badge">

                    <span class="badge-dot"></span>

                    <?= currentLanguage() === 'ar'
                        ? 'منصة الوثائق الذكية'
                        : 'Smart Document Platform'
                    ?>

                </div>


                <h1>

                    <?php if (currentLanguage() === 'ar'): ?>

                        جميع الوثائق والقوالب
                        <span>في مكان واحد</span>

                    <?php elseif (currentLanguage() === 'fr'): ?>

                        Tous vos documents
                        <span>au même endroit</span>

                    <?php else: ?>

                        All Documents &
                        <span>Templates In One Place</span>

                    <?php endif; ?>

                </h1>


                <p class="hero-description">

                    <?= currentLanguage() === 'ar'
                        ? 'اكتشف مكتبة واسعة من الوثائق والنماذج والقوالب الجاهزة للاستخدام، مصممة لتوفير وقتك وتسهيل عملك.'
                        : 'Discover a growing library of professional documents, forms and ready-to-use templates designed to save time and simplify your work.'
                    ?>

                </p>


                <form
                    action="<?= baseUrl('forms/search.php') ?>"
                    method="GET"
                    class="hero-search"
                >

                    <span class="search-icon">
                        ⌕
                    </span>

                    <input
                        type="search"
                        name="q"
                        id="heroSearch"
                        placeholder="<?= currentLanguage() === 'ar'
                            ? 'ابحث عن وثيقة أو نموذج...'
                            : 'Search for a document or template...'
                        ?>"
                        autocomplete="off"
                    >

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        <?= clean(
                            __t(
                                'search',
                                $translations
                            )
                        ) ?>
                    </button>

                </form>


                <div class="hero-actions">

                    <a
                        href="#featured"
                        class="btn btn-primary btn-large"
                    >
                        <?= currentLanguage() === 'ar'
                            ? 'استكشف القوالب'
                            : 'Explore Templates'
                        ?>
                    </a>

                    <a
                        href="#categories"
                        class="btn btn-light btn-large"
                    >
                        <?= clean(
                            __t(
                                'categories',
                                $translations
                            )
                        ) ?>
                    </a>

                </div>

            </div>


            <div class="hero-visual">

                <div class="floating-card floating-card-top">

                    <div class="mini-icon pdf">
                        PDF
                    </div>

                    <div>
                        <strong>
                            <?= currentLanguage() === 'ar'
                                ? 'وثيقة جاهزة'
                                : 'Ready Document'
                            ?>
                        </strong>

                        <small>
                            <?= currentLanguage() === 'ar'
                                ? 'تحميل سريع'
                                : 'Quick download'
                            ?>
                        </small>
                    </div>

                    <span class="check">
                        ✓
                    </span>

                </div>


                <div class="document-stack">

                    <div class="document-back"></div>

                    <div class="document-main">

                        <div class="document-top">

                            <span>
                                DH
                            </span>

                            <small>
                                DOCUMENT
                            </small>

                        </div>


                        <div class="document-lines">

                            <i></i>
                            <i></i>
                            <i></i>
                            <i class="short"></i>

                        </div>


                        <div class="document-box">

                            <span></span>
                            <span></span>
                            <span></span>

                        </div>


                        <div class="document-footer-line"></div>

                    </div>

                </div>


                <div class="floating-card floating-card-bottom">

                    <div class="download-circle">
                        ↓
                    </div>

                    <div>
                        <strong>
                            <?= number_format(
                                $stats['total_downloads']
                            ) ?>
                            +
                        </strong>

                        <small>
                            <?= currentLanguage() === 'ar'
                                ? 'عملية تحميل'
                                : 'Downloads'
                            ?>
                        </small>
                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- STATS -->

    <section class="stats-section">

        <div class="container stats-grid">

            <div class="stat-card">

                <div class="stat-icon">
                    ◫
                </div>

                <div>

                    <strong>
                        <?= number_format(
                            $stats['total_templates']
                        ) ?>
                        +
                    </strong>

                    <span>
                        <?= currentLanguage() === 'ar'
                            ? 'قالب ووثيقة'
                            : 'Templates'
                        ?>
                    </span>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    ◈
                </div>

                <div>

                    <strong>
                        <?= number_format(
                            $stats['total_categories']
                        ) ?>
                        +
                    </strong>

                    <span>
                        <?= currentLanguage() === 'ar'
                            ? 'تصنيف'
                            : 'Categories'
                        ?>
                    </span>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    ↓
                </div>

                <div>

                    <strong>
                        <?= number_format(
                            $stats['total_downloads']
                        ) ?>
                        +
                    </strong>

                    <span>
                        <?= currentLanguage() === 'ar'
                            ? 'تحميل'
                            : 'Downloads'
                        ?>
                    </span>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    ◎
                </div>

                <div>

                    <strong>
                        <?= number_format(
                            $stats['total_views']
                        ) ?>
                        +
                    </strong>

                    <span>
                        <?= currentLanguage() === 'ar'
                            ? 'مشاهدة'
                            : 'Views'
                        ?>
                    </span>

                </div>

            </div>

        </div>

    </section>


    <!-- CATEGORIES -->

    <section
        class="section"
        id="categories"
    >

        <div class="container">

            <div class="section-heading">

                <div>

                    <span class="section-label">
                        <?= currentLanguage() === 'ar'
                            ? 'استكشف المكتبة'
                            : 'Explore Library'
                        ?>
                    </span>

                    <h2>
                        <?= clean(
                            __t(
                                'categories',
                                $translations
                            )
                        ) ?>
                    </h2>

                </div>

                <a
                    href="<?= baseUrl('forms/search.php') ?>"
                    class="text-link"
                >
                    <?= currentLanguage() === 'ar'
                        ? 'عرض الكل'
                        : 'View all'
                    ?>

                    <span>→</span>
                </a>

            </div>


            <div class="category-grid">

                <?php foreach ($categories as $index => $category): ?>

                    <?php

                    $lang = currentLanguage();

                    $categoryName =
                        $category[
                            'name_' . $lang
                        ] ?? $category['name_en'];

                    $icons = [
                        '▣',
                        '⚖',
                        '▤',
                        '◫',
                        '◇',
                        '◎'
                    ];

                    $icon =
                        $icons[
                            $index % count($icons)
                        ];

                    ?>

                    <a
                        href="<?= baseUrl(
                            'forms/search.php'
                        ) ?>?category=<?= (int)$category['id'] ?>"
                        class="category-card"
                    >

                        <div class="category-icon">
                            <?= $icon ?>
                        </div>

                        <div>

                            <h3>
                                <?= clean(
                                    $categoryName
                                ) ?>
                            </h3>

                            <p>
                                <?= number_format(
                                    (int)$category['forms_count']
                                ) ?>

                                <?= currentLanguage() === 'ar'
                                    ? 'قالب'
                                    : 'templates'
                                ?>
                            </p>

                        </div>

                        <span class="category-arrow">
                            →
                        </span>

                    </a>

                <?php endforeach; ?>

            </div>

        </div>

    </section>


    <!-- FEATURED -->

    <section
        class="section section-soft"
        id="featured"
    >

        <div class="container">

            <div class="section-heading">

                <div>

                    <span class="section-label">
                        <?= currentLanguage() === 'ar'
                            ? 'مختاراتنا'
                            : 'Our Selection'
                        ?>
                    </span>

                    <h2>
                        <?= currentLanguage() === 'ar'
                            ? 'القوالب المميزة'
                            : 'Featured Templates'
                        ?>
                    </h2>

                </div>

                <a
                    href="<?= baseUrl('forms/search.php') ?>"
                    class="text-link"
                >
                    <?= currentLanguage() === 'ar'
                        ? 'استكشف المزيد'
                        : 'Explore more'
                    ?>

                    <span>→</span>
                </a>

            </div>


            <div class="template-grid">

                <?php foreach ($featuredForms as $form): ?>

                    <?php
                    $lang = currentLanguage();

                    $title =
                        $form[
                            'title_' . $lang
                        ] ?? $form['title_en'];

                    $description =
                        $form[
                            'description_' . $lang
                        ] ?? $form['description_en'];

                    $categoryName =
                        $form[
                            'name_' . $lang
                        ] ?? $form['name_en'];
                    ?>

                    <article
                        class="template-card"
                    >

                        <div class="template-preview">

                            <div class="file-icon">

                                <?php if (!empty($form['pdf_file'])): ?>

                                    PDF

                                <?php else: ?>

                                    DOCX

                                <?php endif; ?>

                            </div>


                            <div class="template-featured">
                                FEATURED
                            </div>


                            <div class="template-document">

                                <span></span>
                                <span></span>
                                <span></span>
                                <span class="small"></span>

                            </div>

                        </div>


                        <div class="template-content">

                            <div class="template-meta">

                                <span>
                                    <?= clean(
                                        $categoryName
                                    ) ?>
                                </span>

                                <span>
                                    <?= number_format(
                                        (int)$form['downloads']
                                    ) ?>
                                    ↓
                                </span>

                            </div>


                            <h3>
                                <?= clean($title) ?>
                            </h3>


                            <p>
                                <?= clean(
                                    mb_substr(
                                        $description,
                                        0,
                                        100
                                    )
                                ) ?>
                            </p>


                            <div class="template-bottom">

                                <div class="rating">

                                    <span>
                                        ★
                                    </span>

                                    <?= number_format(
                                        (float)$form['rating'],
                                        1
                                    ) ?>

                                </div>


                                <div class="template-buttons">

                                    <a
                                        href="<?= baseUrl(
                                            'forms/form-details.php'
                                        ) ?>?id=<?= (int)$form['id'] ?>"
                                        class="btn btn-light btn-small"
                                    >
                                        <?= clean(
                                            __t(
                                                'preview',
                                                $translations
                                            )
                                        ) ?>
                                    </a>

                                    <a
                                        href="<?= baseUrl(
                                            'forms/download.php'
                                        ) ?>?id=<?= (int)$form['id'] ?>&type=pdf"
                                        class="btn btn-primary btn-small"
                                    >
                                        <?= clean(
                                            __t(
                                                'download',
                                                $translations
                                            )
                                        ) ?>
                                    </a>

                                </div>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>


                <?php if (empty($featuredForms)): ?>

                    <div class="empty-state">

                        <div>
                            ◫
                        </div>

                        <h3>
                            <?= clean(
                                __t(
                                    'no_results',
                                    $translations
                                )
                            ) ?>
                        </h3>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </section>


    <!-- LATEST -->

    <section class="section">

        <div class="container">

            <div class="section-heading">

                <div>

                    <span class="section-label">
                        <?= currentLanguage() === 'ar'
                            ? 'أحدث الإضافات'
                            : 'Recently Added'
                        ?>
                    </span>

                    <h2>
                        <?= currentLanguage() === 'ar'
                            ? 'أحدث القوالب'
                            : 'Latest Templates'
                        ?>
                    </h2>

                </div>

            </div>


            <div class="latest-grid">

                <?php foreach ($latestForms as $form): ?>

                    <?php

                    $lang = currentLanguage();

                    $title =
                        $form[
                            'title_' . $lang
                        ] ?? $form['title_en'];

                    $categoryName =
                        $form[
                            'name_' . $lang
                        ] ?? $form['name_en'];

                    ?>

                    <a
                        href="<?= baseUrl(
                            'forms/form-details.php'
                        ) ?>?id=<?= (int)$form['id'] ?>"
                        class="latest-card"
                    >

                        <div class="latest-file-icon">

                            <?= !empty(
                                $form['pdf_file']
                            )
                                ? 'PDF'
                                : 'DOC'
                            ?>

                        </div>


                        <div class="latest-info">

                            <span>
                                <?= clean(
                                    $categoryName
                                ) ?>
                            </span>

                            <h3>
                                <?= clean($title) ?>
                            </h3>

                            <small>

                                <?= number_format(
                                    (int)$form['downloads']
                                ) ?>

                                <?= currentLanguage() === 'ar'
                                    ? 'تحميل'
                                    : 'downloads'
                                ?>

                            </small>

                        </div>


                        <div class="latest-arrow">
                            →
                        </div>

                    </a>

                <?php endforeach; ?>

            </div>

        </div>

    </section>


    <!-- UPLOAD REQUEST -->

    <section
        class="section"
        id="upload-request"
    >

        <div class="container">

            <div class="upload-banner">

                <div class="upload-decoration">
                    +
                </div>


                <div class="upload-content">

                    <span class="section-label">
                        <?= currentLanguage() === 'ar'
                            ? 'هل لديك وثيقة؟'
                            : 'Have a document?'
                        ?>
                    </span>

                    <h2>

                        <?= currentLanguage() === 'ar'
                            ? 'ساعدنا في توسيع المكتبة'
                            : 'Help us grow the library'
                        ?>

                    </h2>

                    <p>

                        <?= currentLanguage() === 'ar'
                            ? 'إذا كنت تملك نموذجًا أو وثيقة مفيدة، يمكنك إرسال طلب لإضافتها إلى المنصة.'
                            : 'Have a useful document or template? Submit it for review and help expand the library.'
                        ?>

                    </p>

                </div>


                <a
                    href="<?= isLogged()
                        ? '#'
                        : baseUrl('login.php')
                    ?>"
                    class="btn btn-white btn-large"
                >
                    <?= currentLanguage() === 'ar'
                        ? 'إرسال طلب'
                        : 'Submit Request'
                    ?>
                </a>

            </div>

        </div>

    </section>

</main>


<?php

require_once __DIR__ . '/includes/footer.php';

?>