<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::latest()->get();

        return view('admin.campaign.index', compact('campaigns'));
    }

    public function create()
    {
        return view('admin.campaign.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'platform' => 'required|string|max:255',
            'durasi' => 'required|string|max:255',
            'biaya' => 'required|numeric|min:0',
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Pastikan folder public/images tersedia
        File::ensureDirectoryExists(public_path('images'));

        // Simpan foto ke public/images
        $gambar = $request->file('gambar');
        $namaGambar = Str::uuid() . '.' . $gambar->getClientOriginalExtension();

        $gambar->move(public_path('images'), $namaGambar);

        // Simpan data campaign ke database
        Campaign::create([
            'nama_produk' => $request->nama_produk,
            'platform' => $request->platform,
            'durasi' => $request->durasi,
            'biaya' => $request->biaya,
            'gambar' => 'images/' . $namaGambar,
        ]);

        return redirect()
            ->route('admin.campaign.index')
            ->with('success', 'Campaign berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $campaign = Campaign::findOrFail($id);

        return view('admin.campaign.edit', compact('campaign'));
    }

    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'platform' => 'required|string|max:255',
            'durasi' => 'required|string|max:255',
            'biaya' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'nama_produk',
            'platform',
            'durasi',
            'biaya',
        ]);

        if ($request->hasFile('gambar')) {
            File::ensureDirectoryExists(public_path('images'));

            $gambar = $request->file('gambar');
            $namaGambar = Str::uuid() . '.' . $gambar->getClientOriginalExtension();

            $gambar->move(public_path('images'), $namaGambar);

            // Hapus foto lama jika berada di public/
            $fotoLama = public_path($campaign->gambar);

            if (str_starts_with($campaign->gambar, 'images/') && File::exists($fotoLama)) {
                File::delete($fotoLama);
            }

            $data['gambar'] = 'images/' . $namaGambar;
        }

        $campaign->update($data);

        return redirect()
            ->route('admin.campaign.index')
            ->with('success', 'Campaign berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $campaign = Campaign::findOrFail($id);

        $foto = public_path($campaign->gambar);

        if (str_starts_with($campaign->gambar, 'images/') && File::exists($foto)) {
            File::delete($foto);
        }

        $campaign->delete();

        return redirect()
            ->route('admin.campaign.index')
            ->with('success', 'Campaign berhasil dihapus!');
    }
}
