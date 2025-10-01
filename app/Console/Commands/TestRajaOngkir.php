<?php

namespace App\Console\Commands;

use App\Services\RajaOngkirService;
use Illuminate\Console\Command;

class TestRajaOngkir extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rajaongkir:test {--clear-cache : Clear cache before testing}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test RajaOngkir API connection and configuration';

    /**
     * Execute the console command.
     */
    public function handle(RajaOngkirService $rajaOngkirService)
    {
        $this->info('Testing RajaOngkir API connection...');
        
        // Clear cache if requested
        if ($this->option('clear-cache')) {
            $this->info('Clearing cache...');
            $rajaOngkirService->clearCache();
        }

        // Test API status
        $this->info('Checking API status...');
        $status = $rajaOngkirService->getApiStatus();
        
        $this->table(
            ['Property', 'Value'],
            [
                ['Enabled', $status['enabled'] ? 'Yes' : 'No'],
                ['Connected', $status['connected'] ? 'Yes' : 'No'],
                ['Account Type', $status['account_type']],
                ['Message', $status['message']],
            ]
        );

        if (!$status['enabled']) {
            $this->error('RajaOngkir is not enabled. Check your configuration.');
            return 1;
        }

        if (!$status['connected']) {
            $this->error('Failed to connect to RajaOngkir API.');
            $this->error('Error: ' . $status['message']);
            return 1;
        }

        $this->info('✅ RajaOngkir API connection successful!');

        // Test getting cities
        $this->info('Testing cities API...');
        try {
            $provinceId = 1; // Menggunakan ID provinsi 1 (contoh)
            $cities = $rajaOngkirService->getCities($provinceId);
            $this->info("✅ Successfully loaded {$cities->count()} cities in Province ID $provinceId");
        } catch (\Exception $e) {
            $this->error('❌ Failed to load cities: ' . $e->getMessage());
        }

        // Test getting provinces
        $this->info('Testing provinces API...');
        try {
            $provinces = $rajaOngkirService->getProvinces();
            $this->info("✅ Successfully loaded {$provinces->count()} provinces");
        } catch (\Exception $e) {
            $this->error('❌ Failed to load provinces: ' . $e->getMessage());
        }

        // Test available couriers
        $this->info('Testing couriers...');
        try {
            $couriers = $rajaOngkirService->getAvailableCouriers();
            $this->info("✅ Available couriers: " . $couriers->pluck('name')->implode(', '));
        } catch (\Exception $e) {
            $this->error('❌ Failed to get couriers: ' . $e->getMessage());
        }

        // Test fallback methods
        $this->info('Testing fallback methods...');
        try {
            $fallbackMethods = $rajaOngkirService->getFallbackMethods();
            $this->info("✅ Fallback methods: " . $fallbackMethods->pluck('name')->implode(', '));
        } catch (\Exception $e) {
            $this->error('❌ Failed to get fallback methods: ' . $e->getMessage());
        }

        // Test shipping calculation (if origin and destination are configured)
        $originCity = config('shipping.default_origin_city_id');
        if ($originCity) {
            $this->info('Testing shipping calculation...');
            try {
                // Use Jakarta (1) as origin and Bandung (23) as destination for testing
                $result = $rajaOngkirService->calculateCost('1', '23', 1, 'jne');
                
                if ($result['success']) {
                    $this->info("✅ Shipping calculation successful for JNE");
                    $this->info("Available services: " . $result['costs']->pluck('service')->implode(', '));
                } else {
                    $this->warn("⚠️ Shipping calculation failed: " . $result['message']);
                }
            } catch (\Exception $e) {
                $this->error('❌ Failed to calculate shipping: ' . $e->getMessage());
            }
        } else {
            $this->warn('⚠️ Skipping shipping calculation test - no origin city configured');
        }

        $this->info('🎉 RajaOngkir testing completed!');
        return 0;
    }
} 