@extends('layouts.app')

@section('title', 'Jenis Transaksi')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pengaturan.css') }}">
@endpush

@section('content')
<div class="pengaturan-page">
    <div class="pengaturan-header">
        <div>
            <h1>Pengaturan</h1>
        </div>

        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('pengaturan.index') }}">Pengaturan</a>
            <span>›</span>
            <span>Jenis Transaksi</span>
        </nav>
    </div>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <section class="pengaturan-card">
        <div class="pengaturan-toolbar">
            <form action="{{ route('pengaturan.jenis-transaksi') }}"
                method="GET"
                class="pengaturan-search">
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama jenis transaksi..."
                    aria-label="Cari jenis transaksi">

                <button type="submit">Cari</button>

                @if ($search !== '')
                <a href="{{ route('pengaturan.jenis-transaksi') }}">
                    Reset
                </a>
                @endif
            </form>

            <button type="button"
                class="btn-tambah-pengaturan"
                onclick="bukaModalJenisTransaksi()">
                Tambah Jenis Transaksi
            </button>
        </div>

        <div class="pengaturan-table-wrapper">
            <table class="pengaturan-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Jenis Transaksi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($jenisTransaksi as $item)
                    <tr>
                        <td>{{ $jenisTransaksi->firstItem() + $loop->index }}</td>
                        <td>{{ $item->keterangan ?: '-' }}</td>
                        <td>
                            <div class="pengaturan-actions">
                                <button
                                    type="button"
                                    class="btn-aksi-edit"
                                    data-transaksi="{{ json_encode([
                                        'id' => $item->id,
                                        'keterangan' => $item->keterangan,
                                    ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
                                    onclick="bukaModalJenisTransaksi(JSON.parse(this.dataset.transaksi))">
                                    Ubah
                                </button>

                                <form
                                    action="{{ route('pengaturan.jenis-transaksi.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus jenis transaksi ini?')">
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
                        <td colspan="3" class="pengaturan-empty">
                            @if ($search !== '')
                            Jenis transaksi tidak ditemukan.
                            @else
                            Belum ada data jenis transaksi.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pengaturan-pagination">
            <span>
                Menampilkan {{ $jenisTransaksi->firstItem() ?? 0 }}
                sampai {{ $jenisTransaksi->lastItem() ?? 0 }}
                dari {{ $jenisTransaksi->total() }} data
            </span>
            {{ $jenisTransaksi->links() }}
        </div>
    </section>
</div>

<div id="modalJenisTransaksi"
    class="pengaturan-modal"
    aria-hidden="true">
    <div class="pengaturan-modal-backdrop"
        onclick="tutupModalJenisTransaksi()"></div>

    <div class="pengaturan-modal-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalJenisTransaksiTitle">
        <div class="pengaturan-modal-header">
            <h2 id="modalJenisTransaksiTitle">Tambah Jenis Transaksi</h2>

            <button type="button"
                class="pengaturan-modal-close"
                aria-label="Tutup modal"
                onclick="tutupModalJenisTransaksi()">
                &times;
            </button>
        </div>

        <form id="formJenisTransaksi"
            method="POST"
            data-store-url="{{ route('pengaturan.jenis-transaksi.store') }}"
            data-update-url="{{ url('/pengaturan/jenis-transaksi') }}">
            @csrf

            <div id="methodUpdateJenisTransaksi"></div>

            <div class="pengaturan-modal-body">
                <div class="form-field">
                    <label for="keterangan">
                        Nama Jenis Transaksi <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="keterangan"
                        name="keterangan"
                        maxlength="100"
                        value="{{ old('keterangan') }}"
                        required>

                    @error('keterangan')
                    <small class="pengaturan-error-text">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="pengaturan-modal-footer">
                <button type="button"
                    class="btn-modal-batal"
                    onclick="tutupModalJenisTransaksi()">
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
    id="jenis-transaksi-validation-data"
    data-id="{{ old('_method') === 'PUT' ? request()->route('id') : '' }}"
    data-keterangan="{{ old('keterangan') }}"
    hidden>
</div>
@endif

<script>
    const modalJenisTransaksi =
        document.getElementById('modalJenisTransaksi');

    const formJenisTransaksi =
        document.getElementById('formJenisTransaksi');

    const methodUpdateJenisTransaksi =
        document.getElementById('methodUpdateJenisTransaksi');

    const urlStoreJenisTransaksi = formJenisTransaksi.dataset.storeUrl;
    const urlUpdateJenisTransaksi = formJenisTransaksi.dataset.updateUrl;

    function bukaModalJenisTransaksi(data = null) {
        formJenisTransaksi.reset();
        methodUpdateJenisTransaksi.innerHTML = '';

        document.getElementById('keterangan').value =
            data?.keterangan ?? '';

        if (data?.id) {
            document.getElementById('modalJenisTransaksiTitle').textContent =
                'Ubah Jenis Transaksi';

            formJenisTransaksi.action =
                `${urlUpdateJenisTransaksi}/${data.id}`;

            const inputMethod = document.createElement('input');
            inputMethod.type = 'hidden';
            inputMethod.name = '_method';
            inputMethod.value = 'PUT';

            methodUpdateJenisTransaksi.appendChild(inputMethod);
        } else {
            document.getElementById('modalJenisTransaksiTitle').textContent =
                'Tambah Jenis Transaksi';

            formJenisTransaksi.action = urlStoreJenisTransaksi;
        }

        modalJenisTransaksi.classList.add('show');
        modalJenisTransaksi.setAttribute('aria-hidden', 'false');
    }

    function tutupModalJenisTransaksi() {
        modalJenisTransaksi.classList.remove('show');
        modalJenisTransaksi.setAttribute('aria-hidden', 'true');
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupModalJenisTransaksi();
        }
    });

    const validationData =
        document.getElementById('jenis-transaksi-validation-data');

    if (validationData) {
        bukaModalJenisTransaksi({
            id: validationData.dataset.id || null,
            keterangan: validationData.dataset.keterangan || ''
        });
    }
</script>
@endsection