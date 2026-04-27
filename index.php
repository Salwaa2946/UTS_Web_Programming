<?php
include 'koneksi.php';

$queryPenulis = mysqli_query($koneksi, "SELECT id, nama_depan, nama_belakang FROM penulis ORDER BY nama_depan ASC");
$queryKategori = mysqli_query($koneksi, "SELECT id, nama_kategori FROM kategori_artikel ORDER BY nama_kategori ASC");

$dataPenulisDropdown = [];
while ($row = mysqli_fetch_assoc($queryPenulis)) {
    $dataPenulisDropdown[] = $row;
}

$dataKategoriDropdown = [];
while ($row = mysqli_fetch_assoc($queryKategori)) {
    $dataKategoriDropdown[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Blog CMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #F5F6FF;
            font-family: Arial, sans-serif;
        }

        .top-header {
            background-color: #070761;
        }

        .sidebar-card {
            border: 0;
            border-radius: 16px;
        }

        .sidebar-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #98a2ad;
            letter-spacing: .4px;
        }

        .menu-link {
            color: #1e2021;
            border-left: 4px solid transparent;
            border-radius: 0;
            padding: 12px 16px;
            font-size: 14px;
            cursor: pointer;
        }

        .menu-link:hover {
            background-color: #d1f6fc;
            color: #2f4358;
        }

        .menu-link.active {
            background-color: #72e3f7;
            color: #030d3f;
            border-left-color: #0e0739;
            font-weight: 600;
        }

        .content-card {
            border: 0;
            border-radius: 16px;
        }

        .table thead th {
            background-color: #f8f9fa;
            font-size: 12px;
            text-transform: uppercase;
            color: #6c757d;
            border-bottom: 0;
            padding-top: 16px;
            padding-bottom: 16px;
        }

        .username-badge {
            background-color: #d9ecff;
            color: #2d74b2;
            font-size: 12px;
        }

        .password-text {
            color: #9aa4af;
            font-size: 13px;
        }

        .foto-penulis,
        .gambar-artikel {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }

        .hapus-icon-wrap {
            width: 84px;
            height: 84px;
            background: #fdeeee;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .btn-hapus-merah {
            background-color: #ff4d4f;
            border-color: #ff4d4f;
            color: #fff;
        }

        .btn-hapus-merah:hover {
            background-color: #e64547;
            border-color: #e64547;
            color: #fff;
        }

        .section-panel {
            display: none;
        }

        .section-panel.active {
            display: block;
        }

        .modal-artikel .modal-dialog,
        .modal-kategori .modal-dialog {
            max-width: 760px;
        }

        .modal-artikel .modal-content,
        .modal-kategori .modal-content {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        }

        .modal-artikel .modal-header,
        .modal-kategori .modal-header {
            border-bottom: 1px solid #f1f3f5;
            padding: 20px 24px 14px;
        }

        .modal-artikel .modal-title,
        .modal-kategori .modal-title {
            font-size: 28px;
            font-weight: 700;
            color: #3d3d3d;
        }

        .modal-artikel .modal-body,
        .modal-kategori .modal-body {
            padding: 18px 24px 10px;
        }

        .modal-artikel .form-label,
        .modal-kategori .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
        }

        .modal-artikel .form-control,
        .modal-artikel .form-select,
        .modal-kategori .form-control {
            min-height: 46px;
            border: 1px solid #e3e6ea;
            border-radius: 6px;
            font-size: 14px;
        }

        .modal-artikel textarea.form-control,
        .modal-kategori textarea.form-control {
            min-height: 130px;
            resize: vertical;
        }

        .modal-artikel .modal-footer,
        .modal-kategori .modal-footer {
            border-top: 1px solid #f1f3f5;
            padding: 14px 24px 20px;
        }

        .btn-batal-artikel,
        .btn-batal-kategori {
            background: #b9b9b9;
            border-color: #b9b9b9;
            color: white;
            min-width: 100px;
            font-weight: 600;
        }

        .btn-batal-artikel:hover,
        .btn-batal-kategori:hover {
            background: #a9a9a9;
            border-color: #a9a9a9;
            color: white;
        }

        .btn-simpan-artikel,
        .btn-simpan-kategori {
            background: #4caf50;
            border-color: #4caf50;
            color: white;
            min-width: 170px;
            font-weight: 600;
        }

        .btn-simpan-artikel:hover,
        .btn-simpan-kategori:hover {
            background: #449d48;
            border-color: #449d48;
            color: white;
        }
    </style>
