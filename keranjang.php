<?php
include 'header.php';

if (isset($_POST['submit1'])) {
	// Update qty keranjang
	$id_keranjang = $_POST['id'];
	$qty          = $_POST['qty'];

	$edit = mysqli_query($conn, "UPDATE keranjang SET qty = '$qty' WHERE id_keranjang = '$id_keranjang'");
	if ($edit) {
		echo "
        <script>
            alert('KERANJANG BERHASIL DIPERBARUI');
            window.location = 'keranjang.php';
        </script>
        ";
	}
} elseif (isset($_GET['del'])) {
	// Hapus item keranjang
	$id_keranjang = $_GET['id'];
	$del = mysqli_query($conn, "DELETE FROM keranjang WHERE id_keranjang = '$id_keranjang'");
	if ($del) {
		echo "
        <script>
            alert('1 PRODUK DIHAPUS');
            window.location = 'keranjang.php';
        </script>
        ";
	}
}
?>

<div class="container" style="padding-bottom: 300px;">
	<h2 style="width: 100%; border-bottom: 4px solid #ff8680;"><b>Keranjang</b></h2>

	<table class="table table-striped">
		<?php
		if (isset($_SESSION['user'])) {
			$kode_cs = $_SESSION['kd_cs'];

			// CEK JUMLAH KERANJANG
			$cek = mysqli_query($conn, "SELECT * FROM keranjang WHERE kode_customer = '$kode_cs'");
			$jml = mysqli_num_rows($cek);

			if ($jml > 0) {
		?>
				<thead>
					<tr>
						<th scope="col">No</th>
						<th scope="col">Image</th>
						<th scope="col">Nama</th>
						<th scope="col">Harga</th>
						<th scope="col">Qty</th>
						<th scope="col">Ukuran</th>
						<th scope="col">SubTotal</th>
						<th scope="col">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					if (isset($_SESSION['kd_cs'])) {
						$kode_cs = $_SESSION['kd_cs'];

						// PAKAI HARGA DARI TABEL KERANJANG (k.harga)
						$result = mysqli_query($conn, "
                        SELECT 
                            k.id_keranjang AS keranjang,
                            k.kode_produk  AS kd,
                            k.nama_produk  AS nama,
                            k.qty          AS jml,
                            k.harga        AS hrg,
                            p.image        AS gambar,
                            k.ukuran       AS ukuran
                        FROM keranjang k 
                        JOIN produk p ON k.kode_produk = p.kode_produk
                        WHERE k.kode_customer = '$kode_cs'
                    ");

						$no    = 1;
						$hasil = 0;

						while ($row = mysqli_fetch_assoc($result)) {
							// pastikan tipe integer
							$harga  = (int)$row['hrg'];  // harga per item
							$jumlah = (int)$row['jml'];  // qty
							$sub    = $harga * $jumlah;  // subtotal

							$hasil += $sub;
					?>
							<tr>
								<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
									<input type="hidden" name="id" value="<?php echo $row['keranjang']; ?>">
									<th scope="row"><?= $no; ?></th>
									<td><img src="image/produk/<?= $row['gambar']; ?>" width="100"></td>
									<td><?= $row['nama']; ?></td>
									<td>Rp.<?= number_format($harga); ?></td>
									<td>
										<input type="number" name="qty" class="form-control"
											style="text-align: center;" value="<?= $jumlah; ?>">
									</td>
									<td><?= strtoupper($row['ukuran']); ?></td>
									<td>Rp.<?= number_format($sub); ?></td>
									<td>
										<button type="submit" name="submit1" class="btn btn-warning">Update</button> |
										<a href="keranjang.php?del=1&id=<?= $row['keranjang']; ?>"
											class="btn btn-danger"
											onclick="return confirm('Yakin ingin dihapus ?')">Delete</a>
									</td>
								</form>
							</tr>
					<?php
							$no++;
						} // end while
					} // end if kd_cs
					?>
					<tr>
						<td colspan="8" style="text-align: right; font-weight: bold;">
							Grand Total = Rp.<?= number_format($hasil); ?>
						</td>
					</tr>
					<tr>
						<td colspan="8" style="text-align: right; font-weight: bold;">
							<a href="index.php" class="btn btn-success">Lanjutkan Belanja</a>
							<a href="checkout.php?kode_cs=<?= $kode_cs; ?>" class="btn btn-primary">Checkout</a>
						</td>
					</tr>
				</tbody>
		<?php
			} else {
				// Keranjang kosong
				echo "
                    <tr>
                        <th scope='col'>No</th>
                        <th scope='col'>Image</th>
                        <th scope='col'>Nama</th>
                        <th scope='col'>Harga</th>
                        <th scope='col'>Qty</th>
                        <th scope='col'>SubTotal</th>
                        <th scope='col'>Action</th>
                    </tr>
                    <tr>
                        <td colspan='7' class='text-center bg-warning'>
                            <h5><b>KERANJANG BELANJA ANDA KOSONG</b></h5>
                        </td>
                    </tr>
                ";
			}
		} else {
			// Belum login
			echo "
                <tr>
                    <td colspan='7' class='text-center bg-danger'>
                        <h5><b>SILAHKAN LOGIN TERLEBIH DAHULU SEBELUM BERBELANJA</b></h5>
                    </td>
                </tr>
            ";
		}
		?>
	</table>
</div>

<?php
include 'footer.php';
?>