<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'Elektronik' => 'Gadget dan perangkat elektronik terbaru',
            'Fashion' => 'Pakaian dan aksesoris trendy',
            'Kesehatan' => 'Produk kesehatan dan kebugaran',
            'Rumah Tangga' => 'Peralatan dan dekorasi rumah',
            'Olahraga' => 'Perlengkapan olahraga dan outdoor',
            'Buku' => 'Buku dan alat tulis',
            'Makanan' => 'Makanan dan minuman sehat',
            'Kecantikan' => 'Produk kecantikan dan perawatan',
        ];

        $category = $this->faker->unique()->randomElement(array_keys($categories));
        
        return [
            'name' => $category,
            'slug' => \Str::slug($category),
            'description' => $categories[$category],
            'image' => 'https://picsum.photos/200/200?random=' . $this->faker->numberBetween(1, 1000),
            'is_active' => true,
            'is_popular' => $this->faker->boolean(70),
        ];
    }
} 