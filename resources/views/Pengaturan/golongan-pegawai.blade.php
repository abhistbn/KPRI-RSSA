@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pengaturan.css') }}">
@endpush

@section('content')
<div class="pengaturan-page">
    <div class="pengaturan-header">
        <div>
            <h1>Golongan Pegawai</h1>
        </div>

        <nav class="breadcrumb" aria-label="Breadcrumb">
            <span>Pengaturan</span>
            <span>›</span>
            <span>Golongan Pegawai</span>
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
                action="{{ route('pengaturan.golongan-pegawai') }}"
                method="GET"
                class="pengaturan-search">
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari golongan pegawai..."
                    aria-label="Cari golongan pegawai">

                <button type="submit">Cari</button>

                @if ($search !== '')
                <a href="{{ route('pengaturan.golongan-pegawai') }}">
                    Reset
                </a>
                @endif
            </form>

            <button
                type="button"
                class="btn-tambah-pengaturan"
                onclick="bukaModalGolongan()">
                Tambah Golongan
            </button>
        </div>

        <div class="pengaturan-table-wrapper">
            <table class="pengaturan-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Golongan Pegawai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($golonganPegawai as $golongan)
                    <tr>
                        <td>
                            {{ $golonganPegawai->firstItem() + $loop->index }}
                        </td>

                        <td>{{ $golongan->golongan_pegawai }}</td>

                        <td>
                            <div class="pengaturan-actions">
                                <button
                                    type="button"
                                    class="btn-aksi-edit"
                                    data-id="{{ $golongan->id }}"
                                    data-golongan="{{ $golongan->golongan_pegawai }}"
                                    onclick="bukaModalGolongan({
                                            id: this.dataset.id,
                                            golongan_pegawai: this.dataset.golongan
                                        })">
                                    Ubah
                                </button>

                                <form
                                    action="{{ route('pengaturan.golongan-pegawai.destroy', $golongan->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus golongan pegawai ini?')">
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
                        <td colspan="3" class="pengaturan-empty">
                            Data golongan pegawai tidak ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pengaturan-pagination">
            <span>
                Menampilkan {{ $golonganPegawai->firstItem() ?? 0 }}
                sampai {{ $golonganPegawai->lastItem() ?? 0 }}
                dari {{ $golonganPegawai->total() }} data
            </span>

            {{ $golonganPegawai->links() }}
        </div>
    </section>
</div>

<div
    class="pengaturan-modal"
    id="modalGolongan"
    aria-hidden="true">
    <div
        class="pengaturan-modal-backdrop"
        onclick="tutupModalGolongan()"></div>

    <section
        class="pengaturan-modal-content"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modalGolonganTitle">
        <div class="pengaturan-modal-header">
            <h2 id="modalGolonganTitle">Tambah Golongan Pegawai</h2>

            <button
                type="button"
                class="pengaturan-modal-close"
                onclick="tutupModalGolongan()"
                aria-label="Tutup">
                &times;
            </button>
        </div>

        <form
            id="formGolongan"
            action="{{ route('pengaturan.golongan-pegawai.store') }}"
            method="POST">
            @csrf

            <div id="methodUpdateGolongan"></div>

            <div class="pengaturan-modal-body">
                <div class="form-field">
                    <label for="golongan_pegawai">
                        Golongan Pegawai
                        <span class="required-mark">*</span>
                    </label>

                    <input
                        id="golongan_pegawai"
                        name="golongan_pegawai"
                        type="text"
                        maxlength="50"
                        value="{{ old('golongan_pegawai') }}"
                        required>
                </div>
            </div>

            <div class="pengaturan-modal-footer">
                <button
                    type="button"
                    class="btn-modal-batal"
                    onclick="tutupModalGolongan()">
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
    id="golongan-validation-data"
    data-id="{{ old('_method') === 'PUT' ? request()->route('id') : '' }}"
    data-golongan="{{ old('golongan_pegawai') }}"
    hidden>
</div>
@endif
@endsection

@push('scripts')
<script>
    const modalGolongan = document.getElementById('modalGolongan');
    const formGolongan = document.getElementById('formGolongan');
    const methodUpdateGolongan = document.getElementById('methodUpdateGolongan');
    const validationData = document.getElementById('golongan-validation-data');

    const urlStoreGolongan = "{{ route('pengaturan.golongan-pegawai.store') }}";
    const urlUpdateGolongan = "{{ url('/pengaturan/golongan-pegawai') }}";

    function bukaModalGolongan(data = null) {
        formGolongan.reset();
        methodUpdateGolongan.innerHTML = '';

        if (data && data.id) {
            document.getElementById('modalGolonganTitle').textContent =
                'Ubah Golongan Pegawai';

            formGolongan.action = `${urlUpdateGolongan}/${data.id}`;

            methodUpdateGolongan.innerHTML =
                '<input type="hidden" name="_method" value="PUT">';

            document.getElementById('golongan_pegawai').value =
                data.golongan_pegawai ?? '';
        } else {
            document.getElementById('modalGolonganTitle').textContent =
                'Tambah Golongan Pegawai';

            formGolongan.action = urlStoreGolongan;
        }

        modalGolongan.classList.add('show');
        modalGolongan.setAttribute('aria-hidden', 'false');
    }

    function tutupModalGolongan() {
        modalGolongan.classList.remove('show');
        modalGolongan.setAttribute('aria-hidden', 'true');
    }

    if (validationData) {
        bukaModalGolongan({
            id: validationData.dataset.id || null,
            golongan_pegawai: validationData.dataset.golongan || ''
        });
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupModalGolongan();
        }
    });
</script>
@endpush