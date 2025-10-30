<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Wilaya;
use App\Models\Commune;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wilayas = json_decode(file_get_contents(storage_path('wilayas.json')));

        foreach ($wilayas as $wilaya) {
            Wilaya::updateOrCreate([
                'name' => $wilaya->name,
                'ar_name' => $wilaya->ar_name,
                'code' => $wilaya->code,
                'longitude' => $wilaya->longitude,
                'latitude' => $wilaya->latitude,
            ]);
        }

        $communes = json_decode(file_get_contents(storage_path('communes.json')));

        foreach ($communes as $commune) {
            Log::info('Insertion de la commune:', ['commune' => $commune]);
             Commune::create([
                'name' => $commune->name,
                'ar_name' => $commune->ar_name,
                'post_code' => $commune->post_code,
                'wilaya_id' => $commune->wilaya_id,
                'longitude' => $commune->longitude,
                'latitude' => $commune->latitude,
            ]);
        }
    }
}
