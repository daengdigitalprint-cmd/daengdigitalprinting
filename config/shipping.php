<?php

/*
|--------------------------------------------------------------------------
| Shipping configuration
|--------------------------------------------------------------------------
|
| File ini ikut ter-commit, jadi TIDAK boleh berisi API key.
|
| - Nilai default ada di bawah.
| - Pengaturan yang disimpan dari Admin > Pengaturan Pengiriman ditulis ke
|   storage/app/shipping_settings.php (tidak di-commit) dan menimpa default.
| - API key diambil dari file pengaturan itu, atau dari .env:
|   RAJAONGKIR_API_KEY dan API_CO_ID_API_KEY.
|
*/

$settingsFile = storage_path('app/shipping_settings.php');
$settings = is_file($settingsFile) ? (include $settingsFile) : [];
if (!is_array($settings)) {
    $settings = [];
}

$defaults = [
    'shipping_api_provider' => env('SHIPPING_API_PROVIDER', 'api_co_id'),
    'rajaongkir_base_url' => env('RAJAONGKIR_BASE_URL', 'https://rajaongkir.komerce.id/api/v1'),
    'rajaongkir_type' => 'starter',
    'default_origin_city' => 'MAKASSAR (Kec. Makassar)',
    'default_origin_city_id' => '6742',
    'enable_rajaongkir' => true,
    'api_co_id_base_url' => 'https://use.api.co.id',
    'api_co_id_enabled' => true,
    'api_co_id_origin_village_code' => '7371121005',
    'fallback_shipping_methods' => true,
    'test_mode' => false,
    'cache_duration' => 3600,
    // Lama tarif ongkir api.co.id disimpan (detik). Tarif jarang berubah dalam
    // sehari; ongkir yang belum tersimpan butuh 4-6 detik dari api.co.id.
    'cost_cache_duration' => (int) env('SHIPPING_COST_CACHE_SECONDS', 43200),
    'max_weight' => 30,
    'insurance_enabled' => false,
    'insurance_rate' => 0.5,
    'fallback_methods' => [
        [
            'id' => 'jne_reg_fallback',
            'name' => 'JNE Regular (Estimasi)',
            'description' => '2-3 hari kerja',
            'price' => 15000,
            'courier' => 'jne',
            'service' => 'REG',
            'etd' => '2-3',
        ],
        [
            'id' => 'jnt_reg_fallback',
            'name' => 'J&T Regular (Estimasi)',
            'description' => '2-3 hari kerja',
            'price' => 12000,
            'courier' => 'jnt',
            'service' => 'REG',
            'etd' => '2-3',
        ],
        [
            'id' => 'pos_reg_fallback',
            'name' => 'POS Indonesia (Estimasi)',
            'description' => '3-5 hari kerja',
            'price' => 10000,
            'courier' => 'pos',
            'service' => 'REG',
            'etd' => '3-5',
        ],
    ],
];

$config = array_merge($defaults, $settings);

$config['rajaongkir_api_key'] = ($settings['rajaongkir_api_key'] ?? '') ?: env('RAJAONGKIR_API_KEY', '');
$config['api_co_id_api_key'] = ($settings['api_co_id_api_key'] ?? '') ?: env('API_CO_ID_API_KEY', '');

return $config;
