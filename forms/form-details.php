```php
<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$formId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$formId || $formId < 1) {
    http_response_code(404);
    exit('Document not found.');
}


$formModel = new Form();

$form = $formModel->find(
    (int)$formId
);


if (!$form) {
    http_response_code(404);
    exit('Document not found.');
}


/*
 * Increment views once per browser session.
 */

$viewKey =
    'viewed_form_' . $formId;

if (empty($_SESSION[$viewKey])) {

    $formModel->incrementViews(
        (int)$formId
    );

    $_SESSION[$viewKey] = true;

    $form['views']++;
}


$lang =
    currentLanguage();


$title =
    $form['title_' . $lang]
    ?? $form['title_en'];


$description =
    $form['description_' . $lang]
    ?? $form['description_en'];


$categoryName =
    $form['name_' . $lang]
    ?? $form['name_en'];


$relatedForms =
    $formModel->getRelated(
        (int)$form['id'],
        (int)$form['category_id'],
        4
    );


$pageTitle = $title;


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="details-page">

    <section class="details-breadcrumb">

        <div class="container">

            <a href="<?= baseUrl() ?>">
                <?= clean(
                    __t(
                        'home',
                        $translations
                    )
                ) ?>
            </a>

            <span>/</span>

            <a
                href="<?= baseUrl(
                    'forms/search.php'
                ) ?>?category=<?= (int)$form['category_id'] ?>"
            >
                <?= clean($categoryName) ?>
            </a>

            <span>/</span>

            <strong>
                <?= clean($title) ?>
            </strong>

        </div>

    </section>


    <section class="section details-section">

        <div class="container">

            <div class="details-grid">

                <div class="details-preview">

                    <div class="preview-toolbar">

                        <div>

                            <span class="preview-file-icon">
                                <?= !empty($form['pdf_file'])
                                    ? 'PDF'
                                    : 'DOCX'
                                ?>
                            </span>

                            <strong>
                                <?= clean($title) ?>
                            </strong>

                        </div>


                        <?php if (!empty($form['pdf_file'])): ?>

                            <a
                                href="<?= baseUrl(
                                    'forms/download.php'
                                ) ?>?id=<?= (int)$form['id'] ?>&type=pdf"
                                class="btn btn-primary btn-small"
                            >
                                ↓
                                <?= currentLanguage() === 'ar'
                                    ? 'تحميل PDF'
                                    : 'Download PDF'
                                ?>
                            </a>

                        <?php endif; ?>

                    </div>


                    <div class="pdf-viewer">

                        <?php if (!empty($form['pdf_file'])): ?>

                            <?php

                            $pdfPath =
                                BASE_URL .
                                '/assets/uploads/pdf/' .
                                rawurlencode(
                                    basename(
                                        $form['pdf_file']
                                    )
                                );

                            ?>

                            <iframe
                                src="<?= clean($pdfPath) ?>"
                                title="<?= clean($title) ?>"
                                loading="lazy"
                            ></iframe>

                        <?php else: ?>

                            <div class="preview-unavailable">

                                <div>
                                    DOCX
                                </div>

                                <h3>
                                    <?= currentLanguage() === 'ar'
                                        ? 'المعاينة متوفرة للـPDF فقط'
                                        : 'Preview is available for PDF files only'
                                    ?>
                                </h3>

                                <p>
                                    <?= currentLanguage() === 'ar'
                                        ? 'يمكنك تحميل ملف DOCX من زر التحميل.'
                                        : 'Download the DOCX file using the download button.'
                                    ?>
                                </p>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>


                <aside class="details-sidebar">

                    <div class="details-card">

                        <?php if ((int)$form['featured'] === 1): ?>

                            <span class="details-featured">
                                FEATURED
                            </span>

                        <?php endif; ?>


                        <span class="details-category">
                            <?= clean($categoryName) ?>
                        </span>


                        <h1>
                            <?= clean($title) ?>
                        </h1>


                        <div class="details-rating">

                            <span>
                                ★
                            </span>

                            <strong>
                                <?= number_format(
                                    (float)$form['rating'],
                                    1
                                ) ?>
                            </strong>

                            <small>
                                / 5
                            </small>

                        </div>


                        <p class="details-description">
                            <?= nl2br(
                                clean($description)
                            ) ?>
                        </p>


                        <div class="details-stats">

                            <div>

                                <strong>
                                    <?= number_format(
                                        (int)$form['downloads']
                                    ) ?>
                                </strong>

                                <span>
                                    <?= currentLanguage() === 'ar'
                                        ? 'تحميل'
                                        : 'Downloads'
                                    ?>
                                </span>

                            </div>


                            <div>

                                <strong>
                                    <?= number_format(
                                        (int)$form['views']
                                    ) ?>
                                </strong>

                                <span>
                                    <?= currentLanguage() === 'ar'
                                        ? 'مشاهدة'
                                        : 'Views'
                                    ?>
                                </span>

                            </div>


                            <div>

                                <strong>
                                    <?= !empty($form['pdf_file'])
                                        ? 'PDF'
                                        : '-'
                                    ?>
                                </strong>

                                <span>
                                    <?= currentLanguage() === 'ar'
                                        ? 'النوع'
                                        : 'Type'
                                    ?>
                                </span>

                            </div>

                        </div>


                        <div class="download-actions">

                            <?php if (!empty($form['pdf_file'])): ?>

                                <a
                                    href="<?= baseUrl(
                                        'forms/download.php'
                                    ) ?>?id=<?= (int)$form['id'] ?>&type=pdf"
                                    class="btn btn-primary btn-full btn-large"
                                >
                                    ↓
                                    <?= currentLanguage() === 'ar'
                                        ? 'تحميل PDF'
                                        : 'Download PDF'
                                    ?>
                                </a>

                            <?php endif; ?>


                            <?php if (!empty($form['docx_file'])): ?>

                                <a
                                    href="<?= baseUrl(
                                        'forms/download.php'
                                    ) ?>?id=<?= (int)$form['id'] ?>&type=docx"
                                    class="btn btn-light btn-full btn-large"
                                >
                                    ↓
                                    <?= currentLanguage() === 'ar'
                                        ? 'تحميل DOCX'
                                        : 'Download DOCX'
                                    ?>
                                </a>

                            <?php endif; ?>

                        </div>


                        <div class="security-note">

                            <span>
                                ✓
                            </span>

                            <p>
                                <?= currentLanguage() === 'ar'
                                    ? 'تحميل آمن ومباشر من منصة Document Hub.'
                                    : 'Secure and direct download from Document Hub.'
                                ?>
                            </p>

                        </div>

                    </div>

                </aside>

            </div>

        </div>

    </section>


    <?php if (!empty($relatedForms)): ?>

        <section class="section related-section">

            <div class="container">

                <div class="section-heading">

                    <div>

                        <span class="section-label">
                            <?= currentLanguage() === 'ar'
                                ? 'قد يعجبك أيضًا'
                                : 'You may also like'
                            ?>
                        </span>

                        <h2>
                            <?= currentLanguage() === 'ar'
                                ? 'قوالب مشابهة'
                                : 'Related Templates'
                            ?>
                        </h2>

                    </div>

                </div>


                <div class="template-grid">

                    <?php foreach ($relatedForms as $related): ?>

                        <?php

                        $relatedTitle =
                            $related[
                                'title_' . $lang
                            ]
                            ?? $related['title_en'];

                        $relatedCategory =
                            $related[
                                'name_' . $lang
                            ]
                            ?? $related['name_en'];

                        ?>

                        <article
                            class="template-card"
                        >

                            <div class="template-preview">

                                <div class="file-icon">
                                    <?= !empty(
                                        $related['pdf_file']
                                    )
                                        ? 'PDF'
                                        : 'DOCX'
                                    ?>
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
                                            $relatedCategory
                                        ) ?>
                                    </span>

                                    <span>
                                        <?= number_format(
                                            (int)$related['downloads']
                                        ) ?>
                                        ↓
                                    </span>

                                </div>


                                <h3>
                                    <?= clean(
                                        $relatedTitle
                                    ) ?>
                                </h3>


                                <div class="template-bottom">

                                    <div class="rating">

                                        <span>
                                            ★
                                        </span>

                                        <?= number_format(
                                            (float)$related['rating'],
                                            1
                                        ) ?>

                                    </div>


                                    <a
                                        href="<?= baseUrl(
                                            'forms/form-details.php'
                                        ) ?>?id=<?= (int)$related['id'] ?>"
                                        class="btn btn-primary btn-small"
                                    >
                                        <?= clean(
                                            __t(
                                                'preview',
                                                $translations
                                            )
                                        ) ?>
                                    </a>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>

        </section>

    <?php endif; ?>

</main>


<?php require_once __DIR__ . '/../includes/footer.php'; ?>
```
