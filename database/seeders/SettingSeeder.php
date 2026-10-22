<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::create([
            'site_name' => "LOLI'SON GLOBAL",
            'email' => 'contact@lolison.com',
            'phone' => '+228 90 00 00 00',
            'whatsapp' => '22890000000',
            'address' => 'Lomé, Togo',
            'shipping_fee' => 2000,
            'currency' => 'FCFA',
            'facebook' => 'https://facebook.com/lolisonglobal',
            'instagram' => 'https://instagram.com/lolisonglobal',
            'linkedin' => 'https://linkedin.com/company/lolisonglobal',
            'maintenance' => false,
        ]);
    }
}
