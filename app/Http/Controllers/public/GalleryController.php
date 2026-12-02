<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\GalleryYear;

class GalleryController extends Controller
{
    public function index()
    {
        $galleryYears = GalleryYear::query()
            ->whereNotNull('photos')
            ->orderByDesc('year')
            ->get();

        $photos = $galleryYears->flatMap(function ($galleryYear) {
            return collect($galleryYear->photos ?? [])
                ->map(fn ($photo) => [
                    'path' => $photo,
                    'year' => (string) $galleryYear->year,
                ]);
        })->values();

        $years = $galleryYears
            ->filter(fn ($galleryYear) => ! empty($galleryYear->photos))
            ->pluck('year')
            ->map(fn ($year) => (string) $year)
            ->values();

        return view('public.gallery.index', compact(
            'years',
            'photos'
        ));
    }
}
