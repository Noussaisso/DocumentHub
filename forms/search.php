```php
<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$pageTitle = __t('templates', $translations);

$formModel = new Form();
$categoryModel = new Category();

$query = trim((string)($_GET['q'] ?? ''));
$categoryId = filter_input(
    INPUT_GET,
    'category',
    FILTER_VALIDATE_INT
);

$categoryId = $categoryId ?: 0;

$categories = $categoryModel->getAll();

if ($query !== '' || $categoryId > 0) {
    if ($query === '') {
        $forms = $formModel->searchByCategory($categoryId);
    } else {
        $forms = $formModel->search($query, $categoryId);
    }
} else {
    $forms = $formModel->getAll();
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<main class="templates-page">

    <section class="page-hero">

        <div class="container">

            <span class="section-label">
                <?= currentLanguage() === 'ar'
                    ? 'مكتبة الوثائق'
                    : 'Document Library'
                ?>
            </span>

            <h1>
                <?= currentLanguage() === 'ar'
                    ? 'اكتشف القوالب والوثائق'
                    : 'Discover Documents & Templates'
                ?>
            </h1>

            <p>
                <?= currentLanguage() === 'ar'
                    ? 'ابحث في مكتبة Document Hub عن النموذج أو الوثيقة التي تحتاجها.'
                    : 'Find the document or template you need in the Document Hub library.'
                ?>
            </p>

        </div>

    </section>


    <section class="section search-section">

        <div class="container">

            <form
                method="GET"
                action="<?= baseUrl('forms/search.php') ?>"
                class="advanced-search"
                id="templateSearchForm"
            >

                <div class="search-input-wrapper">

                    <span>⌕</span>

                    <input
                        type="search"
                        name="q"
                        id="templateSearch"
                        value="<?= clean($query) ?>"
                        placeholder="<?= currentLanguage() === 'ar'
                            ? 'ابحث بالعنوان أو الوصف أو التصنيف...'
                            : 'Search by title, description or category...'
                        ?>"
                    >

                </div>


                <div class="search-category">

                    <select name="category" id="categoryFilter">

                        <option value="0">
                            <?= currentLanguage() === 'ar'
                                ? 'كل التصنيفات'
                                : 'All Categories'
                            ?>
                        </option>

                        <?php foreach ($categories as $category): ?>

                            <?php
                            $lang = currentLanguage();

                            $categoryName =
                                $category['name_' . $lang]
                                ?? $category['name_en'];
                            ?>

                            <option
                                value="<?= (int)$category['id'] ?>"
                                <?= $categoryId === (int)$category['id']
                                    ? 'selected'
                                    : ''
                                ?>
                            >
                                <?= clean($categoryName) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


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


            <div class="search-layout">

                <aside class="filter-sidebar">

                    <div class="filter-box">

                        <h3>
                            <?= currentLanguage() === 'ar'
                                ? 'التصنيفات'
                                : 'Categories'
                            ?>
                        </h3>


                        <a
                            href="<?= baseUrl('forms/search.php') ?>"
                            class="<?= $categoryId === 0 ? 'active' : '' ?>"
                        >
                            <span>
                                <?= currentLanguage() === 'ar'
                                    ? 'كل القوالب'
                                    : 'All Templates'
                                ?>
                            </span>

                            <small>
                                <?= count($forms) ?>
                            </small>
                        </a>


                        <?php foreach ($categories as $category): ?>

                            <?php
                            $lang = currentLanguage();

                            $categoryName =
                                $category['name_' . $lang]
                                ?? $category['name_en'];
                            ?>

                            <a
                                href="<?= baseUrl(
                                    'forms/search.php'
                                ) ?>?category=<?= (int)$category['id'] ?>"
                                class="<?= $categoryId === (int)$category['id']
                                    ? 'active'
                                    : ''
                                ?>"
                            >

                                <span>
                                    <?= clean($categoryName) ?>
                                </span>

                                <small>
                                    <?= (int)$category['forms_count'] ?>
                                </small>

                            </a>

                        <?php endforeach; ?>

                    </div>

                </aside>


                <div class="search-results">

                    <div class="results-header">

                        <div>

                            <h2>
                                <?= currentLanguage() === 'ar'
                                    ? 'نتائج القوالب'
                                    : 'Template Results'
                                ?>
                            </h2>

                            <p>
                                <?= count($forms) ?>

                                <?= currentLanguage() === 'ar'
                                    ? 'نتيجة'
                                    : 'results'
                                ?>
                            </p>

                        </div>


                        <?php if ($query !== ''): ?>

                            <div class="active-search">

                                <span>
                                    <?= currentLanguage() === 'ar'
                                        ? 'البحث:'
                                        : 'Search:'
                                    ?>
                                </span>

                                <strong>
                                    <?= clean($query) ?>
                                </strong>

                                <a
                                    href="<?= baseUrl('forms/search.php') ?>"
                                >
                                    ×
                                </a>

                            </div>

                        <?php endif; ?>

                    </div>


                    <?php if (!empty($forms)): ?>

                        <div
                            class="template-grid"
                            id="searchResults"
                        >

                            <?php foreach ($forms as $form): ?>

                                <?php
                                $lang = currentLanguage();

                                $title =
                                    $form['title_' . $lang]
                                    ?? $form['title_en'];

                                $description =
                                    $form['description_' . $lang]
                                    ?? $form['description_en'];

                                $categoryName =
                                    $form['name_' . $lang]
                                    ?? $form['name_en'];
                                ?>

                                <article
                                    class="template-card search-template-card"
                                    data-title="<?= clean(strtolower($title)) ?>"
                                    data-description="<?= clean(strtolower($description)) ?>"
                                    data-category="<?= clean(strtolower($categoryName)) ?>"
                                >

                                    <div class="template-preview">

                                        <div class="file-icon">

                                            <?= !empty($form['pdf_file'])
                                                ? 'PDF'
                                                : 'DOCX'
                                            ?>

                                        </div>


                                        <?php if ((int)$form['featured'] === 1): ?>

                                            <div class="template-featured">
                                                FEATURED
                                            </div>

                                        <?php endif; ?>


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
                                                <?= clean($categoryName) ?>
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
                                                    110
                                                )
                                            ) ?>
                                        </p>


                                        <div class="template-bottom">

                                            <div class="rating">
                                                <span>★</span>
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

                                                <?php if (!empty($form['pdf_file'])): ?>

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

                                                <?php elseif (!empty($form['docx_file'])): ?>

                                                    <a
                                                        href="<?= baseUrl(
                                                            'forms/download.php'
                                                        ) ?>?id=<?= (int)$form['id'] ?>&type=docx"
                                                        class="btn btn-primary btn-small"
                                                    >
                                                        <?= clean(
                                                            __t(
                                                                'download',
                                                                $translations
                                                            )
                                                        ) ?>
                                                    </a>

                                                <?php endif; ?>

                                            </div>

                                        </div>

                                    </div>

                                </article>

                            <?php endforeach; ?>

                        </div>

                    <?php else: ?>

                        <div class="empty-state search-empty">

                            <div>
                                ⌕
                            </div>

                            <h3>
                                <?= currentLanguage() === 'ar'
                                    ? 'لم يتم العثور على نتائج'
                                    : 'No templates found'
                                ?>
                            </h3>

                            <p>
                                <?= currentLanguage() === 'ar'
                                    ? 'حاول استخدام كلمات بحث مختلفة أو اختر تصنيفًا آخر.'
                                    : 'Try different keywords or choose another category.'
                                ?>
                            </p>

                            <a
                                href="<?= baseUrl('forms/search.php') ?>"
                                class="btn btn-primary"
                            >
                                <?= currentLanguage() === 'ar'
                                    ? 'عرض جميع القوالب'
                                    : 'View all templates'
                                ?>
                            </a>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
```
