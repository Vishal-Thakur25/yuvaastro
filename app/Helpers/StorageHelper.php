<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Exception;

class StorageHelper
{
    private static function awsIsConfigured(): bool
    {
        return !empty(self::storageFlagValue('AWSBucket') ?? env('AWS_BUCKET'))
            && !empty(self::storageFlagValue('AWSAccessKey') ?? env('AWS_ACCESS_KEY_ID'))
            && !empty(self::storageFlagValue('AWSSecretKey') ?? env('AWS_SECRET_ACCESS_KEY'))
            && !empty(self::storageFlagValue('AWSDefaultRegion') ?? env('AWS_DEFAULT_REGION'));
    }

    private static function storageFlagValue(string $name): ?string
    {
        $value = DB::table('systemflag')
            ->where('name', $name)
            ->where('isActive', 1)
            ->where('isDelete', 0)
            ->value('value');

        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    /**
     * Upload a file to the currently active external storage.
     *
     * Returns a public URL for cloud storage and a public local path only when
     * the active provider is explicitly local.
     *
     * @throws Exception
     */
    public static function uploadToActiveStorage($fileContent, $fileName, $type = 'uploads')
    {
        $activeStorageFlag = DB::table('systemflag')
            ->where('name', 'storege_provider')
            ->where('isActive', 1)
            ->where('isDelete', 0)
            ->value('value');

        $storageName = $activeStorageFlag ?: 'local';
        $uploadPath = "{$type}/{$fileName}";

        if ($storageName === 'local' && !self::awsIsConfigured()) {
            $uploadDir = public_path("storage/{$type}/");
            File::ensureDirectoryExists($uploadDir);
            $fullFilePath = $uploadDir . $fileName;
            file_put_contents($fullFilePath, $fileContent);

            return "public/storage/{$type}/" . $fileName;
        }

        if ($storageName === 'local' && self::awsIsConfigured()) {
            $storageName = 'aws_bucket';
        }

        if ($storageName === 'aws_bucket') {
            config([
                'filesystems.disks.s3' => [
                    'driver' => 's3',
                    'key' => self::storageFlagValue('AWSAccessKey') ?? env('AWS_ACCESS_KEY_ID'),
                    'secret' => self::storageFlagValue('AWSSecretKey') ?? env('AWS_SECRET_ACCESS_KEY'),
                    'region' => self::storageFlagValue('AWSDefaultRegion') ?? env('AWS_DEFAULT_REGION', 'ap-south-1'),
                    'bucket' => self::storageFlagValue('AWSBucket') ?? env('AWS_BUCKET'),
                    'url' => env('AWS_URL', 'https://' . (self::storageFlagValue('AWSBucket') ?? env('AWS_BUCKET')) . '.s3.' . (self::storageFlagValue('AWSDefaultRegion') ?? env('AWS_DEFAULT_REGION', 'ap-south-1')) . '.amazonaws.com'),
                    'endpoint' => env('AWS_ENDPOINT'),
                    'use_path_style_endpoint' => filter_var(self::storageFlagValue('AWSUsePathStyleEndpoint') ?? env('AWS_USE_PATH_STYLE_ENDPOINT', false), FILTER_VALIDATE_BOOLEAN),
                    'throw' => false,
                ],
            ]);

            $disk = Storage::disk('s3');
            $uploaded = $disk->put($uploadPath, $fileContent);

            if (!$uploaded) {
                throw new Exception('AWS upload returned false.');
            }

            return $disk->url($uploadPath);
        }

        if ($storageName === 'digital_ocean') {
            config([
                'filesystems.disks.digitalocean' => [
                    'driver' => 's3',
                    'key' => self::storageFlagValue('DigitalOceanKey'),
                    'secret' => self::storageFlagValue('DigitalOceanSecretKey'),
                    'region' => self::storageFlagValue('DigitalOceanRegion'),
                    'bucket' => self::storageFlagValue('DigitalOceanBucket'),
                    'endpoint' => self::storageFlagValue('DigitalOceanEndPoint'),
                    'use_path_style_endpoint' => filter_var(self::storageFlagValue('DigitalOceanPathStyle') ?? true, FILTER_VALIDATE_BOOLEAN),
                ]
            ]);
            $disk = Storage::disk('digitalocean');
            $uploaded = $disk->put($uploadPath, $fileContent);

            if (!$uploaded) {
                throw new Exception('DigitalOcean upload returned false.');
            }

            return $disk->url($uploadPath);
        }

        if ($storageName === 'google_bucket') {
            config([
                'filesystems.disks.google' => [
                    'driver' => 's3',
                    'key' => self::storageFlagValue('GoogleAccessKey'),
                    'secret' => self::storageFlagValue('GoogleSecretKey'),
                    'region' => self::storageFlagValue('AWSDefaultRegion'),
                    'bucket' => self::storageFlagValue('GoogleBucketName'),
                ]
            ]);
            $disk = Storage::disk('google');
            $uploaded = $disk->put($uploadPath, $fileContent);

            if (!$uploaded) {
                throw new Exception('Google upload returned false.');
            }

            return $disk->url($uploadPath);
        }

        throw new Exception("Unsupported storage type: {$storageName}");
    }
}
