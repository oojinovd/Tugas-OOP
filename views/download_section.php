<?php
$tanaman = $tanaman ?? [];

/* TAMBAH TANAMAN */
if (isset($_POST['tambah_tanaman'])) {

    $nama = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $harga = $_POST['harga'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "assets/images/" . $gambar);

    $data = $nama . "|" . $jenis . "|" . $harga . "|" . $gambar . "\n";

    file_put_contents("tanaman.txt", $data, FILE_APPEND);
}

/* PEMESANAN */
if (isset($_POST['pesan_tanaman'])) {

    $namaPembeli = $_POST['nama_pembeli'];
    $namaTanaman = $_POST['nama_tanaman'];
    $jumlah = $_POST['jumlah'];

    $struk = $_FILES['struk']['name'];
    $tmpStruk = $_FILES['struk']['tmp_name'];

    move_uploaded_file($tmpStruk, "assets/images/" . $struk);

    $pesanan = $namaPembeli . "|" . $namaTanaman . "|" . $jumlah . "|" . $struk . "\n";

    file_put_contents("pesanan.txt", $pesanan, FILE_APPEND);
}
?>

<section class="product">
    <h2>Data Pemesanan</h2>

    <div class="grid">

        <?php
        if(file_exists("pesanan.txt")){

            $pesanan = file("pesanan.txt");

            foreach($pesanan as $p){

                list($namaPembeli, $namaTanaman, $jumlah, $struk) = explode("|", trim($p));
        ?>

        <div class="card">
            <img src="assets/images/<?= $struk; ?>">

            <div class="card-body">
                <h3><?= $namaPembeli; ?></h3>

                <p>Tanaman : <?= $namaTanaman; ?></p>

                <p>Jumlah : <?= $jumlah; ?></p>

                <br>

                <a href="assets/images/<?= $struk; ?>" download class="download-btn">
                    Download Struk
                </a>

            </div>
        </div>

        <?php
            }
        } else {
            echo "<p>Belum ada data pemesanan.</p>";
        }
        ?>

    </div>
</section>
