<?php
// 1. Include semua file class yang sudah kamu buat
require_once 'TiketRegular.php';
require_once 'TiketIMAX.php';
require_once 'TiketVelvet.php';

// Include koneksi database (sesuaikan dengan path file-mu, di soal tertulis koneksi/database.php)
require_once 'Database/Koneksi.php'; 
global $koneksi;

// ==========================================
// TAHAP 6: PROSES DATA & ANTARMUKA (VIEW)
// ==========================================
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tiket Bioskop</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f9f9f9; }
        h1, h2 { color: #333; }
        .section { background: white; padding: 20px; margin-bottom: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .total-harga { font-weight: bold; color: #27ae60; }
    </style>
</head>
<body>

    <h1 style="text-align: center;">SISTEM MANAJEMEN TIKET BIOSKOP</h1>
    <hr><br>

    <div class="section">
        <h2>Studio Regular</h2>
        <table>
            <tr>
                <th>ID Tiket</th>
                <th>Nama Film</th>
                <th>Jadwal Tayang</th>
                <th>Jumlah Kursi</th>
                <th>Fasifikasi / Fasilitas</th>
                <th>Total Harga</th>
            </tr>
            <?php
            // Instansiasi objek kosong untuk memanggil fungsi getData()
            $objekRegular = new TiketRegular();
            $dataRegular = $objekRegular->getData();

            if ($dataRegular && mysqli_num_rows($dataRegular) > 0) {
                while ($row = mysqli_fetch_assoc($dataRegular)) {
                    // Karena properti di parent & child bersifat protected dan tidak diisi lewat constructor,
                    // Kita bisa memanfaatkan trik 'Refleksi' atau langsung menyuntikkan nilai ke properti objek menggunakan konsep polimorfisme dinamis.
                    
                    // Kita buat instance baru untuk setiap baris data agar bisa menghitung total harga
                    $tiket = new TiketRegular();
                    
                    // Memetakan data dari database ke properti objek (asumsi properti diizinkan diakses/diisi di level subclass)
                    // Jika kode memunculkan error 'Cannot access protected property', silakan ubah visibilitas properti di Tiket.php menjadi public.
                    $tiket->id_tiket = $row['id_tiket'];
                    $tiket->nama_film = $row['nama_film'];
                    $tiket->jadwal_tayang = $row['jadwal_tayang'];
                    $tiket->jumlah_kursi = $row['jumlah_kursi'];
                    $tiket->hargaDasarTiket = $row['harga_dasar_tiket'];
                    
                    // Mengisi properti spesifik anak lewat trik refleksi/penugasan dinamis (atau gunakan setter jika ada)
                    // Di kodemu propertinya: $tipeAudio dan $lokasiBaris. Kita paksa isi via penugasan:
                    $refChild = new ReflectionClass($tiket);
                    $p1 = $refChild->getProperty('tipeAudio'); $p1->setAccessible(true); $p1->setValue($tiket, $row['tipe_audio']);
                    $p2 = $refChild->getProperty('lokasiBaris'); $p2->setAccessible(true); $p2->setValue($tiket, $row['lokasi_baris']);

                    echo "<tr>";
                    echo "<td>{$tiket->id_tiket}</td>";
                    echo "<td>{$tiket->nama_film}</td>";
                    echo "<td>{$tiket->jadwal_tayang}</td>";
                    echo "<td>{$tiket->jumlah_kursi}</td>";
                    echo "<td>" . $tiket->tampilkanInfoFasilitas() . "</td>"; // POLIMORFISME
                    echo "<td class='total-harga'>Rp " . number_format($tiket->hitungTotalHarga(), 0, ',', '.') . "</td>"; // POLIMORFISME
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Tidak ada data Studio Regular.</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="section">
        <h2>Studio IMAX</h2>
        <table>
            <tr>
                <th>ID Tiket</th>
                <th>Nama Film</th>
                <th>Jadwal Tayang</th>
                <th>Jumlah Kursi</th>
                <th>Fasifikasi / Fasilitas</th>
                <th>Total Harga</th>
            </tr>
            <?php
            $objekIMAX = new TiketIMAX();
            $dataIMAX = $objekIMAX->getData();

            if ($dataIMAX && mysqli_num_rows($dataIMAX) > 0) {
                while ($row = mysqli_fetch_assoc($dataIMAX)) {
                    $tiket = new TiketIMAX();
                    $tiket->id_tiket = $row['id_tiket'];
                    $tiket->nama_film = $row['nama_film'];
                    $tiket->jadwal_tayang = $row['jadwal_tayang'];
                    $tiket->jumlah_kursi = $row['jumlah_kursi'];
                    $tiket->hargaDasarTiket = $row['harga_dasar_tiket'];
                    
                    // Set protected properti anak (kacamata3dId & efekGerakFitur)
                    $refChild = new ReflectionClass($tiket);
                    $p1 = $refChild->getProperty('kacamata3dId'); $p1->setAccessible(true); $p1->setValue($tiket, $row['kacamata_3d_id']);
                    $p2 = $refChild->getProperty('efekGerakFitur'); $p2->setAccessible(true); $p2->setValue($tiket, $row['efek_gerak_fitur']);

                    echo "<tr>";
                    echo "<td>{$tiket->id_tiket}</td>";
                    echo "<td>{$tiket->nama_film}</td>";
                    echo "<td>{$tiket->jadwal_tayang}</td>";
                    echo "<td>{$tiket->jumlah_kursi}</td>";
                    echo "<td>" . $tiket->tampilkanInfoFasilitas() . "</td>";
                    echo "<td class='total-harga'>Rp " . number_format($tiket->hitungTotalHarga(), 0, ',', '.') . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Tidak ada data Studio IMAX.</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="section">
        <h2>Studio Velvet</h2>
        <table>
            <tr>
                <th>ID Tiket</th>
                <th>Nama Film</th>
                <th>Jadwal Tayang</th>
                <th>Jumlah Kursi</th>
                <th>Fasifikasi / Fasilitas</th>
                <th>Total Harga</th>
            </tr>
            <?php
            $objekVelvet = new TiketVelvet();
            $dataVelvet = $objekVelvet->getData();

            if ($dataVelvet && mysqli_num_rows($dataVelvet) > 0) {
                while ($row = mysqli_fetch_assoc($dataVelvet)) {
                    $tiket = new TiketVelvet();
                    $tiket->id_tiket = $row['id_tiket'];
                    $tiket->nama_film = $row['nama_film'];
                    $tiket->jadwal_tayang = $row['jadwal_tayang'];
                    $tiket->jumlah_kursi = $row['jumlah_kursi'];
                    $tiket->hargaDasarTiket = $row['harga_dasar_tiket'];
                    
                    // Set protected properti anak (bantalSelimutPack & layananButler)
                    $refChild = new ReflectionClass($tiket);
                    $p1 = $refChild->getProperty('bantalSelimutPack'); $p1->setAccessible(true); $p1->setValue($tiket, $row['bantal_selimut_pack']);
                    $p2 = $refChild->getProperty('layananButler'); $p2->setAccessible(true); $p2->setValue($tiket, $row['layanan_butler']);

                    echo "<tr>";
                    echo "<td>{$tiket->id_tiket}</td>";
                    echo "<td>{$tiket->nama_film}</td>";
                    echo "<td>{$tiket->jadwal_tayang}</td>";
                    echo "<td>{$tiket->jumlah_kursi}</td>";
                    echo "<td>" . $tiket->tampilkanInfoFasilitas() . "</td>";
                    echo "<td class='total-harga'>Rp " . number_format($tiket->hitungTotalHarga(), 0, ',', '.') . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Tidak ada data Studio Velvet.</td></tr>";
            }
            ?>
        </table>
    </div>

</body>
</html>