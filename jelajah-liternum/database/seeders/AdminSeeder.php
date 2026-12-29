<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@liternum.id'],
            [
                'name' => 'Administrator LiterNum',
                'password' => Hash::make('admin12345'),
            ]
        );

        $defaults = [
            ['key' => 'pass_threshold', 'value' => (string) config('liternum.pass_threshold', 70), 'label' => 'Batas Lulus KKM (%)'],
            ['key' => 'points_per_correct', 'value' => (string) config('liternum.points_per_correct', 20), 'label' => 'Poin per Jawaban Benar'],
            ['key' => 'combo_bonus', 'value' => (string) config('liternum.combo_bonus', 10), 'label' => 'Bonus Combo Beruntun'],
            ['key' => 'speed_bonus', 'value' => (string) config('liternum.speed_bonus', 10), 'label' => 'Bonus Jawaban Cepat'],
            ['key' => 'speed_limit_sec', 'value' => (string) config('liternum.speed_limit_sec', 10), 'label' => 'Batas Waktu Bonus Cepat (detik)'],
        ];

        foreach ($defaults as $item) {
            AppSetting::firstOrCreate(
                ['key' => $item['key']],
                ['value' => $item['value'], 'label' => $item['label']]
            );
        }
    }
}
