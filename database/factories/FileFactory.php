<?php

namespace Database\Factories;

use App\Models\AllowedExtension;
use App\Models\File;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class FileFactory extends Factory
{
    protected $model = File::class;

    public function definition(): array
    {
        $extension = AllowedExtension::inRandomOrder()
            ->firstOrFail();

        return [
            'user_id' => User::factory(),
            'allowed_extension_id' => $extension->id,
            'original_name' => fake()->word() . '.' . $extension->name,
            'file_path' => 'uploads/' . Str::uuid() . '.' . $extension->name,
            'disk' => 'local',
            'mime_type' => $extension->mime_type,
            'size' => fake()->numberBetween(1024, 10485760),
        ];
    }
}