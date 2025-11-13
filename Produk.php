<?php
class Produk {
    public $images;
    public string $nama;
    public int $harga;
    public int $stok;
    public string $deskripsi;
    public string $kategori;

    public function __construct($images, string $nama, int $harga, int $stok, string $deskripsi, string $kategori) {
    $this->images = $images;
    $this->nama = $nama;
    $this->harga = $harga;
    $this->stok = $stok;
    $this->deskripsi = $deskripsi;
    $this->kategori = $kategori;
}

    public function tampilkaninfo() {
        echo '<img src="' . $this->images . '">' . "<br>";
        echo "Produk: " . $this->nama . "<br>";
        echo "Harga: " . $this->harga . "<br>";
        echo "Stok: " . $this->stok . "<br>";
        echo "Deskripsi: " . $this->deskripsi . "<br>";
        echo "Kategori: " . $this->kategori . "<br><br>";
    }
}


?>