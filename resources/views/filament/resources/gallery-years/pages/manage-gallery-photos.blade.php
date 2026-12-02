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

        .gallery-clear-button {
            padding: 11px 16px;
            border: 1px solid var(--gallery-border);
            border-radius: 10px;
            background: white;
            color: #374151;
            font-size: 13px;
            cursor: pointer;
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

        .gallery-preview-item img {
            width: 100%;
            height: 125px;
            object-fit: cover;
            border-radius: 9px;
        }

        .gallery-preview-name {
            display: block;
            overflow: hidden;
            margin-top: 5px;
            color: var(--gallery-muted);
            font-size: 10px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .gallery-progress {
            margin-top: 20px;
            padding: 16px;
            border: 1px solid #c7d2fe;
            border-radius: 13px;
            background: #f8faff;
        }

        .gallery-progress-heading {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            color: #374151;
            font-size: 13px;
            font-weight: 650;
        }

        .gallery-progress-track {
            width: 100%;
            height: 10px;
            overflow: hidden;
            margin-top: 12px;
            border-radius: 20px;
            background: #e5e7eb;
        }

        .gallery-progress-bar {
            height: 100%;
            border-radius: 20px;
            background: #4f46e5;
            transition: width .2s ease;
        }

        .gallery-progress-detail {
            margin-top: 9px;
            color: var(--gallery-muted);
            font-size: 12px;
        }

        .gallery-upload-error {
            margin-top: 14px;
            padding: 12px;
            border-radius: 9px;
            background: #fef2f2;
            color: #dc2626;
            font-size: 13px;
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

        [x-cloak] {
            display: none !important;
        }

        @media (max-width: 768px) {
            .gallery-preview-grid,
            .gallery-photo-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .gallery-preview-item img {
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

        .dark .gallery-manager .gallery-clear-button {
            background: #1f2937;
            border-color: #374151;
            color: #f9fafb;
        }

        .dark .gallery-manager .gallery-progress {
            background: #1f2937;
            border-color: #4338ca;
        }

        .dark .gallery-manager .gallery-progress-heading {
            color: #f9fafb;
        }
    </style>

    <div
        class="gallery-manager"
        x-data="galleryUploader"
    >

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
                Pilih beberapa foto sekaligus dari perangkat.
                Sistem akan mengunggah maksimal 10 foto dalam setiap batch.
            </p>

            <input
                id="gallery-file-input"
                x-ref="fileInput"
                class="gallery-file-input"
                type="file"
                multiple
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                x-on:change="selectFiles($event)"
                x-bind:disabled="uploading"
            >

            <label
                for="gallery-file-input"
                class="gallery-dropzone"
                x-bind:style="uploading ? 'opacity:.5;cursor:not-allowed' : ''"
            >
                <div class="gallery-folder-icon">📷</div>
                <strong>Pilih Foto Dokumentasi</strong>
                <span>JPG, JPEG, PNG, WEBP · Maksimal 25 MB per foto</span>
                <span>Pilih banyak foto sekaligus, maksimal 10 foto per batch</span>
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
            <div
                class="gallery-preview"
                x-show="selectedFiles.length > 0"
                x-cloak
            >
                <strong style="font-size:14px;color:#374151">
                    <span x-text="selectedFiles.length"></span>
                    foto dipilih
                </strong>

                <p class="gallery-section-description">
                    <span x-text="totalBatches"></span>
                    batch akan diproses secara berurutan.
                </p>

                <div class="gallery-preview-grid">
                    <template
                        x-for="(item, index) in selectedFiles"
                        :key="index"
                    >
                        <div class="gallery-preview-item">
                            <img
                                :src="item.preview"
                                :alt="item.name"
                            >

                            <span
                                class="gallery-preview-name"
                                x-text="item.name"
                            ></span>

                            <span
                                class="gallery-preview-name"
                                x-text="formatSize(item.size)"
                            ></span>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Progress --}}
            <div
                class="gallery-progress"
                x-show="uploading || phase === 'Selesai' || phase === 'Terhenti'"
                x-cloak
            >
                <div class="gallery-progress-heading">
                    <span>
                        <span x-show="phase !== 'Selesai'">
                            Batch <span x-text="currentBatch"></span>
                            dari <span x-text="totalBatches"></span>
                        </span>

                        <span x-show="phase === 'Selesai'">
                            Upload selesai
                        </span>
                    </span>

                    <span x-text="overallProgress + '%'"></span>
                </div>

                <div class="gallery-progress-track">
                    <div
                        class="gallery-progress-bar"
                        :style="'width:' + overallProgress + '%'"
                    ></div>
                </div>

                <p class="gallery-progress-detail">
                    <span x-text="completedCount"></span>
                    dari <span x-text="totalFiles"></span>
                    foto berhasil disimpan.

                    <span x-show="uploading">
                        · <span x-text="phase"></span>

                        <span x-show="phase === 'Mengirim foto'">
                            (<span x-text="batchProgress"></span>%)
                        </span>
                    </span>
                </p>
            </div>

            {{-- Error --}}
            <div
                class="gallery-upload-error"
                x-show="errorMessage"
                x-cloak
                x-text="errorMessage"
            ></div>

            {{-- Tombol --}}
            <div class="gallery-upload-actions">
                <button
                    type="button"
                    class="gallery-upload-button"
                    x-on:click="startUpload()"
                    x-bind:disabled="
                        uploading ||
                        selectedFiles.length === 0 ||
                        completedCount === selectedFiles.length
                    "
                >
                    <span x-show="!uploading">
                        ☁ Mulai Upload
                    </span>

                    <span x-show="uploading">
                        Sedang Memproses...
                    </span>
                </button>

                <button
                    type="button"
                    class="gallery-clear-button"
                    x-show="selectedFiles.length > 0 && !uploading"
                    x-on:click="clearFiles()"
                >
                    Bersihkan Pilihan
                </button>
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

    @script
    <script>
        Alpine.data('galleryUploader', () => ({
            selectedFiles: [],
            completedCount: 0,
            batchProgress: 0,
            uploading: false,
            phase: '',
            errorMessage: '',

            get totalFiles() {
                return this.selectedFiles.length;
            },

            get totalBatches() {
                return Math.ceil(this.totalFiles / 10);
            },

            get currentBatch() {
                return Math.min(
                    Math.floor(this.completedCount / 10) + 1,
                    this.totalBatches
                );
            },

            get overallProgress() {
                if (!this.totalFiles) return 0;

                return Math.round(
                    (this.completedCount / this.totalFiles) * 100
                );
            },

            formatSize(bytes) {
                if (bytes >= 1024 * 1024) {
                    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
                }

                return (bytes / 1024).toFixed(0) + ' KB';
            },

            selectFiles(event) {
                if (this.uploading) return;

                this.clearFiles();

                const files = Array.from(event.target.files || []);
                const allowed = /\.(jpe?g|png|webp)$/i;
                const maxSize = 25 * 1024 * 1024;

                const invalid = files.find(file => {
                    return !allowed.test(file.name) || file.size > maxSize;
                });

                if (invalid) {
                    this.errorMessage =
                        'File "' + invalid.name +
                        '" tidak valid. Gunakan JPG, JPEG, PNG, atau WEBP dengan ukuran maksimal 25 MB.';

                    event.target.value = '';
                    return;
                }

                this.selectedFiles = files.map(file => ({
                    file: file,
                    name: file.name,
                    size: file.size,
                    preview: URL.createObjectURL(file)
                }));

                this.errorMessage = '';
                event.target.value = '';
            },

            clearFiles() {
                this.selectedFiles.forEach(item => {
                    URL.revokeObjectURL(item.preview);
                });

                this.selectedFiles = [];
                this.completedCount = 0;
                this.batchProgress = 0;
                this.phase = '';
                this.errorMessage = '';
            },

            uploadBatch(files) {
                return new Promise((resolve, reject) => {
                    this.$wire.uploadMultiple(
                        'uploads',
                        files,

                        () => resolve(),

                        () => reject(
                            new Error('Pengiriman batch gagal. Periksa koneksi dan coba lagi.')
                        ),

                        event => {
                            this.batchProgress =
                                event.detail?.progress ?? 0;
                        },

                        () => reject(
                            new Error('Pengiriman foto dibatalkan.')
                        ),

                        false
                    );
                });
            },

            async startUpload() {
                if (this.uploading || !this.selectedFiles.length) return;

                this.uploading = true;
                this.errorMessage = '';

                try {
                    while (this.completedCount < this.totalFiles) {
                        const start = this.completedCount;

                        const batch = this.selectedFiles.slice(
                            start,
                            start + 10
                        );

                        const isLastBatch =
                            start + batch.length >= this.totalFiles;

                        this.batchProgress = 0;
                        this.phase = 'Mengirim foto';

                        await this.uploadBatch(
                            batch.map(item => item.file)
                        );

                        this.phase = 'Menyimpan foto';

                        const result = await this.$wire.savePhotos(
                            isLastBatch
                        );

                        if (result !== true) {
                            throw new Error(
                                'Batch belum berhasil disimpan. Silakan periksa kembali.'
                            );
                        }

                        this.completedCount += batch.length;
                        this.batchProgress = 100;
                    }

                    this.phase = 'Selesai';

                } catch (error) {
                    this.errorMessage =
                        error?.message ||
                        'Terjadi kesalahan saat mengunggah foto.';

                    this.phase = 'Terhenti';

                } finally {
                    this.uploading = false;
                }
            }
        }));
    </script>
    @endscript

</x-filament-panels::page>