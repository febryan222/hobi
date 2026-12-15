<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminEventGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_multi_photo_gallery_and_search_works_on_sqlite(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('galleries.store'), [
            'title' => 'Workshop Jember',
            'description' => '<p>Dokumentasi kegiatan workshop</p>',
            'location' => 'Jember',
            'event_date' => '2026-12-12',
            'category' => 'official_event',
            'is_active' => '1',
            'images' => [
                UploadedFile::fake()->image('foto1.jpg'),
                UploadedFile::fake()->image('foto2.jpg'),
            ],
        ]);

        $response->assertRedirect(route('galleries.index'));

        $gallery = Gallery::with('images')->first();
        $this->assertNotNull($gallery);
        $this->assertSame('Tim Redaksi HOBI', $gallery->author);
        $this->assertSame('Jember', $gallery->location);
        $this->assertCount(2, $gallery->images);

        $this->get('/galeri/search?search=Workshop')->assertStatus(200)->assertSee('Workshop Jember');
        $this->get('/galeri/official_event')->assertStatus(200)->assertSee('Workshop Jember');
        $this->get('/galeri/detail/' . $gallery->slug)->assertStatus(200)->assertSee('Workshop Jember');
    }

    public function test_admin_can_create_event_and_frontend_detail_renders(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('events.store'), [
            'title' => 'Kejuaraan Nasional',
            'type' => 'official',
            'description' => 'Deskripsi lengkap event',
            'location' => 'Jakarta',
            'is_active' => '1',
        ])->assertRedirect(route('events.index'));

        $event = Event::first();
        $this->assertNotNull($event);

        $this->get('/event-lomba/' . $event->id)
            ->assertStatus(200)
            ->assertSee('Kejuaraan Nasional');
    }

    public function test_non_admin_cannot_access_admin_event_or_gallery_routes(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('events.index'))->assertStatus(403);
        $this->actingAs($user)->get(route('galleries.index'))->assertStatus(403);
    }
}
