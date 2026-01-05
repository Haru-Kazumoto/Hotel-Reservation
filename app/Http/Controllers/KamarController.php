<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateKamarRequest;
use App\Http\Requests\UpdateKamarRequest;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KamarController extends Controller
{
    public function index()
    {
        return view('kamar.index', [
            'daftar_kamar' => Kamar::latest()->get()
        ]);
    }

    public function create()
    {
        return view('kamar.create');
    }

    public function store(CreateKamarRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('gambar_kamar')) {
            $namaKamar = Str::slug($data['nama']);

            $extension = $request->file('gambar_kamar')->getClientOriginalExtension();

            $filename = 'kamar-' . $namaKamar . '-' . time() . '.' . $extension;

            $path = $request->file('gambar_kamar')
                ->storeAs('kamar', $filename, 'public');
        }

        Kamar::create([
            'nama'         => $data['nama'],
            'harga'        => $data['harga'],
            'fasilitas'    => $data['fasilitas'],
            'kode_kamar'   => $data['kode_kamar'],
            'gambar_kamar' => $path ?? null,
            'tersedia'     => true,
        ]);

        return redirect()->route('kamar.index');
    }

    public function edit(int $id)
    {
        return view('kamar.edit', [
            'data_kamar' => Kamar::find($id)
        ]);
    }

    public function update(UpdateKamarRequest $request, int $id)
    {
        $kamar = Kamar::findOrFail($id);

        $validated = $request->validated();

        // Jika upload gambar baru
        if ($request->hasFile('gambar_kamar')) {

            // hapus gambar lama
            if ($kamar->gambar_kamar && Storage::exists($kamar->gambar_kamar)) {
                Storage::delete($kamar->gambar_kamar);
            }

            $slugNama = Str::slug($validated['nama']);
            $unique   = time() . '-' . Str::random(5);
            $ext      = $request->file('gambar_kamar')->getClientOriginalExtension();

            $filename = "kamar-{$slugNama}-{$unique}.{$ext}";

            $path = $request->file('gambar_kamar')
                ->storeAs('kamar', $filename, 'public');

            $validated['gambar_kamar'] = $path;
        }

        $kamar->update($validated);

        return redirect()
            ->route('kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui');
    }

    public function delete(int $id)
    {
        Kamar::where('id', $id)->delete();

        return back()->with('success', 'Data kamar dihapus');
    }
}
