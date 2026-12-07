<?php

namespace App\Http\Controllers;

use App\Models\MasterTransaksi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class PengaturanTransaksiController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        $jenisTransaksi = MasterTransaksi::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('keterangan', 'like', "%{$search}%");
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view(
            'Pengaturan.jenis-transaksi',
            compact('jenisTransaksi', 'search')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'keterangan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('TR_MASTER_TRANSAKSI', 'keterangan'),
            ],
        ]);

        MasterTransaksi::create($validated);

        return redirect()
            ->route('pengaturan.jenis-transaksi')
            ->with('success', 'Jenis transaksi berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $dataTransaksi = MasterTransaksi::findOrFail($id);

        $validated = $request->validate([
            'keterangan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('TR_MASTER_TRANSAKSI', 'keterangan')
                    ->ignore($dataTransaksi->id, 'id'),
            ],
        ]);

        $dataTransaksi->update($validated);

        return redirect()
            ->route('pengaturan.jenis-transaksi')
            ->with('success', 'Jenis transaksi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $dataTransaksi = MasterTransaksi::findOrFail($id);

        $sedangDigunakan = DB::table('TR_MASTER_TRANSAKSI_DETAIL')
            ->where('id_master_transaksi', $dataTransaksi->id)
            ->exists();

        if ($sedangDigunakan) {
            return redirect()
                ->route('pengaturan.jenis-transaksi')
                ->with(
                    'error',
                    'Jenis transaksi tidak dapat dihapus karena masih digunakan pada detail transaksi.'
                );
        }

        $dataTransaksi->delete();

        return redirect()
            ->route('pengaturan.jenis-transaksi')
            ->with('success', 'Jenis transaksi berhasil dihapus.');
    }
}
