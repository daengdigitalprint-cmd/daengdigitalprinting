<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $products = [
            'Smartphone Samsung Galaxy S23' => 'Smartphone terbaru dengan kamera 108MP',
            'Laptop ASUS ROG Gaming' => 'Laptop gaming performa tinggi',
            'Headphone Sony WH-1000XM4' => 'Headphone wireless dengan noise cancelling',
            'Smartwatch Apple Watch Series 8' => 'Smartwatch dengan fitur kesehatan lengkap',
            'Kamera Canon EOS R6' => 'Kamera mirrorless profesional',
            'Speaker JBL Flip 6' => 'Speaker portable waterproof',
            'Tablet iPad Pro 12.9' => 'Tablet premium untuk produktivitas',
            'Drone DJI Mini 3 Pro' => 'Drone ringan dengan kamera 4K',
            'Gaming Console PlayStation 5' => 'Console gaming next-gen',
            'Monitor LG 27" 4K' => 'Monitor 4K untuk gaming dan editing',
            'Keyboard Mechanical Logitech' => 'Keyboard mechanical RGB',
            'Mouse Gaming Razer DeathAdder' => 'Mouse gaming dengan sensor optik',
            'Webcam Logitech C920' => 'Webcam HD untuk streaming',
            'Microphone Blue Yeti' => 'Microphone USB untuk podcast',
            'Printer HP LaserJet Pro' => 'Printer laser all-in-one',
        ];

        $product = $this->faker->unique()->randomElement(array_keys($products));
        
        return [
            'name' => $product,
            'description' => $products[$product],
            'price' => $this->faker->randomFloat(2, 500000, 15000000),
            'stock' => $this->faker->numberBetween(0, 100),
            'image' => 'https://picsum.photos/400/400?random=' . $this->faker->numberBetween(1, 1000),
            'category_id' => Category::inRandomOrder()->first()->id,
            'is_featured' => $this->faker->boolean(30),
            'is_active' => true,
        ];
    }
} 