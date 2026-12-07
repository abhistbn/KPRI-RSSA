@extends('layouts.app')

@section('title', 'Satuan Kerja')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pengaturan.css') }}">
@endpush

@section('content')
<div class="pengaturan-page">
    <div class="pengaturan-header">
        <div>
            <h1>Satuan Kerja</h1>
        </div>

        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('pengaturan.index') }}">Pengaturan</a>
            <span>›</span>
            <span>Satuan Kerja</span>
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
            <form action="{{ route('pengaturan.satuan-kerja') }}"
                method="GET"
                class="pengaturan-search">
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama satuan kerja..."
                    aria-label="Cari satuan kerja">

                <button type="submit">Cari</button>

                @if ($search !== '')
                <a href="{{ route('pengaturan.satuan-kerja') }}">
                    Reset
                </a>
                @endif
            </form>

            <button type="button"
                class="btn-tambah-pengaturan"
                onclick="bukaModalSatuanKerja()">
                Tambah Satuan Kerja
            </button>
        </div>

        <div class="pengaturan-table-wrapper">
            <table class="pengaturan-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Satuan Kerja</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($satuanKerja as $item)
                    <tr>
                        <td>{{ $satuanKerja->firstItem() + $loop->index }}</td>
                        <td>{{ $item->nama_satuan_kerja }}</td>
                        <td>
                            <div class="pengaturan-actions">
                                <button
                                    type="button"
                                    class="btn-aksi-edit"
                                    data-satuan-kerja="{{ json_encode([
                                        'id' => $item->id,
                                        'nama_satuan_kerja' => $item->nama_satuan_kerja,
                                    ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
                                    onclick="bukaModalSatuanKerja(JSON.parse(this.dataset.satuanKerja))">
                                    Ubah
                                </button>

                                <form
                                    action="{{ route('pengaturan.satuan-kerja.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus satuan kerja ini?')">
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
                            Data satuan kerja tidak ditemukan.
                            @else
                            Belum ada data satuan kerja.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pengaturan-pagination">
            <span>
                Menampilkan {{ $satuanKerja->firstItem() ?? 0 }}
                sampai {{ $satuanKerja->lastItem() ?? 0 }}
                dari {{ $satuanKerja->total() }} data
            </span>

            {{ $satuanKerja->links() }}
        </div>
    </section>
</div>

<div id="modalSatuanKerja"
    class="pengaturan-modal"
    aria-hidden="true">
    <div class="pengaturan-modal-backdrop"
        onclick="tutupModalSatuanKerja()"></div>

    <div class="pengaturan-modal-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalSatuanKerjaTitle">
        <div class="pengaturan-modal-header">
            <h2 id="modalSatuanKerjaTitle">Tambah Satuan Kerja</h2>

            <button type="button"
                class="pengaturan-modal-close"
                aria-label="Tutup modal"
                onclick="tutupModalSatuanKerja()">
                &times;
            </button>
        </div>

        <form id="formSatuanKerja"
            method="POST"
            data-store-url="{{ route('pengaturan.satuan-kerja.store') }}"
            data-update-url="{{ url('/pengaturan/satuan-kerja') }}">
            @csrf

            <div id="methodUpdateSatuanKerja"></div>

            <div class="pengaturan-modal-body">
                <div class="form-field">
                    <label for="nama_satuan_kerja">
                        Nama Satuan Kerja <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="nama_satuan_kerja"
                        name="nama_satuan_kerja"
                        maxlength="50"
                        value="{{ old('nama_satuan_kerja') }}"
                        required>

                    @error('nama_satuan_kerja')
                    <small class="pengaturan-error-text">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="pengaturan-modal-footer">
                <button type="button"
                    class="btn-modal-batal
                    onclick=" tutupModalSatuanKerja()">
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
    id="satuan-kerja-validation-data"
    data-id="{{ old('_method') === 'PUT' ? request()->route('id') : '' }}"
    data-nama="{{ old('nama_satuan_kerja') }}"
    hidden>
</div>
@endif

<script>
    const modalSatuanKerja = document.getElementById('modalSatuanKerja');
    const formSatuanKerja = document.getElementById('formSatuanKerja');
    const methodUpdateSatuanKerja =
        document.getElementById('methodUpdateSatuanKerja');

    const urlStoreSatuanKerja = formSatuanKerja.dataset.storeUrl;
    const urlUpdateSatuanKerja = formSatuanKerja.dataset.updateUrl;

    function bukaModalSatuanKerja(data = null) {
        formSatuanKerja.reset();
        methodUpdateSatuanKerja.innerHTML = '';

        document.getElementById('nama_satuan_kerja').value =
            data?.nama_satuan_kerja ?? '';

        if (data?.id) {
            document.getElementById('modalSatuanKerjaTitle').textContent =
                'Ubah Satuan Kerja';

            formSatuanKerja.action = `${urlUpdateSatuanKerja}/${data.id}`;

            const inputMethod = document.createElement('input');
            inputMethod.type = 'hidden';
            inputMethod.name = '_method';
            inputMethod.value = 'PUT';

            methodUpdateSatuanKerja.appendChild(inputMethod);
        } else {
            document.getElementById('modalSatuanKerjaTitle').textContent =
                'Tambah Satuan Kerja';

            formSatuanKerja.action = urlStoreSatuanKerja;
        }

        modalSatuanKerja.classList.add('show');
        modalSatuanKerja.setAttribute('aria-hidden', 'false');
    }

    function tutupModalSatuanKerja() {
        modalSatuanKerja.classList.remove('show');
        modalSatuanKerja.setAttribute('aria-hidden', 'true');
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupModalSatuanKerja();
        }
    });

    const validationData =
        document.getElementById('satuan-kerja-validation-data');

    if (validationData) {
        bukaModalSatuanKerja({
            id: validationData.dataset.id || null,
            nama_satuan_kerja: validationData.dataset.nama || ''
        });
    }
</script>
@endsection