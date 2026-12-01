
<x-filament-panels::page>
    <style>
        .gallery-manager {
            --gallery-primary: #4f46e5;
            --gallery-border: #e5e7eb;
            --gallery-muted: #6b7280;
            display: flex;
            flex-direction: column;
            gap: 26px;
        }

        .gallery-manager * {
            box-sizing: border-box;
        }

        .gallery-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .gallery-heading p,
        .gallery-subtitle {
            color: var(--gallery-muted);
            font-size: 14px;
            margin: 5px 0 0;
        }

        .gallery-year {
            font-size: 30px;
            font-weight: 750;
            letter-spacing: -1px;
            color: #111827;
        }

        .gallery-year-badge {
            padding: 8px 15px;
            border-radius: 30px;
            background: #eef2ff;
            color: #4338ca;
            font-size: 13px;
            font-weight: 700;
        }

        .gallery-stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .gallery-stat {
            padding: 22px;
            border: 1px solid var(--gallery-border);
            border-radius: 16px;
            background: white;
        }

        .gallery-stat-label {
            color: var(--gallery-muted);
            font-size: 13px;
            font-weight: 500;
        }

        .gallery-stat-value {
            margin-top: 8px;
            color: #111827;
            font-size: 29px;
            font-weight: 750;
        }

        .gallery-upload-card {
            padding: 26px;
            border: 1px solid var(--gallery-border);
            border-radius: 18px;
            background: white;
        }

        .gallery-section-title {
            color: #111827;
            font-size: 18px;
            font-weight: 700;
        }

        .gallery-section-description {
            color: var(--gallery-muted);
            font-size: 13px;
            margin-top: 5px;
            line-height: 1.6;
        }

        .gallery-dropzone {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 22px;
            padding: 36px 20px;
            border: 2px dashed #c7d2fe;
            border-radius: 15px;
            background: #f8faff;
            text-align: center;
            cursor: pointer;
            transition: .2s ease;
        }

        .gallery-dropzone:hover {
            border-color: var(--gallery-primary);
            background: #eef2ff;
        }

        .gallery-folder-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 54px;
            height: 54px;
            border-radius: 15px;
            background: #e0e7ff;
            color: #4338ca;
            font-size: 25px;
        }

        .gallery-dropzone strong {
            color: #1f2937;
            font-size: 15px;
        }

        .gallery-dropzone span {
            color: var(--gallery-muted);
            font-size: 12px;
        }

        .gallery-file-input {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%);
        }

        .gallery-file-input:focus-visible + .gallery-dropzone {
            outline: 3px solid #a5b4fc;
        }

        .gallery-upload-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .gallery-upload-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 19px;
            border: 0;
            border-radius: 10px;
            background: var(--gallery-primary);
            color: white;
            font-size: 13px;
            font-weight: 650;
            cursor: pointer;
            transition: .2s ease;
        }

        .gallery-upload-button:hover:not(:disabled) {
            background: #4338ca;
        }

        .gallery-upload-button:disabled {
            cursor: not-allowed;
            opacity: .45;
        }

        .gallery-preview {
            margin-top: 20px;
            padding: 16px;
            border: 1px solid var(--gallery-border);
            border-radius: 13px;
            background: #fafafa;
        }

        .gallery-preview-grid,
        .gallery-photo-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 13px;
            margin-top: 14px;
        }

        .gallery-preview img {
            width: 100%;
            height: 125px;
            object-fit: cover;
            border-radius: 9px;
        }

        .gallery-photo-card {
            overflow: hidden;
            border: 1px solid var(--gallery-border);
            border-radius: 13px;
            background: white;
        }

        .gallery-photo-card img {
            display: block;
            width: 100%;
            height: 175px;
            object-fit: cover;
        }

        .gallery-photo-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 11px;
        }

        .gallery-photo-name {
            overflow: hidden;
            color: #6b7280;
            font-size: 11px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .gallery-delete-button {
            flex-shrink: 0;
            border: 0;
            border-radius: 7px;
            padding: 7px 9px;
            background: #fef2f2;
            color: #dc2626;
            cursor: pointer;
        }

        .gallery-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 55px 20px;
            border: 1px dashed #d1d5db;
            border-radius: 15px;
            background: #fafafa;
            text-align: center;
        }

        .gallery-empty-icon {
            margin-bottom: 12px;
            color: #9ca3af;
            font-size: 34px;
        }

        .gallery-empty strong {
            color: #374151;
            font-size: 14px;
        }

        .gallery-empty p {
            margin-top: 5px;
            color: var(--gallery-muted);
            font-size: 12px;
        }

        .gallery-loading {
            color: #6366f1;
            font-size: 13px;
        }

        [x-cloak] {
            display: none !important;
        }

        @media (max-width: 768px) {
            .gallery-preview-grid,
            .gallery-photo-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .gallery-preview img {
                height: 110px;
            }

            .gallery-photo-card img {
                height: 140px;
            }

            .gallery-upload-card {
                padding: 18px;
            }
        }

        @media (max-width: 420px) {
            .gallery-stats {
                grid-template-columns: 1fr;
            }

            .gallery-year {
                font-size: 25px;
            }
        }

        .dark .gallery-manager .gallery-stat,
        .dark .gallery-manager .gallery-upload-card,
        .dark .gallery-manager .gallery-photo-card {
            background: #111827;
            border-color: #374151;
        }

        .dark .gallery-manager .gallery-year,
        .dark .gallery-manager .gallery-stat-value,
        .dark .gallery-manager .gallery-section-title,
        .dark .gallery-manager .gallery-photo-name {
            color: #f9fafb;
        }

        .dark .gallery-manager .gallery-dropzone,
        .dark .gallery-manager .gallery-preview,
        .dark .gallery-manager .gallery-empty {
            background: #1f2937;
            border-color: #4b5563;
        }

        .dark .gallery-manager .gallery-dropzone strong,
        .dark .gallery-manager .gallery-empty strong {
            color: #f9fafb;
        }
    </style>

    <div class="gallery-manager">

        {{-- Header --}}
        <div class="gallery-heading">
            <div>
                <div class="gallery-year">
                    Dokumentasi {{ $galleryYear->year }}
                </div>
                <p>Kelola seluruh foto dokumentasi berdasarkan tahun.</p>
            </div>

            <span class="gallery-year-badge">
                Tahun {{ $galleryYear->year }}
            </span>
        </div>

        {{-- Statistik --}}
        <div class="gallery-stats">
            <div class="gallery-stat">
                <div class="gallery-stat-label">Total Foto</div>
                <div class="gallery-stat-value">
                    {{ count($galleryYear->photos ?? []) }}
                </div>
            </div>

            <div class="gallery-stat">
                <div class="gallery-stat-label">Tahun Dokumentasi</div>
                <div class="gallery-stat-value">
                    {{ $galleryYear->year }}
                </div>
            </div>
        </div>

        {{-- Upload --}}
        <div class="gallery-upload-card">
            <div class="gallery-section-title">
                Unggah Foto Dokumentasi
            </div>

            <p class="gallery-section-description">
                Pilih satu folder yang berisi foto dokumentasi.
                Seluruh foto dalam folder akan dipilih sekaligus.
            </p>

            <input
                id="gallery-folder-input"
                class="gallery-file-input"
                type="file"
                wire:model="uploads"
                webkitdirectory
                directory
                multiple
                accept="image/jpeg,image/png,image/webp"
            >

            <label
                for="gallery-folder-input"
                class="gallery-dropzone"
            >
                <div class="gallery-folder-icon">📁</div>
                <strong>Pilih Folder Foto</strong>
                <span>JPG, PNG, WEBP · Maksimal 10 MB per foto</span>
            </label>

            @error('uploads')
                <p style="color:#dc2626;font-size:13px;margin-top:10px">
                    {{ $message }}
                </p>
            @enderror

            @error('uploads.*')
                <p style="color:#dc2626;font-size:13px;margin-top:10px">
                    {{ $message }}
                </p>
            @enderror

            {{-- Preview --}}
            @if (count($uploads))
                <div class="gallery-preview">
                    <strong style="font-size:14px;color:#374151">
                        {{ count($uploads) }} foto siap diunggah
                    </strong>

                    <div class="gallery-preview-grid">
                        @foreach ($uploads as $upload)
                            <div wire:key="preview-{{ $loop->index }}">
                                <img
                                    src="{{ $upload->temporaryUrl() }}"
                                    alt="Preview foto"
                                >
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Tombol --}}
            <div class="gallery-upload-actions">
                <button
                    type="button"
                    class="gallery-upload-button"
                    wire:click="savePhotos"
                    wire:loading.attr="disabled"
                    wire:target="savePhotos"
                    @disabled(count($uploads) === 0)
                >
                    ☁ Upload {{ count($uploads) ? count($uploads) . ' Foto' : 'Foto' }}
                </button>

                <span
                    wire:loading
                    wire:target="uploads"
                    class="gallery-loading"
                >
                    Sedang mengirim foto...
                </span>

                <span
                    wire:loading
                    wire:target="savePhotos"
                    class="gallery-loading"
                >
                    Sedang menyimpan foto...
                </span>
            </div>
        </div>

        {{-- Foto tersimpan --}}
        <div>
            <div class="gallery-section-title">
                Foto Dokumentasi
            </div>

            <p class="gallery-section-description">
                Semua foto yang tersimpan untuk tahun {{ $galleryYear->year }}.
            </p>

            @if (count($galleryYear->photos ?? []))
                <div class="gallery-photo-grid">
                    @foreach ($galleryYear->photos as $photo)
                        <div
                            wire:key="photo-{{ md5($photo) }}"
                            class="gallery-photo-card"
                        >
                            <img
                                src="{{ asset('storage/' . $photo) }}"
                                alt="Foto galeri {{ $galleryYear->year }}"
                                loading="lazy"
                            >

                            <div class="gallery-photo-footer">
                                <span class="gallery-photo-name">
                                    {{ basename($photo) }}
                                </span>

                                <button
                                    type="button"
                                    class="gallery-delete-button"
                                    wire:click="deletePhoto('{{ $photo }}')"
                                    wire:confirm="Yakin ingin menghapus foto ini?"
                                    title="Hapus foto"
                                >
                                    🗑
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="gallery-empty">
                    <div class="gallery-empty-icon">▧</div>
                    <strong>Belum ada foto dokumentasi</strong>
                    <p>Foto yang berhasil diunggah akan muncul di bagian ini.</p>
                </div>
            @endif
        </div>

    </div>
</x-filament-panels::page>
