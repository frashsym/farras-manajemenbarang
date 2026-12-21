<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$errors  = session()->getFlashdata('errors') ?? [];
$error   = session()->getFlashdata('error');
$success = session()->getFlashdata('success');

$totalBarang = count($barang);
$totalStok = array_sum(array_column($barang, 'stok'));

$stokRendah = 0;

foreach ($barang as $item) {
    if ($item['stok'] <= 5) {
        $stokRendah++;
    }
}
?>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="row mb-3 align-items-center">
        <div class="col-md-8">
            <h3 class="fw-bold">
                <i class="bi bi-box-seam text-primary me-2"></i>
                Data Barang
            </h3>
            <p class="text-muted mb-0">
                Kelola data barang pada sistem inventaris.
            </p>
        </div>

        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <button type="button"
                class="btn btn-primary"
                onclick="tambahBarang()">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah Barang
            </button>
        </div>
    </div>


    <!-- NOTIFIKASI -->
    <?php if ($success) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            <?= esc($success) ?>
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error) : ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            <?= esc($error) ?>
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)) : ?>
        <div class="alert alert-danger">
            <strong>Periksa kembali formulir:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($errors as $pesan) : ?>
                    <li><?= esc($pesan) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>


    <!-- RINGKASAN -->
    <div class="row">

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3><?= number_format($totalBarang, 0, ',', '.') ?></h3>
                    <p>Jenis Barang</p>
                </div>
                <div class="small-box-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3><?= number_format($totalStok, 0, ',', '.') ?></h3>
                    <p>Total Stok Barang</p>
                </div>
                <div class="small-box-icon">
                    <i class="bi bi-boxes"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3><?= number_format($stokRendah, 0, ',', '.') ?></h3>
                    <p>Barang dengan Stok Rendah (≤ 5)</p>
                </div>
                <div class="small-box-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>

    </div>


    <!-- CARD TABEL BARANG -->
    <div class="card shadow-sm">

        <div class="card-header bg-white">
            <h5 class="card-title fw-bold mb-0">
                <i class="bi bi-table me-2 text-primary"></i>
                Daftar Barang
            </h5>
        </div>


        <div class="card-body">

            <!-- PENCARIAN -->
            <div class="row mb-3 align-items-center">

                <div class="col-md-6">
                    <div class="input-group">

                        <span class="input-group-text bg-primary text-white">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text"
                            id="cariBarang"
                            class="form-control"
                            placeholder="Cari kode, nama, atau kategori barang...">

                        <button type="button"
                            class="btn btn-outline-secondary"
                            id="resetCari"
                            title="Reset pencarian">
                            <i class="bi bi-x-circle"></i>
                        </button>

                    </div>
                </div>

                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <span class="text-muted" id="jumlahHasil">
                        Menampilkan <?= $totalBarang ?> data barang
                    </span>
                </div>

            </div>


            <!-- TABEL -->
            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle"
                    id="tabelBarang">

                    <thead class="table-primary">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>


                    <tbody id="daftarBarang">

                        <?php if (!empty($barang)) : ?>

                            <?php foreach ($barang as $row) : ?>

                                <tr class="barisBarang">

                                    <td class="text-center nomorBaris"></td>

                                    <td>
                                        <span class="badge text-bg-primary">
                                            <?= esc($row['kode_barang']) ?>
                                        </span>
                                    </td>

                                    <td class="fw-semibold">
                                        <?= esc($row['nama_barang']) ?>
                                    </td>

                                    <td>
                                        <?= esc($row['kategori'] ?? '-') ?>
                                    </td>

                                    <td class="text-center">

                                        <?php if ($row['stok'] <= 5) : ?>
                                            <span class="badge text-bg-danger">
                                                <?= number_format($row['stok'], 0, ',', '.') ?>
                                            </span>

                                        <?php elseif ($row['stok'] <= 20) : ?>
                                            <span class="badge text-bg-warning">
                                                <?= number_format($row['stok'], 0, ',', '.') ?>
                                            </span>

                                        <?php else : ?>
                                            <span class="badge text-bg-success">
                                                <?= number_format($row['stok'], 0, ',', '.') ?>
                                            </span>
                                        <?php endif; ?>

                                    </td>

                                    <td class="text-end">
                                        Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                                    </td>

                                    <td class="text-center">

                                        <!-- EDIT -->
                                        <button type="button"
                                            class="btn btn-warning btn-sm"
                                            title="Edit Barang"
                                            data-id="<?= esc($row['id']) ?>"
                                            data-kode="<?= esc($row['kode_barang']) ?>"
                                            data-nama="<?= esc($row['nama_barang']) ?>"
                                            data-kategori="<?= esc($row['kategori'] ?? '') ?>"
                                            data-stok="<?= esc($row['stok']) ?>"
                                            data-harga="<?= esc($row['harga']) ?>"
                                            onclick="editBarang(this)">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <!-- HAPUS -->
                                        <form action="<?= base_url('barang/hapus/' . $row['id']) ?>"
                                            method="post"
                                            class="d-inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">

                                            <?= csrf_field() ?>

                                            <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                title="Hapus Barang">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>


                        <!-- DATA TIDAK DITEMUKAN -->
                        <tr id="dataTidakDitemukan" style="display:none;">
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-search fs-2 d-block mb-2"></i>
                                Data barang tidak ditemukan.
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>


            <!-- PAGINATION -->
            <div class="row align-items-center mt-3">

                <div class="col-md-6 mb-2">
                    <small class="text-muted" id="infoPagination">
                        Menampilkan 0 sampai 0 dari 0 data
                    </small>
                </div>

                <div class="col-md-6 mb-2">
                    <nav aria-label="Navigasi halaman">
                        <ul class="pagination pagination-sm justify-content-md-end mb-0"
                            id="paginationBarang">
                        </ul>
                    </nav>
                </div>

            </div>

        </div>


        <div class="card-footer text-muted">
            <i class="bi bi-info-circle me-1"></i>
            Total <?= number_format($totalBarang, 0, ',', '.') ?> jenis barang.
        </div>

    </div>

