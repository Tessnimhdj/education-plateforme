<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subscription;

class SubscriptionSeeder extends Seeder
{
    public function run()
    {
        Subscription::create([
            'name' => 'شهري',
            'price' => 1000,
            'duration' => 30,
            'features' => 'وصول غير محدود لمدة شهر'
        ]);

        Subscription::create([
            'name' => 'نصف سنوي',
            'price' => 5000,
            'duration' => 180,
            'features' => 'وصول غير محدود لمدة 6 أشهر'
        ]);

        Subscription::create([
            'name' => 'سنوي',
            'price' => 9000,
            'duration' => 365,
            'features' => 'وصول غير محدود لمدة سنة كاملة'
        ]);
    }
}
