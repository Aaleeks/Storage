<x-layout title="Galería de Imágenes - CloudStorage">
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div class="flex flex-col gap-1">
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Galería de Imágenes</h1>
            <p class="text-sm text-slate-600">
                Sube nuevas imágenes, visualízalas en la galería, reemplázalas o elimínalas del servidor.
            </p>
        </div>
        <a
            href="{{ route('docs.index') }}"
            class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors self-start"
        >
            Ir a Documentos &rarr;
        </a>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-semibold text-slate-900 mb-4">Subir nueva imagen</h2>

        <form action="{{ route('photos.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            @csrf
            <input type="hidden" name="_form" value="create">

            <div class="md:col-span-5 flex flex-col gap-1.5">
                <label for="create-photo-title" class="text-sm font-medium text-slate-700">Título</label>
                <input
                    id="create-photo-title"
                    type="text"
                    name="title"
                    value="{{ old('_form') === 'create' ? old('title') : '' }}"
                    required
                    maxlength="255"
                    placeholder="Ej. Vacaciones en la playa"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>

            <div class="md:col-span-5 flex flex-col gap-1.5">
                <label for="create-photo-file" class="text-sm font-medium text-slate-700">
                    Imagen <span class="text-xs font-normal text-slate-500">(JPG, PNG, GIF, WEBP · máx. 2 MB)</span>
                </label>
                <input
                    id="create-photo-file"
                    type="file"
                    name="image"
                    accept="image/jpeg,image/png,image/gif,image/webp"
                    required
                    class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100"
                >
            </div>

            <div class="md:col-span-2">
                <button
                    type="submit"
                    class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 cursor-pointer transition-colors"
                >
                    Subir imagen
                </button>
            </div>
        </form>
    </section>

    <section class="flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-slate-900">
                Imágenes guardadas ({{ $photos->count() }})
            </h2>
        </div>

        @if ($photos->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-sm text-slate-500">
                Todavía no hay imágenes en la galería. Sube la primera usando el formulario superior.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($photos as $photo)
                    <article class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-xs flex flex-col">
                        <div class="aspect-video bg-slate-100 overflow-hidden border-b border-slate-100">
                            <img
                                src="{{ asset('storage/'.$photo->path) }}"
                                alt="{{ $photo->title }}"
                                class="h-full w-full object-cover"
                            >
                        </div>

                        <div class="p-4 flex-1 flex flex-col gap-4">
                            <div class="flex flex-col gap-0.5">
                                <h3 class="font-semibold text-slate-900 break-words">{{ $photo->title }}</h3>
                                <p class="text-xs text-slate-500">
                                    Subida el {{ $photo->created_at?->format('d/m/Y H:i') }}
                                </p>
                            </div>

                            <form
                                action="{{ route('photos.update', $photo) }}"
                                method="POST"
                                enctype="multipart/form-data"
                                class="flex flex-col gap-3 pt-3 border-t border-slate-100"
                            >
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="_form" value="update-{{ $photo->id }}">

                                <div class="flex flex-col gap-1">
                                    <label for="photo-title-{{ $photo->id }}" class="text-xs font-medium text-slate-700">
                                        Título
                                    </label>
                                    <input
                                        id="photo-title-{{ $photo->id }}"
                                        type="text"
                                        name="title"
                                        value="{{ old('_form') === 'update-'.$photo->id ? old('title') : $photo->title }}"
                                        required
                                        maxlength="255"
                                        class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                                    >
                                </div>

                                <div class="flex flex-col gap-1">
                                    <label for="photo-file-{{ $photo->id }}" class="text-xs font-medium text-slate-700">
                                        Reemplazar imagen <span class="font-normal text-slate-500">(opcional)</span>
                                    </label>
                                    <input
                                        id="photo-file-{{ $photo->id }}"
                                        type="file"
                                        name="image"
                                        accept="image/jpeg,image/png,image/gif,image/webp"
                                        class="w-full rounded-lg border border-slate-300 px-2.5 py-1 text-xs text-slate-600 file:mr-2.5 file:rounded file:border-0 file:bg-slate-100 file:px-2.5 file:py-1 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-200"
                                    >
                                </div>

                                <button
                                    type="submit"
                                    class="w-full rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800 cursor-pointer transition-colors"
                                >
                                    Actualizar / Reemplazar
                                </button>
                            </form>

                            <form
                                action="{{ route('photos.destroy', $photo) }}"
                                method="POST"
                                onsubmit="return confirm('¿Seguro que deseas eliminar esta imagen? Se borrará también del servidor.');"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="w-full rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100 cursor-pointer transition-colors"
                                >
                                    Eliminar imagen
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</x-layout>
