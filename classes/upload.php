<?php

declare(strict_types=1);

class Upload
{
    private array $allowedExtensions = [
        'pdf',
        'docx'
    ];

    private int $maxFileSize = 10 * 1024 * 1024;

    private string $uploadBasePath;

    public function __construct(?string $uploadBasePath = null)
    {
        $this->uploadBasePath = $uploadBasePath
            ?? dirname(__DIR__) . '/assets/uploads';
    }

    /**
     * Upload a PDF or DOCX file.
     */
    public function upload(array $file, string $type): string
    {
        if (
            !isset($file['error']) ||
            !isset($file['tmp_name']) ||
            !isset($file['name']) ||
            !isset($file['size'])
        ) {
            throw new RuntimeException('Invalid uploaded file.');
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException(
                'File upload failed. Error code: ' . $file['error']
            );
        }

        if ($file['size'] <= 0 || $file['size'] > $this->maxFileSize) {
            throw new RuntimeException(
                'File size is invalid or exceeds the maximum allowed size.'
            );
        }

        $extension = strtolower(
            pathinfo($file['name'], PATHINFO_EXTENSION)
        );

        if (!in_array($extension, $this->allowedExtensions, true)) {
            throw new RuntimeException(
                'This file type is not allowed.'
            );
        }

        $type = strtolower(trim($type));

        if (!in_array($type, ['pdf', 'docx'], true)) {
            throw new RuntimeException(
                'Invalid upload type.'
            );
        }

        if ($extension !== $type) {
            throw new RuntimeException(
                'File extension does not match the selected type.'
            );
        }

        $directory = $this->uploadBasePath . DIRECTORY_SEPARATOR . $type;

        if (!is_dir($directory)) {
            if (!mkdir($directory, 0755, true) && !is_dir($directory)) {
                throw new RuntimeException(
                    'Unable to create upload directory.'
                );
            }
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extension;

        $destination = $directory . DIRECTORY_SEPARATOR . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException(
                'Unable to move uploaded file.'
            );
        }

        return $filename;
    }

    /**
     * Validate uploaded file without moving it.
     */
    public function validate(array $file, string $type): bool
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return false;
        }

        if (($file['size'] ?? 0) <= 0 || $file['size'] > $this->maxFileSize) {
            return false;
        }

        $extension = strtolower(
            pathinfo($file['name'] ?? '', PATHINFO_EXTENSION)
        );

        return in_array($extension, $this->allowedExtensions, true)
            && $extension === strtolower($type);
    }
}