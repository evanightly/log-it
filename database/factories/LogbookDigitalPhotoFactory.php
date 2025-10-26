<?php

namespace Database\Factories;

use App\Models\Logbook;
use App\Models\LogbookDigitalPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\LogbookDigitalPhoto>
 */
class LogbookDigitalPhotoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'filepath' => fake()->sentence(),
            'logbook_id' => Logbook::factory(),
        ];
    }
}
