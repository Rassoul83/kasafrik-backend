<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;
use Illuminate\Http\UploadedFile;

class CloudinaryService
{
    private Cloudinary $cloudinary;

    public function __construct()
    {
        $config = new Configuration([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key'    => config('services.cloudinary.api_key'),
                'api_secret' => config('services.cloudinary.api_secret'),
            ],
            'url' => ['secure' => true],
        ]);

        $this->cloudinary = new Cloudinary($config);
    }

    public function upload(UploadedFile $file, string $folder = 'kasafrik'): array
    {
        $result = $this->cloudinary->uploadApi()->upload($file->getRealPath(), [
            'folder'        => $folder,
            'resource_type' => 'image',
            'transformation' => [
                ['width' => 1200, 'crop' => 'limit', 'quality' => 'auto', 'fetch_format' => 'auto'],
            ],
        ]);

        return [
            'url'       => (string) $result['secure_url'],
            'public_id' => (string) $result['public_id'],
        ];
    }

    public function delete(string $publicId): void
    {
        $this->cloudinary->uploadApi()->destroy($publicId);
    }

    public function optimize(string $url): string
    {
        return preg_replace(
            '/\/upload\/(?!w_800,q_auto,f_auto)/',
            '/upload/w_800,q_auto,f_auto/',
            $url,
            1
        );
    }
}
