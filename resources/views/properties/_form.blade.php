@php
    $isEdit = isset($property) && $property->exists;
    $comparablesCount = $isEdit ? (int) ($property->comparables_count ?? $property->comparables()->count()) : 0;
    $arvAuto = $comparablesCount >= \App\Services\Property\ComparableService::MIN_FOR_ARV;
    $rentProfile = $isEdit ? $property->rentProfile : null;
    $rentConfig = [
        'type' => (string) old('property_type', $rentProfile?->property_type ?? ''),
        'units' => (int) old('units_count', $rentProfile?->units_count ?? 1),
        'mode' => (string) old('rent_mode', $rentProfile?->rent_mode ?? 'equal'),
        'factor' => (string) \App\Models\PropertyRentProfile::DEFAULT_FACTOR,
        'equal' => (string) old('rent_equal', ($rentProfile && $rentProfile->rent_mode === 'equal') ? ($rentProfile->units->first()?->monthly_rent ?? '') : ''),
        'rents' => array_map('strval', array_values((array) old('rent_units', $rentProfile ? $rentProfile->units->pluck('monthly_rent')->all() : []))),
        'types' => \App\Models\PropertyRentProfile::TYPES,
    ];
    $comparableRows = collect((array) old('comparables', []))
        ->map(fn ($row) => is_array($row) ? [
            'address' => (string) ($row['address'] ?? ''),
            'sale_price' => (string) ($row['sale_price'] ?? ''),
            'source_url' => (string) ($row['source_url'] ?? ''),
        ] : null)
        ->filter()->values()->all();
    $comparableErrors = collect($errors->getMessages())
        ->filter(fn ($messages, $key) => str_starts_with($key, 'comparables'))
        ->flatten()->unique()->values()->all();
    $rentUnitErrors = collect($errors->getMessages())
        ->filter(fn ($messages, $key) => str_starts_with($key, 'rent_units'))
        ->flatten()->unique()->values()->all();
@endphp