</head>
<body>

<div class="container-fluid py-3 px-4">
    <div class="shadow-sm border rounded overflow-hidden bg-white">
        <div class="top-header text-white px-4 px-md-5 py-3 d-flex align-items-center gap-3">
            <div class="border border-light border-opacity-25 rounded d-flex align-items-center justify-content-center"
                 style="width: 42px; height: 42px; background: rgba(255,255,255,.08);">
                <i class="bi bi-window-stack fs-5"></i>
            </div>
            <div>
                <h1 class="h4 mb-0 fw-bold">Sistem Manajemen Blog (CMS)</h1>
                <small class="text-light">Blog Keren</small>
            </div>
        </div>

        <div class="bg-light-subtle p-3 p-md-4">
            <div class="row g-4">
                <div class="col-lg-3">
                    <div class="card sidebar-card shadow-sm">
                        <div class="card-body p-0">
                            <div class="sidebar-title px-3 pt-3 pb-2 border-bottom">Menu Utama</div>
                            <div class="nav flex-column py-2">
                                <a class="nav-link menu-link active d-flex align-items-center gap-2" id="menuPenulis" onclick="showSection('penulis')">
                                    <i class="bi bi-people"></i>
                                    <span>Kelola Penulis</span>
                                </a>
                                <a class="nav-link menu-link d-flex align-items-center gap-2" id="menuArtikel" onclick="showSection('artikel')">
                                    <i class="bi bi-file-earmark-text"></i>
                                    <span>Kelola Artikel</span>
                                </a>
                                <a class="nav-link menu-link d-flex align-items-center gap-2" id="menuKategori" onclick="showSection('kategori')">
                                    <i class="bi bi-folder"></i>
                                    <span>Kelola Kategori</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-9">

                    <div id="sectionPenulis" class="section-panel active">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                            <h2 class="h4 fw-semibold text-secondary mb-0">Data Penulis</h2>
                            <button class="btn btn-success fw-semibold" data-bs-toggle="modal" data-bs-target="#modalPenulis" onclick="tambahData()">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Penulis
                            </button>
                        </div>

                        <div class="card content-card shadow-sm">
                            <div class="card-body p-3 p-md-4">
                                <div class="table-responsive">
                                    <table class="table align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>Foto</th>
                                                <th>Nama</th>
                                                <th>Username</th>
                                                <th>Password</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dataPenulis"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="sectionArtikel" class="section-panel">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                            <h2 class="h4 fw-semibold text-secondary mb-0">Data Artikel</h2>
                            <button class="btn btn-success fw-semibold" data-bs-toggle="modal" data-bs-target="#modalArtikel" onclick="tambahArtikel()">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Artikel
                            </button>
                        </div>

                        <div class="card content-card shadow-sm">
                            <div class="card-body p-3 p-md-4">
                                <div class="table-responsive">
                                    <table class="table align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>Gambar</th>
                                                <th>Judul</th>
                                                <th>Kategori</th>
                                                <th>Penulis</th>
                                                <th>Tanggal</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dataArtikel"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="sectionKategori" class="section-panel">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                            <h2 class="h4 fw-semibold text-secondary mb-0">Data Kategori Artikel</h2>
                            <button class="btn btn-success fw-semibold" data-bs-toggle="modal" data-bs-target="#modalKategori" onclick="tambahKategori()">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
                            </button>
                        </div>

                        <div class="card content-card shadow-sm">
                            <div class="card-body p-3 p-md-4">
                                <div class="table-responsive">
                                    <table class="table align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th>Nama Kategori</th>
                                                <th>Keterangan</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dataKategori"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL PENULIS -->
<div class="modal fade" id="modalPenulis" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formPenulis" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="judulModal">Tambah Penulis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="id">

                    <div class="mb-3">
                        <label class="form-label">Nama Depan</label>
                        <input type="text" name="nama_depan" id="nama_depan" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Belakang</label>
                        <input type="text" name="nama_belakang" id="nama_belakang" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="user_name" id="user_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control">
                        <small class="text-muted">Isi password saat tambah data. Saat edit, kosongkan jika tidak ingin mengubah password.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto</label>
                        <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL HAPUS PENULIS -->
