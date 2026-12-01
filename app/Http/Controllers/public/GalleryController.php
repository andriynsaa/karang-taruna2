<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Activity;

class GalleryController extends Controller
{
    public function index()
    {
        $activities = Activity::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->whereNotNull('galeri')
            ->orderByDesc('tanggal')
            ->get();

        $photos = $activities->flatMap(function ($activity) {
            return collect($activity->galeri ?? [])
                ->take(10)
                ->map(fn ($photo) => [
                    'path' => $photo,
                    'judul' => $activity->judul,
                    'tanggal' => $activity->tanggal->translatedFormat('d F Y'),
                    'year' => $activity->tanggal->format('Y'),
                    'slug' => $activity->slug,
                ]);
        })->values();

        $years = $photos
            ->pluck('year')
            ->unique()
            ->sortDesc()
            ->values();

        return view('public.gallery.index', compact(
            'years',
            'photos'
        ));
    }
}
