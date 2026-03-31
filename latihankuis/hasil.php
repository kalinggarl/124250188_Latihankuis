<?php
$nama = $_POST['nama'];
$kucing = $_POST['kucing'];
$alamat = $_POST['alamat'];
$pembayaran = $_POST['pembayaran'];
?>

<?php
$tambahan = isset($_POST['tambahan']) ? $_POST['tambahan'] : [];
?>

<?php
$harga_kucing = 0;
if ($kucing == "Joko") $harga_kucing = 3000000;
elseif ($kucing == "Juminten") $harga_kucing = 5000000;
elseif ($kucing == "Iput") $harga_kucing = 4000000;
elseif ($kucing == "Nyimeng") $harga_kucing = 1500000;
elseif ($kucing == "Sukijat") $harga_kucing = 2000000;
elseif ($kucing == "Kurniawan") $harga_kucing = 3500000;
?>

<?php
$total_tambahan = 0;
foreach ($tambahan as $item) {
    if ($item == "vaksin") $total_tambahan += 600000;
    elseif ($item == "baju") $total_tambahan += 200000;
    elseif ($item == "snack") $total_tambahan += 100000;
    elseif ($item == "kandang") $total_tambahan += 1000000;
}
?>

<?php
$total = $harga_kucing + $total_tambahan;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Adopsi</title>
     <link rel="stylesheet" href="hasil.css">
    
</head>
<body>

<div class="hasil-container">
<h2 class="notifbox">
    <img src="img/hasil.jpeg" alt="">
    Mantap!! <?php echo $nama;?> berhasil maengadopsi si <?php echo $kucing; ?>🐱🐈
    
</h2>

<h1 class="judul">Hasil Adopsi</h1>

<p> <strong>Nama:</strong> <?php echo $nama; ?></p>
<p> <strong>Kucing:</strong> <?php echo $kucing; ?></p>
<p> <strong>Alamat:</strong> <?php echo $alamat; ?></p>
<p> <strong>Payment:</strong> <?php echo $pembayaran; ?></p>
<hr>

<p> <strong>Harga meng: </strong> Rp <?php echo number_format($harga_kucing,0,',','.');; ?></p>
<p>Tambahan : </p>
   <ul>
<?php
foreach ($tambahan as $item) {
    if ($item == "vaksin") echo "<li>Vaksin (Rp 600.000)</li>";
    elseif ($item == "baju") echo "<li>Baju dan Aksesoris (Rp 200.000)</li>";
    elseif ($item == "snack") echo "<li>Snack (Rp 100.000)</li>";
    elseif ($item == "kandang") echo "<li>Kandang (Rp 1.000.000)</li>";
}
?>
</ul> 

<p> <strong>Total Tambahan:</strong> Rp <?php echo number_format($total_tambahan,0,',','.'); ?></p>
<hr>
<h1 class="total-text">💰Total Akhir : Rp  <?php echo number_format($total,0,',','.');?> </h1>

<div class="back">
<a href="index.html">Kembali</a>
</div>

</div>

</body>
</html>