</div>


<!-- ================================= -->
<!-- MODAL TAMBAH DAN EDIT BARANG -->
<!-- ================================= -->

<div class="modal fade"
    id="modalBarang"
    tabindex="-1"
    aria-labelledby="modalBarangLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title fw-bold" id="modalBarangLabel">
                    <i class="bi bi-plus-circle me-2"></i>
                    Tambah Data Barang
                </h5>

                <button type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal">
                </button>

            </div>


            <form id="formBarang"
                action="<?= base_url('barang/simpan') ?>"
                method="post">

                <?= csrf_field() ?>

                <input type="hidden"
                    name="form_mode"
                    id="form_mode"
                    value="tambah">

                <input type="hidden"
                    name="barang_id"
                    id="barang_id">


                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">
                                Kode Barang <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control"
                                name="kode_barang"
                                id="kode_barang"
                                maxlength="30"
                                placeholder="Contoh: BRG001"
                                required>
                        </div>


                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">
                                Nama Barang <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                class="form-control"
                                name="nama_barang"
                                id="nama_barang"
                                maxlength="150"
                                placeholder="Masukkan nama barang"
                                required>
                        </div>


                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">
                                Kategori
                            </label>

                            <input type="text"
                                class="form-control"
                                name="kategori"
                                id="kategori"
                                maxlength="100"
                                placeholder="Contoh: Elektronik">
                        </div>


                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">
                                Stok <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                class="form-control"
                                name="stok"
                                id="stok"
                                min="0"
                                step="1"
                                placeholder="Jumlah stok"
                                required>
                        </div>


                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold">
                                Harga Barang (Rp)
                                <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                class="form-control"
                                name="harga"
                                id="harga"
                                min="0"
                                step="0.01"
                                placeholder="Contoh: 150000"
                                required>
                        </div>

                    </div>

                    <small class="text-muted">
                        <span class="text-danger">*</span>
                        Wajib diisi.
                    </small>

                </div>


                <div class="modal-footer">

                    <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>
                        Batal
                    </button>

                    <button type="submit"
                        class="btn btn-primary"
                        id="btnSimpan">
                        <i class="bi bi-save me-1"></i>
                        Simpan Barang
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?= $this->endSection() ?>


<!-- ================================= -->
<!-- JAVASCRIPT -->
<!-- ================================= -->

<?= $this->section('scripts') ?>

