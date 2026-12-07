@php
    $registeredPhotos = $property->images->map(fn ($image) => [
        'url' => route('properties.images.show', [$property, $image]),
        'alt' => $image->alt_text,
        'illustrative' => (bool) $image->is_illustrative,
        'credit' => $image->source,
    ])->values()->all();
    $demoPhotos = collect(range(1, 6))->flatMap(fn ($number) => collect(['exterior', 'interior'])->map(fn ($type) => [
        'url' => asset('assets/images/properties/'.$type.'-'.str_pad((string) $number, 2, '0', STR_PAD_LEFT).'.webp'),
        'alt' => __('Fotografía de demostración').' '.$number.' · '.__($type === 'exterior' ? 'Exterior' : 'Interior'),
        'illustrative' => true,
        'credit' => __('Biblioteca de demostración. No corresponde a este inmueble.'),
    ]))->all();
@endphp

<section id="property-photos" class="mb-7 scroll-mt-24">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3"><h2 class="text-lg font-semibold">{{ __('Fotografías del inmueble') }}</h2><span class="text-sm tabular-nums text-[var(--text-muted)]">{{ $property->images->count() }} / 12</span></div>
    <x-ui.property-gallery :images="$registeredPhotos" data-property-gallery />

    @can('update', $property)
        <details class="mt-5 rounded-xl border border-[var(--border-strong)] bg-[var(--surface-card)] p-5" @if ($errors->has('images') || $errors->has('images.*') || $errors->has('rights_confirmed')) open @endif>
            <summary class="cursor-pointer text-sm font-semibold">{{ __('Gestionar fotografías') }}</summary>
            <p class="mt-3 text-sm text-[var(--text-muted)]">{{ __('Carga únicamente fotografías propias o con autorización. Marca las imágenes de referencia como ilustrativas.') }}</p>
            <form method="POST" action="{{ route('properties.images.store', $property) }}" enctype="multipart/form-data" data-photo-upload
                  x-data="propertyPhotoUpload(@js(['count' => __('Selecciona entre 1 y 12 fotografías.'), 'format' => __('Usa JPEG, PNG o WebP de hasta 12 MB. La imagen optimizada debe ocupar como máximo 2 MB.'), 'failed' => __('No se pudieron guardar las fotografías. Conservamos tu selección para reintentar.')]))" @submit.prevent="submit()" :aria-busy="busy" class="mt-5 space-y-4">
                @csrf
                <div><label for="photo-files" class="mb-2 block text-sm font-semibold">{{ __('Seleccionar fotografías') }}</label><input id="photo-files" x-ref="photos" name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple required @change="selected = $event.target.files.length; error = ''" class="ui-input w-full rounded-lg p-3" :disabled="busy" aria-describedby="photo-formats"><p id="photo-formats" class="mt-2 text-xs text-[var(--text-muted)]">{{ __('JPEG, PNG y WebP. Hasta 12 imágenes por inmueble; se optimizan antes de enviarlas.') }}</p></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label for="photo-alt" class="mb-2 block text-sm font-semibold">{{ __('Descripción de las fotografías') }}</label><input id="photo-alt" name="alt_text" required maxlength="255" value="{{ old('alt_text') }}" class="ui-input w-full rounded-lg p-3"></div>
                    <div><label for="photo-source" class="mb-2 block text-sm font-semibold">{{ __('Fuente o titular de los derechos') }}</label><input id="photo-source" name="source" required maxlength="500" value="{{ old('source') }}" class="ui-input w-full rounded-lg p-3"></div>
                </div>
                <input type="hidden" name="is_illustrative" value="0">
                <label class="flex min-h-11 items-center gap-3 text-sm"><input type="checkbox" name="is_illustrative" value="1" @checked(old('is_illustrative'))>{{ __('Estas imágenes son ilustrativas y no documentan el inmueble.') }}</label>
                <label class="flex min-h-11 items-start gap-3 text-sm"><input type="checkbox" name="rights_confirmed" value="1" required class="mt-1">{{ __('Confirmo que tengo derechos o autorización para cargar y utilizar estas fotografías.') }}</label>
                <noscript><p class="text-sm">{{ __('Activa JavaScript para optimizar y cargar fotografías.') }}</p></noscript>
                <p x-cloak x-show="busy" role="status" class="text-sm text-[var(--text-muted)]">{{ __('Preparadas') }} <span x-text="converted"></span> / <span x-text="selected"></span> · <span x-text="converted === selected ? @js(__('Enviando…')) : @js(__('Optimizando fotografías…'))"></span></p>
                <p x-cloak x-show="error" x-text="error" x-ref="uploadError" tabindex="-1" role="alert" class="rounded-lg bg-red-50 p-3 text-sm text-red-800 dark:bg-red-950 dark:text-red-200"></p>
                <x-ui.button type="submit" x-bind:disabled="busy || selected === 0">{{ __('Guardar fotografías') }}</x-ui.button>
            </form>
            @if ($property->images->isNotEmpty())
                <ul class="mt-6 space-y-4 border-t border-[var(--border-hairline)] pt-5">
                    @foreach ($property->images as $image)
                        <li class="flex flex-col gap-3 sm:flex-row sm:items-start">
                            <img src="{{ route('properties.images.show', [$property, $image]) }}" width="96" height="64" alt="" loading="lazy" class="h-16 w-24 rounded-lg object-cover">
                            <div class="min-w-0 flex-1 space-y-3">
                                <form method="POST" action="{{ route('properties.images.update', [$property, $image]) }}" class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_6rem_auto] sm:items-end">
                                    @csrf @method('PATCH')
                                    <div><label for="photo-alt-{{ $image->id }}" class="mb-1 block text-xs">{{ __('Descripción') }}</label><input id="photo-alt-{{ $image->id }}" name="alt_text" value="{{ $image->alt_text }}" maxlength="255" required class="ui-input w-full rounded-lg p-2 text-sm"></div>
                                    <div><label for="photo-order-{{ $image->id }}" class="mb-1 block text-xs">{{ __('Orden') }}</label><input id="photo-order-{{ $image->id }}" name="sort_order" type="number" min="0" max="9999" value="{{ $image->sort_order }}" class="ui-input w-full rounded-lg p-2 text-sm"></div>
                                    <x-ui.button type="submit" variant="secondary" size="sm">{{ __('Guardar') }}</x-ui.button>
                                </form>
                                <div class="flex flex-wrap items-center gap-3">
                                    @if ($image->is_cover)<span class="text-xs font-semibold text-[var(--accent-emerald)]">{{ __('Portada actual') }}</span>@else
                                    <form method="POST" action="{{ route('properties.images.update', [$property, $image]) }}">@csrf @method('PATCH')<input type="hidden" name="is_cover" value="1"><x-ui.button type="submit" variant="ghost" size="sm" data-photo-cover="{{ $image->id }}">{{ __('Usar como portada') }}</x-ui.button></form>@endif
                                    <form method="POST" action="{{ route('properties.images.destroy', [$property, $image]) }}" onsubmit="return confirm(@js(__('¿Eliminar esta fotografía? Esta acción retira el archivo del inmueble.')))">@csrf @method('DELETE')<x-ui.button type="submit" variant="danger" size="sm" data-photo-delete="{{ $image->id }}">{{ __('Eliminar fotografía') }}</x-ui.button></form>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </details>
    @endcan

    <details class="mt-5 rounded-xl border border-[var(--border-hairline)] p-5" data-demo-gallery>
        <summary class="cursor-pointer text-sm font-semibold">{{ __('Explorar galería de demostración') }}</summary>
        <p class="my-4 text-sm text-[var(--text-muted)]">{{ __('Fotografías de referencia de exteriores e interiores. No pertenecen a esta propiedad y no se guardan en su ficha.') }}</p>
        <x-ui.property-gallery :images="$demoPhotos" :label="__('Galería de demostración independiente')" />
    </details>
</section>
