<?php

require_once 'Tiket.php';
require_once 'Database/Koneksi.php';

class TiketRegular extends Tiket
{
    protected $tipeAudio;
    protected $lokasiBaris;

    public function getData()
    {
        global $koneksi;

        $query = "SELECT * FROM tabel_tiket
                  WHERE jenis_studio = 'Regular'";

        return mysqli_query($koneksi, $query);
    }

    public function hitungTotalHarga()
    {
        return $this->jumlah_kursi * $this->hargaDasarTiket;
    }

    public function tampilkanInfoFasilitas()
    {
        return "Audio: {$this->tipeAudio}, Baris: {$this->lokasiBaris}";
    }
}