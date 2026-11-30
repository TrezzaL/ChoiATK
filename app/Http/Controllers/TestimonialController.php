<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'       => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:100',
            'rating'     => 'required|integer|min:1|max:5',
            'pesan'      => 'required|string|min:5|max:400',
        ], [
            'nama.required'   => 'Nama Anda wajib diisi.',
            'rating.required' => 'Pilih rating bintang terlebih dahulu.',
            'pesan.required'  => 'Tulis ulasan/testimoni Anda.',
            'pesan.min'       => 'Testimoni minimal 5 karakter.',
        ]);

        Testimonial::create([
            'nama'       => strip_tags($validated['nama']),
            'keterangan' => $validated['keterangan'] ? strip_tags($validated['keterangan']) : 'Pelanggan Rizal Cell',
            'rating'     => (int) $validated['rating'],
            'pesan'      => strip_tags($validated['pesan']),
            'is_tampil'  => true,
        ]);

        return redirect()
            ->to(route('landing') . '#testimoni')
            ->with('testimonial_success', 'Terima kasih! Testimoni Anda sudah tampil di halaman Rizal Cell.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return redirect()
            ->to(route('landing') . '#testimoni')
            ->with('testimonial_success', 'Testimoni berhasil dihapus.');
    }
}
