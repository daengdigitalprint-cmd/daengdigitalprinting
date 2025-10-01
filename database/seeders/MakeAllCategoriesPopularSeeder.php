<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class MakeAllCategoriesPopularSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update semua kategori menjadi populer
        Category::query()->update(['is_popular' => true]);
        
        $this->command->info('Semua kategori telah diupdate menjadi kategori populer!');
        
        // Tampilkan jumlah kategori yang diupdate
        $popularCategories = Category::where('is_popular', true)->count();
        $this->command->info("Total kategori populer: {$popularCategories}");
    }
} 