<?php 
include 'header.php';
$kd = mysqli_real_escape_string($conn,$_GET['kode_cs']);
$cs = mysqli_query($conn, "SELECT * FROM customer WHERE kode_customer = '$kd'");
$rows = mysqli_fetch_assoc($cs);
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<div class="container" style="padding-bottom: 200px">
    <h2 style=" width: 100%; border-bottom: 4px solid #ff8680"><b>Checkout</b></h2>

    <!-- DAFTAR PESANAN -->
    <div class="row">
        <div class="col-md-6">
            <h4>Daftar Pesanan</h4>
            <table class="table table-stripped">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Ukuran</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Sub Total</th>
                </tr>
                <?php 
                $result = mysqli_query($conn, "SELECT * FROM keranjang WHERE kode_customer = '$kd'");

                $no = 1;
                $hasil = 0;
                $jum = 0;
                while  ($row = mysqli_fetch_assoc($result)){
                    $brt = $row['berat']*$row['qty'];
                    $jum += $brt;
                    ?>
                    <tr>
                        <td><?= $no; ?></td>
                        <td><?= $row['nama_produk']; ?></td>
                        <td><?= strtoupper($row['ukuran']); ?></td>
                        <td>Rp.<?= number_format($row['harga']); ?></td>
                        <td><?= $row['qty']; ?></td>
                        <td>Rp.<?= number_format($row['harga'] * $row['qty']);  ?></td>
                    </tr>
                    <?php 
                    $total = $row['harga'] * $row['qty'];
                    $hasil += $total;
                    $no++;
                }
                ?>
                <tr>
                    <td colspan="6" style="text-align: right; font-weight: bold;">Grand Total = <?= number_format($hasil); ?></td>
                </tr>
            </table>
        </div>
    </div>

    <!-- INFO -->
    <div class="row">
        <div class="col-md-6 bg-success">
            <h5>Pastikan Pesanan Anda Sudah Benar</h5>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-md-6 bg-warning">
            <h5>Isi form di bawah ini</h5>
        </div>
    </div>
    <br>

    <!-- FORM CHECKOUT -->
    <form action="proses/order.php" method="POST">
        <input type="hidden" name="kode_cs" value="<?= $kd; ?>">
        <input type="hidden" id="berat" name="berat" value="<?php echo $jum; ?>">

        <!-- hidden untuk simpan data hasil pilihan kota & ongkir -->
        <input type="hidden" name="prov" value="">
        <input type="hidden" name="kot" value="">
        <input type="hidden" name="tipe" value="">
        <input type="hidden" name="ekspedisi" value="">
        <input type="hidden" name="paket" value="">
        <input type="hidden" name="ongkir" value="">
        <input type="hidden" name="estimasi" value="">

        <!-- asal (kota pengirim) dummy, kalau mau bisa ganti id kota lain -->
        <input type="hidden" id="asal" name="asal" value="501"><!-- misal: 501 = Pekanbaru (dummy) -->

        <div class="form-group">
            <label for="exampleInputEmail1">Nama</label>
            <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Nama" name="nama" style="width: 557px;" value="<?= $rows['nama']; ?>" readonly>
        </div>

        <!-- PROVINSI & KOTA -->
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Provinsi</label>
                    <!-- DUMMY 5 PROVINSI -->
                    <select name="provinsi" id="provinsi" class="form-control">
                        <option value="">Pilih Provinsi Tujuan</option>
                        <option value="1">DKI Jakarta</option>
                        <option value="2">Jawa Barat</option>
                        <option value="3">Jawa Tengah</option>
                        <option value="4">Jawa Timur</option>
                        <option value="5">Riau</option>
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="kabupaten">Kota/Kabupaten</label>
                    <select id="kabupaten" name="kota" class="form-control">
                        <option value="">Pilih Kabupaten/Kota</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- ALAMAT & KODE POS -->
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="exampleInputPassword1">Alamat</label>
                    <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Alamat" name="almt">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label for="exampleInputPassword1">Kode Pos</label>
                    <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Kode Pos" name="kopos">
                </div>
            </div>
        </div>

        <!-- KURIR & PAKET -->
        <div class="row" style="border-bottom: 2px solid #cacaca; margin-bottom: 18px;">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Kurir</label>
                    <select id="kurir" name="kurir" class="form-control">
                        <option value="">-- Pilih Kurir --</option>
                        <option value="jne">JNE</option>
                        <option value="tiki">TIKI</option>
                        <option value="pos">POS INDONESIA</option>
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Paket</label>
                    <select id="paket" name="paket" class="form-control">
                        <option value="">Pilih Paket Pengiriman</option>
                    </select>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success"><i class="glyphicon glyphicon-shopping-cart"></i> Order Sekarang</button>
        <a href="keranjang.php" class="btn btn-danger">Cancel</a>
    </form>
</div>

<script type="text/javascript">
    $(document).ready(function(){

        // Ganti provinsi -> load kota/kabupaten dari cek_kabupaten.php (dummy)
        $('#provinsi').change(function(){
            var prov = $('#provinsi').val();

            $.ajax({
                type : 'GET',
                url  : 'cek_kabupaten.php',
                data : { prov_id : prov },
                success: function (data) {
                    $("#kabupaten").html(data);
                },
                error: function(xhr, status, error) {
                    console.log('Error cek_kabupaten:', status, error);
                }
            });
        });

        // Ganti kurir -> load paket & ongkir dari cek_ongkir.php (dummy)
        $("#kurir").change(function(){
            var asal  = $('#asal').val();
            var kab   = $('#kabupaten').val();
            var kurir = $('#kurir').val();
            var berat = $('#berat').val();

            $.ajax({
                type : 'POST',
                url  : 'cek_ongkir.php', // sudah dummy lokal, bukan lagi /inovasi/
                data : { 
                    'kab_id' : kab, 
                    'kurir'  : kurir, 
                    'asal'   : asal, 
                    'berat'  : berat
                },
                success: function (data) {
                    $("select[name=paket]").html(data);
                    $("input[name=ekspedisi]").val(kurir);
                },
                error: function(xhr, status, error) {
                    console.log('Error cek_ongkir:', status, error);
                }
            });
        });

        // Simpan nama provinsi/kota/tipe ke hidden input saat kota dipilih
        $("select[name=kota]").change(function(){
            var prov = $("option:selected", this).attr("nama_provinsi");
            var kota = $("option:selected", this).attr("nama_kota");
            var tipe = $("option:selected", this).attr("tipe_kota");

            $("input[name=prov]").val(prov);
            $("input[name=kot]").val(kota);
            $("input[name=tipe]").val(tipe);
        });

        // Simpan paket/ongkir/estimasi ke hidden input saat paket dipilih
        $("select[name=paket]").change(function(){
            var paket    = $("option:selected", this).attr("paket");
            var ongkir   = $("option:selected", this).attr("ongkir");
            var estimasi = $("option:selected", this).attr("etd");

            $("input[name=paket]").val(paket);
            $("input[name=ongkir]").val(ongkir);
            $("input[name=estimasi]").val(estimasi);
        });

    });
</script>

<?php 
include 'footer.php';
?>
