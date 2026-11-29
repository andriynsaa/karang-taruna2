<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use BackedEnum;

class WebsiteSettings extends Page
{
    use WithFileUploads;

    protected string $view = 'filament.pages.website-settings';

    protected static ?string $navigationLabel = 'Pengaturan Website';

    protected static ?string $title = 'Pengaturan Website';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?int $navigationSort = 2;

    public array $values = [];

    public array $images = [];

    public function mount(): void
    {
        $settings = SiteSetting::all();

        foreach ($settings as $setting) {
            if ($setting->type !== 'image') {
                $this->values[$setting->key] = $setting->value;
            }
        }
    }

    public function getSettingsGroups(): Collection
    {
        return SiteSetting::orderBy('id')
            ->get()
            ->groupBy('group');
    }

    public function save(): void
    {
        $settings = SiteSetting::all();

        $rules = [];

        foreach ($settings as $setting) {
            if ($setting->type === 'image') {
                $rules['images.' . $setting->key] = [
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ];
            } else {
                $rules['values.' . $setting->key] = [
                    'nullable',
                    'string',
                    'max:10000',
                ];
            }
        }

        $this->validate($rules);

        foreach ($settings as $setting) {
            $key = $setting->key;

            if ($setting->type === 'image') {
                $image = $this->images[$key] ?? null;

                if ($image) {
                    $oldValue = $setting->value;

                    $newPath = $image->store('site-settings', 'public');

                    $setting->update([
                        'value' => $newPath,
                    ]);

                    if (
                        $oldValue &&
                        str_starts_with($oldValue, 'site-settings/')
                    ) {
                        Storage::disk('public')->delete($oldValue);
                    }
                }

                continue;
            }

            $setting->update([
                'value' => $this->values[$key] ?? null,
            ]);
        }

        $this->reset('images');

        Notification::make()
            ->title('Pengaturan website berhasil disimpan.')
            ->success()
            ->send();
    }
}
