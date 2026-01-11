<?php 
include 'header.php';
	 // $_SESSION['cek'] = true;
	 //  $_SESSION['inv'] = "INV0003";

if(isset($_SESSION['inv'])){
	$inv = $_SESSION['inv'];
$result = mysqli_query($conn, "SELECT * FROM produksi WHERE kode_customer = '$kode_cs' and 
	invoice = '$inv'");
$row = mysqli_fetch_assoc($result);
$data = $row['tanggal'];
$ongkir = $row['ongkir'];
}
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<?php 
if(!isset($_SESSION['cek']) && !isset($_SESSION['inv'])){
 ?>


<div class="container" style="padding-bottom: 300px;">
	<div class="row">
<?php 
if(isset($_SESSION['msg'])){
 ?>
		<div class="col-md-6">
			<h3 class="alert-success">Pembayaran Berhasil Resi Akan Dikirimkan Ke Alamat Email Anda </h3>
			<div id="timer" style="font-size: 40px;" class="alert-warning text-center">	</div>
		
 <?php 
 unset($_SESSION['msg']);
}else{
?>
	<div class="col-md-6">
			<h3 class="alert-warning">Tidak Ada Pesanan</h3>
			<div id="timer" style="font-size: 40px;" class="alert-warning text-center">	</div>

<?php	
}
}
if(isset($_SESSION['cek']) && isset($_SESSION['inv'])){
 ?>
<div class="container" style="padding-bottom: 300px;">
	<h2 class="bg-success " style="padding: 10px;">Checkout Berhasil</h2>
	<div class="row">

		<div class="col-md-8">
			<h3>Sisa Waktu Pembayaran :</h3>
			<div id="timer" style="font-size: 40px;" class="alert-warning text-center">	</div>
<?php 
}
if(isset($_SESSION['cek'])){
 ?>

 				<table class="table table-stripped" style="background-color: #fff;">
				<tr>
					<th>No</th>
					<th>Nama</th>
					<th>Harga</th>
					<th>Qty</th>
					<th>Sub Total</th>
				</tr>
				<?php 
				$result = mysqli_query($conn, "SELECT * FROM produksi WHERE kode_customer = '$kode_cs' and invoice = '$inv'");
				$no=1;
				$hasil = 0;

				while($rows = mysqli_fetch_assoc($result)){
					?>
					<tr>
						<td><?= $no; ?></td>
						<td><?= $rows['nama_produk']; ?></td>

						<td>Rp.<?= number_format($rows['harga']); ?></td>
						<td><?= $rows['qty']; ?></td>
						<td>Rp.<?= number_format($rows['harga'] * $rows['qty']);  ?></td>
					</tr>
					<?php 
					$total = $rows['harga'] * $rows['qty'];
					$hasil += $total;
					$no++;
					$ong = $rows['ongkir'];
				}
			
				?>
				<tr>
					<td colspan="5" style="text-align: right;font-weight: bold;">Ongkir = <?= number_format($ong); ?></td>
				</tr>
				<tr>
					
					<td colspan="5" style="text-align: right; font-weight: bold;">Grand Total = <?= number_format($hasil+$ong); ?></td>
				</tr>
			</table>

			<h4>Bayar Sesuai Nominal Dibawah ini :</h4>
			<table class="table table-striped">
				<tr>
					<th>Total yang Harus dibayar</th>
					<th bgcolor="#EE5A24" style="color: #fff">Rp. <?php echo number_format($row['grand_total']+$ongkir); ?></th>
				</tr>
			</table>
<?php 
}
 ?>
		</div>
<?php 
if(isset($_SESSION['cek'])){
 ?>
		<div class="col-md-4">
			<h4>Informasi Pembayaran</h4>
			<table class="table table-striped">
				<tr>
					<td>Atas Nama</td>
					<td>Via Vallen</td>
				</tr>
				<tr>
					<td>No Rekening</td>
					<td>4581321302266340</td>
				</tr>
				<tr>
					<td>Bank</td>
					<td>BRI</td>
				</tr>
			</table>
		</div>
<?php 
}
 ?>
	</div>

	<div class="row">
<?php 
if(isset($_SESSION['cek'])){
 ?>
		<div class="col-md-6">
			<h4>Silahkan Upload Bukti Pembyaran disini :</h4>

			<form action="proses/bukti.php" method="POST" enctype="multipart/form-data">
				<input type="hidden" name="cs" value="<?php echo $kode_cs; ?>">
				<input type="hidden" name="inv" value="<?php echo $inv; ?>">
				<div class="form-group">
				<label>Pilih Gambar</label>	
				<input type="file" name="image" class="form-control">
				</div>

				<button type="submit" class="btn btn-warning">Upload</button>

			</form>

		</div>
<?php 
}
 ?>
	</div>

	<br>
	<br>
	<br>
	<br>

	

	
</div>
<script>
// Set waktu 10 menit dari sekarang (dalam milidetik)
var countDownDate = new Date().getTime() + (10 * 60 * 1000);

// Update setiap 1 detik
var x = setInterval(function() {

  // Waktu sekarang
  var now = new Date().getTime();

  // Selisih waktu
  var distance = countDownDate - now;

  // Hitung menit & detik
  var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  var seconds = Math.floor((distance % (1000 * 60)) / 1000);

  // Tampilkan di elemen dengan id="timer"
  if (document.getElementById("timer")) {
    document.getElementById("timer").innerHTML = 
      minutes + "m : " + seconds + "s";
  }

  // Kalau waktu habis
  if (distance <= 0) {

    // Panggil cek.php (misal buat update status)
    $.ajax({
      type : 'POST',
      url  : 'cek.php',
      success: function (data) {
        console.log(data);
      }
    });

    clearInterval(x);

    if (document.getElementById("timer")) {
      document.getElementById("timer").innerHTML = 
        "Batas Waktu Pembayaran Telah Berakhir";
    }
  }
}, 1000);
</script>



<?php 
include 'footer.php';
?>