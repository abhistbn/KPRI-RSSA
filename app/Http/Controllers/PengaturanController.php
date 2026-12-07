<?php

namespace App\Http\Controllers;

use App\Models\StatusAnggota;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class PengaturanController extends Controller
{
    /**
     * Menampilkan daftar status anggota dan pencarian.
     */
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        $statusAnggota = StatusAnggota::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_prefiks', 'like', "%{$search}%")
                        ->orWhere('status_anggota', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('Pengaturan.status-anggota', compact(
            'statusAnggota',
            'search'
        ));
    }

    /**
     * Menyimpan status anggota baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_prefiks' => [
                'required',
                'string',
                'max:5',
                Rule::unique('MD_STATUS_ANGGOTA', 'kode_prefiks'),
            ],
            'status_anggota' => [
                'required',
                'string',
                'max:75',
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
        ]);

        StatusAnggota::create($validated);

        return redirect()
            ->route('pengaturan.status-anggota')
            ->with('success', 'Status anggota berhasil ditambahkan.');
    }

    /**
     * Memperbarui status anggota.
     */
    public function update(Request $request, $id)
    {
        $status = StatusAnggota::findOrFail($id);

        $validated = $request->validate([
            'kode_prefiks' => [
                'required',
                'string',
                'max:5',
                Rule::unique('MD_STATUS_ANGGOTA', 'kode_prefiks')
                    ->ignore($status->id, 'id'),
            ],
            'status_anggota' => [
                'required',
                'string',
                'max:75',
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
        ]);

        $status->update($validated);

        return redirect()
            ->route('pengaturan.status-anggota')
            ->with('success', 'Status anggota berhasil diperbarui.');
    }

    /**
     * Menghapus status anggota jika belum digunakan.
     */
    public function destroy($id)
    {
        $status = StatusAnggota::findOrFail($id);

        $sedangDigunakan = DB::table('MD_ANGGOTA')
            ->where('id_status_anggota', $status->id)
            ->exists();

        if ($sedangDigunakan) {
            return redirect()
                ->route('pengaturan.status-anggota')
                ->with(
                    'error',
                    'Status anggota tidak dapat dihapus karena masih digunakan oleh data anggota.'
                );
        }

        $status->delete();

        return redirect()
            ->route('pengaturan.status-anggota')
            ->with('success', 'Status anggota berhasil dihapus.');
    }
}