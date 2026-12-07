<?php

namespace App\Http\Controllers;

use App\Models\KodeRekening;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KodeRekeningController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        $kodeRekening = KodeRekening::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('kode_rekening', 'like', "%{$search}%")
                        ->orWhere('nama_rekening', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view(
            'Pengaturan.kode-rekening',
            compact('kodeRekening', 'search')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_rekening' => [
                'required',
                'string',
                'max:50',
                Rule::unique('MD_KODE_REKENING', 'kode_rekening'),
            ],
            'nama_rekening' => [
                'required',
                'string',
                'max:100',
            ],
            'keterangan' => ['nullable', 'string'],
        ]);

        KodeRekening::create($validated);

        return redirect()
            ->route('pengaturan.kode-rekening')
            ->with('success', 'Kode rekening berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $dataRekening = KodeRekening::findOrFail($id);

        $validated = $request->validate([
            'kode_rekening' => [
                'required',
                'string',
                'max:50',
                Rule::unique('MD_KODE_REKENING', 'kode_rekening')
                    ->ignore($dataRekening->id, 'id'),
            ],
            'nama_rekening' => [
                'required',
                'string',
                'max:100',
            ],
            'keterangan' => ['nullable', 'string'],
        ]);

        $dataRekening->update($validated);

        return redirect()
            ->route('pengaturan.kode-rekening')
            ->with('success', 'Kode rekening berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dataRekening = KodeRekening::findOrFail($id);

        $dataRekening->delete();

        return redirect()
            ->route('pengaturan.kode-rekening')
            ->with('success', 'Kode rekening berhasil dihapus.');
    }
}
