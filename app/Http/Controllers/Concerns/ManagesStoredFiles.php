<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

trait ManagesStoredFiles
{
    /**
     * Store an uploaded file on the public disk inside the given directory.
     */
    protected function storePublicFile(UploadedFile $file, string $directory): string
    {
        $path = $file->store($directory, 'public');

        if ($path === false) {
            throw new RuntimeException('No se pudo guardar el archivo en el disco público.');
        }

        return $path;
    }

    /**
     * Delete a file from the public disk if it exists.
     */
    protected function deletePublicFile(?string $path): void
    {
        if ($path !== null && $path !== '' && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Clean up any newly uploaded file, report the exception, and redirect with an error message.
     */
    protected function handleStorageException(Throwable $exception, string $message, ?string $newlyStoredPath = null): RedirectResponse
    {
        $this->deletePublicFile($newlyStoredPath);
        report($exception);

        return back()->withInput()->with('error', $message);
    }
}
