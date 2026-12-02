<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Member;

class StructureController extends Controller
{
    public function index()
    {
        // Pengurus tingkat organisasi.
        $positions = Member::query()
            ->whereNull('division_id')
            ->where('jabatan', '!=', 'pengurus_lainnya')
            ->orderBy('urutan')
            ->get()
            ->keyBy('jabatan');

        // Pengurus lainnya dapat berjumlah lebih dari satu.
        $otherManagers = Member::query()
            ->whereNull('division_id')
            ->where('jabatan', 'pengurus_lainnya')
            ->orderBy('urutan')
            ->get();

        // Ambil setiap divisi beserta ketua divisinya saja.
        $divisions = Division::query()
            ->with([
                'members' => function ($query) {
                    $query->where('jabatan', 'ketua')
                        ->orderBy('urutan');
                },
            ])
            ->orderBy('urutan')
            ->get();

        return view('public.structure.index', compact(
            'positions',
            'otherManagers',
            'divisions'
        ));
    }
}
