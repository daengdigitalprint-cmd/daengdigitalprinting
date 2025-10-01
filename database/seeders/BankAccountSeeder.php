<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BankAccount;

class BankAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bankAccounts = [
            [
                'bank_name' => 'Bank BCA',
                'account_number' => '1234567890',
                'account_name' => 'PT. Daeng Digital Printing Indonesia',
                'logo' => '/images/bca-logo.png',
                'is_active' => true,
                'sort_order' => 0
            ],
            [
                'bank_name' => 'Bank Mandiri',
                'account_number' => '0987654321',
                'account_name' => 'PT. Daeng Digital Printing Indonesia',
                'logo' => '/images/mandiri-logo.png',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'bank_name' => 'Bank BNI',
                'account_number' => '1122334455',
                'account_name' => 'PT. Daeng Digital Printing Indonesia',
                'logo' => '/images/bni-logo.png',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'bank_name' => 'Bank BRI',
                'account_number' => '5566778899',
                'account_name' => 'PT. Daeng Digital Printing Indonesia',
                'logo' => '/images/bri-logo.png',
                'is_active' => false,
                'sort_order' => 3
            ]
        ];

        foreach ($bankAccounts as $account) {
            BankAccount::create($account);
        }
    }
}
