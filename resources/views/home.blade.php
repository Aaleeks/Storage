<x-layout title="Inicio - CloudStorage">
    <section class="flex flex-col gap-2">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Gestor de Archivos en la Nube</h1>
        <p class="text-sm text-slate-600">
            Administra tus imágenes y documentos PDF almacenados de forma segura en el servidor.
        </p>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <a
            href="{{ route('photos.index') }}"
            class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-xs hover:border-indigo-300 hover:shadow-md transition-all flex flex-col gap-4"
        >
            <div class="flex items-center justify-between">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </span>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                    {{ $photosCount }} {{ $photosCount === 1 ? 'imagen' : 'imágenes' }}
                </span>
            </div>
            <div class="flex flex-col gap-1">
                <h2 class="text-lg font-semibold text-slate-900 group-hover:text-indigo-600 transition-colors">
                    Galería de Imágenes (/photos)
                </h2>
                <p class="text-sm text-slate-600">
                    Sube fotografías con título, visualízalas directamente, reemplázalas por otras o elimínalas.
                </p>
            </div>
        </a>

        <a
            href="{{ route('docs.index') }}"
            class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-xs hover:border-indigo-300 hover:shadow-md transition-all flex flex-col gap-4"
        >
            <div class="flex items-center justify-between">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                </span>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                    {{ $docsCount }} {{ $docsCount === 1 ? 'documento' : 'documentos' }}
                </span>
            </div>
            <div class="flex flex-col gap-1">
                <h2 class="text-lg font-semibold text-slate-900 group-hover:text-indigo-600 transition-colors">
                    Gestor de Documentos (/docs)
                </h2>
                <p class="text-sm text-slate-600">
                    Sube archivos PDF con título, ábrelos en una pestaña nueva, actualízalos o elimínalos.
                </p>
            </div>
        </a>
    </section>
</x-layout>
