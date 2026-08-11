```php
<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';


/*
|--------------------------------------------------------------------------
| Validate request
|--------------------------------------------------------------------------
*/

$formId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

$type = strtolower(
    trim((string)($_GET['type'] ?? ''))
);


if (
    !$formId ||
    $formId < 1 ||
    !in_array(
        $type,
        ['pdf', 'docx'],
        true
    )
) {

    http_response_code(400);

    exit(
        'Invalid download request.'
    );
}


/*
|--------------------------------------------------------------------------
| Get document
|--------------------------------------------------------------------------
*/

$formModel = new Form();

$form = $formModel->find(
    (int)$formId
);


if (!$form) {

    http_response_code(404);

    exit(
        'Document not found.'
    );
}


/*
|--------------------------------------------------------------------------
| Select requested file
|--------------------------------------------------------------------------
*/

$fileName =
    $type === 'pdf'
        ? $form['pdf_file']
        : $form['docx_file'];


if (
    empty($fileName) ||
    !is_string($fileName)
) {

    http_response_code(404);

    exit(
        'Requested file is not available.'
    );
}


/*
|--------------------------------------------------------------------------
| Security: strip any path information
|--------------------------------------------------------------------------
*/

$fileName =
    basename($fileName);


/*
|--------------------------------------------------------------------------
| Validate extension
|--------------------------------------------------------------------------
*/

$extension =
    strtolower(
        pathinfo(
            $fileName,
            PATHINFO_EXTENSION
        )
    );


$allowedExtensions = [
    'pdf',
    'docx'
];


if (
    !in_array(
        $extension,
        $allowedExtensions,
        true
    )
) {

    http_response_code(403);

    exit(
        'File type is not allowed.'
    );
}


/*
|--------------------------------------------------------------------------
| Requested type must match actual extension
|--------------------------------------------------------------------------
*/

if ($extension !== $type) {

    http_response_code(403);

    exit(
        'File type mismatch.'
    );
}


/*
|--------------------------------------------------------------------------
| Build safe absolute path
|--------------------------------------------------------------------------
*/

$baseDirectory =
    realpath(
        __DIR__ .
        '/../assets/uploads/' .
        $type
    );


if ($baseDirectory === false) {

    http_response_code(500);

    exit(
        'Download directory is unavailable.'
    );
}


$filePath =
    realpath(
        $baseDirectory .
        DIRECTORY_SEPARATOR .
        $fileName
    );


/*
|--------------------------------------------------------------------------
| Prevent path traversal
|--------------------------------------------------------------------------
*/

if (
    $filePath === false ||
    !is_file($filePath)
) {

    http_response_code(404);

    exit(
        'File not found.'
    );
}


$baseDirectory =
    rtrim(
        $baseDirectory,
        DIRECTORY_SEPARATOR
    )
    . DIRECTORY_SEPARATOR;


if (
    strncmp(
        $filePath,
        $baseDirectory,
        strlen($baseDirectory)
    ) !== 0
) {

    http_response_code(403);

    exit(
        'Access denied.'
    );
}


/*
|--------------------------------------------------------------------------
| Optional login requirement
|--------------------------------------------------------------------------
|
| Currently downloads are public.
| To make downloads members-only, uncomment:
|
| requireLogin();
|
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| Increment download counter
|--------------------------------------------------------------------------
*/

$formModel->incrementDownloads(
    (int)$formId
);


/*
|--------------------------------------------------------------------------
| Create download log
|--------------------------------------------------------------------------
*/

$user = currentUser();

$userId =
    $user
        ? (int)$user['id']
        : null;


$ipAddress =
    $_SERVER['REMOTE_ADDR']
    ?? null;


$userAgent =
    $_SERVER['HTTP_USER_AGENT']
    ?? null;


try {

    $db = Database::connect();

    $stmt = $db->prepare(
        "INSERT INTO download_logs
        (
            user_id,
            form_id,
            file_type,
            ip_address,
            user_agent
        )
        VALUES
        (
            :user_id,
            :form_id,
            :file_type,
            :ip_address,
            :user_agent
        )"
    );


    $stmt->execute([
        ':user_id' =>
            $userId,

        ':form_id' =>
            (int)$formId,

        ':file_type' =>
            $type,

        ':ip_address' =>
            $ipAddress,

        ':user_agent' =>
            mb_substr(
                $userAgent,
                0,
                500
            )
    ]);

} catch (
    Throwable $e
) {

    /*
     * Do not stop a valid download
     * because logging failed.
     */

}


/*
|--------------------------------------------------------------------------
| Send file
|--------------------------------------------------------------------------
*/

$mimeTypes = [

    'pdf' =>
        'application/pdf',

    'docx' =>
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];


$mimeType =
    $mimeTypes[$type];


$downloadName =
    preg_replace(
        '/[^A-Za-z0-9._-]/',
        '_',
        pathinfo(
            $fileName,
            PATHINFO_FILENAME
        )
    );


$downloadName .=
    '.' . $extension;


/*
|--------------------------------------------------------------------------
| Clear output buffers
|--------------------------------------------------------------------------
*/

while (
    ob_get_level() > 0
) {
    ob_end_clean();
}


/*
|--------------------------------------------------------------------------
| Security headers
|--------------------------------------------------------------------------
*/

header(
    'X-Content-Type-Options: nosniff'
);

header(
    'X-Frame-Options: SAMEORIGIN'
);

header(
    'Cache-Control: private, no-store, no-cache, must-revalidate'
);

header(
    'Pragma: no-cache'
);


/*
|--------------------------------------------------------------------------
| File headers
|--------------------------------------------------------------------------
*/

header(
    'Content-Type: ' . $mimeType
);

header(
    'Content-Length: ' .
    filesize($filePath)
);

header(
    'Content-Disposition: attachment; filename="' .
    $downloadName .
    '"'
);


/*
|--------------------------------------------------------------------------
| Output file
|--------------------------------------------------------------------------
*/

$handle =
    fopen(
        $filePath,
        'rb'
    );


if ($handle === false) {

    http_response_code(500);

    exit(
        'Unable to open file.'
    );
}


while (!feof($handle)) {

    echo fread(
        $handle,
        1024 * 1024
    );

    flush();
}


fclose($handle);

exit;
```
