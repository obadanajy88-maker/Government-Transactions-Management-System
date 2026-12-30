<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $defaultServices = [
            'إصدار رخصة',
            'تجديد بطاقة',
            'تحديث البيانات',
            Service::PASSPORT_NAME,
        ];

        foreach ($defaultServices as $serviceName) {
            Service::query()->firstOrCreate([
                'name' => $serviceName,
            ], [
                'is_active' => true,
            ]);
        }
    }
}
