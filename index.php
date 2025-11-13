<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Padil Computer Shop</h1>
    <div class="list">
<?php
require 'Produk.php';

$mouse = new Produk("images/mouse.jpeg", "Furycube G9 Ultra", 250000, 50, "mouse gaming dengan layar oled di atasnya...", "Aksesoris Komputer");
$keyboard = new Produk("images/kibod.jpeg", "Royal Kludge RK65", 500000, 30, "keyboard mechanical 65% dengan switch hot swappable...", "Aksesoris Komputer");
$cpu = new Produk("images/cpu.jpeg", "AMD Ryzen 7 9800X3D", 7000000, 20, "prosesor dengan teknologi 3D V-Cache terbaru dari AMD...", "Komponen Komputer");
$gpu = new Produk("images/gpu.jpeg", "AMD Radeon RX 7900 XTX", 12000000, 15, "kartu grafis high-end dengan arsitektur RDNA 3...", "Komponen Komputer");
$fan = new Produk("images/cooler.jpeg", "Cooler Master Hyper 212 Black Edition", 600000, 40, "pendingin CPU dengan desain elegan dan performa pendinginan yang baik...", "Aksesoris Komputer");
$mic = new Produk("images/mic.jpeg", "Blue Yeti X", 2000000, 25, "mikrofon USB berkualitas tinggi untuk streaming dan rekaman...", "Aksesoris Komputer");
$monitor = new Produk("images/monitor.jpeg", "LG UltraGear 27GN950-B", 8000000, 10, "monitor gaming 4K dengan refresh rate 144Hz dan dukungan HDR...", "Aksesoris Komputer");
$joystick = new Produk("images/joystik.jpeg", "Logitech Extreme 3D Pro", 750000, 35, "joystick dengan presisi tinggi untuk simulasi penerbangan dan game...", "Aksesoris Komputer");

$list_produk = [$mouse, $keyboard, $cpu, $gpu, $fan, $mic, $monitor, $joystick];
foreach ($list_produk as $product) {
    echo '<div class="barang">';
    $product->tampilkaninfo();
    echo '</div>';
}


?>
</div>
</body>
</html>