<div x-data="propertyAiExtractor({
        extractUrl: '{{ route('ai.extract') }}',
        confirmUrlTemplate: '{{ route('ai.confirm', ['extraction' => '__ID__']) }}',
        csrfToken: '{{ csrf_token() }}',
        propertyId: {{ isset($property) && $property->exists ? $property->id : 'null' }}
    })" @input="isDirty = true; syncCurrentValues()" @change="isDirty = true; syncCurrentValues()" class="space-y-6">

    <nav aria-label="{{ __('Secciones del formulario') }}" class="flex flex-wrap gap-2 text-xs">
        <a href="#property-location" class="ui-press rounded-lg border border-[var(--border-strong)] px-3 py-2.5">{{ __('Ubicación') }}</a>
        <a href="#property-financials" class="ui-press rounded-lg border border-[var(--border-strong)] px-3 py-2.5">{{ __('Finanzas') }}</a>
        <a href="#property-extraction" class="ui-press rounded-lg border border-[var(--border-strong)] px-3 py-2.5">{{ __('Extracción IA') }}</a>
        <a href="#property-features" class="ui-press rounded-lg border border-[var(--border-strong)] px-3 py-2.5">{{ __('Características') }}</a>
        <a href="#property-comparables" class="ui-press rounded-lg border border-[var(--border-strong)] px-3 py-2.5">{{ __('Comparables') }}</a>
        <a href="#property-rent" class="ui-press rounded-lg border border-[var(--border-strong)] px-3 py-2.5">{{ __('Renta') }}</a>
        <a href="#property-review" class="ui-press rounded-lg border border-[var(--border-strong)] px-3 py-2.5">{{ __('Revisión y guardado') }}</a>
    </nav>
    <div class="flex items-center gap-3 text-xs text-[var(--text-muted)]">
        <progress class="h-1.5 w-28 accent-[var(--accent-emerald)]" :value="completedRequired" :max="requiredFields.length" aria-label="{{ __('Campos obligatorios completados') }}"></progress>
        <span><span x-text="completedRequired"></span>/<span x-text="requiredFields.length"></span> {{ __('campos obligatorios completos') }}</span>
    </div>
    <p x-show="isDirty" style="display:none" class="text-xs text-[var(--text-muted)]" role="status">{{ __('Tienes cambios sin guardar.') }}</p>
    <div x-ref="validationSummary" tabindex="-1" x-show="validationErrors.length" style="display:none" role="alert" class="rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800 dark:bg-red-950/40 dark:text-red-200">
        <p class="font-semibold">{{ __('Revisa los campos indicados antes de guardar.') }}</p>
        <ul class="mt-2 list-disc pl-5">
            <template x-for="item in validationErrors" :key="item.id">
                <li><a :href="'#' + item.id" @click.prevent="document.getElementById(item.id)?.focus()" class="underline" x-text="item.message"></a></li>
            </template>
        </ul>
    </div>

    <input type="hidden" name="ai_extraction_id" x-model="confirmedExtractionId">
    @if ($isEdit)
        <input type="hidden" name="version" value="{{ old('version', $property->version) }}">
    @endif

    <!-- Paso 1: solo la dirección. El resto del formulario aparece cuando la dirección está verificada. -->
    <div x-data="addressGate({
            checkUrl: '{{ route('properties.check-address') }}',
            isEdit: {{ $isEdit ? 'true' : 'false' }},
            ignoreId: {{ $isEdit ? $property->id : 'null' }},
            ready: {{ ($isEdit || filled(old('address'))) ? 'true' : 'false' }},
            checkOnLoad: {{ (! $isEdit && filled(old('address'))) ? 'true' : 'false' }},
        })" class="space-y-6">

        <x-ui.card id="property-location" class="scroll-mt-24">
            <h2 class="text-sm font-semibold text-[var(--text-primary)] mb-1">{{ __('Dirección de la propiedad') }}</h2>
            <p class="text-xs text-[var(--text-muted)] mb-5">{{ __('Pega la dirección completa tal como aparece en Zillow u otra página. Primero verificamos que no esté registrada.') }}</p>

            <label for="property-address" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Dirección *') }}</label>
            <input id="property-address" type="text" name="address" value="{{ old('address', $property->address ?? '') }}" required maxlength="255"
                   autocomplete="off" @unless ($isEdit) autofocus @endunless
                   x-ref="address" @input="onAddressInput()" @paste="onAddressPaste()" @blur="checkAddress($event.target.value)" @keydown.enter.prevent="checkAddress($event.target.value)"
                   placeholder="{{ __('Ej. 1068 Chatsworth St N, Saint Paul, MN 55103') }}" class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm">
            <p class="mt-2 min-h-5 text-xs" role="status" aria-live="polite">
                <span x-show="addrStatus === 'checking'" class="text-[var(--text-muted)]">{{ __('Verificando dirección…') }}</span>
                <span x-show="addrStatus === 'available'" x-cloak class="text-[#0F6357] dark:text-[#5EEAD4]">{{ __('Dirección disponible. Completa los datos de la propiedad.') }}</span>
                <span x-show="addrStatus === 'duplicate'" x-cloak class="text-[var(--accent-danger)]">
                    {{ __('Esta dirección ya está registrada.') }}
                    <button type="button" class="underline underline-offset-2" @click="openAddressModal()">{{ __('Ver detalles') }}</button>
                </span>
                <span x-show="addrStatus === 'error'" x-cloak class="text-[var(--text-muted)]">{{ __('No se pudo verificar ahora; se validará de nuevo al guardar.') }}</span>
            </p>
        </x-ui.card>

        <div x-show="addrReady" x-cloak class="space-y-6">

    <!-- Section 1: Publication & Financial Core (Clean 2-Column Editorial Grid) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <x-ui.card id="property-publication" class="lg:col-span-7 scroll-mt-24">
            <h2 class="text-sm font-semibold text-[var(--text-primary)] mb-1">{{ __('Datos de la publicación') }}</h2>
            <p class="text-xs text-[var(--text-muted)] mb-5">{{ __('Datos de identificación del inmueble On Market.') }}</p>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-4">
                    <label for="property-listing_url" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Enlace de la publicación (URL)') }}</label>
                    <input id="property-listing_url" type="url" name="listing_url" value="{{ old('listing_url', $property->listing_url ?? '') }}" placeholder="{{ __('https://...') }}" class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label for="property-negotiation_status_id" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Estado de negociación *') }}</label>
                    <select id="property-negotiation_status_id" name="negotiation_status_id" required class="ui-input w-full rounded-lg px-3 py-2.5 text-sm">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->id }}" @selected(old('negotiation_status_id', $property->negotiation_status_id ?? $statuses->first()?->id) == $status->id)>
                                {{ __($status->name ?? '') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label for="property-assigned_user_id" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Analista responsable') }}</label>
                    <select id="property-assigned_user_id" name="assigned_user_id" class="ui-input w-full rounded-lg px-3 py-2.5 text-sm">
                        @foreach ($analysts as $analyst)
                            <option value="{{ $analyst->id }}" @selected(old('assigned_user_id', $property->assigned_user_id ?? auth()->id()) == $analyst->id)>
                                {{ $analyst->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card id="property-financials" class="lg:col-span-5 scroll-mt-24">
            <div class="flex items-start justify-between gap-2 mb-5">
                <div>
                    <h2 class="text-sm font-semibold text-[var(--text-primary)]">{{ __('Análisis financiero (USD)') }}</h2>
                    <p class="text-xs text-[var(--text-muted)] mt-0.5">{{ __('El valor de compra y el precio de oferta se calculan automáticamente.') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="property-listing_price" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Precio publicado (USD) *') }}</label>
                    <input id="property-listing_price" type="number" step="0.01" min="0" name="listing_price" required
                           value="{{ old('listing_price', $property->listing_price ?? '') }}"
                           class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm font-semibold tabular-nums">
                </div>
                <div class="sm:col-span-2">
                    <label for="property-repair-cost" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Valor de arreglo (miles de USD)') }}</label>
                    <input id="property-repair-cost" type="number" min="0" max="999999.99" step="1"
                           name="repair_cost_thousands"
                           value="{{ old('repair_cost_thousands', isset($property) && $property->repair_cost !== null ? number_format((float) $property->repair_cost / 1000, 0, '.', '') : '') }}"
                           placeholder="Ej. 20 = $20,000"
                           class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm tabular-nums">
                    <p class="mt-1.5 text-xs text-[var(--text-muted)]">{{ __('Escribe 10 para $10,000; 20 para $20,000; 100 para $100,000.') }}</p>
                </div>
                <div>
                    <label for="property-annual_taxes" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Impuestos / Taxes (USD)') }}</label>
                    <input id="property-annual_taxes" type="number" step="0.01" min="0" name="annual_taxes"
                           value="{{ old('annual_taxes', $property->annual_taxes ?? '') }}"
                           class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm tabular-nums">
                </div>
                <div>
                    <label for="property-debt_amount" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Deuda (USD)') }}</label>
                    <input id="property-debt_amount" type="number" step="0.01" min="0" name="debt_amount"
                           value="{{ old('debt_amount', $property->debt_amount ?? '') }}"
                           class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm tabular-nums">
                </div>
            </div>
        </x-ui.card>
    </div>

    <!-- Section 2: Signature Gemini Split-Desk Comparison Workbench (No purple clichés) -->
    <section id="property-extraction" class="surface-card rounded-2xl overflow-hidden scroll-mt-24" :aria-busy="loading || confirming">
        <div class="px-6 py-4 border-b border-[var(--border-hairline)] bg-[var(--surface-subtle)] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-semibold text-[var(--text-primary)] flex items-center gap-2">
                    <i data-lucide="scan-text" class="w-4 h-4 text-[#C5A572]"></i>
                    {{ __('Mesa de extracción estructurada · Google Gemini') }}
                </h2>
                <p class="text-xs text-[var(--text-muted)] mt-0.5">
                    {{ __('Pega la descripción original (inglés o español). Gemini extrae solo 6 atributos físicos y solicita tu confirmación antes de modificar campos.') }}
                </p>
            </div>
            <x-ui.button type="button" variant="primary" size="sm" @click="runExtraction()" x-bind:disabled="loading || confirming">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#C5A572] dark:text-[#0B111A]"></i>
                <span x-text="loading ? labels.processing : labels.extract"></span>
            </x-ui.button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 divide-y lg:divide-y-0 lg:divide-x divide-[var(--border-hairline)]">
            <!-- Left Pane: Original Description -->
            <div class="min-w-0 p-5 sm:p-6">
                <label for="original_description" class="block text-xs font-semibold text-[var(--text-primary)] mb-2">
                    {{ __('Descripción original del anuncio') }}
                </label>
                <textarea id="original_description" name="original_description" rows="7" maxlength="15000" x-model="sourceDescription"
                          placeholder="{{ __('Ej. Charming 1,650 sq ft South Minneapolis craftsman with 3 bedrooms, 2.5 baths, and a 2-car detached garage. Recently updated kitchen in good condition...') }}"
                          class="ui-input w-full rounded-xl px-3.5 py-3 text-sm leading-relaxed">{{ old('original_description', $property->original_description ?? '') }}</textarea>
                <div class="mt-2.5 flex items-center justify-between text-xs text-[var(--text-muted)]">
                    <span>{{ __('Solo extracción textual · Sin valoración') }}</span>
                    <span class="tabular-nums"><span x-text="sourceDescription.length"></span>{{ __('/15.000 caracteres') }}</span>
                </div>
                <div x-show="evidenceFragments.length && showPreview" x-cloak class="mt-4 text-xs">
                    <p class="font-semibold mb-2">{{ __('Fragmentos literales de la descripción') }}</p>
                    <ul class="flex flex-wrap gap-2">
                        <template x-for="fragment in evidenceFragments" :key="fragment">
                            <li class="rounded-md bg-[var(--surface-muted)] px-2 py-1 text-[var(--text-secondary)]" x-text="fragment"></li>
                        </template>
                    </ul>
                </div>

                <!-- Error Banner -->
                <div x-show="errorMsg" role="alert" x-transition class="mt-4 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/60 p-3.5 text-xs text-red-700 dark:text-red-300" style="display:none;">
                    <strong class="font-semibold">{{ __('No se completó la extracción:') }}</strong> <span x-text="errorMsg"></span>
                    <div class="mt-1 opacity-80">{{ __('Puedes continuar editando las características físicas manualmente abajo.') }}</div>
                </div>
            </div>

            <!-- Right Pane: Structured Human Review Panel -->
            <div class="min-w-0 p-5 sm:p-6 bg-[var(--surface-subtle)]/50">
                <!-- Loading Skeleton -->
                <div x-show="loading" class="space-y-3" style="display:none;">
                    <div class="text-xs font-medium text-[var(--text-muted)]" role="status">{{ __('Procesando descripción y validando atributos...') }}</div>
                    <div class="h-10 rounded-lg ui-skeleton"></div>
                    <div class="h-10 rounded-lg ui-skeleton"></div>
                    <div class="h-10 rounded-lg ui-skeleton"></div>
                    <div class="h-10 rounded-lg ui-skeleton"></div>
                </div>

                <!-- Idle Guidance State -->
                <div x-show="!loading && !showPreview && !confirmedNotice" class="min-h-[260px] h-full flex flex-col items-center justify-center text-center rounded-xl border border-dashed border-[var(--border-strong)] bg-[var(--surface-card)] px-5 py-8">
                    <div class="w-11 h-11 rounded-xl bg-[var(--surface-subtle)] border border-[var(--border-hairline)] flex items-center justify-center text-[#C5A572] mb-3">
                        <i data-lucide="file-search" class="w-5 h-5"></i>
                    </div>
                    <div class="text-sm font-semibold text-[var(--text-primary)]">{{ __('Vista comparativa lista') }}</div>
                    <p class="text-xs text-[var(--text-muted)] mt-1 max-w-md leading-relaxed">
                        {{ __('Pega la descripción del anuncio en el panel izquierdo y pulsa') }} <strong>{{ __('Extraer características con IA') }}</strong> {{ __('para revisar los atributos físicos detectados antes de aplicarlos.') }}
                    </p>
                    <div class="mt-4 flex flex-wrap justify-center gap-2 text-[11px] text-[var(--text-muted)]">
                        <span class="rounded-full border border-[var(--border-hairline)] px-2.5 py-1">{{ __('Área') }}</span>
                        <span class="rounded-full border border-[var(--border-hairline)] px-2.5 py-1">{{ __('Dormitorios') }}</span>
                        <span class="rounded-full border border-[var(--border-hairline)] px-2.5 py-1">{{ __('Baños') }}</span>
                        <span class="rounded-full border border-[var(--border-hairline)] px-2.5 py-1">{{ __('Garaje') }}</span>
                        <span class="rounded-full border border-[var(--border-hairline)] px-2.5 py-1">{{ __('Condición general') }}</span>
                    </div>
                </div>

                <!-- Confirmed Notice -->
                <div x-show="confirmedNotice && !showPreview" x-transition class="rounded-xl bg-[#168575]/10 border border-[#168575]/30 p-4 text-xs text-[#0F6357] dark:text-[#5EEAD4]" style="display:none;">
                    <div class="font-semibold flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        <span>{{ __('Datos confirmados por el analista y aplicados al formulario.') }}</span>
                    </div>
                    <p class="mt-1 opacity-90">{{ __('Guarda la propiedad al final del formulario para persistir los cambios en la base de datos.') }}</p>
                </div>

                <!-- Active Human Review Comparison Sheet -->
                <div x-show="showPreview && !loading" x-transition class="space-y-4" style="display:none;">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[var(--border-hairline)]">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold text-[var(--text-primary)]">{{ __('Vista previa para revisión humana') }}</span>
                            <span x-show="meta.is_simulated" class="px-2 py-0.5 rounded-full text-xs font-semibold bg-[#C5A572]/20 text-[#7A5E2B] dark:text-[#E7CFA6]">
                                {{ __('MODO SIMULADO') }}
                            </span>
                            <span x-show="!meta.is_simulated" class="px-2 py-0.5 rounded-full text-xs font-semibold bg-[#168575]/15 text-[#0F6357] dark:text-[#5EEAD4]">
                                {{ __('Proveedor Real:') }} <span x-text="meta.provider"></span>
                            </span>
                        </div>
                        <span class="text-xs text-[var(--text-muted)] tabular-nums"><span x-text="meta.latency_ms"></span> {{ __('ms') }}</span>
                    </div>

                    <fieldset x-bind:disabled="confirming" class="min-w-0 space-y-2.5 text-xs">
                        <legend class="sr-only">{{ __('Atributos para confirmar') }}</legend>
                        <!-- Area -->
                        <div class="rounded-xl bg-[var(--surface-card)] border border-[var(--border-hairline)] p-3 flex flex-wrap items-center justify-between gap-3">
                            <label class="flex items-center gap-2.5 font-semibold text-[var(--text-primary)] min-w-[130px]">
                                <input type="checkbox" x-model="applyFlags.area" class="rounded accent-[#101C2C] dark:accent-[#D4B483]">
                                <span>{{ __('Área y unidad') }}</span>
                            </label>
                            <div class="flex gap-2 flex-1 min-w-[180px]">
                                <input type="number" step="0.01" aria-label="{{ __('Área extraída') }}" x-model="preview.area_value" placeholder="{{ __('No mencionado (null)') }}" class="ui-input w-full rounded-md px-2.5 py-1.5 text-xs tabular-nums">
                                <select aria-label="{{ __('Unidad extraída') }}" x-model="preview.area_unit" class="ui-input rounded-md px-2 py-1.5 text-xs">
                                    <option value="sqft">sqft</option>
                                    <option value="sqm">{{ __('m²') }}</option>
                                </select>
                            </div>
                        </div>

                        <!-- Bedrooms -->
                        <div class="rounded-xl bg-[var(--surface-card)] border border-[var(--border-hairline)] p-3 flex flex-wrap items-center justify-between gap-3">
                            <label class="flex items-center gap-2.5 font-semibold text-[var(--text-primary)] min-w-[130px]">
                                <input type="checkbox" x-model="applyFlags.bedrooms" class="rounded accent-[#101C2C] dark:accent-[#D4B483]">
                                <span>{{ __('Dormitorios') }}</span>
                            </label>
                            <input type="number" min="0" aria-label="{{ __('Dormitorios extraídos') }}" x-model="preview.bedrooms" placeholder="{{ __('No mencionado (null)') }}" class="ui-input flex-1 min-w-[180px] rounded-md px-2.5 py-1.5 text-xs tabular-nums">
                        </div>

                        <!-- Bathrooms -->
                        <div class="rounded-xl bg-[var(--surface-card)] border border-[var(--border-hairline)] p-3 flex flex-wrap items-center justify-between gap-3">
                            <label class="flex items-center gap-2.5 font-semibold text-[var(--text-primary)] min-w-[130px]">
                                <input type="checkbox" x-model="applyFlags.bathrooms" class="rounded accent-[#101C2C] dark:accent-[#D4B483]">
                                <span>{{ __('Baños') }}</span>
                            </label>
                                <input type="number" step="0.5" min="0" aria-label="{{ __('Baños extraídos') }}" x-model="preview.bathrooms" placeholder="{{ __('No mencionado (null)') }}" class="ui-input flex-1 min-w-[180px] rounded-md px-2.5 py-1.5 text-xs tabular-nums">
                        </div>

                        <!-- Garage -->
                        <div class="rounded-xl bg-[var(--surface-card)] border border-[var(--border-hairline)] p-3 flex flex-wrap items-center justify-between gap-3">
                            <label class="flex items-center gap-2.5 font-semibold text-[var(--text-primary)] min-w-[130px]">
                                <input type="checkbox" x-model="applyFlags.garage" class="rounded accent-[#101C2C] dark:accent-[#D4B483]">
                                <span>{{ __('Garaje') }}</span>
                            </label>
                            <input type="text" aria-label="{{ __('Garaje extraído') }}" x-model="preview.garage" placeholder="{{ __('No mencionado (null)') }}" class="ui-input flex-1 min-w-[180px] rounded-md px-2.5 py-1.5 text-xs">
                        </div>

                        <!-- Condition -->
                        <div class="rounded-xl bg-[var(--surface-card)] border border-[var(--border-hairline)] p-3 flex flex-wrap items-center justify-between gap-3">
                            <label class="flex items-center gap-2.5 font-semibold text-[var(--text-primary)] min-w-[130px]">
                                <input type="checkbox" x-model="applyFlags.property_condition" class="rounded accent-[#101C2C] dark:accent-[#D4B483]">
                                <span>{{ __('Condición') }}</span>
                            </label>
                            <input type="text" aria-label="{{ __('Condición extraída') }}" x-model="preview.property_condition" placeholder="{{ __('No mencionado (null)') }}" class="ui-input flex-1 min-w-[180px] rounded-md px-2.5 py-1.5 text-xs">
                        </div>
                    </fieldset>

                    <div class="overflow-x-auto rounded-lg border border-[var(--border-hairline)]">
                        <table class="w-full text-left text-xs">
                            <caption class="px-3 py-2 text-left text-[var(--text-muted)]">{{ __('Compara los valores antes de confirmar. Seleccionar un campo con valor actual lo sobrescribirá al aplicar.') }}</caption>
                            <thead class="bg-[var(--surface-subtle)] text-[var(--text-muted)]"><tr><th scope="col" class="p-3">{{ __('Atributo') }}</th><th scope="col" class="p-3">{{ __('Actual') }}</th><th scope="col" class="p-3">{{ __('Nuevo') }}</th><th scope="col" class="p-3">{{ __('Estado') }}</th></tr></thead>
                            <tbody>
                                <template x-for="field in reviewFields" :key="field.key">
                                    <tr class="border-t border-[var(--border-hairline)]">
                                        <th scope="row" class="p-3 font-medium" x-text="field.label"></th>
                                        <td class="p-3 tabular-nums" x-text="currentValues[field.key] || '—'"></td>
                                        <td class="p-3 tabular-nums" x-text="preview[field.key] === '' ? '—' : preview[field.key]"></td>
                                        <td class="p-3" x-text="fieldStatus(field.key)"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="pt-2 flex flex-wrap items-center justify-between gap-2">
                        <x-ui.button type="button" variant="secondary" size="sm" @click="showPreview = false" x-bind:disabled="confirming">
                            {{ __('Cerrar vista previa') }}
                        </x-ui.button>
                        <x-ui.button type="button" variant="emerald" size="sm" @click="confirmAndApply()" x-bind:disabled="confirming || loading">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                            <span x-text="confirming ? labels.confirming : labels.confirm"></span>
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 3: Physical Specifications & Analyst Notes -->
    <x-ui.card id="property-features" class="scroll-mt-24">
        <h2 class="text-sm font-semibold text-[var(--text-primary)] mb-1">{{ __('Características físicas y observaciones') }}</h2>
        <p class="text-xs text-[var(--text-muted)] mb-5">{{ __('Conserva la unidad original (pies² o m²) y calcula automáticamente la equivalencia normalizada en m².') }}</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
            <div>
                <label for="field_area_value" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Área') }}</label>
                <input id="field_area_value" type="number" step="0.01" min="1" name="area_value"
                       value="{{ old('area_value', $property->area_value ?? '') }}" class="ui-input w-full rounded-lg px-3 py-2.5 text-sm tabular-nums">
            </div>
            <div>
                <label for="field_area_unit" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Unidad *') }}</label>
                <select id="field_area_unit" name="area_unit" class="ui-input w-full rounded-lg px-3 py-2.5 text-sm">
                    <option value="sqft" @selected(old('area_unit', $property->area_unit ?? 'sqft') === 'sqft')>{{ __('Pies² (sqft)') }}</option>
                    <option value="sqm" @selected(old('area_unit', $property->area_unit ?? 'sqft') === 'sqm')>{{ __('Metros² (m²)') }}</option>
                </select>
            </div>
            <div>
                <label for="field_bedrooms" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Dormitorios') }}</label>
                <input id="field_bedrooms" type="number" min="0" max="30" name="bedrooms"
                       value="{{ old('bedrooms', $property->bedrooms ?? '') }}" class="ui-input w-full rounded-lg px-3 py-2.5 text-sm tabular-nums">
            </div>
            <div>
                <label for="field_bathrooms" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Baños') }}</label>
                <input id="field_bathrooms" type="number" step="0.5" min="0" max="25" name="bathrooms"
                       value="{{ old('bathrooms', $property->bathrooms ?? '') }}" class="ui-input w-full rounded-lg px-3 py-2.5 text-sm tabular-nums">
            </div>
            <div>
                <label for="field_garage" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Garaje') }}</label>
                <input id="field_garage" type="text" name="garage"
                       value="{{ old('garage', $property->garage ?? '') }}" placeholder="{{ __('Ej. 2-car detached') }}" class="ui-input w-full rounded-lg px-3 py-2.5 text-sm">
            </div>
            <div>
                <label for="field_property_condition" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Condición') }}</label>
                <input id="field_property_condition" type="text" name="property_condition"
                       value="{{ old('property_condition', $property->property_condition ?? '') }}" placeholder="{{ __('Ej. Buena') }}" class="ui-input w-full rounded-lg px-3 py-2.5 text-sm">
            </div>
        </div>

        <div class="mt-4 grid grid-cols-1 {{ $isEdit ? 'lg:grid-cols-2' : '' }} gap-4">
            <div>
                <label for="property-analyst_notes" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Observaciones del analista') }}</label>
                <textarea id="property-analyst_notes" name="analyst_notes" rows="3" class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm">{{ old('analyst_notes', $property->analyst_notes ?? '') }}</textarea>
            </div>
            @if ($isEdit)
                <div>
                    <label for="property-status_change_note" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Nota de cambio de estado (opcional)') }}</label>
                    <textarea id="property-status_change_note" name="status_change_note" rows="3" placeholder="{{ __('Ej. Oferta enviada tras revisar comparables en el mismo ZIP') }}"
                              class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm">{{ old('status_change_note') }}</textarea>
                </div>
            @endif
        </div>
    </x-ui.card>

    <!-- Comparables y ARV automático -->
    @if ($isEdit)
        <x-ui.card id="property-comparables" class="scroll-mt-24">
            <h2 class="text-sm font-semibold text-[var(--text-primary)] mb-1">{{ __('Comparables y ARV automático') }}</h2>
            <p class="text-xs text-[var(--text-muted)] mb-4">
                @if ($arvAuto)
                    {{ __('El ARV se calcula automáticamente con :count comparables (promedio).', ['count' => $comparablesCount]) }}
                @else
                    {{ __('Con 3 comparables o más, el ARV se calcula automáticamente. Agrégalos desde la ficha de la propiedad.') }}
                @endif
            </p>
            <x-ui.button :href="route('properties.show', $property).'#property-comparables'" variant="secondary">{{ __('Gestionar comparables') }}</x-ui.button>
        </x-ui.card>
    @else
        <div x-data="comparablesEntry({ rows: @js($comparableRows), rate: {{ \App\Models\Property::INVESTOR_PURCHASE_RATE }}, min: 3, max: 10 })">
        <x-ui.card id="property-comparables" class="scroll-mt-24">
            <h2 class="text-sm font-semibold text-[var(--text-primary)] mb-1">{{ __('Comparables y ARV automático') }}</h2>
            <p class="text-xs text-[var(--text-muted)] mb-5">{{ __('Registra al menos 3 comparables. El ARV es el promedio de sus precios y el valor inversionista de compra corresponde al 70 % del ARV.') }}</p>

            @if (count($comparableErrors))
                <div role="alert" class="mb-4 rounded-xl border border-red-300 bg-red-50 p-3 text-xs text-red-800 dark:bg-red-950/30 dark:text-red-200 dark:border-red-900">
                    @foreach ($comparableErrors as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif

            <div class="space-y-3">
                <template x-for="(row, i) in rows" :key="row.key">
                    <div class="rounded-xl border border-[var(--border-hairline)] p-4">
                        <div class="mb-3 flex items-center justify-between">
                            <p class="text-xs font-semibold text-[var(--text-primary)]">{{ __('Comparable') }} <span x-text="i + 1"></span></p>
                            <button type="button" x-show="rows.length > min" x-on:click="remove(i)" class="text-xs underline underline-offset-2 text-[var(--text-muted)]">{{ __('Quitar') }}</button>
                        </div>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-12">
                            <div class="sm:col-span-5">
                                <label x-bind:for="'comparable-address-' + row.key" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Dirección del comparable') }}</label>
                                <input type="text" maxlength="255" x-bind:id="'comparable-address-' + row.key" x-bind:name="'comparables[' + i + '][address]'" x-model="row.address"
                                       placeholder="{{ __('Ej. 1068 Chatsworth St N, Saint Paul, MN 55103') }}" autocomplete="off"
                                       class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm">
                            </div>
                            <div class="sm:col-span-3">
                                <label x-bind:for="'comparable-price-' + row.key" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Precio de venta (USD)') }}</label>
                                <input type="number" step="0.01" min="0" x-bind:id="'comparable-price-' + row.key" x-bind:name="'comparables[' + i + '][sale_price]'" x-model="row.sale_price"
                                       class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm tabular-nums">
                            </div>
                            <div class="sm:col-span-4">
                                <label x-bind:for="'comparable-url-' + row.key" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Enlace del anuncio (opcional)') }}</label>
                                <input type="url" maxlength="500" x-bind:id="'comparable-url-' + row.key" x-bind:name="'comparables[' + i + '][source_url]'" x-model="row.source_url"
                                       placeholder="https://www.zillow.com/..." class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm">
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                <x-ui.button type="button" variant="secondary" x-on:click="add()" x-bind:disabled="rows.length >= max">{{ __('Añadir comparable') }}</x-ui.button>
                <p class="text-xs text-[var(--text-muted)]">{{ __('Máximo 10 comparables.') }}</p>
            </div>
        </x-ui.card>
        </div>
    @endif

    <!-- Tipo de propiedad y valoración por renta -->
    <div x-data="rentValuation(@js($rentConfig))">
    <x-ui.card id="property-rent" class="scroll-mt-24">
        <h2 class="text-sm font-semibold text-[var(--text-primary)] mb-1">{{ __('Tipo de propiedad y rentas') }}</h2>
        <p class="text-xs text-[var(--text-muted)] mb-5">{{ __('Las unidades se asignan automáticamente según el tipo de propiedad. El factor de valoración es fijo en 0.015.') }}</p>

        @if (count($rentUnitErrors))
            <div role="alert" class="mb-4 rounded-xl border border-red-300 bg-red-50 p-3 text-xs text-red-800 dark:bg-red-950/30 dark:text-red-200 dark:border-red-900">
                @foreach ($rentUnitErrors as $message)
                    <p>{{ $message }}</p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div class="min-w-0">
                <label for="property-type" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Tipo de propiedad') }}</label>
                <select id="property-type" name="property_type" x-model="type" class="ui-input w-full rounded-lg px-3 py-2.5 text-sm">
                    <option value="">{{ __('Sin definir') }}</option>
                    <option value="single_family">{{ __('Single Family (1 unidad)') }}</option>
                    <option value="duplex">{{ __('Duplex (2 unidades)') }}</option>
                    <option value="triplex">{{ __('Triplex (3 unidades)') }}</option>
                    <option value="fourplex">{{ __('Fourplex (4 unidades)') }}</option>
                    <option value="multifamily">{{ __('Multifamily (5 o más unidades)') }}</option>
                </select>
            </div>
            <input type="hidden" name="units_count" x-bind:value="units">
            <template x-if="type === 'multifamily'">
                <div>
                    <label for="property-units_count" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Número de unidades') }}</label>
                    <input id="property-units_count" type="number" min="5" max="100" step="1" x-model.number="units"
                           class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm tabular-nums">
                </div>
            </template>
            <div class="min-w-0">
                <label for="property-rent_mode" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('¿Todas las unidades tienen la misma renta?') }}</label>
                <select id="property-rent_mode" name="rent_mode" x-model="mode" class="ui-input w-full rounded-lg px-3 py-2.5 text-sm">
                    <option value="equal">{{ __('Sí, renta igual') }}</option>
                    <option value="different">{{ __('No, renta distinta por unidad') }}</option>
                </select>
            </div>
            <input type="hidden" name="rent_factor" value="0.015">
        </div>

        <div class="mt-5 sm:max-w-md" x-show="mode === 'equal'">
            <label for="property-rent_equal" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Renta mensual por unidad (USD)') }}</label>
            <input id="property-rent_equal" type="number" step="0.01" min="0" name="rent_equal" x-model="equal"
                   class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm tabular-nums sm:max-w-xs">
        </div>

        <template x-if="mode === 'different'">
            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="n in unitCount" :key="n">
                    <div>
                        <label x-bind:for="'rent-unit-' + n" class="block text-xs font-semibold text-[var(--text-primary)] mb-1.5">{{ __('Renta de la unidad') }} <span x-text="n"></span></label>
                        <input type="number" step="0.01" min="0" x-bind:id="'rent-unit-' + n" x-bind:name="'rent_units[' + (n - 1) + ']'" x-model="rents[n - 1]"
                               class="ui-input w-full rounded-lg px-3.5 py-2.5 text-sm tabular-nums">
                    </div>
                </template>
            </div>
        </template>

        <dl class="mt-6 grid grid-cols-1 gap-3 rounded-xl border border-[var(--border-hairline)] bg-[var(--surface-subtle)] p-4 sm:grid-cols-2 sm:gap-5" aria-live="polite">
            <div>
                <dt class="text-xs text-[var(--text-muted)]">{{ __('Renta mensual total') }}</dt>
                <dd class="mt-1 text-lg font-bold tabular-nums" x-text="type === '' ? '—' : money(total)"></dd>
            </div>
            <div>
                <dt class="text-xs text-[var(--text-muted)]">{{ __('Valor por renta (total ÷ factor)') }}</dt>
                <dd class="mt-1 text-lg font-bold tabular-nums text-[var(--accent-emerald)]" x-text="value === null ? '—' : money(value)"></dd>
            </div>
            <p class="text-xs text-[var(--text-muted)] sm:col-span-2">{{ __('Referencia de cálculo; no equivale a una tasación.') }}</p>
        </dl>
    </x-ui.card>
    </div>

    <div id="property-review" class="scroll-mt-24 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[var(--border-hairline)] bg-[var(--surface-card)] p-4">
        <p class="text-xs text-[var(--text-muted)]">{{ __('Revisa ubicación, cifras y características. Los campos con * son obligatorios.') }}</p>
        <div class="flex items-center gap-3">
        <x-ui.button :href="$isEdit ? route('properties.show', $property) : route('properties.index')" variant="secondary">
            {{ __('Cancelar') }}
        </x-ui.button>
        <x-ui.button type="submit" variant="primary" size="lg" x-bind:disabled="loading || confirming || submitting">
            <span x-show="!submitting">{{ $isEdit ? __('Actualizar Propiedad') : __('Guardar Propiedad') }}</span>
            <span x-show="submitting" x-cloak role="status">{{ __('Guardando…') }}</span>
        </x-ui.button>
        </div>
    </div>
        </div>{{-- /addrReady --}}

        <!-- Aviso de propiedad duplicada -->
        <div x-show="addrModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" @keydown.escape.window="if (addrModal) closeAddressModal()">
            <div class="absolute inset-0 bg-black/50" @click="closeAddressModal()" aria-hidden="true"></div>
            <div x-ref="addrPanel" tabindex="-1" role="alertdialog" aria-modal="true" aria-labelledby="duplicate-title" aria-describedby="duplicate-description"
                 @keydown.tab="trapAddressFocus($event)"
                 class="relative w-full max-w-md rounded-2xl border border-[var(--border-hairline)] bg-[var(--surface-card)] p-6 shadow-2xl outline-none">
                <div class="flex items-start gap-3">
                    <div class="shrink-0 w-10 h-10 rounded-xl bg-red-50 text-red-700 dark:bg-red-950/40 dark:text-red-300 flex items-center justify-center">
                        <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 id="duplicate-title" class="text-base font-semibold text-[var(--text-primary)]">{{ __('Propiedad ya registrada') }}</h2>
                        <p id="duplicate-description" class="mt-1 text-sm text-[var(--text-muted)]">{{ __('Esta dirección ya se encuentra en el sistema. No se puede registrar dos veces.') }}</p>
                    </div>
                </div>
                <dl x-show="addrDuplicate" class="mt-4 space-y-2 rounded-xl bg-[var(--surface-subtle)] p-4 text-sm">
                    <div>
                        <dt class="text-xs text-[var(--text-muted)]">{{ __('Dirección registrada') }}</dt>
                        <dd class="font-semibold break-words" x-text="addrDuplicate?.address"></dd>
                    </div>
                    <div x-show="addrDuplicate?.status">
                        <dt class="text-xs text-[var(--text-muted)]">{{ __('Estado de negociación') }}</dt>
                        <dd x-text="addrDuplicate?.status"></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[var(--text-muted)]">{{ __('Fecha de registro') }}</dt>
                        <dd class="tabular-nums" x-text="addrDuplicate?.registered_at"></dd>
                    </div>
                    <p x-show="addrDuplicate?.archived" class="text-xs font-semibold text-[var(--accent-danger)]">{{ __('Esta propiedad está archivada.') }}</p>
                </dl>
                <div class="mt-6 flex flex-wrap items-center justify-end gap-3">
                    <a x-show="addrDuplicate?.url" x-bind:href="addrDuplicate?.url" class="ui-press inline-flex items-center justify-center rounded-lg border border-[var(--border-strong)] px-4 py-2.5 text-sm font-semibold">{{ __('Ver propiedad registrada') }}</a>
                    <x-ui.button type="button" variant="primary" @click="changeAddress()">{{ __('Cambiar dirección') }}</x-ui.button>
                </div>
            </div>
        </div>
    </div>{{-- /addressGate --}}
</div>

@push('scripts')
<script>
function propertyAiExtractor(config) {
    return {
        labels: @js(['processing' => __('Analizando descripción...'), 'extract' => __('Extraer características con IA'), 'confirming' => __('Confirmando…'), 'confirm' => __('Confirmar y aplicar seleccionados al formulario')]),
        loading: false,
        confirming: false,
        submitting: false,
        isDirty: false,
        validationErrors: [],
        serverErrors: @js($errors->messages()),
        requiredFields: [],
        completedRequired: 0,
        sourceDescription: '',
        extractionSource: '',
        originalPreview: {},
        evidenceFragments: [],
        currentValues: {},
        reviewFields: [
            { key: 'area_value', label: @json(__('Área')) },
            { key: 'area_unit', label: @json(__('Unidad')) },
            { key: 'bedrooms', label: @json(__('Dormitorios')) },
            { key: 'bathrooms', label: @json(__('Baños')) },
            { key: 'garage', label: @json(__('Garaje')) },
            { key: 'property_condition', label: @json(__('Condición general')) },
        ],
        beforeUnload: null,
        init() {
            const form = this.$el.closest('form');
            for (const [name, messages] of Object.entries(this.serverErrors)) {
                const field = form.elements.namedItem(name);
                if (!field || !field.tagName) continue;
                const error = document.createElement('p');
                error.id = (field.id || name) + '-error';
                error.className = 'mt-1 text-xs text-[var(--accent-danger)]';
                error.textContent = messages.join(' ');
                field.setAttribute('aria-invalid', 'true');
                field.setAttribute('aria-describedby', error.id);
                field.insertAdjacentElement('afterend', error);
            }
            this.sourceDescription = document.getElementById('original_description').value;
            this.syncCurrentValues();
            this.requiredFields = Array.from(form.querySelectorAll('[required]'));
            const updateProgress = () => {
                this.completedRequired = this.requiredFields.filter(field => field.value.trim() !== '' && field.validity.valid).length;
            };
            updateProgress();
            form.addEventListener('input', updateProgress);
            form.addEventListener('change', updateProgress);
            this.beforeUnload = (event) => {
                if (this.isDirty) {
                    event.preventDefault();
                    event.returnValue = '';
                }
            };
            window.addEventListener('beforeunload', this.beforeUnload);
            form.addEventListener('submit', () => { this.isDirty = false; this.submitting = true; });
            form.addEventListener('invalid', () => {
                this.validationErrors = Array.from(form.elements)
                    .filter((field) => field.willValidate && !field.validity.valid)
                    .map((field, index) => {
                        field.id ||= 'property-invalid-' + index;
                        return { id: field.id, message: (field.labels?.[0]?.textContent.trim() || field.name) + ': ' + field.validationMessage };
                    });
                this.$nextTick(() => this.$refs.validationSummary.focus());
            }, true);
        },
        destroy() {
            window.removeEventListener('beforeunload', this.beforeUnload);
        },
        syncCurrentValues() {
            this.currentValues = Object.fromEntries(this.reviewFields.map(field => [
                field.key, document.getElementById('field_' + field.key)?.value ?? '',
            ]));
        },
        fieldStatus(key) {
            if (key === 'area_unit' && this.preview.area_value === '') return @json(__('No encontrado'));
            if (this.preview[key] === '') return @json(__('No encontrado'));
            if (String(this.preview[key]) !== String(this.originalPreview[key])) return @json(__('Modificado manualmente'));
            return this.currentValues[key] !== '' && String(this.currentValues[key]) !== String(this.preview[key]) ? @json(__('Requiere revisión')) : @json(__('Encontrado'));
        },
        errorMsg: '',
        showPreview: false,
        preview: {
            area_value: '',
            area_unit: 'sqft',
            bedrooms: '',
            bathrooms: '',
            garage: '',
            property_condition: '',
        },
        meta: {},
        extractionId: null,
        confirmedExtractionId: '',
        confirmedNotice: false,
        applyFlags: {
            area: true,
            bedrooms: true,
            bathrooms: true,
            garage: true,
            property_condition: true,
        },
        async runExtraction() {
            if (this.loading || this.confirming) return;
            const descEl = document.getElementById('original_description');
            const description = (descEl?.value || '').trim();
            this.errorMsg = '';
            this.confirmedNotice = false;

            if (description.length < 15) {
                this.errorMsg = @json(__('Ingresa una descripción inmobiliaria de al menos 15 caracteres.'));
                return;
            }

            this.loading = true;
            try {
                const res = await fetch(config.extractUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': config.csrfToken,
                    },
                    body: JSON.stringify({
                        description,
                        property_id: config.propertyId,
                    }),
                });
                const data = await res.json();
                if (!res.ok) {
                    this.errorMsg = data.message || @json(__('Error al procesar la extracción IA.'));
                    return;
                }
                this.extractionId = data.extraction_id;
                this.extractionSource = description;
                this.meta = {
                    provider: data.provider,
                    is_simulated: data.is_simulated,
                    latency_ms: data.latency_ms,
                };
                this.preview = {
                    area_value: data.extracted.area_value ?? '',
                    area_unit: data.extracted.area_unit ?? 'sqft',
                    bedrooms: data.extracted.bedrooms ?? '',
                    bathrooms: data.extracted.bathrooms ?? '',
                    garage: data.extracted.garage ?? '',
                    property_condition: data.extracted.property_condition ?? '',
                };
                this.originalPreview = { ...this.preview };
                const evidencePatterns = [
                    ['area_value', /(?:\d{1,3}(?:,\d{3})+|\d+(?:\.\d+)?)\s*(?:sq\.?\s*ft\.?|sqft|sqm|m²|m2|pies cuadrados|metros cuadrados)\b/giu],
                    ['bedrooms', /\b\d+\s*(?:bedrooms?|beds?|br|dormitorios?|habitaciones?)\b/giu],
                    ['bathrooms', /\b\d+(?:[.,]\d+)?\s*(?:bathrooms?|baths?|baños?)\b/giu],
                    ['garage', /\b(?:no garage|sin garaje|\d[\s-]*(?:car|stall)\s*(?:attached|detached|heated)?\s*garage|garaje para \d+\s*(?:autos|vehículos|carros))\b/giu],
                ];
                this.evidenceFragments = [...new Set(evidencePatterns.flatMap(([field, pattern]) =>
                    this.originalPreview[field] === '' ? [] : [...description.matchAll(pattern)].map(match => match[0])
                ))];
                this.syncCurrentValues();
                this.showPreview = true;
                this.applyFlags.area = this.preview.area_value !== '' && !document.getElementById('field_area_value').value;
                this.applyFlags.bedrooms = this.preview.bedrooms !== '' && !document.getElementById('field_bedrooms').value;
                this.applyFlags.bathrooms = this.preview.bathrooms !== '' && !document.getElementById('field_bathrooms').value;
                this.applyFlags.garage = this.preview.garage !== '' && !document.getElementById('field_garage').value;
                this.applyFlags.property_condition = this.preview.property_condition !== '' && !document.getElementById('field_property_condition').value;
            } catch (e) {
                this.errorMsg = @json(__('No fue posible conectar con el servicio de extracción IA.'));
            } finally {
                this.loading = false;
            }
        },
        async confirmAndApply() {
            if (this.confirming || this.loading || !this.extractionId) return;
            if (this.sourceDescription.trim() !== this.extractionSource) {
                this.errorMsg = @json(__('La descripción cambió. Ejecuta una nueva extracción antes de confirmar.'));
                return;
            }
            const confirmedPayload = {};
            if (this.applyFlags.area && this.preview.area_value !== '') {
                confirmedPayload.area_value = Number(this.preview.area_value);
                confirmedPayload.area_unit = this.preview.area_unit || 'sqft';
            }
            if (this.applyFlags.bedrooms && this.preview.bedrooms !== '') {
                confirmedPayload.bedrooms = Number(this.preview.bedrooms);
            }
            if (this.applyFlags.bathrooms && this.preview.bathrooms !== '') {
                confirmedPayload.bathrooms = Number(this.preview.bathrooms);
            }
            if (this.applyFlags.garage && this.preview.garage !== '') {
                confirmedPayload.garage = this.preview.garage;
            }
            if (this.applyFlags.property_condition && this.preview.property_condition !== '') {
                confirmedPayload.property_condition = this.preview.property_condition;
            }

            if (Object.keys(confirmedPayload).length === 0) {
                this.errorMsg = @json(__('Selecciona al menos un atributo con un valor para aplicar.'));
                return;
            }
            const valuesBeforeConfirmation = Object.fromEntries(Object.keys(confirmedPayload).map(field => [
                field, document.getElementById('field_' + field).value,
            ]));
            const sourceBeforeConfirmation = this.sourceDescription;
            this.confirming = true;
            this.errorMsg = '';
            try {
                const url = config.confirmUrlTemplate.replace('__ID__', this.extractionId);
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': config.csrfToken,
                    },
                    body: JSON.stringify({
                        confirmed_payload: confirmedPayload,
                        property_id: config.propertyId,
                    }),
                });
                const result = await response.json().catch(() => ({}));
                if (!response.ok || result.status !== 'confirmed') {
                    this.errorMsg = result.message || @json(__('No se pudo confirmar. Revisa los valores e intenta nuevamente.'));
                    return;
                }
                const hasInterveningChanges = this.sourceDescription !== sourceBeforeConfirmation
                    || Object.entries(valuesBeforeConfirmation).some(([field, value]) =>
                        document.getElementById('field_' + field).value !== value
                    );
                if (hasInterveningChanges) {
                    this.syncCurrentValues();
                    this.showPreview = false;
                    this.extractionId = null;
                    this.confirmedExtractionId = '';
                    this.confirmedNotice = false;
                    this.errorMsg = @json(__('La confirmación quedó registrada en el historial, pero no se aplicaron valores porque editaste la descripción o los campos durante la solicitud. Conservamos tus cambios. Ejecuta una nueva extracción para revisar y confirmar.'));
                    return;
                }
                for (const [field, value] of Object.entries(confirmedPayload)) {
                    document.getElementById('field_' + field).value = value;
                    document.getElementById('field_' + field).dispatchEvent(new Event('input', { bubbles: true }));
                }
                this.confirmedExtractionId = this.extractionId;
                this.isDirty = true;
                this.showPreview = false;
                this.confirmedNotice = true;
            } catch (error) {
                this.errorMsg = @json(__('No fue posible confirmar. Conservamos la vista previa para que puedas reintentar.'));
            } finally {
                this.confirming = false;
            }
        },
    };
}