<script>
    // =====================================
    // INISIALISASI MODAL
    // =====================================

    const modalBarangElement = document.getElementById('modalBarang');

    const modalBarang = bootstrap.Modal.getOrCreateInstance(
        modalBarangElement
    );


    // =====================================
    // FUNGSI TAMBAH BARANG
    // =====================================

    function tambahBarang() {

        document.getElementById('formBarang').reset();

        document.getElementById('formBarang').action =
            "<?= base_url('barang/simpan') ?>";

        document.getElementById('modalBarangLabel').innerHTML =
            '<i class="bi bi-plus-circle me-2"></i> Tambah Data Barang';

        document.getElementById('form_mode').value = 'tambah';

        document.getElementById('barang_id').value = '';

        document.getElementById('btnSimpan').className =
            'btn btn-primary';

        document.getElementById('btnSimpan').innerHTML =
            '<i class="bi bi-save me-1"></i> Simpan Barang';

        modalBarang.show();

    }


    // =====================================
    // FUNGSI EDIT BARANG
    // =====================================

    function editBarang(tombol) {

        const id = tombol.dataset.id;

        document.getElementById('formBarang').action =
            "<?= base_url('barang/update') ?>/" + id;

        document.getElementById('modalBarangLabel').innerHTML =
            '<i class="bi bi-pencil-square me-2"></i> Edit Data Barang';

        document.getElementById('form_mode').value = 'edit';

        document.getElementById('barang_id').value = id;

        document.getElementById('kode_barang').value =
            tombol.dataset.kode;

        document.getElementById('nama_barang').value =
            tombol.dataset.nama;

        document.getElementById('kategori').value =
            tombol.dataset.kategori;

        document.getElementById('stok').value =
            tombol.dataset.stok;

        document.getElementById('harga').value =
            tombol.dataset.harga;

        document.getElementById('btnSimpan').className =
            'btn btn-warning';

        document.getElementById('btnSimpan').innerHTML =
            '<i class="bi bi-save me-1"></i> Simpan Perubahan';

        modalBarang.show();

    }


    // =====================================
    // PENCARIAN DAN PAGINATION
    // =====================================

    document.addEventListener('DOMContentLoaded', function() {

        const inputCari = document.getElementById('cariBarang');
        const tabel = document.getElementById('daftarBarang');
        const jumlahHasil = document.getElementById('jumlahHasil');
        const pesanKosong = document.getElementById('dataTidakDitemukan');
        const tombolReset = document.getElementById('resetCari');
        const pagination = document.getElementById('paginationBarang');
        const infoPagination = document.getElementById('infoPagination');

        // Maksimal 5 data setiap halaman
        const dataPerHalaman = 5;

        let halamanAktif = 1;

        if (!inputCari || !tabel) {
            return;
        }

        // Mengambil seluruh baris barang
        const semuaBaris = Array.from(
            tabel.querySelectorAll('tr.barisBarang')
        );


        // FILTER DATA
        function filterData() {

            const kataKunci = inputCari.value
                .toLowerCase()
                .trim();

            return semuaBaris.filter(function(baris) {

                return baris.textContent
                    .toLowerCase()
                    .includes(kataKunci);

            });

        }


        // MENAMPILKAN DATA
        function tampilkanData() {

            const hasilFilter = filterData();

            const totalData = hasilFilter.length;

            const totalHalaman = Math.ceil(
                totalData / dataPerHalaman
            );

            // Menyesuaikan halaman aktif
            if (totalHalaman > 0 && halamanAktif > totalHalaman) {
                halamanAktif = totalHalaman;
            }

            if (totalHalaman === 0) {
                halamanAktif = 1;
            }

            // Sembunyikan seluruh data
            semuaBaris.forEach(function(baris) {
                baris.style.display = 'none';
            });

            // Menghitung indeks data
            const indeksAwal = (halamanAktif - 1) * dataPerHalaman;

            const indeksAkhir = Math.min(
                indeksAwal + dataPerHalaman,
                totalData
            );

            // Menampilkan data sesuai halaman
            for (let i = indeksAwal; i < indeksAkhir; i++) {

                const baris = hasilFilter[i];

                baris.style.display = '';

                const kolomNomor = baris.querySelector('.nomorBaris');

                if (kolomNomor) {
                    kolomNomor.textContent = i + 1;
                }

            }

            // Pesan data tidak ditemukan
            pesanKosong.style.display =
                totalData === 0 ? '' : 'none';

            // Jumlah hasil pencarian
            jumlahHasil.textContent =
                'Menampilkan ' + totalData + ' data barang';

            // Informasi pagination
            if (totalData > 0) {

                infoPagination.textContent =
                    'Menampilkan ' +
                    (indeksAwal + 1) +
                    ' sampai ' +
                    indeksAkhir +
                    ' dari ' +
                    totalData +
                    ' data';

            } else {

                infoPagination.textContent =
                    'Tidak ada data yang ditampilkan';

            }

            buatPagination(totalHalaman);

        }


        // MEMBUAT TOMBOL PAGINATION
        function buatPagination(totalHalaman) {

            pagination.innerHTML = '';

            if (totalHalaman <= 1) {
                return;
            }

            // Sebelumnya
            tambahTombol(
                '‹',
                halamanAktif - 1,
                halamanAktif === 1,
                'Halaman sebelumnya'
            );

            // Nomor halaman
            for (let i = 1; i <= totalHalaman; i++) {

                tambahTombol(
                    i,
                    i,
                    false,
                    'Halaman ' + i,
                    i === halamanAktif
                );

            }

            // Berikutnya
            tambahTombol(
                '›',
                halamanAktif + 1,
                halamanAktif === totalHalaman,
                'Halaman berikutnya'
            );

        }


        // MEMBUAT TOMBOL
        function tambahTombol(
            teks,
            nomor,
            disabled = false,
            judul = '',
            aktif = false
        ) {

            const li = document.createElement('li');

            li.className = 'page-item';

            if (disabled) {
                li.classList.add('disabled');
            }

            if (aktif) {
                li.classList.add('active');
            }

            const button = document.createElement('button');

            button.type = 'button';

            button.className = 'page-link';

            button.textContent = teks;

            button.title = judul;

            button.disabled = disabled;

            button.addEventListener('click', function() {

                halamanAktif = nomor;

                tampilkanData();

            });

            li.appendChild(button);

            pagination.appendChild(li);

        }


        // PENCARIAN
        inputCari.addEventListener('input', function() {

            halamanAktif = 1;

            tampilkanData();

        });


        // RESET PENCARIAN
        tombolReset.addEventListener('click', function() {

            inputCari.value = '';

            halamanAktif = 1;

            tampilkanData();

            inputCari.focus();

        });


        // TAMPILKAN PERTAMA KALI
        tampilkanData();

    });


    // =====================================
    // MEMULIHKAN FORM JIKA VALIDASI GAGAL
    // =====================================

    const oldData = <?= json_encode([
                        'mode'     => old('form_mode', 'tambah'),
                        'id'       => old('barang_id', ''),
                        'kode'     => old('kode_barang', ''),
                        'nama'     => old('nama_barang', ''),
                        'kategori' => old('kategori', ''),
                        'stok'     => old('stok', ''),
                        'harga'    => old('harga', '')
                    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

    const adaKesalahan = <?= (!empty($errors) || !empty($error)) ? 'true' : 'false' ?>;

    if (adaKesalahan) {

        document.getElementById('form_mode').value = oldData.mode;
        document.getElementById('barang_id').value = oldData.id;

        document.getElementById('kode_barang').value = oldData.kode;
        document.getElementById('nama_barang').value = oldData.nama;
        document.getElementById('kategori').value = oldData.kategori;
        document.getElementById('stok').value = oldData.stok;
        document.getElementById('harga').value = oldData.harga;

        if (oldData.mode === 'edit') {

            document.getElementById('formBarang').action =
                "<?= base_url('barang/update') ?>/" + oldData.id;

            document.getElementById('modalBarangLabel').innerHTML =
                '<i class="bi bi-pencil-square me-2"></i> Edit Data Barang';

            document.getElementById('btnSimpan').className =
                'btn btn-warning';

            document.getElementById('btnSimpan').innerHTML =
                '<i class="bi bi-save me-1"></i> Simpan Perubahan';

        } else {

            document.getElementById('formBarang').action =
                "<?= base_url('barang/simpan') ?>";

        }

        modalBarang.show();

    }
</script>

<?= $this->endSection() ?>