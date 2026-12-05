<?php

namespace App\Services;

use App\Services\CommonService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

class FileUploadService
{
    /**
     * FileUploadService constructor.
     */
    public function __construct(
        protected CommonService $commonService
    ) {}

    /**
     * Upload an UploadedFile instance to a public directory using a UUID filename.
     *
     * @param UploadedFile $file The uploaded file
     * @param string $directory Target directory relative to public_path() (e.g., 'uploads/pdfs')
     * @param string|null $customFilename Optional custom name (without extension)
     * @return string The generated file name (e.g., '67d9af1a-940f-4ec0-a8b1-7cb3e2ed6ef5.pdf')
     */
    public function upload(UploadedFile $file, string $directory = 'uploads/pdfs', ?string $customFilename = null): string
    {
        $uploadPath = public_path($directory);

        if (!File::isDirectory($uploadPath)) {
            File::makeDirectory($uploadPath, 0777, true, true);
        }

        $extension = $file->getClientOriginalExtension();
        $filename = ($customFilename ?? $this->commonService->generateUUID()) . '.' . $extension;

        $file->move($uploadPath, $filename);

        return $filename;
    }

    /**
     * Delete a file from a public directory if it exists.
     *
     * @param string|null $filename File name to delete
     * @param string $directory Directory relative to public_path()
     * @return bool True if deleted, false if file did not exist or could not be deleted
     */
    public function delete(?string $filename, string $directory = 'uploads/pdfs'): bool
    {
        if (empty($filename)) {
            return false;
        }

        $filePath = public_path($directory . DIRECTORY_SEPARATOR . $filename);

        if (File::exists($filePath) && File::isFile($filePath)) {
            return File::delete($filePath);
        }

        return false;
    }

    /**
     * Replace an existing file with a newly uploaded file.
     *
     * @param UploadedFile $newFile New file to upload
     * @param string|null $oldFilename Existing file to delete
     * @param string $directory Target directory relative to public_path()
     * @param string|null $customFilename Optional custom name (without extension)
     * @return string The new generated file name
     */
    public function replace(
        UploadedFile $newFile,
        ?string $oldFilename,
        string $directory = 'uploads/pdfs',
        ?string $customFilename = null
    ): string {
        $this->delete($oldFilename, $directory);

        return $this->upload($newFile, $directory, $customFilename);
    }

    /**
     * Check if a file exists in the given directory.
     *
     * @param string|null $filename
     * @param string $directory
     * @return bool
     */
    public function exists(?string $filename, string $directory = 'uploads/pdfs'): bool
    {
        if (empty($filename)) {
            return false;
        }

        return File::exists(public_path($directory . DIRECTORY_SEPARATOR . $filename));
    }

    /**
     * Get the public asset URL for a file.
     *
     * @param string|null $filename
     * @param string $directory
     * @return string|null
     */
    public function getUrl(?string $filename, string $directory = 'uploads/pdfs'): ?string
    {
        if (empty($filename)) {
            return null;
        }

        return asset($directory . '/' . $filename);
    }

    /**
     * Get the file size in bytes.
     *
     * @param string|null $filename
     * @param string $directory
     * @return int|null
     */
    public function getSize(?string $filename, string $directory = 'uploads/pdfs'): ?int
    {
        if (empty($filename)) {
            return null;
        }

        $filePath = public_path($directory . DIRECTORY_SEPARATOR . $filename);

        return File::exists($filePath) ? File::size($filePath) : null;
    }
}
