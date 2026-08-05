<?php

namespace App\Services;

use Cloudinary\Api\ApiResponse;
use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Configuration\Configuration;
use Illuminate\Support\Facades\Log;
use Throwable;

class CloudinaryService
{
    protected ?string $url = null;

    protected ?UploadApi $uploadApi = null;

    public function __construct(?string $url = null)
    {
        $this->url = $url;
    }

    /** Resolve URL: explicit constructor arg wins, else config/services.php. */
    public function url(): string
    {
        return $this->url ?? (string) config('services.cloudinary.url');
    }

    protected function uploadApi(): UploadApi
    {
        if ($this->uploadApi === null) {
            $this->uploadApi = new UploadApi(new Configuration($this->url()));
        }

        return $this->uploadApi;
    }

    /** Production path: local file -> secure_url string, or null on failure (logged). */
    public function upload(string $filePath): ?string
    {
        return $this->uploadResult($filePath)['secure_url'] ?? null;
    }

    /** Low-level upload returning the raw SDK result (live smoke test reads public_id). */
    public function uploadResult(string $filePath): ?ApiResponse
    {
        if ($this->url() === '' || ! is_file($filePath)) {
            Log::warning('Cloudinary upload skipped: no URL or file missing.', ['path' => $filePath]);

            return null;
        }

        try {
            return $this->uploadApi()->upload($filePath); // no public_id/use_filename/overwrite -> auto-generated
        } catch (Throwable $e) {
            Log::warning('Cloudinary upload failed.', ['path' => $filePath, 'error' => $e->getMessage()]);

            return null;
        }
    }

    /** Test/cleanup: delete an asset by public_id. Logs on failure, never throws. */
    public function destroy(string $publicId): void
    {
        if ($this->url() === '' || $publicId === '') {
            return;
        }

        try {
            $this->uploadApi()->destroy($publicId);
        } catch (Throwable $e) {
            Log::warning('Cloudinary destroy failed.', ['public_id' => $publicId, 'error' => $e->getMessage()]);
        }
    }

    /** Map a stored secure_url back to a public_id (used by e2e test cleanup). */
    public function publicIdFromUrl(string $secureUrl): ?string
    {
        $path = (string) parse_url($secureUrl, PHP_URL_PATH); // /<cloud>/image/upload/v<ver>/<public_id>.<ext>

        if (! preg_match('#/image/upload/(?:v\d+/)?(.+)$#', $path, $matches)) {
            return null;
        }

        return preg_replace('/\.[a-zA-Z0-9]{2,5}$/', '', $matches[1]) ?: null;
    }
}
