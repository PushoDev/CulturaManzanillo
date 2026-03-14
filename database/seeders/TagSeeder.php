<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            'comunidad',
            'memoria',
            'herencia',
            'entrevistas',
            'cronicas',
            'resenas',
            'eventos',
            'identidad-local',
            'creadores',
            'agenda',
        ];

        foreach ($tags as $name) {
            Tag::query()->firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }
    }
}
