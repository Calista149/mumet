<?php
session_start(); // mulai session untuk menyimpan data siswa
if (!isset($_SESSION['siswa'])) $_SESSION['siswa'] = []; // buat array kosong jika belum ada

function hitungTotal($s) { 
    return $s['mtk'] + $s['bhs'] + $s['ipa']; 
    } // fungsi total = jumlah 3 nilai

function hitungRata($s) { 
    return round(hitungTotal($s) / 3, 2); 
    } // fungsi rata-rata = total / 3

function keterangan($r) { 
    return $r >= 70 ? "Lulus" : "Tidak Lulus"; 
    } // >=70 Lulus, selain itu Tidak Lulus

if ($_SERVER['REQUEST_METHOD'] == 'POST') { // jika form dikirim
    $_SESSION['siswa'][] = [ // simpan siswa baru ke session
        'nama' => htmlspecialchars($_POST['nama']), // nama siswa (aman dari XSS)
        'mtk' => (int)$_POST['mtk'], // nilai Matematika
        'bhs' => (int)$_POST['bhs'], // nilai Bahasa
        'ipa' => (int)$_POST['ipa'], // nilai IPA
    ]; // tutup array
    header('Location: index.php'); exit; // redirect agar tidak kirim ulang
} // tutup if

$siswa = $_SESSION['siswa']; // ambil data siswa
$rata = array_map('hitungRata', $siswa); // array rata-rata semua siswa
$detail = isset($_GET['index']) ? ($siswa[$_GET['index']] ?? null) : null; // data detail jika link Detail diklik
?>
<!DOCTYPE html> <!-- tipe dokumen HTML5 -->
<html lang="id"> <!-- awal dokumen -->
<head> <!-- bagian kepala -->
    <meta charset="UTF-8"> <!-- encoding karakter -->
    <title>Aplikasi Pengolahan Nilai Ujian</title> <!-- judul tab -->
    <style> /* awal CSS */
        body { font-family: Arial, sans-serif; margin: 20px; } /* font dan jarak halaman */
        header { text-align: center; border-bottom: 3px double #000; margin-bottom: 15px; } /* judul tengah + garis */
        form { width: 250px; margin: auto; } /* form di tengah */
        form input { width: 100%; margin-bottom: 8px; padding: 4px; box-sizing: border-box; } /* input penuh */
        button { background: #4caf50; color: #fff; border: 0; padding: 6px 12px; cursor: pointer; } /* tombol hijau */
        table { border-collapse: collapse; width: 100%; font-size: 13px; } /* tabel rapi */
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; } /* garis sel */
        .lulus { color: green; } /* Lulus hijau */
        .gagal { color: red; } /* Tidak Lulus merah */
        .info { margin-top: 15px; padding: 8px; background: #f2f2f2; } /* kotak nilai tertinggi/terendah */
    </style> <!-- tutup CSS -->
</head> <!-- tutup kepala -->
<body> <!-- awal isi halaman -->

<?php if ($detail): // TAMPILAN DETAIL (saat link Detail diklik) ?>
    <h3>Detail Nilai Siswa</h3> <!-- judul detail -->
    <table> <!-- tabel detail -->
        <tr><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th><th>Total</th><th>Terendah</th><th>Tertinggi</th><th>Rata-rata</th><th>Keterangan</th></tr> <!-- header -->
        <tr> <!-- baris data -->
            <td><?= $detail['nama'] ?></td> <!-- nama -->
            <td><?= $detail['mtk'] ?></td> <!-- nilai mtk -->
            <td><?= $detail['bhs'] ?></td> <!-- nilai bahasa -->
            <td><?= $detail['ipa'] ?></td> <!-- nilai ipa -->
            <td><?= hitungTotal($detail) ?></td> <!-- total -->
            <td><?= min($detail['mtk'], $detail['bhs'], $detail['ipa']) ?></td> <!-- nilai terendah -->
            <td><?= max($detail['mtk'], $detail['bhs'], $detail['ipa']) ?></td> <!-- nilai tertinggi -->
            <td><?= hitungRata($detail) ?></td> <!-- rata-rata -->
            <td class="<?= keterangan(hitungRata($detail)) == 'Lulus' ? 'lulus' : 'gagal' ?>"><?= keterangan(hitungRata($detail)) ?></td> <!-- status -->
        </tr> <!-- tutup baris -->
    </table> <!-- tutup tabel -->
    <p><a href="index.php">&larr; Kembali</a></p> <!-- tombol kembali -->

<?php else: // TAMPILAN UTAMA ?>
    <header> <!-- bagian judul -->
        <h2>Aplikasi Pengolahan Nilai Ujian</h2> <!-- judul aplikasi -->
        <h3>SMK Negeri 1 Tengaran</h3> <!-- nama sekolah -->
        <small>Jl. Darul'rasim Desa Karangduren Kec. Tengaran Kab. Semarang</small> <!-- alamat -->
    </header> <!-- tutup header -->

    <form method="post" onsubmit="return cekForm()"> <!-- form input, divalidasi JS -->
        <label>Nama Siswa:</label> <input type="text" name="nama" id="nama"> <!-- input nama -->
        <label>Nilai Matematika:</label> <input type="number" name="mtk" id="mtk"> <!-- input mtk -->
        <label>Nilai Bahasa:</label> <input type="number" name="bhs" id="bhs"> <!-- input bahasa -->
        <label>Nilai IPA:</label> <input type="number" name="ipa" id="ipa"> <!-- input ipa -->
        <button type="submit">Tambah Data</button> <!-- tombol simpan -->
    </form> <!-- tutup form -->

    <h3>Daftar Nilai Siswa</h3> <!-- judul tabel -->
    <table> <!-- awal tabel -->
        <tr><th>No</th><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th><th>Rata-rata</th><th>Keterangan</th><th>Detail</th></tr> <!-- header -->
        <?php foreach ($siswa as $i => $s): // ulangi tiap siswa ?>
        <tr> <!-- satu baris siswa -->
            <td><?= $i + 1 ?></td> <!-- nomor urut -->
            <td><?= $s['nama'] ?></td> <!-- nama -->
            <td><?= $s['mtk'] ?></td> <!-- nilai mtk -->
            <td><?= $s['bhs'] ?></td> <!-- nilai bahasa -->
            <td><?= $s['ipa'] ?></td> <!-- nilai ipa -->
            <td><?= $rata[$i] ?></td> <!-- rata-rata -->
            <td class="<?= keterangan($rata[$i]) == 'Lulus' ? 'lulus' : 'gagal' ?>"><?= keterangan($rata[$i]) ?></td> <!-- status -->
            <td><a href="?index=<?= $i ?>">Detail</a></td> <!-- link detail -->
        </tr> <!-- tutup baris -->
        <?php endforeach; // akhir perulangan ?>
    </table> <!-- tutup tabel -->

    <?php if ($siswa): // tampilkan jika ada data ?>
    <p class="info"> <!-- kotak info -->
        Nilai Tertinggi: <b><?= max($rata) ?></b> (<?= $siswa[array_search(max($rata), $rata)]['nama'] ?>) | <!-- rata-rata tertinggi -->
        Nilai Terendah: <b><?= min($rata) ?></b> (<?= $siswa[array_search(min($rata), $rata)]['nama'] ?>) <!-- rata-rata terendah -->
    </p> <!-- tutup info -->
    <?php endif; // akhir if ?>
<?php endif; // akhir pilihan tampilan ?>

<script> // awal JavaScript
function cekForm() { // fungsi validasi form
    const ids = ['nama', 'mtk', 'bhs', 'ipa']; // daftar id input
    for (const id of ids) { // periksa satu per satu
        if (document.getElementById(id).value.trim() === '') { alert('Semua kolom harus diisi!'); return false; } // cek kosong
    } // tutup for
    for (const id of ids.slice(1)) { // periksa 3 kolom nilai
        const n = Number(document.getElementById(id).value); // ubah ke angka
        if (n < 0 || n > 100) { alert('Nilai harus 0 - 100!'); return false; } // cek rentang 0-100
    } // tutup for
    return true; // lolos validasi
} // tutup fungsi
</script> <!-- tutup JavaScript -->
</body> <!-- tutup isi -->
</html> <!-- tutup dokumen -->