function addressGate(config) {
    return {
        addrReady: config.ready,
        addrStatus: 'idle', // idle | checking | available | duplicate | error
        addrDuplicate: null,
        addrModal: false,
        addrLastChecked: '',
        addrInitial: '',
        addrTimer: null,
        addrController: null,
        addrSequence: 0,
        init() {
            const input = this.$refs.address;
            this.addrInitial = input.value;
            if (config.isEdit) {
                this.addrLastChecked = input.value.trim();
            } else if (config.checkOnLoad) {
                this.checkAddress(input.value);
            }
        },
        onAddressInput() {
            clearTimeout(this.addrTimer);
            const value = this.$refs.address.value.trim();
            if (value !== this.addrLastChecked && value.length >= 5) {
                this.addrStatus = 'checking';
            }
            this.addrTimer = setTimeout(() => this.checkAddress(value), 600);
        },
        onAddressPaste() {
            // Al pegar desde Zillow se verifica de inmediato, sin esperar a que el analista deje de escribir.
            clearTimeout(this.addrTimer);
            setTimeout(() => this.checkAddress(this.$refs.address.value), 30);
        },
        async checkAddress(raw) {
            clearTimeout(this.addrTimer);
            const address = (raw || '').trim();
            if (address.length < 5) {
                this.addrStatus = 'idle';
                this.addrLastChecked = '';
                this.addrReady = config.isEdit;
                return;
            }
            if (address === this.addrLastChecked && this.addrStatus !== 'error') {
                return;
            }
            this.addrLastChecked = address;
            if (this.addrController) this.addrController.abort();
            this.addrController = new AbortController();
            const sequence = ++this.addrSequence;
            this.addrStatus = 'checking';
            try {
                const params = new URLSearchParams({ address: address });
                if (config.ignoreId) params.set('ignore_id', String(config.ignoreId));
                const response = await fetch(config.checkUrl + '?' + params.toString(), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    signal: this.addrController.signal,
                });
                if (sequence !== this.addrSequence) return;
                if (!response.ok) throw new Error('HTTP ' + response.status);
                const data = await response.json();
                if (sequence !== this.addrSequence) return;
                if (!data.valid) {
                    this.addrStatus = 'idle';
                    this.addrReady = config.isEdit;
                } else if (data.exists) {
                    this.addrDuplicate = data.property;
                    this.addrStatus = 'duplicate';
                    this.addrReady = false;
                    this.openAddressModal();
                } else {
                    this.addrDuplicate = null;
                    this.addrStatus = 'available';
                    this.addrReady = true;
                }
            } catch (error) {
                if (error.name === 'AbortError' || sequence !== this.addrSequence) return;
                // Sin conexión con el verificador: se deja continuar, el servidor vuelve a validar al guardar.
                this.addrStatus = 'error';
                this.addrReady = true;
            }
        },
        openAddressModal() {
            this.addrModal = true;
            this.$nextTick(() => this.$refs.addrPanel.focus());
        },
        closeAddressModal() {
            this.addrModal = false;
            this.$nextTick(() => {
                this.$refs.address.focus();
                this.$refs.address.select();
            });
        },
        changeAddress() {
            this.addrModal = false;
            this.$refs.address.value = config.isEdit ? this.addrInitial : '';
            this.addrDuplicate = null;
            this.addrStatus = 'idle';
            this.addrLastChecked = config.isEdit ? this.addrInitial.trim() : '';
            this.addrReady = config.isEdit;
            this.$nextTick(() => this.$refs.address.focus());
        },
        trapAddressFocus(event) {
            const panel = this.$refs.addrPanel;
            const items = Array.from(panel.querySelectorAll('a[href], button:not([disabled])')).filter((el) => el.offsetParent !== null);
            if (!items.length) { event.preventDefault(); return; }
            const first = items[0];
            const last = items[items.length - 1];
            if (event.shiftKey && (document.activeElement === first || document.activeElement === panel)) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        },
    };
}

