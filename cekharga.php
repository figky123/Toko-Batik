<?php 
include 'koneksi/koneksi.php';

$ukuran = $_POST['ukuran'];	
$kode   = $_POST['kode'];	

$result = mysqli_query($conn, "SELECT * FROM produk WHERE kode_produk = '$kode'");
$row    = mysqli_fetch_assoc($result);

$uk  = explode(",", $row['ukuran']);
$hrg = explode(",", $row['harga']);
$jml = count($uk);

$harga_numeric = 0;   // harga murni angka
$harga_display = "";  // harga tampilan

// jika ukuran dipilih (M/L)
for ($i=0; $i < $jml ; $i++) { 
    if (strtolower($ukuran) === strtolower($uk[$i])) {
        $harga_numeric = (int)$hrg[$i];
        $harga_display = "Rp. " . number_format($harga_numeric);
    }
}

// jika ukuran = 'nul'
if ($ukuran == "nul") {

    if (strpos($row['harga'], ',') === false) {
        // hanya 1 harga
        $harga_numeric = (int)$row['harga'];
        $harga_display = "Rp. " . number_format($harga_numeric);
    } else {
        // rentang harga
        $a = explode(",", $row['harga']);

        // harga terendah sebagai default
        $harga_numeric = (int)$a[0];

        $harga_display = "Rp. " . number_format($a[0]) 
                       . " - " . number_format(end($a));
    }
}

// kirim: tampilan | angka murni
echo $harga_display . "|" . $harga_numeric;
?>
