<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        @foreach ($this->getSettingsGroups() as $group => $settings)
            <x-filament::section>
                <x-slot name="heading">
                    {{ ucfirst($group) }}
                </x-slot>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    @foreach ($settings as $setting)
                        <div class="{{ $setting->type === 'textarea' ? 'md:col-span-2' : '' }}">
                            <label class="mb-2 block text-sm font-medium">
                                {{ $setting->label }}
                            </label>

                            @if ($setting->type === 'image')
                                @if ($setting->value)
                                    <img
                                        src="{{ str_starts_with($setting->value, 'site-settings/') ? asset('storage/'.$setting->value) : asset($setting->value) }}"
                                        class="mb-3 max-h-48 rounded-xl border object-contain"
                                    >
                                @endif

                                <input
                                    type="file"
                                    wire:model="images.{{ $setting->key }}"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    class="block w-full text-sm"
                                >

                                @error('images.'.$setting->key)
                                    <p class="mt-1 text-sm text-danger-600">{{ $message }}</p>
                                @enderror

                            @elseif ($setting->type === 'textarea')
                                <textarea
                                    wire:model="values.{{ $setting->key }}"
                                    rows="4"
                                    class="fi-input block w-full rounded-lg border-gray-300"
                                ></textarea>

                            @else
                                <input
                                    type="text"
                                    wire:model="values.{{ $setting->key }}"
                                    class="fi-input block w-full rounded-lg border-gray-300"
                                >
                            @endif
                        </div>
                    @endforeach
                </div>
            </x-filament::section>
        @endforeach

        <div class="flex justify-end">
            <x-filament::button type="submit" icon="heroicon-m-check">
                Simpan Pengaturan
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
