<?php

namespace App\Http\Controllers;

use App\Models\GolonganPegawai;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class GolonganPegawaiController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        $golonganPegawai = GolonganPegawai::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('golongan_pegawai', 'like', "%{$search}%");
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view(
            'Pengaturan.golongan-pegawai',
            compact('golonganPegawai', 'search')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'golongan_pegawai' => [
                'required',
                'string',
                'max:50',
                Rule::unique('MD_GOLONGAN_PEGAWAI', 'golongan_pegawai'),
            ],
        ]);

        GolonganPegawai::create($validated);

        return redirect()
            ->route('pengaturan.golongan-pegawai')
            ->with('success', 'Golongan pegawai berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $golongan = GolonganPegawai::findOrFail($id);

        $validated = $request->validate([
            'golongan_pegawai' => [
                'required',
                'string',
                'max:50',
                Rule::unique(
                    'MD_GOLONGAN_PEGAWAI',
                    'golongan_pegawai'
                )->ignore($golongan->id, 'id'),
            ],
        ]);

        $golongan->update($validated);

        return redirect()
            ->route('pengaturan.golongan-pegawai')
            ->with('success', 'Golongan pegawai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $golongan = GolonganPegawai::findOrFail($id);

        $sedangDigunakan = DB::table('MD_ANGGOTA')
            ->where('id_golongan', $golongan->id)
            ->exists();

        if ($sedangDigunakan) {
            return redirect()
                ->route('pengaturan.golongan-pegawai')
                ->with(
                    'error',
                    'Golongan pegawai tidak dapat dihapus karena masih digunakan oleh data anggota.'
                );
        }

        $golongan->delete();

        return redirect()
            ->route('pengaturan.golongan-pegawai')
            ->with('success', 'Golongan pegawai berhasil dihapus.');
    }
}
