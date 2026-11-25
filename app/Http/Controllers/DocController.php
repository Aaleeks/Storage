<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesStoredFiles;
use App\Models\Doc;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class DocController extends Controller
{
    use ManagesStoredFiles;

    /**
     * Display the document manager list.
     */
    public function index(): View
    {
        try {
            $docs = Doc::query()->latest()->get();

            return view('docs.index', ['docs' => $docs]);
        } catch (Throwable $exception) {
            report($exception);
            session()->flash('error', 'No se pudo cargar el listado de documentos.');

            return view('docs.index', ['docs' => collect()]);
        }
    }

    /**
     * Store a newly uploaded PDF document in storage and database.
     */
    public function store(Request $request): RedirectResponse
    {
        $storedPath = null;

        try {
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'document' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:2048'],
            ], [
                'title.required' => 'El título del documento es obligatorio.',
                'title.max' => 'El título no puede superar los 255 caracteres.',
                'document.required' => 'Debes seleccionar un archivo PDF para subir.',
                'document.mimes' => 'El documento debe estar en formato PDF.',
                'document.mimetypes' => 'El archivo seleccionado debe ser un PDF válido.',
                'document.max' => 'El documento no puede superar los 2 MB.',
            ]);

            $storedPath = $this->storePublicFile($request->file('document'), 'docs');

            Doc::query()->create([
                'title' => $validated['title'],
                'path' => $storedPath,
            ]);

            return redirect()
                ->route('docs.index')
                ->with('success', 'Documento subido correctamente.');
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            return $this->handleStorageException(
                $exception,
                'Ocurrió un error al subir el documento.',
                $storedPath,
            );
        }
    }

    /**
     * Update the document title and optionally replace its stored PDF file.
     */
    public function update(Request $request, Doc $doc): RedirectResponse
    {
        $newPath = null;

        try {
            $validated = $request->validate([
                'title' => ['required', 'string', 'max:255'],
                'document' => ['nullable', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:2048'],
            ], [
                'title.required' => 'El título del documento es obligatorio.',
                'title.max' => 'El título no puede superar los 255 caracteres.',
                'document.mimes' => 'El documento debe estar en formato PDF.',
                'document.mimetypes' => 'El archivo seleccionado debe ser un PDF válido.',
                'document.max' => 'El documento no puede superar los 2 MB.',
            ]);

            $oldPath = $doc->path;
            $attributes = ['title' => $validated['title']];

            if ($request->hasFile('document')) {
                $newPath = $this->storePublicFile($request->file('document'), 'docs');
                $attributes['path'] = $newPath;
            }

            $doc->update($attributes);

            if ($newPath !== null) {
                $this->deletePublicFile($oldPath);
            }

            return redirect()
                ->route('docs.index')
                ->with('success', 'Documento actualizado correctamente.');
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            return $this->handleStorageException(
                $exception,
                'Ocurrió un error al actualizar el documento.',
                $newPath,
            );
        }
    }

    /**
     * Remove the document record and its physical PDF file from storage.
     */
    public function destroy(Doc $doc): RedirectResponse
    {
        try {
            $path = $doc->path;
            $doc->delete();
            $this->deletePublicFile($path);

            return redirect()
                ->route('docs.index')
                ->with('success', 'Documento eliminado correctamente.');
        } catch (Throwable $exception) {
            return $this->handleStorageException(
                $exception,
                'Ocurrió un error al eliminar el documento.',
            );
        }
    }
}
