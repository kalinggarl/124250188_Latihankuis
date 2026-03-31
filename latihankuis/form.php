<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
     <link rel="stylesheet" href="form.css">
</head>

<body class="homepage">

<div class="container-form">
<form action="hasil.php" method="POST">

<div class="title-form">
    <h1 class="kokoro">Adopsi Meng</h1>
    <p>Saatnya membawa anak bulu untuk menghiburmu!</p>
</div>

<label>Nama Lengkap</label> <br>
<input type="text" name="nama" placeholder="Masukan nama lengkap anda"><br>

<label>Kucing Pilihan</label><br>
<select name="kucing" id="">
    <option value="" disabled selected>Meng available</option>
    <option value="Joko"> Joko(3000k)</option>
    <option value="Juminten"> Juminten(5000k)</option>
    <option value="Iput"> Iput(4000k)</option>
    <option value="Nyimeng"> Nyimeng(1500k)</option>
    <option value="Sukijat"> Sukijat(2000k)</option>
    <option value="Kurniawan"> Kurniawan(3500k)</option>
</select> <br>

<label>Alamat</label><br>
<input type="text" name="alamat" placeholder="Tulis alamat rumah anda"><br>

<div>
<label>Tambahan</label><br>
<input type="checkbox" id="vaksin" name="tambahan[]" value="vaksin">
<label for="vaksin" class="box vaksin">Vaksin (600k)</label>

<input type="checkbox" id="baju" name="tambahan[]" value="baju">
<label for="baju" class="box baju">Baju dan Aksesoris (200k)</label>

<input type="checkbox" id="snack" name="tambahan[]" value="snack">
<label for="snack" class="box snack">Snack (100k)</label>

<input type="checkbox" id="kandang" name="tambahan[]" value="kandang">
<label for="kandang" class="box kandang">Kandang Kucing (1000k)</label>
</div><br>

<label for="">Metode Pembayaran</label><br>
<select name="pembayaran" id="">
    <option value="" disabled selected>Pilih metode</option>
    <option value="Qris"> Qris</option>
    <option value="Dana"> Dana</option>
    <option value="Gopay"> Gopay</option>
    <option value="Ovo"> Ovo</option>
    
</select><br>

<button type="submit">Adopsi sekarang</button>




</form>
</div>

</body>
</html>