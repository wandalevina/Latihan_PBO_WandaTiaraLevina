<?php

require_once 'Tiket.php';
require_once 'Database/Koneksi.php';

class TiketVelvet extends Tiket
{
    protected $bantalSelimutPack;
    protected $layananButler;

    public function getData()
    {
        global $koneksi;

        $query = "SELECT * FROM tabel_tiket
                  WHERE jenis_studio = 'Velvet'";

        return mysqli_query($koneksi, $query);
    }

    public function hitungTotalHarga()
    {
        return ($this->jumlah_kursi * $this->hargaDasarTiket) * 1.5;
    }

    public function tampilkanInfoFasilitas()
    {
        return "Paket Bantal: {$this->bantalSelimutPack}, Butler: {$this->layananButler}";
    }
}