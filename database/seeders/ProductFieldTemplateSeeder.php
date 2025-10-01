<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductFieldTemplate;
use App\Models\Category;

class ProductFieldTemplateSeeder extends Seeder
{
    public function run(): void
    {
        // Get categories
        $categories = Category::all();
        
        foreach ($categories as $category) {
            $this->createTemplatesForCategory($category);
        }
    }

    private function createTemplatesForCategory($category)
    {
        $categoryName = strtolower($category->name);
        
        // Default templates for all categories
        $defaultProductDetails = [
            [
                'field_key' => 'brand',
                'field_label' => 'Brand',
                'field_placeholder' => 'Contoh: Samsung, Apple',
                'is_required' => false,
                'sort_order' => 1,
            ],
            [
                'field_key' => 'condition',
                'field_label' => 'Kondisi',
                'field_placeholder' => 'Contoh: Baru, Bekas',
                'is_required' => false,
                'sort_order' => 2,
            ],
            [
                'field_key' => 'warranty',
                'field_label' => 'Garansi',
                'field_placeholder' => 'Contoh: 1 tahun',
                'is_required' => false,
                'sort_order' => 3,
            ],
            [
                'field_key' => 'dimensions',
                'field_label' => 'Dimensi',
                'field_placeholder' => 'Contoh: 10 x 10 x 10 cm',
                'is_required' => false,
                'sort_order' => 4,
            ],
        ];

        // Category-specific specifications
        $specifications = $this->getSpecificationsByCategory($categoryName);

        // Create product details templates
        foreach ($defaultProductDetails as $detail) {
            ProductFieldTemplate::create([
                'category_id' => $category->id,
                'field_type' => 'product_details',
                'field_key' => $detail['field_key'],
                'field_label' => $detail['field_label'],
                'field_placeholder' => $detail['field_placeholder'],
                'is_required' => $detail['is_required'],
                'sort_order' => $detail['sort_order'],
            ]);
        }

        // Create specifications templates
        foreach ($specifications as $spec) {
            ProductFieldTemplate::create([
                'category_id' => $category->id,
                'field_type' => 'specifications',
                'field_key' => $spec['field_key'],
                'field_label' => $spec['field_label'],
                'field_placeholder' => $spec['field_placeholder'],
                'is_required' => $spec['is_required'],
                'sort_order' => $spec['sort_order'],
            ]);
        }
    }

    private function getSpecificationsByCategory($categoryName)
    {
        $specifications = [
            'elektronik' => [
                [
                    'field_key' => 'processor',
                    'field_label' => 'Processor',
                    'field_placeholder' => 'Contoh: Intel Core i5, AMD Ryzen 5',
                    'is_required' => false,
                    'sort_order' => 1,
                ],
                [
                    'field_key' => 'ram',
                    'field_label' => 'RAM',
                    'field_placeholder' => 'Contoh: 8GB, 16GB DDR4',
                    'is_required' => false,
                    'sort_order' => 2,
                ],
                [
                    'field_key' => 'storage',
                    'field_label' => 'Storage',
                    'field_placeholder' => 'Contoh: 256GB SSD, 1TB HDD',
                    'is_required' => false,
                    'sort_order' => 3,
                ],
                [
                    'field_key' => 'display',
                    'field_label' => 'Display',
                    'field_placeholder' => 'Contoh: 13.3 inch, 15.6 inch FHD',
                    'is_required' => false,
                    'sort_order' => 4,
                ],
            ],
            'fashion' => [
                [
                    'field_key' => 'material',
                    'field_label' => 'Material',
                    'field_placeholder' => 'Contoh: Cotton, Polyester, Denim',
                    'is_required' => false,
                    'sort_order' => 1,
                ],
                [
                    'field_key' => 'size',
                    'field_label' => 'Ukuran',
                    'field_placeholder' => 'Contoh: S, M, L, XL',
                    'is_required' => false,
                    'sort_order' => 2,
                ],
                [
                    'field_key' => 'color',
                    'field_label' => 'Warna',
                    'field_placeholder' => 'Contoh: Hitam, Putih, Biru',
                    'is_required' => false,
                    'sort_order' => 3,
                ],
                [
                    'field_key' => 'care_instructions',
                    'field_label' => 'Instruksi Perawatan',
                    'field_placeholder' => 'Contoh: Cuci dengan tangan, Jangan disetrika',
                    'is_required' => false,
                    'sort_order' => 4,
                ],
            ],
            'sport' => [
                [
                    'field_key' => 'sport_type',
                    'field_label' => 'Jenis Olahraga',
                    'field_placeholder' => 'Contoh: Sepak Bola, Basket, Gym',
                    'is_required' => false,
                    'sort_order' => 1,
                ],
                [
                    'field_key' => 'material',
                    'field_label' => 'Material',
                    'field_placeholder' => 'Contoh: Polyester, Spandex, Mesh',
                    'is_required' => false,
                    'sort_order' => 2,
                ],
                [
                    'field_key' => 'size',
                    'field_label' => 'Ukuran',
                    'field_placeholder' => 'Contoh: S, M, L, XL, Free Size',
                    'is_required' => false,
                    'sort_order' => 3,
                ],
                [
                    'field_key' => 'weight',
                    'field_label' => 'Berat',
                    'field_placeholder' => 'Contoh: 200g, 500g',
                    'is_required' => false,
                    'sort_order' => 4,
                ],
            ],
            'makanan' => [
                [
                    'field_key' => 'expiry_date',
                    'field_label' => 'Tanggal Kadaluarsa',
                    'field_placeholder' => 'Contoh: 2024-12-31',
                    'is_required' => false,
                    'sort_order' => 1,
                ],
                [
                    'field_key' => 'ingredients',
                    'field_label' => 'Bahan Baku',
                    'field_placeholder' => 'Contoh: Tepung terigu, Gula, Telur',
                    'is_required' => false,
                    'sort_order' => 2,
                ],
                [
                    'field_key' => 'nutrition_info',
                    'field_label' => 'Informasi Nutrisi',
                    'field_placeholder' => 'Contoh: Kalori: 150, Protein: 5g',
                    'is_required' => false,
                    'sort_order' => 3,
                ],
                [
                    'field_key' => 'storage_condition',
                    'field_label' => 'Kondisi Penyimpanan',
                    'field_placeholder' => 'Contoh: Simpan di tempat kering dan sejuk',
                    'is_required' => false,
                    'sort_order' => 4,
                ],
            ],
            'kesehatan' => [
                [
                    'field_key' => 'active_ingredient',
                    'field_label' => 'Bahan Aktif',
                    'field_placeholder' => 'Contoh: Paracetamol 500mg',
                    'is_required' => false,
                    'sort_order' => 1,
                ],
                [
                    'field_key' => 'dosage',
                    'field_label' => 'Dosis',
                    'field_placeholder' => 'Contoh: 1 tablet 3x sehari',
                    'is_required' => false,
                    'sort_order' => 2,
                ],
                [
                    'field_key' => 'side_effects',
                    'field_label' => 'Efek Samping',
                    'field_placeholder' => 'Contoh: Mual, Pusing',
                    'is_required' => false,
                    'sort_order' => 3,
                ],
                [
                    'field_key' => 'manufacturer',
                    'field_label' => 'Produsen',
                    'field_placeholder' => 'Contoh: PT Kimia Farma',
                    'is_required' => false,
                    'sort_order' => 4,
                ],
            ],
        ];

        // Return specifications for the category, or default electronics if not found
        return $specifications[$categoryName] ?? $specifications['elektronik'];
    }
}
