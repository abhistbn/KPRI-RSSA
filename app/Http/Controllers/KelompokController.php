<?php

namespace App\Http\Controllers;

use App\Models\Kelompok;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class KelompokController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        $kelompok = Kelompok::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nama_kelompok', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('Pengaturan.kelompok', compact('kelompok', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelompok' => [
                'required',
                'string',
                'max:75',
                Rule::unique('MD_KELOMPOK', 'nama_kelompok'),
            ],
            'keterangan' => ['nullable', 'string'],
        ]);

        Kelompok::create($validated);

        return redirect()
            ->route('pengaturan.kelompok')
            ->with('success', 'Kelompok berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $dataKelompok = Kelompok::findOrFail($id);

        $validated = $request->validate([
            'nama_kelompok' => [
                'required',
                'string',
                'max:75',
                Rule::unique('MD_KELOMPOK', 'nama_kelompok')
                    ->ignore($dataKelompok->id, 'id'),
            ],
            'keterangan' => ['nullable', 'string'],
        ]);

        $dataKelompok->update($validated);

        return redirect()
            ->route('pengaturan.kelompok')
            ->with('success', 'Kelompok berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dataKelompok = Kelompok::findOrFail($id);

        $sedangDigunakan = DB::table('MD_ANGGOTA')
            ->where('id_kelompok', (string) $dataKelompok->id)
            ->exists();

        if ($sedangDigunakan) {
            return redirect()
                ->route('pengaturan.kelompok')
                ->with(
                    'error',
                    'Kelompok tidak dapat dihapus karena masih digunakan oleh data anggota.'
                );
        }

        $dataKelompok->delete();

        return redirect()
            ->route('pengaturan.kelompok')
            ->with('success', 'Kelompok berhasil dihapus.');
    }
}