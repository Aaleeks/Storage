<x-layout title="Gestor de Documentos - CloudStorage">
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div class="flex flex-col gap-1">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Gestor de Documentos</h1>
            <p class="text-sm text-slate-600">
                Sube documentos en formato PDF, ábrelos en una pestaña nueva, reemplázalos o elimínalos.
            </p>
        </div>
        <a
            href="{{ route('photos.index') }}"
            class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors self-start"
        >
            &larr; Ir a Imágenes
        </a>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-semibold text-slate-900 mb-4">Subir nuevo documento PDF</h2>

        <form action="{{ route('docs.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            @csrf
            <input type="hidden" name="_form" value="create">

            <div class="md:col-span-5 flex flex-col gap-1.5">
                <label for="create-doc-title" class="text-sm font-medium text-slate-700">Título</label>
                <input
                    id="create-doc-title"
                    type="text"
                    name="title"
                    value="{{ old('_form') === 'create' ? old('title') : '' }}"
                    required
                    maxlength="255"
                    placeholder="Ej. Contrato de servicios"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>

            <div class="md:col-span-5 flex flex-col gap-1.5">
                <label for="create-doc-file" class="text-sm font-medium text-slate-700">
                    Documento PDF <span class="text-xs font-normal text-slate-500">(Solo .pdf · máx. 2 MB)</span>
                </label>
                <input
                    id="create-doc-file"
                    type="file"
                    name="document"
                    accept="application/pdf,.pdf"
                    required
                    class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-amber-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-amber-700 hover:file:bg-amber-100"
                >
            </div>

            <div class="md:col-span-2">
                <button
                    type="submit"
                    class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 cursor-pointer transition-colors"
                >
                    Subir PDF
                </button>
            </div>
        </form>
    </section>

    <section class="flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-slate-900">
                Documentos guardados ({{ $docs->count() }})
            </h2>
        </div>

        @if ($docs->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-sm text-slate-500">
                Todavía no hay documentos PDF guardados. Sube el primero usando el formulario superior.
            </div>
        @else
            <div class="flex flex-col gap-4">
                @foreach ($docs as $doc)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                        <a
                            href="{{ asset('storage/'.$doc->path) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group flex items-center gap-4 min-w-0 flex-1"
                        >
                            <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600 group-hover:bg-rose-600 group-hover:text-white transition-colors">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <div class="flex flex-col gap-0.5 min-w-0">
                                <span class="font-semibold text-slate-900 group-hover:text-indigo-600 transition-colors truncate">
                                    {{ $doc->title }}
                                </span>
                                <span class="text-xs text-slate-500 flex items-center gap-1.5">
                                    <span>Abrir PDF en nueva pestaña</span>
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M4.25 5.5a.75.75 0 00-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 00.75-.75v-4a.75.75 0 011.5 0v4A2.25 2.25 0 0112.75 17h-8.5A2.25 2.25 0 012 14.75v-8.5A2.25 2.25 0 014.25 4h5a.75.75 0 010 1.5h-5z" clip-rule="evenodd" />
                                        <path fill-rule="evenodd" d="M6.194 12.753a.75.75 0 001.06.053L16.5 4.44v2.81a.75.75 0 001.5 0v-4.5a.75.75 0 00-.75-.75h-4.5a.75.75 0 000 1.5h2.553l-9.056 8.194a.75.75 0 00-.053 1.06z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                                <span class="text-xs text-slate-400">
                                    Subido el {{ $doc->created_at?->format('d/m/Y H:i') }}
                                </span>
                            </div>
                        </a>

                        <div class="flex flex-col sm:flex-row sm:items-end gap-3 pt-3 lg:pt-0 border-t lg:border-t-0 border-slate-100">
                            <form
                                action="{{ route('docs.update', $doc) }}"
                                method="POST"
                                enctype="multipart/form-data"
                                class="flex flex-col sm:flex-row sm:items-end gap-2.5"
                            >
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="_form" value="update-{{ $doc->id }}">

                                <div class="flex flex-col gap-1">
                                    <label for="doc-title-{{ $doc->id }}" class="text-xs font-medium text-slate-700">
                                        Título
                                    </label>
                                    <input
                                        id="doc-title-{{ $doc->id }}"
                                        type="text"
                                        name="title"
                                        value="{{ old('_form') === 'update-'.$doc->id ? old('title') : $doc->title }}"
                                        required
                                        maxlength="255"
                                        class="w-full sm:w-44 rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                                    >
                                </div>

                                <div class="flex flex-col gap-1">
                                    <label for="doc-file-{{ $doc->id }}" class="text-xs font-medium text-slate-700">
                                        Reemplazar PDF <span class="font-normal text-slate-500">(opcional)</span>
                                    </label>
                                    <input
                                        id="doc-file-{{ $doc->id }}"
                                        type="file"
                                        name="document"
                                        accept="application/pdf,.pdf"
                                        class="w-full sm:w-52 rounded-lg border border-slate-300 px-2.5 py-1 text-xs text-slate-600 file:mr-2 file:rounded file:border-0 file:bg-slate-100 file:px-2 file:py-1 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200"
                                    >
                                </div>

                                <button
                                    type="submit"
                                    class="rounded-lg bg-slate-900 px-3.5 py-2 text-xs font-semibold text-white hover:bg-slate-800 cursor-pointer transition-colors whitespace-nowrap"
                                >
                                    Actualizar / Reemplazar
                                </button>
                            </form>

                            <form
                                action="{{ route('docs.destroy', $doc) }}"
                                method="POST"
                                onsubmit="return confirm('¿Seguro que deseas eliminar este documento? Se borrará también del servidor.');"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="w-full sm:w-auto rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100 cursor-pointer transition-colors whitespace-nowrap"
                                >
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-layout>
