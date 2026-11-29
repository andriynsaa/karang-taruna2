<x-filament-panels::page>

    <style>
        .settings-page {
            display: flex;
            flex-direction: column;
            gap: 28px;
        }

        .settings-intro {
            padding: 24px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
        }

        .settings-intro h2 {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .settings-intro p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.6;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }

        .setting-field {
            min-width: 0;
            padding: 20px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .setting-field--wide {
            grid-column: 1 / -1;
        }

        .setting-label {
            display: block;
            margin-bottom: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
        }

        .setting-input,
        .setting-textarea {
            display: block;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            padding: 12px 14px;
            font-family: inherit;
            font-size: 14px;
            line-height: 1.6;
            color: #1e293b;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .setting-input {
            min-height: 46px;
        }

        .setting-textarea {
            min-height: 130px;
            resize: vertical;
        }

        .setting-input:focus,
        .setting-textarea:focus {
            border-color: #64748b;
            box-shadow: 0 0 0 3px rgba(100, 116, 139, .15);
        }

        .setting-preview {
            display: block;
            max-width: 100%;
            max-height: 280px;
            margin-bottom: 18px;
            padding: 8px;
            object-fit: contain;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .setting-upload {
            padding: 18px;
            background: white;
            border: 1px dashed #94a3b8;
            border-radius: 10px;
        }

        .setting-help {
            margin-top: 10px;
            font-size: 12px;
            color: #64748b;
        }

        .setting-error {
            margin-top: 8px;
            font-size: 13px;
            color: #dc2626;
        }

        .settings-actions {
            position: sticky;
            bottom: 16px;
            z-index: 10;
            display: flex;
            justify-content: flex-end;
            padding: 16px;
            background: rgba(255, 255, 255, .96);
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .08);
            backdrop-filter: blur(10px);
        }

        @media (max-width: 767px) {
            .settings-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }

            .setting-field--wide {
                grid-column: auto;
            }

            .setting-field {
                padding: 16px;
            }

            .settings-intro {
                padding: 18px;
            }
        }

        .dark .settings-intro,
        .dark .settings-actions {
            background: #0f172a;
            border-color: #334155;
        }

        .dark .settings-intro h2,
        .dark .setting-label {
            color: #f1f5f9;
        }

        .dark .settings-intro p,
        .dark .setting-help {
            color: #94a3b8;
        }

        .dark .setting-field {
            background: #1e293b;
            border-color: #334155;
        }

        .dark .setting-input,
        .dark .setting-textarea,
        .dark .setting-upload {
            color: #f1f5f9;
            background: #0f172a;
            border-color: #475569;
        }
    </style>

    @php
    @endphp

    <div class="settings-page">

        <div class="settings-intro">
            <h2>Kelola Konten Website</h2>
            <p>
                Atur identitas, gambar, dan seluruh konten yang ditampilkan
                pada website Karang Taruna.
            </p>
        </div>

        <form wire:submit="save" class="settings-page">

            @foreach ($this->getSettingsGroups() as $group => $settings)
            @continue($group === 'anggota')

            <x-filament::section>
                <x-slot name="heading">
                    {{ $groupLabels[$group] ?? ucfirst($group) }}
                </x-slot>

                <x-slot name="description">
                    Kelola konten {{ strtolower($groupLabels[$group] ?? $group) }} website.
                </x-slot>

                <div class="settings-grid">

                    @foreach ($settings as $setting)
                    <div class="setting-field {{ in_array($setting->type, ['textarea', 'image']) ? 'setting-field--wide' : '' }}">

                        <label class="setting-label">
                            {{ $setting->label }}
                        </label>

                        @if ($setting->type === 'image')

                        @if (isset($images[$setting->key]))
                        <img
                            src="{{ $images[$setting->key]->temporaryUrl() }}"
                            class="setting-preview"
                            alt="Preview gambar">
                        @elseif ($setting->value)
                        <img
                            src="{{ str_starts_with($setting->value, 'site-settings/')
                                                ? asset('storage/'.$setting->value)
                                                : asset($setting->value) }}"
                            class="setting-preview"
                            alt="{{ $setting->label }}">
                        @endif

                        <div class="setting-upload">
                            <input
                                type="file"
                                wire:model="images.{{ $setting->key }}"
                                accept=".jpg,.jpeg,.png,.webp">

                            <p class="setting-help">
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                            </p>
                        </div>

                        @error('images.'.$setting->key)
                        <p class="setting-error">{{ $message }}</p>
                        @enderror

                        @elseif ($setting->type === 'textarea')

                        <textarea
                            wire:model="values.{{ $setting->key }}"
                            rows="5"
                            class="setting-textarea"></textarea>

                        @error('values.'.$setting->key)
                        <p class="setting-error">{{ $message }}</p>
                        @enderror

                        @else

                        <input
                            type="text"
                            wire:model="values.{{ $setting->key }}"
                            class="setting-input">

                        @error('values.'.$setting->key)
                        <p class="setting-error">{{ $message }}</p>
                        @enderror

                        @endif

                    </div>
                    @endforeach

                </div>
            </x-filament::section>
            @endforeach

            <div class="settings-actions">
                <x-filament::button
                    type="submit"
                    icon="heroicon-m-check"
                    wire:loading.attr="disabled"
                    wire:target="save">
                    <span wire:loading.remove wire:target="save">
                        Simpan Pengaturan
                    </span>

                    <span wire:loading wire:target="save">
                        Menyimpan...
                    </span>
                </x-filament::button>
            </div>

        </form>
    </div>

</x-filament-panels::page>