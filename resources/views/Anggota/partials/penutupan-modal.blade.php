
<div class="modal-penutupan-overlay"
     id="modalPenutupanAnggota"
     aria-hidden="true">

    <section class="modal-penutupan"
             role="dialog"
             aria-modal="true"
             aria-labelledby="judulModalPenutupan">

        <div class="modal-penutupan-header">
            <h2 id="judulModalPenutupan">Penutupan Keanggotaan</h2>

            <button type="button"
                    class="modal-penutupan-close"
                    onclick="tutupModalPenutupan()"
                    aria-label="Tutup modal">
                &times;
            </button>
        </div>

        <div class="modal-penutupan-warning">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="M12 7v6"></path>
                <path d="M12 16.5h.01"></path>
            </svg>

            <p>
                Penutupan keanggotaan mengubah status anggota menjadi tidak aktif.
                Pastikan semua kewajiban anggota sudah diselesaikan.
            </p>
        </div>

        <h3 class="modal-penutupan-section-title">Data Anggota</h3>

        <div class="modal-penutupan-data">
            <div>
                <span>No. Anggota</span>
                <span>:</span>
                <strong>{{ $anggota->nomor_anggota ?? '-' }}</strong>
            </div>

            <div>
                <span>Nama Lengkap</span>
                <span>:</span>
                <strong>{{ $anggota->nama_lengkap ?? '-' }}</strong>
            </div>

            <div>
                <span>Satuan Kerja</span>
                <span>:</span>
                <strong>{{ $anggota->satuan_kerja ?? '-' }}</strong>
            </div>

            <div>
                <span>Kelompok</span>
                <span>:</span>
                <strong>{{ $anggota->id_kelompok ?? '-' }}</strong>
            </div>

            <div>
                <span>Simpanan Pokok</span>
                <span>:</span>
                <strong>
                    Rp {{ number_format((float) ($anggota->bayar_simpanan_pokok ?? 0), 0, ',', '.') }}
                </strong>
            </div>

            <div>
                <span>Simpanan Wajib</span>
                <span>:</span>
                <strong>
                    Rp {{ number_format((float) ($anggota->nominal_simpanan_wajib ?? 0), 0, ',', '.') }}
                </strong>
            </div>
        </div>

        <form action="{{ route('anggota.penutupan', $anggota->id) }}"
              method="POST"
              enctype="multipart/form-data"
              id="formPenutupanAnggota">

            @csrf

            <div class="modal-penutupan-field">
                <label for="bukti_kwitansi">
                    Bukti/Kwitansi
                    <span class="modal-penutupan-required">*</span>
                </label>

                <input type="file"
                       id="bukti_kwitansi"
                       name="bukti_kwitansi"
                       accept=".jpg,.jpeg,.png,.pdf"
                       required>

                <small>Format file: JPG, PNG, PDF (Maks. 5 MB)</small>

                @error('bukti_kwitansi')
                    <small class="modal-penutupan-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="modal-penutupan-field">
                <label for="keterangan_penutupan">Keterangan</label>

                <textarea id="keterangan_penutupan"
                          name="keterangan_penutupan"
                          maxlength="200"
                          rows="3"
                          placeholder="Masukkan keterangan penutupan keanggotaan">{{ old('keterangan_penutupan') }}</textarea>

                <small class="modal-penutupan-counter">
                    <span id="jumlahKarakterPenutupan">0</span>/200
                </small>

                @error('keterangan_penutupan')
                    <small class="modal-penutupan-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="modal-penutupan-field">
                <label for="tanggal_penutupan">
                    Tanggal Penutupan
                    <span class="modal-penutupan-required">*</span>
                </label>

                <input type="date"
                       id="tanggal_penutupan"
                       name="tanggal_penutupan"
                       max="{{ now()->format('Y-m-d') }}"
                       value="{{ old('tanggal_penutupan', now()->format('Y-m-d')) }}"
                       required>

                @error('tanggal_penutupan')
                    <small class="modal-penutupan-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="modal-penutupan-actions">
                <button type="button"
                        class="modal-penutupan-btn-cancel"
                        onclick="tutupModalPenutupan()">
                    Batal
                </button>

                <button type="submit"
                        class="modal-penutupan-btn-submit">
                    Tutup Keanggotaan
                </button>
            </div>
        </form>
    </section>
</div>

<script>
    function bukaModalPenutupan() {
        const modal = document.getElementById('modalPenutupanAnggota');

        if (!modal) return;

        modal.classList.add('active');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-penutupan-open');
    }

    function tutupModalPenutupan() {
        const modal = document.getElementById('modalPenutupanAnggota');

        if (!modal) return;

        modal.classList.remove('active');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-penutupan-open');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            tutupModalPenutupan();
        }
    });

        document.addEventListener('DOMContentLoaded', function () {
        const textarea = document.getElementById('keterangan_penutupan');
        const counter = document.getElementById('jumlahKarakterPenutupan');

        if (textarea && counter) {
            const perbaruiCounter = function () {
                counter.textContent = textarea.value.length;
            };

            textarea.addEventListener('input', perbaruiCounter);
            perbaruiCounter();
        }
    });
</script>

@if ($errors->has('bukti_kwitansi') || $errors->has('keterangan_penutupan') || $errors->has('tanggal_penutupan'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            bukaModalPenutupan();
        });
    </script>
@endif