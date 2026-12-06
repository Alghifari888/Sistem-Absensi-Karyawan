<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'jam_masuk' => '08:00:00',
            'jam_pulang' => '17:00:00',
            'radius_absensi' => '150',
            'lokasi_kantor_lat' => '-6.200000',
            'lokasi_kantor_lon' => '106.816666',
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        Setting::firstOrCreate(
            ['key' => 'qr_token_' . now()->toDateString()],
            ['value' => Str::random(40)]
        );
    }
}
