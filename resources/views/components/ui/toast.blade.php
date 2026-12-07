@if (session('success'))
    <div x-data="{ open: true }" x-init="setTimeout(() => open = false, 5000)" x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-out duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="mb-6 rounded-xl bg-[#168575]/10 border border-[#168575]/30 px-4 py-3 text-sm text-[#0F6357] dark:text-[#5EEAD4] flex items-center justify-between gap-3" role="status">
        <div class="flex items-center gap-2.5">
            <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" @click="open = false" class="text-xs min-h-11 min-w-11 inline-flex items-center justify-center opacity-70 hover:opacity-100 cursor-pointer" aria-label="{{ __('Cerrar notificación') }}">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
@endif

@if ($errors->any())
    <div tabindex="-1" x-data="{ focusField(name) { const field = [...document.querySelectorAll('input,select,textarea')].find(el => el.name === name); field?.focus(); } }" x-init="$nextTick(() => $el.focus())" class="mb-6 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/60 px-4 py-3 text-sm text-red-800 dark:text-red-200" role="alert">
        <div class="font-semibold flex items-center gap-2 mb-1">
            <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0"></i>
            <span>{{ __('Revisa los siguientes puntos antes de continuar:') }}</span>
        </div>
        <ul class="list-disc list-inside space-y-0.5 text-xs">
            @foreach ($errors->messages() as $field => $messages)
                @foreach ($messages as $error)
                    <li><a href="#main-content" @click.prevent="focusField(@js($field))" class="underline underline-offset-4">{{ $error }}</a></li>
                @endforeach
            @endforeach
        </ul>
    </div>
@endif
