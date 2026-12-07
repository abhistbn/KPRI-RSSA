@extends('layouts.app')

@section('title', 'Kelompok')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pengaturan.css') }}">
@endpush

@section('content')
<div class="pengaturan-page">
    <div class="pengaturan-header">
        <div>
            <h1>Kelompok</h1>
        </div>

        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('pengaturan.index') }}">Pengaturan</a>
            <span>›</span>
            <span>Kelompok</span>
        </nav>
    </div>

    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    <section class="pengaturan-card">
        <div class="pengaturan-toolbar">
            <form action="{{ route('pengaturan.kelompok') }}"
                method="GET"
                class="pengaturan-search">
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama atau keterangan kelompok..."
                    aria-label="Cari kelompok">

                <button type="submit">Cari</button>

                @if ($search !== '')
                <a href="{{ route('pengaturan.kelompok') }}">
                    Reset
                </a>
                @endif
            </form>

            <button type="button"
                class="btn-tambah-pengaturan"
                onclick="bukaModalKelompok()">
                Tambah Kelompok
            </button>
        </div>

        <div class="pengaturan-table-wrapper">
            <table class="pengaturan-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kelompok</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kelompok as $item)
                    <tr>
                        <td>{{ $kelompok->firstItem() + $loop->index }}</td>
                        <td>{{ $item->nama_kelompok ?: '-' }}</td>
                        <td>{{ $item->keterangan ?: '-' }}</td>
                        <td>
                            <div class="pengaturan-actions">
                                <button
                                    type="button"
                                    class="btn-aksi-edit"
                                    data-kelompok="{{ json_encode([
                                        'id' => $item->id,
                                        'nama_kelompok' => $item->nama_kelompok,
                                        'keterangan' => $item->keterangan,
                                    ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
                                    onclick="bukaModalKelompok(JSON.parse(this.dataset.kelompok))">
                                    Ubah
                                </button>

                                <form
                                    action="{{ route('pengaturan.kelompok.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus kelompok ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn-aksi-hapus">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="pengaturan-empty">
                            @if ($search !== '')
                            Data kelompok tidak ditemukan.
                            @else
                            Belum ada data kelompok.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pengaturan-pagination">
            <span>
                Menampilkan {{ $kelompok->firstItem() ?? 0 }}
                sampai {{ $kelompok->lastItem() ?? 0 }}
                dari {{ $kelompok->total() }} data
            </span>
            {{ $kelompok->links() }}
        </div>
    </section>
</div>

<div id="modalKelompok"
    class="pengaturan-modal"
    aria-hidden="true">
    <div class="pengaturan-modal-backdrop"
        onclick="tutupModalKelompok()"></div>

    <div class="pengaturan-modal-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalKelompokTitle">
        <div class="pengaturan-modal-header">
            <h2 id="modalKelompokTitle">Tambah Kelompok</h2>

            <button type="button"
                class="pengaturan-modal-close"
                aria-label="Tutup modal"
                onclick="tutupModalKelompok()">
                &times;
            </button>
        </div>

        <form id="formKelompok"
            method="POST"
            data-store-url="{{ route('pengaturan.kelompok.store') }}"
            data-update-url="{{ url('/pengaturan/kelompok') }}">
            @csrf

            <div id="methodUpdateKelompok"></div>

            <div class="pengaturan-modal-body">
                <div class="form-field">
                    <label for="nama_kelompok">Nama Kelompok <span>*</span></label>
                    <input
                        type="text"
                        id="nama_kelompok"
                        name="nama_kelompok"
                        maxlength="75"
                        value="{{ old('nama_kelompok') }}"
                        required>

                    @error('nama_kelompok')
                    <small class="pengaturan-error-text">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="keterangan">Keterangan</label>
                    <textarea
                        id="keterangan"
                        name="keterangan"
                        rows="3">{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                    <small class="pengaturan-error-text">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="pengaturan-modal-footer">
                <button type="button"
                    class=" btn-modal-batal"
                    onclick="tutupModalKelompok()">
                    Batal
                </button>

                <button type="submit"
                    class="btn-modal-simpan">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@if ($errors->any())
<div
    id="kelompok-validation-data"
    data-id="{{ old('_method') === 'PUT' ? request()->route('id') : '' }}"
    data-nama="{{ old('nama_kelompok') }}"
    data-keterangan="{{ old('keterangan') }}"
    hidden>
</div>
@endif

<script>
    const modalKelompok = document.getElementById('modalKelompok');
    const formKelompok = document.getElementById('formKelompok');
    const methodUpdateKelompok = document.getElementById('methodUpdateKelompok');

    const urlStoreKelompok = formKelompok.dataset.storeUrl;
    const urlUpdateKelompok = formKelompok.dataset.updateUrl;

    function bukaModalKelompok(data = null) {
        formKelompok.reset();
        methodUpdateKelompok.innerHTML = '';

        document.getElementById('nama_kelompok').value =
            data?.nama_kelompok ?? '';
        document.getElementById('keterangan').value =
            data?.keterangan ?? '';

        if (data?.id) {
            document.getElementById('modalKelompokTitle').textContent =
                'Ubah Kelompok';

            formKelompok.action = `${urlUpdateKelompok}/${data.id}`;

            const inputMethod = document.createElement('input');
            inputMethod.type = 'hidden';
            inputMethod.name = '_method';
            inputMethod.value = 'PUT';

            methodUpdateKelompok.appendChild(inputMethod);
        } else {
            document.getElementById('modalKelompokTitle').textContent =
                'Tambah Kelompok';

            formKelompok.action = urlStoreKelompok;
        }

        modalKelompok.classList.add('show');
        modalKelompok.setAttribute('aria-hidden', 'false');
    }

    function tutupModalKelompok() {
        modalKelompok.classList.remove('show');
        modalKelompok.setAttribute('aria-hidden', 'true');
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupModalKelompok();
        }
    });

    const validationData = document.getElementById('kelompok-validation-data');

    if (validationData) {
        const id = validationData.dataset.id;

        bukaModalKelompok({
            id: id || null,
            nama_kelompok: validationData.dataset.nama || '',
            keterangan: validationData.dataset.keterangan || ''
        });
    }
</script>
@endsection