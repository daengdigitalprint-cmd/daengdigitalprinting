<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class UpdateCategorySlugsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::whereNull('slug')->orWhere('slug', '')->get();
        
        foreach ($categories as $category) {
            $slug = Str::slug($category->name);
            $counter = 1;
            $originalSlug = $slug;
            
            while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
            
            $category->update(['slug' => $slug]);
        }
        
        echo "Updated " . $categories->count() . " categories with slugs.\n";
    }
}
