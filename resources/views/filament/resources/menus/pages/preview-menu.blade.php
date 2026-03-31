<x-filament-panels::page>
    <div class="space-y-6">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="space-y-2">
                <h2 class="text-lg font-semibold text-gray-950">
                    {{ $this->getRecord()->displayName() }}
                </h2>

                <p class="text-sm text-gray-500">
                    {{ $this->getRecord()->location?->displayName() ?? 'Preview' }}
                </p>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <x-filament-menu-builder::menu
                :location="$this->getRecord()->location?->key ?? 'preview'"
                variant="preview"
                :items="$this->getPreviewItems()"
            />
        </div>
    </div>
</x-filament-panels::page>
