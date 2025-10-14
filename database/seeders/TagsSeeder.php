<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tag::query()->insert([
            ['name' => 'Filament'],
            ['name' => 'Laravel'],
            ['name' => 'Livewire'],
            ['name' => 'PHP'],
        ]);
    }
}
