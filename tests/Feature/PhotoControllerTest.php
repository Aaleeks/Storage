<?php

use App\Models\Photo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

test('photos index displays gallery, navigation, and uploaded photos', function () {
    $path = UploadedFile::fake()->image('mountain.jpg')->store('photos', 'public');
    $photo = Photo::factory()->create([
        'title' => 'Montaña nevada',
        'path' => $path,
    ]);

    $response = $this->get(route('photos.index'));

    $response->assertOk()
        ->assertSee('Galería de Imágenes')
        ->assertSee(route('docs.index'))
        ->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('Montaña nevada')
        ->assertSee(asset('storage/'.$photo->path), false);
});

test('a photo can be uploaded to the public disk under photos directory', function () {
    $file = UploadedFile::fake()->image('sunset.png', 600, 400);

    $response = $this->post(route('photos.store'), [
        'title' => 'Atardecer en la costa',
        'image' => $file,
    ]);

    $response->assertRedirect(route('photos.index'))
        ->assertSessionHas('success');

    $photo = Photo::query()->firstOrFail();

    expect($photo->title)->toBe('Atardecer en la costa')
        ->and($photo->path)->toStartWith('photos/');

    Storage::disk('public')->assertExists($photo->path);
});

test('photo upload validates required fields, image format, and maximum size', function () {
    $this->post(route('photos.store'), [])
        ->assertSessionHasErrors(['title', 'image']);

    $pdf = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');
    $this->post(route('photos.store'), [
        'title' => 'Archivo no válido',
        'image' => $pdf,
    ])->assertSessionHasErrors(['image']);

    $oversized = UploadedFile::fake()->image('huge.jpg')->size(2500);
    $this->post(route('photos.store'), [
        'title' => 'Imagen pesada',
        'image' => $oversized,
    ])->assertSessionHasErrors(['image']);

    expect(Photo::query()->count())->toBe(0);
});

test('replacing a photo deletes the old physical file and stores the new one', function () {
    $oldPath = UploadedFile::fake()->image('old.jpg')->store('photos', 'public');
    $photo = Photo::factory()->create([
        'title' => 'Título original',
        'path' => $oldPath,
    ]);

    $newImage = UploadedFile::fake()->image('new.webp', 800, 600);

    $response = $this->put(route('photos.update', $photo), [
        'title' => 'Título actualizado',
        'image' => $newImage,
    ]);

    $response->assertRedirect(route('photos.index'))
        ->assertSessionHas('success');

    $photo->refresh();

    expect($photo->title)->toBe('Título actualizado')
        ->and($photo->path)->not->toBe($oldPath)
        ->and($photo->path)->toStartWith('photos/');

    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($photo->path);
});

test('updating only the photo title preserves the existing file', function () {
    $existingPath = UploadedFile::fake()->image('keep.jpg')->store('photos', 'public');
    $photo = Photo::factory()->create([
        'title' => 'Antes',
        'path' => $existingPath,
    ]);

    $this->put(route('photos.update', $photo), [
        'title' => 'Después',
    ])
        ->assertRedirect(route('photos.index'))
        ->assertSessionHas('success');

    $photo->refresh();

    expect($photo->title)->toBe('Después')
        ->and($photo->path)->toBe($existingPath);

    Storage::disk('public')->assertExists($existingPath);
});

test('deleting a photo removes both database record and physical file', function () {
    $path = UploadedFile::fake()->image('delete-me.png')->store('photos', 'public');
    $photo = Photo::factory()->create(['path' => $path]);

    $this->delete(route('photos.destroy', $photo))
        ->assertRedirect(route('photos.index'))
        ->assertSessionHas('success');

    expect(Photo::query()->find($photo->id))->toBeNull();
    Storage::disk('public')->assertMissing($path);
});

test('photo store catches unexpected storage errors and flashes session error', function () {
    Storage::shouldReceive('disk')
        ->with('public')
        ->andThrow(new RuntimeException('Disk unavailable'));

    $file = UploadedFile::fake()->image('fail.jpg');

    $this->from(route('photos.index'))
        ->post(route('photos.store'), [
            'title' => 'Fallo de disco',
            'image' => $file,
        ])
        ->assertRedirect(route('photos.index'))
        ->assertSessionHas('error');

    expect(Photo::query()->count())->toBe(0);
});
