<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesStoredFiles;
use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class PhotoController extends Controller
{
    use ManagesStoredFiles;

    /**
     * Display the photo gallery.
     */
    public function index(): View
    {
        try {
            $photos = Photo::query()->latest()->get();

            return view('photos.index', ['photos' => $photos]);
        } catch (Throwable $exception) {
            report($exception);
            session()->flash('error', 'No se pudo cargar la galería de imágenes.');

            return view('photos.index', ['photos' => collect()]);
        }
    }

    /**
     * Store a newly uploaded photo in storage and database.
     */
    public function store(Request $request): RedirectResponse
    {
        $storedPath = null;

        try {
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
            ], [
                'title.required' => 'El título de la imagen es obligatorio.',
                'title.max' => 'El título no puede superar los 255 caracteres.',
                'image.required' => 'Debes seleccionar una imagen para subir.',
                'image.image' => 'El archivo seleccionado debe ser una imagen válida.',
                'image.mimes' => 'La imagen debe ser de tipo JPG, JPEG, PNG, GIF o WEBP.',
                'image.max' => 'La imagen no puede superar los 2 MB.',
            ]);

            $storedPath = $this->storePublicFile($request->file('image'), 'photos');

            Photo::query()->create([
                'title' => $validated['title'],
                'path' => $storedPath,
            ]);

            return redirect()
                ->route('photos.index')
                ->with('success', 'Imagen subida correctamente.');
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            return $this->handleStorageException(
                $exception,
                'Ocurrió un error al subir la imagen.',
                $storedPath,
            );
        }
    }

    /**
     * Update the photo title and optionally replace its stored image file.
     */
    public function update(Request $request, Photo $photo): RedirectResponse
    {
        $newPath = null;

        try {
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
            ], [
                'title.required' => 'El título de la imagen es obligatorio.',
                'title.max' => 'El título no puede superar los 255 caracteres.',
                'image.image' => 'El archivo seleccionado debe ser una imagen válida.',
                'image.mimes' => 'La imagen debe ser de tipo JPG, JPEG, PNG, GIF o WEBP.',
                'image.max' => 'La imagen no puede superar los 2 MB.',
            ]);

            $oldPath = $photo->path;
            $attributes = ['title' => $validated['title']];

            if ($request->hasFile('image')) {
                $newPath = $this->storePublicFile($request->file('image'), 'photos');
                $attributes['path'] = $newPath;
            }

            $photo->update($attributes);

            if ($newPath !== null) {
                $this->deletePublicFile($oldPath);
            }

            return redirect()
                ->route('photos.index')
                ->with('success', 'Imagen actualizada correctamente.');
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            return $this->handleStorageException(
                $exception,
                'Ocurrió un error al actualizar la imagen.',
                $newPath,
            );
        }
    }

    /**
     * Remove the photo record and its physical file from storage.
     */
    public function destroy(Photo $photo): RedirectResponse
    {
        try {
            $path = $photo->path;
            $photo->delete();
            $this->deletePublicFile($path);

            return redirect()
                ->route('photos.index')
                ->with('success', 'Imagen eliminada correctamente.');
        } catch (Throwable $exception) {
            return $this->handleStorageException(
                $exception,
                'Ocurrió un error al eliminar la imagen.',
            );
        }
    }
}
