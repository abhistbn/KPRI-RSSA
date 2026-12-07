@extends('layouts.app')

@section('title', 'Kode Rekening')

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
            <span>Kode Rekening</span>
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
            <form action="{{ route('pengaturan.kode-rekening') }}"
                method="GET"
                class="pengaturan-search">
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari kode atau nama rekening..."
                    aria-label="Cari kode rekening">

                <button type="submit">Cari</button>

                @if ($search !== '')
                <a href="{{ route('pengaturan.kode-rekening') }}">
                    Reset
                </a>
                @endif
            </form>

            <button type="button"
                class="btn-tambah-pengaturan"
                onclick="bukaModalKodeRekening()">
                Tambah Kode Rekening
            </button>
        </div>

        <div class="pengaturan-table-wrapper">
            <table class="pengaturan-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Rekening</th>
                        <th>Nama Rekening</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kodeRekening as $item)
                    <tr>
                        <td>{{ $kodeRekening->firstItem() + $loop->index }}</td>
                        <td>{{ $item->kode_rekening }}</td>
                        <td>{{ $item->nama_rekening }}</td>
                        <td>{{ $item->keterangan ?: '-' }}</td>
                        <td>
                            <div class="pengaturan-actions">
                                <button
                                    type="button"
                                    class="btn-aksi-edit"
                                    data-rekening="{{ json_encode([
                                        'id' => $item->id,
                                        'kode_rekening' => $item->kode_rekening,
                                        'nama_rekening' => $item->nama_rekening,
                                        'keterangan' => $item->keterangan,
                                    ], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
                                    onclick="bukaModalKodeRekening(JSON.parse(this.dataset.rekening))">
                                    Ubah
                                </button>

                                <form
                                    action="{{ route('pengaturan.kode-rekening.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus kode rekening ini?')">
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
                        <td colspan="5" class="pengaturan-empty">
                            @if ($search !== '')
                            Data kode rekening tidak ditemukan.
                            @else
                            Belum ada data kode rekening.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pengaturan-pagination">
            <span>
                Menampilkan {{ $kodeRekening->firstItem() ?? 0 }}
                sampai {{ $kodeRekening->lastItem() ?? 0 }}
                dari {{ $kodeRekening->total() }} data
            </span>
            {{ $kodeRekening->links() }}
        </div>
    </section>
</div>

<div id="modalKodeRekening"
    class="pengaturan-modal"
    aria-hidden="true">
    <div class="pengaturan-modal-backdrop"
        onclick="tutupModalKodeRekening()"></div>

    <div class="pengaturan-modal-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalKodeRekeningTitle">
        <div class="pengaturan-modal-header">
            <h2 id="modalKodeRekeningTitle">Tambah Kode Rekening</h2>

            <button type="button"
                class="pengaturan-modal-close"
                aria-label="Tutup modal"
                onclick="tutupModalKodeRekening()">
                &times;
            </button>
        </div>

        <form id="formKodeRekening"
            method="POST"
            data-store-url="{{ route('pengaturan.kode-rekening.store') }}"
            data-update-url="{{ url('/pengaturan/kode-rekening') }}">
            @csrf

            <div id="methodUpdateKodeRekening"></div>

            <div class="pengaturan-modal-body">
                <div class="form-field">
                    <label for="kode_rekening">
                        Kode Rekening <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="kode_rekening"
                        name="kode_rekening"
                        maxlength="50"
                        value="{{ old('kode_rekening') }}"
                        required>

                    @error('kode_rekening')
                    <small class="pengaturan-error-text">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="nama_rekening">
                        Nama Rekening <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="nama_rekening"
                        name="nama_rekening"
                        maxlength="100"
                        value="{{ old('nama_rekening') }}"
                        required>

                    @error('nama_rekening')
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
                    class="btn-modal-batal"
                    onclick="tutupModalKodeRekening()">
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
    id="kode-rekening-validation-data"
    data-id="{{ old('_method') === 'PUT' ? request()->route('id') : '' }}"
    data-kode="{{ old('kode_rekening') }}"
    data-nama="{{ old('nama_rekening') }}"
    data-keterangan="{{ old('keterangan') }}"
    hidden>
</div>
@endif

<script>
    const modalKodeRekening = document.getElementById('modalKodeRekening');
    const formKodeRekening = document.getElementById('formKodeRekening');
    const methodUpdateKodeRekening =
        document.getElementById('methodUpdateKodeRekening');

    const urlStoreKodeRekening = formKodeRekening.dataset.storeUrl;
    const urlUpdateKodeRekening = formKodeRekening.dataset.updateUrl;

    function bukaModalKodeRekening(data = null) {
        formKodeRekening.reset();
        methodUpdateKodeRekening.innerHTML = '';

        document.getElementById('kode_rekening').value =
            data?.kode_rekening ?? '';
        document.getElementById('nama_rekening').value =
            data?.nama_rekening ?? '';
        document.getElementById('keterangan').value =
            data?.keterangan ?? '';

        if (data?.id) {
            document.getElementById('modalKodeRekeningTitle').textContent =
                'Ubah Kode Rekening';

            formKodeRekening.action = `${urlUpdateKodeRekening}/${data.id}`;

            const inputMethod = document.createElement('input');
            inputMethod.type = 'hidden';
            inputMethod.name = '_method';
            inputMethod.value = 'PUT';

            methodUpdateKodeRekening.appendChild(inputMethod);
        } else {
            document.getElementById('modalKodeRekeningTitle').textContent =
                'Tambah Kode Rekening';

            formKodeRekening.action = urlStoreKodeRekening;
        }

        modalKodeRekening.classList.add('show');
        modalKodeRekening.setAttribute('aria-hidden', 'false');
    }

    function tutupModalKodeRekening() {
        modalKodeRekening.classList.remove('show');
        modalKodeRekening.setAttribute('aria-hidden', 'true');
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupModalKodeRekening();
        }
    });

    const validationData =
        document.getElementById('kode-rekening-validation-data');

    if (validationData) {
        bukaModalKodeRekening({
            id: validationData.dataset.id || null,
            kode_rekening: validationData.dataset.kode || '',
            nama_rekening: validationData.dataset.nama || '',
            keterangan: validationData.dataset.keterangan || ''
        });
    }
</script>
@endsection