<?php

namespace Tests\Unit;

use App\Services\CloudinaryService;
use Cloudinary\Configuration\Configuration;
use Tests\TestCase;

class CloudinaryServiceTest extends TestCase
{
    public function test_service_is_constructible_with_a_parseable_url(): void
    {
        $this->assertInstanceOf(CloudinaryService::class, new CloudinaryService('cloudinary://k:s@c'));
    }

    public function test_cloudinary_url_parses_into_expected_configuration(): void
    {
        $config = new Configuration('cloudinary://897228631145759:3HdK314EP9pi4qA0tuhFuz38idE@dzkz6vmtj');

        $this->assertSame('dzkz6vmtj', $config->cloud->cloudName);
        $this->assertSame('897228631145759', $config->cloud->apiKey);
        $this->assertSame('3HdK314EP9pi4qA0tuhFuz38idE', $config->cloud->apiSecret);
    }

    public function test_upload_of_missing_file_returns_null_without_network(): void
    {
        $service = new CloudinaryService('cloudinary://k:s@c');

        $this->assertNull($service->upload('/no/such/file.png'));
    }

    public function test_service_reads_url_from_config_when_not_injected(): void
    {
        config(['services.cloudinary.url' => 'cloudinary://key:secret@cloudname']);

        $this->assertSame('cloudinary://key:secret@cloudname', (new CloudinaryService)->url());
    }

    public function test_injected_url_wins_over_config(): void
    {
        config(['services.cloudinary.url' => 'cloudinary://cfg:url@cfgcloud']);

        $this->assertSame('cloudinary://k:s@c', (new CloudinaryService('cloudinary://k:s@c'))->url());
    }

    public function test_public_id_is_extracted_from_secure_url(): void
    {
        $service = new CloudinaryService('cloudinary://k:s@c');

        $this->assertSame(
            'abc',
            $service->publicIdFromUrl('https://res.cloudinary.com/dzkz6vmtj/image/upload/v1234567890/abc.png')
        );
        $this->assertSame(
            'folder/sub/image',
            $service->publicIdFromUrl('https://res.cloudinary.com/dzkz6vmtj/image/upload/v1234567890/folder/sub/image.jpg')
        );
        $this->assertNull($service->publicIdFromUrl('https://example.com/not-cloudinary.png'));
    }
}
