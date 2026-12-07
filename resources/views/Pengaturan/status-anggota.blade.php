@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pengaturan.css') }}">
@endpush

@section('content')
<div class="pengaturan-page">
    <div class="pengaturan-header">
        <div>
            <h1>Status Anggota</h1>
        </div>

        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('pengaturan.index') }}">Pengaturan</a>
            <span>›</span>
            <span>Status Anggota</span>
        </nav>
    </div>

    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-error">
        <strong>Periksa kembali data yang dimasukkan.</strong>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <section class="pengaturan-card">
        <div class="pengaturan-toolbar">
            <form
                action="{{ route('pengaturan.status-anggota') }}"
                method="GET"
                class="pengaturan-search">
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari kode atau status anggota..."
                    aria-label="Cari status anggota">

                <button type="submit">Cari</button>

                @if ($search !== '')
                <a href="{{ route('pengaturan.status-anggota') }}">
                    Reset
                </a>
                @endif
            </form>

            <button
                type="button"
                class="btn-tambah-pengaturan"
                onclick="bukaModalStatus()">
                Tambah Status
            </button>
        </div>

        <div class="pengaturan-table-wrapper">
            <table class="pengaturan-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Prefiks</th>
                        <th>Status Anggota</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($statusAnggota as $status)
                    <tr>
                        <td>
                            {{ $statusAnggota->firstItem() + $loop->index }}
                        </td>
                        <td>{{ $status->kode_prefiks }}</td>
                        <td>{{ $status->status_anggota }}</td>
                        <td>{{ $status->keterangan ?: '-' }}</td>
                        <td>
                            <div class="pengaturan-actions">
                                <button
                                    type="button"
                                    class="btn-aksi-edit"
                                    data-id="{{ $status->id }}"
                                    data-kode-prefiks="{{ $status->kode_prefiks }}"
                                    data-status-anggota="{{ $status->status_anggota }}"
                                    data-keterangan="{{ $status->keterangan }}"
                                    onclick="bukaModalStatus({
                                        id: this.dataset.id,
                                        kode_prefiks: this.dataset.kodePrefiks,
                                        status_anggota: this.dataset.statusAnggota,
                                        keterangan: this.dataset.keterangan
                             })">
                                    Ubah
                                </button>

                                <form
                                    action="{{ route('pengaturan.status-anggota.destroy', $status->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus status anggota ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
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
                            Data status anggota tidak ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pengaturan-pagination">
            <span>
                Menampilkan {{ $statusAnggota->firstItem() ?? 0 }}
                sampai {{ $statusAnggota->lastItem() ?? 0 }}
                dari {{ $statusAnggota->total() }} data
            </span>

            {{ $statusAnggota->links() }}
        </div>
    </section>
</div>

<div
    class="pengaturan-modal"
    id="modalStatus"
    aria-hidden="true">
    <div
        class="pengaturan-modal-backdrop"
        onclick="tutupModalStatus()"></div>

    <section
        class="pengaturan-modal-content"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalStatusTitle">
        <div class="pengaturan-modal-header">
            <h2 id="modalStatusTitle">Tambah Status Anggota</h2>

            <button
                type="button"
                class="pengaturan-modal-close"
                onclick="tutupModalStatus()"
                aria-label="Tutup">
                &times;
            </button>
        </div>

        <form
            id="formStatus"
            action="{{ route('pengaturan.status-anggota.store') }}"
            method="POST">
            @csrf

            <div id="methodUpdate"></div>

            <div class="pengaturan-modal-body">
                <div class="form-field">
                    <label for="kode_prefiks">
                        Kode Prefiks <span class="required-mark">*</span>
                    </label>

                    <input
                        id="kode_prefiks"
                        name="kode_prefiks"
                        type="text"
                        maxlength="5"
                        value="{{ old('kode_prefiks') }}"
                        required>
                </div>

                <div class="form-field">
                    <label for="status_anggota">
                        Status Anggota <span class="required-mark">*</span>
                    </label>

                    <input
                        id="status_anggota"
                        name="status_anggota"
                        type="text"
                        maxlength="75"
                        value="{{ old('status_anggota') }}"
                        required>
                </div>

                <div class="form-field">
                    <label for="keterangan">Keterangan</label>

                    <textarea
                        id="keterangan"
                        name="keterangan"
                        rows="3">{{ old('keterangan') }}</textarea>
                </div>
            </div>

            <div class="pengaturan-modal-footer">
                <button
                    type="button"
                    class="btn-modal-batal"
                    onclick="tutupModalStatus()">
                    Batal
                </button>

                <button type="submit" class="btn-modal-simpan">
                    Simpan
                </button>
            </div>
        </form>
    </section>
</div>

@if ($errors->any())
<div
    id="status-validation-data"
    data-id="{{ old('_method') === 'PUT' ? request()->route('id') : '' }}"
    data-kode-prefiks="{{ old('kode_prefiks') }}"
    data-status-anggota="{{ old('status_anggota') }}"
    data-keterangan="{{ old('keterangan') }}"
    hidden>
</div>
@endif

@endsection



@push('scripts')
<script>
    const modalStatus = document.getElementById('modalStatus');
    const formStatus = document.getElementById('formStatus');
    const methodUpdate = document.getElementById('methodUpdate');
    const validationData = document.getElementById('status-validation-data');

    const urlStoreStatus = "{{ route('pengaturan.status-anggota.store') }}";
    const urlUpdateStatus = "{{ url('/pengaturan/status-anggota') }}";


    function bukaModalStatus(data = null) {
        formStatus.reset();
        methodUpdate.innerHTML = '';

        if (data && data.id) {
            document.getElementById('modalStatusTitle').textContent =
                'Ubah Status Anggota';

            formStatus.action = `${urlUpdateStatus}/${data.id}`;

            methodUpdate.innerHTML =
                '<input type="hidden" name="_method" value="PUT">';

            document.getElementById('kode_prefiks').value =
                data.kode_prefiks ?? '';

            document.getElementById('status_anggota').value =
                data.status_anggota ?? '';

            document.getElementById('keterangan').value =
                data.keterangan ?? '';
        } else {
            document.getElementById('modalStatusTitle').textContent =
                'Tambah Status Anggota';

            formStatus.action = urlStoreStatus;
        }

        modalStatus.classList.add('show');
        modalStatus.setAttribute('aria-hidden', 'false');
    }

    function tutupModalStatus() {
        modalStatus.classList.remove('show');
        modalStatus.setAttribute('aria-hidden', 'true');
    }

    if (validationData) {
        bukaModalStatus({
            id: validationData.dataset.id || null,
            kode_prefiks: validationData.dataset.kodePrefiks,
            status_anggota: validationData.dataset.statusAnggota,
            keterangan: validationData.dataset.keterangan
        });
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupModalStatus();
        }
    });
</script>
@endpush