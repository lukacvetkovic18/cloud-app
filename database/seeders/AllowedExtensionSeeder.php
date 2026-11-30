<?php

namespace Database\Seeders;

use App\Models\AllowedExtension;
use Illuminate\Database\Seeder;

class AllowedExtensionSeeder extends Seeder
{

    public function run(): void
    {
        $extensions = [
            [
                'name' => 'pdf',
                'mime_type' => 'application/pdf',
            ],
            [
                'name' => 'jpg',
                'mime_type' => 'image/jpeg',
            ],
            [
                'name' => 'png',
                'mime_type' => 'image/png',
            ],
            [
                'name' => 'txt',
                'mime_type' => 'text/plain',
            ],
            [
                'name' => 'zip',
                'mime_type' => 'application/zip',
            ],
            [
                'name' => 'csv',
                'mime_type' => 'text/csv',
            ],
            [
                'name' => 'xlsx',
                'mime_type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ],
            [
                'name' => 'docx',
                'mime_type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ],
            [
                'name' => 'mp3',
                'mime_type' => 'audio/mpeg',
            ],
            [
                'name' => 'mp4',
                'mime_type' => 'video/mp4',
            ],
        ];

        foreach ($extensions as $extension) {
            AllowedExtension::updateOrCreate(
                [
                    'name' => $extension['name'],
                ],
                [
                    'mime_type' => $extension['mime_type'],
                    'icon' => 'icons/files/' . $extension['name'] . '.svg',
                ]
            );
        }
    }
}
