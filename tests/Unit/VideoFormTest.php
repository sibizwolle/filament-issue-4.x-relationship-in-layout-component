<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Tag;
use App\Models\Video;
use Livewire\Livewire;
use Illuminate\Foundation\Testing\TestCase;
use App\Filament\Resources\Videos\Pages\EditVideo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Filament\Resources\Videos\Pages\CreateVideo;
use Illuminate\Foundation\Testing\Concerns\InteractsWithDatabase;

class VideoFormTest extends TestCase
{
    use RefreshDatabase;
    use InteractsWithDatabase;

    public function test_nested_relationship_is_persisted_on_create(): void
    {
        Tag::query()->insert([
            ['name' => 'Filament'],
            ['name' => 'Laravel'],
            ['name' => 'Livewire'],
        ]);

        $tags = Tag::query()->limit(2)->pluck('id')->toArray();

        Livewire::test(CreateVideo::class)
            ->fillForm([
                'title' => 'Test Video',
                'metadata' => [
                    'tags' => $tags,
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $this->assertDatabaseCount('metadata_tag', 2); // error!
    }

    public function test_nested_relationship_is_persisted_on_edit(): void
    {
        Tag::query()->insert([
            ['name' => 'Filament'],
            ['name' => 'Laravel'],
            ['name' => 'Livewire'],
        ]);

        $tags = Tag::query()->limit(2)->pluck('id')->toArray();

        $video = Video::create(['title' => 'Test Video 2']);
        $video->metadata()->create();

        Livewire::test(EditVideo::class, ['record' => $video->id])
            ->fillForm([
                'title' => 'Test Video',
                'metadata' => [
                    'tags' => $tags,
                ],
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $this->assertDatabaseCount('metadata_tag', 2); // works!
    }
}