function comparablesEntry(config) {
    let counter = 0;
    const withKey = (row) => ({ key: ++counter, address: row.address || '', sale_price: row.sale_price || '', source_url: row.source_url || '' });
    const initial = (config.rows && config.rows.length ? config.rows : [{}, {}, {}]).map(withKey);
    while (initial.length < config.min) initial.push(withKey({}));
    return {
        rows: initial,
        rate: config.rate,
        min: config.min,
        max: config.max,
        init() {},
        add() {
            if (this.rows.length < this.max) this.rows.push(withKey({}));
        },
        remove(index) {
            if (this.rows.length > this.min) this.rows.splice(index, 1);
        },
        get prices() {
            return this.rows.map((row) => parseFloat(row.sale_price)).filter((value) => isFinite(value) && value > 0);
        },
        get arv() {
            const prices = this.prices;
            if (prices.length < this.min) return null;
            return Math.round((prices.reduce((sum, value) => sum + value, 0) / prices.length) * 100) / 100;
        },
        get investorPurchaseValue() {
            return this.arv === null ? null : Math.round(this.arv * this.rate * 100) / 100;
        },
        money(value) {
            return '$' + value.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },
    };
}

function rentValuation(config) {
    return {
        type: config.type || '',
        units: config.units || 1,
        mode: config.mode || 'equal',
        factor: config.factor || '0.015',
        equal: config.equal || '',
        rents: Array.isArray(config.rents) ? config.rents.slice() : [],
        types: config.types || {},
        init() {
            this.$watch('type', () => this.onTypeChange());
            this.$watch('units', () => this.syncRents());
            this.$watch('mode', () => this.syncRents());
            this.syncRents();
        },
        get unitCount() {
            const count = parseInt(this.units, 10);
            return Math.min(100, Math.max(1, isFinite(count) ? count : 1));
        },
        onTypeChange() {
            const fixed = this.types[this.type];
            if (Number.isInteger(fixed)) {
                this.units = fixed;
            } else if (this.type === 'multifamily' && this.units < 5) {
                this.units = 5;
            }
            this.syncRents();
        },
        syncRents() {
            const count = this.unitCount;
            while (this.rents.length < count) this.rents.push('');
            if (this.rents.length > count) this.rents.splice(count);
        },
        get total() {
            if (this.mode === 'equal') {
                return (parseFloat(this.equal) || 0) * this.unitCount;
            }
            return this.rents.slice(0, this.unitCount).reduce((sum, value) => sum + (parseFloat(value) || 0), 0);
        },
        get value() {
            const factor = parseFloat(this.factor);
            return this.type !== '' && factor > 0 && this.total > 0 ? Math.round((this.total / factor) * 100) / 100 : null;
        },
        money(value) {
            return '$' + value.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },
    };
}
</script>
@endpush
