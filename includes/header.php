<?php

$currentLang = currentLanguage();

$direction =
    $currentLang === 'ar'
        ? 'rtl'
        : 'ltr';

$pageTitle =
    $pageTitle ?? SITE_NAME;
?>

<!DOCTYPE html>

<html
    lang="<?= clean($currentLang) ?>"
    dir="<?= $direction ?>"
>

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="Document Hub - منصة الوثائق والقوالب"
    >

    <title>
        <?= clean($pageTitle) ?>
        -
        Document Hub
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="<?= baseUrl('assets/css/style.css') ?>"
    >

</head>

<body>