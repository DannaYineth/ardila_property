@props(['images' => [], 'label' => null])

<section {{ $attributes->class(['property-gallery min-w-0']) }} x-data="propertyGallery(@js($images))" @keydown.left.prevent="if(images.length) move(-1)" @keydown.right.prevent="if(images.length) move(1)" aria-label="{{ $label ?? __('Galería fotográfica') }}">
    @if (count($images))
        <div class="relative overflow-hidden rounded-xl bg-[var(--surface-muted)]">
            <button type="button" @click="open()" :disabled="failed || !ready" class="block w-full cursor-zoom-in disabled:cursor-default" aria-haspopup="dialog" aria-label="{{ __('Ampliar fotografía') }}">
                <img data-gallery-main x-ref="mainPhoto" :src="current.url" :alt="current.alt" @load="ready = true; failed = false" @@error="failed = true; ready = true" :class="ready && !failed ? 'opacity-100' : 'opacity-0'" width="1200" height="750" class="gallery-main aspect-[16/10] max-h-[440px] w-full object-cover transition-opacity duration-300 motion-reduce:transition-none" decoding="async">
            </button>
            <div x-cloak x-show="failed" class="absolute inset-0 flex flex-col items-center justify-center gap-3 px-6 pb-16 pt-12 text-center">
                <p role="status" class="text-sm text-[var(--text-secondary)]">{{ __('No se pudo cargar la fotografía. Puedes reintentar o seleccionar otra.') }}</p>
                <x-ui.button type="button" @click="retry()" variant="secondary">{{ __('Reintentar carga') }}</x-ui.button>
            </div>
            <span x-show="current.illustrative" class="absolute left-3 top-3 rounded-md bg-[#101C2C]/90 px-3 py-2 text-xs text-white">{{ __('Imagen ilustrativa') }}</span>
            <div class="absolute bottom-3 right-3 flex items-center gap-2 rounded-lg bg-[#101C2C]/90 p-1 text-white">
                <button type="button" @click="move(-1)" :disabled="images.length < 2" class="min-h-11 px-3 disabled:opacity-40" aria-label="{{ __('Fotografía anterior') }}"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg></button>
                <span class="min-w-12 text-center text-xs tabular-nums" aria-live="polite"><span x-text="active + 1"></span> / <span x-text="images.length"></span></span>
                <button type="button" @click="move(1)" :disabled="images.length < 2" class="min-h-11 px-3 disabled:opacity-40" aria-label="{{ __('Fotografía siguiente') }}"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></button>
            </div>
        </div>
        <div class="mt-3 flex gap-2 overflow-x-auto pb-2" aria-label="{{ __('Miniaturas') }}">
            <template x-for="(image, index) in images" :key="image.url">
                <button data-gallery-thumb type="button" @click="select(index)" :aria-label="image.alt" :aria-pressed="active === index" class="shrink-0 overflow-hidden rounded-lg border-2 p-0.5" :class="active === index ? 'border-[var(--focus-ring)]' : 'border-transparent'">
                    <img :src="image.url" alt="" width="96" height="64" loading="lazy" class="h-16 w-24 rounded-md object-cover">
                </button>
            </template>
        </div>
        <p x-text="current.credit" class="mt-1 break-words text-xs text-[var(--text-muted)]"></p>
        <dialog x-ref="lightbox" class="gallery-lightbox rounded-xl p-3" aria-label="{{ __('Fotografía ampliada') }}" @click="if ($event.target === $el) $el.close()">
            <div class="mb-3 flex items-center justify-between gap-3"><p class="text-sm" x-text="current.alt"></p><button type="button" @click="$refs.lightbox.close()" class="ui-press min-h-11 rounded-lg px-4">{{ __('Cerrar') }}</button></div>
            <img :src="current.url" :alt="current.alt" width="1600" height="1000" class="max-h-[75dvh] w-full object-contain">
            <div class="mt-3 flex justify-center gap-3"><x-ui.button @click="move(-1)" x-bind:disabled="images.length < 2" variant="secondary">{{ __('Anterior') }}</x-ui.button><x-ui.button @click="move(1)" x-bind:disabled="images.length < 2" variant="secondary">{{ __('Siguiente') }}</x-ui.button></div>
        </dialog>
    @else
        <div class="overflow-hidden rounded-xl bg-[var(--surface-muted)]">
            <img src="{{ asset('assets/illustrations/property-placeholder.svg') }}" width="900" height="600" alt="" class="aspect-[16/9] max-h-72 w-full object-cover">
        </div>
        <p class="mt-3 text-sm text-[var(--text-muted)]">{{ __('Sin fotografía registrada. La ilustración no representa este inmueble.') }}</p>
    @endif
</section>
