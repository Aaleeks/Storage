<?php

use App\Models\Doc;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

test('docs index lists documents with target blank links and navigation', function () {
    $path = UploadedFile::fake()->create('contrato.pdf', 120, 'application/pdf')->store('docs', 'public');
    $doc = Doc::factory()->create([
        'title' => 'Contrato 2026',
        'path' => $path,
    ]);

    $response = $this->get(route('docs.index'));

    $response->assertOk()
        ->assertSee('Gestor de Documentos')
        ->assertSee(route('photos.index'))
        ->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('Contrato 2026')
        ->assertSee('target="_blank"', false)
        ->assertSee(asset('storage/'.$doc->path), false);
});

test('a pdf document can be uploaded to the public disk under docs directory', function () {
    $pdf = UploadedFile::fake()->create('manual.pdf', 250, 'application/pdf');

    $response = $this->post(route('docs.store'), [
        'title' => 'Manual de usuario',
        'document' => $pdf,
    ]);

    $response->assertRedirect(route('docs.index'))
        ->assertSessionHas('success');

    $doc = Doc::query()->firstOrFail();

    expect($doc->title)->toBe('Manual de usuario')
        ->and($doc->path)->toStartWith('docs/');

    Storage::disk('public')->assertExists($doc->path);
});

test('document upload validates required fields, pdf format, and maximum size', function () {
    $this->post(route('docs.store'), [])
        ->assertSessionHasErrors(['title', 'document']);

    $image = UploadedFile::fake()->image('not-a-pdf.png');
    $this->post(route('docs.store'), [
        'title' => 'Imagen disfrazada',
        'document' => $image,
    ])->assertSessionHasErrors(['document']);

    $oversizedPdf = UploadedFile::fake()->create('huge.pdf', 2500, 'application/pdf');
    $this->post(route('docs.store'), [
        'title' => 'PDF demasiado grande',
        'document' => $oversizedPdf,
    ])->assertSessionHasErrors(['document']);

    expect(Doc::query()->count())->toBe(0);
});

test('replacing a document deletes the old physical pdf and stores the new one', function () {
    $oldPath = UploadedFile::fake()->create('v1.pdf', 100, 'application/pdf')->store('docs', 'public');
    $doc = Doc::factory()->create([
        'title' => 'Informe v1',
        'path' => $oldPath,
    ]);

    $newPdf = UploadedFile::fake()->create('v2.pdf', 180, 'application/pdf');

    $response = $this->put(route('docs.update', $doc), [
        'title' => 'Informe v2',
        'document' => $newPdf,
    ]);

    $response->assertRedirect(route('docs.index'))
        ->assertSessionHas('success');

    $doc->refresh();

    expect($doc->title)->toBe('Informe v2')
        ->and($doc->path)->not->toBe($oldPath)
        ->and($doc->path)->toStartWith('docs/');

    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($doc->path);
});

test('updating only the document title preserves the existing pdf', function () {
    $existingPath = UploadedFile::fake()->create('keep.pdf', 100, 'application/pdf')->store('docs', 'public');
    $doc = Doc::factory()->create([
        'title' => 'Borrador',
        'path' => $existingPath,
    ]);

    $this->put(route('docs.update', $doc), [
        'title' => 'Versión final',
    ])
        ->assertRedirect(route('docs.index'))
        ->assertSessionHas('success');

    $doc->refresh();

    expect($doc->title)->toBe('Versión final')
        ->and($doc->path)->toBe($existingPath);

    Storage::disk('public')->assertExists($existingPath);
});

test('deleting a document removes both database record and physical pdf', function () {
    $path = UploadedFile::fake()->create('obsolete.pdf', 100, 'application/pdf')->store('docs', 'public');
    $doc = Doc::factory()->create(['path' => $path]);

    $this->delete(route('docs.destroy', $doc))
        ->assertRedirect(route('docs.index'))
        ->assertSessionHas('success');

    expect(Doc::query()->find($doc->id))->toBeNull();
    Storage::disk('public')->assertMissing($path);
});

test('document store catches unexpected storage errors and flashes session error', function () {
    Storage::shouldReceive('disk')
        ->with('public')
        ->andThrow(new RuntimeException('Disk unavailable'));

    $pdf = UploadedFile::fake()->create('fail.pdf', 100, 'application/pdf');

    $this->from(route('docs.index'))
        ->post(route('docs.store'), [
            'title' => 'Fallo de disco',
            'document' => $pdf,
        ])
        ->assertRedirect(route('docs.index'))
        ->assertSessionHas('error');

    expect(Doc::query()->count())->toBe(0);
});