<div class="modal fade" id="modalHapusPenulis" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-body text-center p-4 p-md-5">
                <div class="hapus-icon-wrap">
                    <i class="bi bi-trash fs-1 text-danger"></i>
                </div>
                <h4 class="fw-bold mb-2">Hapus data ini?</h4>
                <p class="text-muted mb-4">Data yang dihapus tidak dapat dikembalikan.</p>
                <input type="hidden" id="hapus_id">
                <div class="d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-secondary px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-hapus-merah px-4 fw-semibold" id="btnYaHapus">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL ARTIKEL -->
<div class="modal fade modal-artikel" id="modalArtikel" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formArtikel" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="judulModalArtikel">Tambah Artikel</h5>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="id_artikel">

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="judul" id="judul" class="form-control" placeholder="Judul artikel..." required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Penulis</label>
                            <select name="id_penulis" id="id_penulis" class="form-select" required>
                                <option value="">-- Pilih Penulis --</option>
                                <?php foreach ($dataPenulisDropdown as $penulis) : ?>
                                    <option value="<?= $penulis['id']; ?>">
                                        <?= htmlspecialchars($penulis['nama_depan'] . ' ' . $penulis['nama_belakang']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="id_kategori" id="id_kategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($dataKategoriDropdown as $kategori) : ?>
                                    <option value="<?= $kategori['id']; ?>">
                                        <?= htmlspecialchars($kategori['nama_kategori']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Isi Artikel</label>
                        <textarea name="isi" id="isi" class="form-control" rows="5" placeholder="Tulis isi artikel di sini..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" id="labelGambarArtikel">Gambar</label>
                        <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                        <small class="text-muted" id="helpGambarArtikel">Wajib upload saat tambah artikel.</small>
                    </div>
                </div>

                <div class="modal-footer justify-content-end gap-2">
                    <button type="button" class="btn btn-batal-artikel" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-simpan-artikel" id="btnSubmitArtikel">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL HAPUS ARTIKEL -->
<div class="modal fade" id="modalHapusArtikel" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-body text-center p-4 p-md-5">
                <div class="hapus-icon-wrap">
                    <i class="bi bi-trash fs-1 text-danger"></i>
                </div>
                <h4 class="fw-bold mb-2">Hapus data ini?</h4>
                <p class="text-muted mb-4">Data yang dihapus tidak dapat dikembalikan.</p>
                <input type="hidden" id="hapus_id_artikel">
                <div class="d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-secondary px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-hapus-merah px-4 fw-semibold" id="btnYaHapusArtikel">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL KATEGORI -->
<div class="modal fade modal-kategori" id="modalKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formKategori">
                <div class="modal-header">
                    <h5 class="modal-title" id="judulModalKategori">Tambah Kategori</h5>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="id_kategori_edit">

                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" placeholder="Nama kategori..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control" rows="5" placeholder="Deskripsi kategori..." required></textarea>
                    </div>
                </div>

                <div class="modal-footer justify-content-end gap-2">
                    <button type="button" class="btn btn-batal-kategori" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-simpan-kategori" id="btnSubmitKategori">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL HAPUS KATEGORI -->
<div class="modal fade" id="modalHapusKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-body text-center p-4 p-md-5">
                <div class="hapus-icon-wrap">
                    <i class="bi bi-trash fs-1 text-danger"></i>
                </div>
                <h4 class="fw-bold mb-2">Hapus data ini?</h4>
                <p class="text-muted mb-4">Data yang dihapus tidak dapat dikembalikan.</p>
                <input type="hidden" id="hapus_id_kategori">
                <div class="d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-secondary px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-hapus-merah px-4 fw-semibold" id="btnYaHapusKategori">Ya, Hapus</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function showSection(section) {
    $('#sectionPenulis, #sectionArtikel, #sectionKategori').removeClass('active');
    $('#menuPenulis, #menuArtikel, #menuKategori').removeClass('active');

    if (section === 'penulis') {
        $('#sectionPenulis').addClass('active');
        $('#menuPenulis').addClass('active');
    } else if (section === 'artikel') {
        $('#sectionArtikel').addClass('active');
        $('#menuArtikel').addClass('active');
    } else if (section === 'kategori') {
        $('#sectionKategori').addClass('active');
        $('#menuKategori').addClass('active');
    }
}

/* PENULIS */
function loadData() {
    $.ajax({
        url: 'ambil_penulis.php',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            let html = '';

            if (!Array.isArray(response) || response.length === 0) {
                html = `<tr><td colspan="5" class="text-center text-muted py-4">Data penulis belum ada</td></tr>`;
            } else {
                response.forEach(function(item) {
                    let foto = (item.foto && item.foto !== '') ? item.foto : 'default.png';
                    let namaLengkap = (item.nama_depan ?? '') + ' ' + (item.nama_belakang ?? '');
                    let passwordTampil = item.password ? item.password.substring(0, 20) + '...' : '-';

                    html += `
                        <tr>
                            <td><img src="uploads_penulis/${foto}" alt="Foto Penulis" class="foto-penulis" onerror="this.src='uploads_penulis/default.png'"></td>
                            <td class="fw-semibold text-dark">${namaLengkap.trim()}</td>
                            <td><span class="badge rounded-pill username-badge px-3 py-2">${item.user_name ?? '-'}</span></td>
                            <td class="password-text">${passwordTampil}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-primary btn-sm" onclick="editData(${item.id})">Edit</button>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="konfirmasiHapus(${item.id})">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            }

            $('#dataPenulis').html(html);
        }
    });
}

function tambahData() {
    $('#formPenulis')[0].reset();
    $('#id').val('');
    $('#judulModal').text('Tambah Penulis');
}

function editData(id) {
    $.ajax({
        url: 'ambil_satu_penulis.php',
        type: 'GET',
        data: { id: id },
        dataType: 'json',
        success: function(data) {
            $('#id').val(data.id ?? '');
            $('#nama_depan').val(data.nama_depan ?? '');
            $('#nama_belakang').val(data.nama_belakang ?? '');
            $('#user_name').val(data.user_name ?? '');
            $('#password').val('');
            $('#judulModal').text('Edit Penulis');

            let modal = new bootstrap.Modal(document.getElementById('modalPenulis'));
            modal.show();
        }
    });
}

$('#formPenulis').submit(function(e) {
    e.preventDefault();

    let id = $('#id').val().trim();
    let password = $('#password').val().trim();
    let namaDepan = $('#nama_depan').val().trim();
    let namaBelakang = $('#nama_belakang').val().trim();
    let userName = $('#user_name').val().trim();

    if (namaDepan === '' || namaBelakang === '' || userName === '') {
        alert('Nama depan, nama belakang, dan username wajib diisi.');
        return;
    }

    if (id === '' && password === '') {
        alert('Password wajib diisi saat menambah data.');
        return;
    }

    let formData = new FormData(this);
    let url = id ? 'update_penulis.php' : 'simpan_penulis.php';

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        dataType: 'json',
        contentType: false,
        processData: false,
        cache: false,
        success: function(response) {
            alert(response.message ?? 'Proses selesai');

            if (response.status === 'success') {
                let modalEl = document.getElementById('modalPenulis');
                let modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (modalInstance) modalInstance.hide();
                $('#formPenulis')[0].reset();
                loadData();
            }
        },
        error: function(xhr) {
            alert('ERROR SERVER:\n' + xhr.responseText);
        }
    });
});

function konfirmasiHapus(id) {
    $('#hapus_id').val(id);
    let modalHapus = new bootstrap.Modal(document.getElementById('modalHapusPenulis'));
    modalHapus.show();
}

$('#btnYaHapus').on('click', function() {
    let id = $('#hapus_id').val();

    $.ajax({
        url: 'hapus_penulis.php',
        type: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function(response) {
            alert(response.message ?? 'Proses selesai');

            if (response.status === 'success') {
                let modalEl = document.getElementById('modalHapusPenulis');
                let modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (modalInstance) modalInstance.hide();
                loadData();
            }
        }
    });
});

/* ARTIKEL */
function loadArtikel() {
    $.ajax({
        url: 'ambil_artikel.php',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            let html = '';

            if (!Array.isArray(response) || response.length === 0) {
                html = `<tr><td colspan="6" class="text-center text-muted py-4">Data artikel belum ada</td></tr>`;
            } else {
                response.forEach(function(item) {
                    html += `
                        <tr>
                            <td><img src="uploads_artikel/${item.gambar}" class="gambar-artikel" onerror="this.src='uploads_artikel/default.png'"></td>
                            <td class="fw-semibold text-dark">${item.judul}</td>
                            <td><span class="badge rounded-pill username-badge px-3 py-2">${item.nama_kategori}</span></td>
                            <td>${item.nama_penulis}</td>
                            <td class="text-muted">${item.hari_tanggal}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-primary btn-sm" onclick="editArtikel(${item.id})">Edit</button>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="konfirmasiHapusArtikel(${item.id})">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            }

            $('#dataArtikel').html(html);
        },
        error: function(xhr) {
            $('#dataArtikel').html(`<tr><td colspan="6" class="text-center text-danger py-4">Gagal mengambil data artikel</td></tr>`);
            console.log(xhr.responseText);
        }
    });
}

function tambahArtikel() {
    $('#formArtikel')[0].reset();
    $('#id_artikel').val('');
    $('#judulModalArtikel').text('Tambah Artikel');
    $('#judul').attr('placeholder', 'Judul artikel...');
    $('#isi').attr('placeholder', 'Tulis isi artikel di sini...');
    $('#labelGambarArtikel').text('Gambar');
    $('#helpGambarArtikel').text('Wajib upload saat tambah artikel.');
    $('#btnSubmitArtikel').text('Simpan Data');
}

function editArtikel(id) {
    $.ajax({
        url: 'ambil_satu_artikel.php',
        type: 'GET',
        data: { id: id },
        dataType: 'json',
        success: function(data) {
            $('#id_artikel').val(data.id ?? '');
            $('#judul').val(data.judul ?? '');
            $('#isi').val(data.isi ?? '');
            $('#id_kategori').val(data.id_kategori ?? '');
            $('#id_penulis').val(data.id_penulis ?? '');

            $('#judulModalArtikel').text('Edit Artikel');
            $('#judul').attr('placeholder', 'Judul artikel...');
            $('#isi').attr('placeholder', 'Tulis isi artikel di sini...');
            $('#labelGambarArtikel').text('Gambar (kosongkan jika tidak diganti)');
            $('#helpGambarArtikel').text('');
            $('#btnSubmitArtikel').text('Simpan Perubahan');

            let modal = new bootstrap.Modal(document.getElementById('modalArtikel'));
            modal.show();
        }
    });
}

$('#formArtikel').submit(function(e) {
    e.preventDefault();

    let id = $('#id_artikel').val().trim();
    let judul = $('#judul').val().trim();
    let isi = $('#isi').val().trim();
    let kategori = $('#id_kategori').val();
    let penulis = $('#id_penulis').val();
    let gambar = $('#gambar').val();

    if (judul === '' || isi === '' || kategori === '' || penulis === '') {
        alert('Judul, isi, kategori, dan penulis wajib diisi.');
        return;
    }

    if (id === '' && gambar === '') {
        alert('Gambar artikel wajib diupload saat tambah data.');
        return;
    }

    let formData = new FormData(this);
    let url = id ? 'update_artikel.php' : 'simpan_artikel.php';

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        dataType: 'json',
        contentType: false,
        processData: false,
        success: function(response) {
            alert(response.message ?? 'Proses selesai');

            if (response.status === 'success') {
                let modalEl = document.getElementById('modalArtikel');
                let modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (modalInstance) modalInstance.hide();
                $('#formArtikel')[0].reset();
                loadArtikel();
            }
        },
        error: function(xhr) {
            alert('ERROR SERVER:\n' + xhr.responseText);
            console.log(xhr.responseText);
        }
    });
});

function konfirmasiHapusArtikel(id) {
    $('#hapus_id_artikel').val(id);
    let modal = new bootstrap.Modal(document.getElementById('modalHapusArtikel'));
    modal.show();
}

$('#btnYaHapusArtikel').on('click', function() {
    let id = $('#hapus_id_artikel').val();

    $.ajax({
        url: 'hapus_artikel.php',
        type: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function(response) {
            alert(response.message ?? 'Proses selesai');

            if (response.status === 'success') {
                let modalEl = document.getElementById('modalHapusArtikel');
                let modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (modalInstance) modalInstance.hide();
                loadArtikel();
            }
        },
        error: function(xhr) {
            alert('Terjadi kesalahan saat menghapus artikel');
            console.log(xhr.responseText);
        }
    });
});

/* KATEGORI */
function loadKategori() {
    $.ajax({
        url: 'ambil_kategori.php',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            let html = '';

            if (!Array.isArray(response) || response.length === 0) {
                html = `<tr><td colspan="3" class="text-center text-muted py-4">Data kategori belum ada</td></tr>`;
            } else {
                response.forEach(function(item) {
                    html += `
                        <tr>
                            <td><span class="badge rounded-pill username-badge px-3 py-2">${item.nama_kategori}</span></td>
                            <td>${item.keterangan}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-primary btn-sm" onclick="editKategori(${item.id})">Edit</button>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="konfirmasiHapusKategori(${item.id})">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            }

            $('#dataKategori').html(html);
        },
        error: function(xhr) {
            $('#dataKategori').html(`<tr><td colspan="3" class="text-center text-danger py-4">Gagal mengambil data kategori</td></tr>`);
            console.log(xhr.responseText);
        }
    });
}

function tambahKategori() {
    $('#formKategori')[0].reset();
    $('#id_kategori_edit').val('');
    $('#judulModalKategori').text('Tambah Kategori');
    $('#nama_kategori').attr('placeholder', 'Nama kategori...');
    $('#keterangan').attr('placeholder', 'Deskripsi kategori...');
    $('#btnSubmitKategori').text('Simpan Data');
}

function editKategori(id) {
    $.ajax({
        url: 'ambil_satu_kategori.php',
        type: 'GET',
        data: { id: id },
        dataType: 'json',
        success: function(data) {
            $('#id_kategori_edit').val(data.id ?? '');
            $('#nama_kategori').val(data.nama_kategori ?? '');
            $('#keterangan').val(data.keterangan ?? '');
            $('#judulModalKategori').text('Edit Kategori');
            $('#nama_kategori').attr('placeholder', 'Nama kategori...');
            $('#keterangan').attr('placeholder', 'Deskripsi kategori...');
            $('#btnSubmitKategori').text('Simpan Perubahan');

            let modal = new bootstrap.Modal(document.getElementById('modalKategori'));
            modal.show();
        }
    });
}

$('#formKategori').submit(function(e) {
    e.preventDefault();

    let id = $('#id_kategori_edit').val().trim();
    let namaKategori = $('#nama_kategori').val().trim();
    let keterangan = $('#keterangan').val().trim();

    if (namaKategori === '' || keterangan === '') {
        alert('Nama kategori dan keterangan wajib diisi.');
        return;
    }

    let formData = $(this).serialize();
    let url = id ? 'update_kategori.php' : 'simpan_kategori.php';

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            alert(response.message ?? 'Proses selesai');

            if (response.status === 'success') {
                let modalEl = document.getElementById('modalKategori');
                let modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (modalInstance) modalInstance.hide();
                $('#formKategori')[0].reset();
                loadKategori();
            }
        },
        error: function(xhr) {
            alert('ERROR SERVER:\n' + xhr.responseText);
            console.log(xhr.responseText);
        }
    });
});

function konfirmasiHapusKategori(id) {
    $('#hapus_id_kategori').val(id);
    let modal = new bootstrap.Modal(document.getElementById('modalHapusKategori'));
    modal.show();
}

$('#btnYaHapusKategori').on('click', function() {
    let id = $('#hapus_id_kategori').val();

    $.ajax({
        url: 'hapus_kategori.php',
        type: 'POST',
        data: { id: id },
        dataType: 'json',
        success: function(response) {
            alert(response.message ?? 'Proses selesai');

            if (response.status === 'success') {
                let modalEl = document.getElementById('modalHapusKategori');
                let modalInstance = bootstrap.Modal.getInstance(modalEl);
                if (modalInstance) modalInstance.hide();
                loadKategori();
            }
        },
        error: function(xhr) {
            alert('Terjadi kesalahan saat menghapus kategori');
            console.log(xhr.responseText);
        }
    });
});

$(document).ready(function() {
    loadData();
    loadArtikel();
    loadKategori();
});
</script>

</body>
</html>