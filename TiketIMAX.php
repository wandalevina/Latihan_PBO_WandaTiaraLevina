<?php

require_once 'Tiket.php';
require_once 'Database/Koneksi.php';

class TiketIMAX extends Tiket
{
    protected $kacamata3dId;
    protected $efekGerakFitur;

    public function getData()
    {
        global $koneksi;

        $query = "SELECT * FROM tabel_tiket
                  WHERE jenis_studio = 'IMAX'";

        return mysqli_query($koneksi, $query);
    }

    public function hitungTotalHarga()
    {
        return ($this->jumlah_kursi * $this->hargaDasarTiket) + 35000;
    }

    public function tampilkanInfoFasilitas()
    {
        return "Kacamata 3D: {$this->kacamata3dId}, Efek Gerak: {$this->efekGerakFitur}";
    }
}