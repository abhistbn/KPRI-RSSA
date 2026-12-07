<?php

namespace App\Http\Controllers;

use App\Models\SatuanKerja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class SatuanKerjaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        $satuanKerja = SatuanKerja::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nama_satuan_kerja', 'like', "%{$search}%");
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view(
            'Pengaturan.satuan-kerja',
            compact('satuanKerja', 'search')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_satuan_kerja' => [
                'required',
                'string',
                'max:50',
                Rule::unique('MD_SATUAN_KERJA', 'nama_satuan_kerja'),
            ],
        ]);

        SatuanKerja::create($validated);

        return redirect()
            ->route('pengaturan.satuan-kerja')
            ->with('success', 'Satuan kerja berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $dataSatuanKerja = SatuanKerja::findOrFail($id);

        $validated = $request->validate([
            'nama_satuan_kerja' => [
                'required',
                'string',
                'max:50',
                Rule::unique('MD_SATUAN_KERJA', 'nama_satuan_kerja')
                    ->ignore($dataSatuanKerja->id, 'id'),
            ],
        ]);

        $dataSatuanKerja->update($validated);

        return redirect()
            ->route('pengaturan.satuan-kerja')
            ->with('success', 'Satuan kerja berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dataSatuanKerja = SatuanKerja::findOrFail($id);

        $sedangDigunakan = DB::table('MD_ANGGOTA')
            ->where('satuan_kerja', (string) $dataSatuanKerja->id)
            ->exists();

        if ($sedangDigunakan) {
            return redirect()
                ->route('pengaturan.satuan-kerja')
                ->with(
                    'error',
                    'Satuan kerja tidak dapat dihapus karena masih digunakan oleh data anggota.'
                );
        }

        $dataSatuanKerja->delete();

        return redirect()
            ->route('pengaturan.satuan-kerja')
            ->with('success', 'Satuan kerja berhasil dihapus.');
    }
}
