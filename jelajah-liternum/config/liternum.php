<?php

return [
    'pass_threshold' => 70,
    'points_per_correct' => 20,
    'combo_bonus' => 10,
    'speed_bonus' => 10,
    'speed_limit_sec' => 10,

    'subjects' => [
        'matematika' => [
            'id' => 'matematika',
            'name' => 'Matematika',
            'game_name' => 'Balap Angka',
            'emoji' => '🏎️',
            'head_class' => 'head-matematika',
            'color' => '#1c65b0',
            'bg' => 'rgba(28, 101, 176, 0.22)',
            'desc' => 'Jawaban benar memajukan mobil menuju garis finis.',
        ],
        'bahasa' => [
            'id' => 'bahasa',
            'name' => 'Bahasa Indonesia',
            'game_name' => 'Ular Tangga Teks',
            'emoji' => '🎲',
            'head_class' => 'head-bahasa',
            'color' => '#a3aa28',
            'bg' => 'rgba(111, 116, 28, 0.28)',
            'desc' => 'Jawaban benar naik, jawaban salah mundur.',
        ],
        'inggris' => [
            'id' => 'inggris',
            'name' => 'Bahasa Inggris',
            'game_name' => 'Harta Karun Kata',
            'emoji' => '🗺️',
            'head_class' => 'head-inggris',
            'color' => '#22a06b',
            'bg' => 'rgba(31, 110, 73, 0.28)',
            'desc' => 'Jawaban benar melayarkan kapal menuju harta.',
        ],
    ],

    'levels' => [
        1 => ['id' => 1, 'name' => 'Mudah', 'desc' => 'Pemahaman dasar literasi dan numerasi.'],
        2 => ['id' => 2, 'name' => 'Sedang', 'desc' => 'Penerapan konsep pada bacaan dan kasus nyata.'],
        3 => ['id' => 3, 'name' => 'Sulit', 'desc' => 'Penalaran dan analisis tingkat SMA.'],
    ],

    'missions' => [
        [
            'key' => 'm-first',
            'title' => 'Langkah Pertama',
            'desc' => 'Selesaikan 1 permainan di game mana saja.',
            'target' => 1,
            'reward' => 50,
            'metric' => 'total_games',
        ],
        [
            'key' => 'm-pass',
            'title' => 'Penakluk Level',
            'desc' => 'Lulus minimal 1 level dengan jawaban benar ≥ 70%.',
            'target' => 1,
            'reward' => 80,
            'metric' => 'passed_games',
        ],
        [
            'key' => 'm-mixed',
            'title' => 'Juara Misi Gabungan',
            'desc' => 'Selesaikan 1 kali mode Misi Gabungan 3 mapel.',
            'target' => 1,
            'reward' => 120,
            'metric' => 'mixed_games',
        ],
        [
            'key' => 'm-materi',
            'title' => 'Guru Pembelajar',
            'desc' => 'Tandai minimal 3 materi sebagai sudah dibaca.',
            'target' => 3,
            'reward' => 60,
            'metric' => 'read_materi_count',
        ],
        [
            'key' => 'm-bank',
            'title' => 'Kontributor Soal',
            'desc' => 'Tambahkan minimal 1 soal kustom di Bank Soal.',
            'target' => 1,
            'reward' => 90,
            'metric' => 'custom_questions_count',
        ],
        [
            'key' => 'm-all',
            'title' => 'Tiga Permainan',
            'desc' => 'Coba mainkan ketiga game (Balap Angka, Ular Tangga, Harta Karun).',
            'target' => 3,
            'reward' => 150,
            'metric' => 'subjects_played_count',
        ],
    ],
];
