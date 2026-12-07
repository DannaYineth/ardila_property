<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PropertyImage>
 */
class PropertyImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'path' => 'property-images/fixtures/'.Str::uuid().'.webp',
            'alt_text' => 'Synthetic image fixture', 'source' => 'Automated test fixture',
            'is_illustrative' => true, 'is_cover' => false, 'sort_order' => 0,
            'width' => 1, 'height' => 1, 'size_bytes' => 34,
            'uploaded_by' => User::factory(), 'rights_confirmed_at' => now(),
        ];
    }
}
