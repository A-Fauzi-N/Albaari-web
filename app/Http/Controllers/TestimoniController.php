<?php

namespace App\Http\Controllers;

use App\Models\Testimoni;
use Illuminate\Http\Request;

class TestimoniController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'jabatan' => 'required|string|max:100',
            'isi'     => 'required|string|min:20|max:500',
            'rating'  => 'required|integer|min:1|max:5',
            'foto'    => 'nullable|image|max:1024',
        ]);

        $data = [
            'nama'      => auth()->user()->name,
            'jabatan'   => $request->jabatan,
            'isi'       => $request->isi,
            'rating'    => $request->rating,
            'is_active' => false, // pending moderasi admin
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('testimoni', 'public');
        }

        Testimoni::create($data);

        return redirect()->route('testimonial')
            ->with('success', 'Terima kasih! Testimoni Anda sedang menunggu persetujuan admin.');
    }
}