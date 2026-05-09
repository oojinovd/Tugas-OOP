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

<section class="hero">
    <div>
        <h1>Plant Shop</h1>
        <p>Pemesanan tanaman hias terbaik</p>
        <a href="#produk" class="btn">Lihat Tanaman</a>
    </div>
</section>

<section class="about">
    <h2>Tentang Kami</h2>
    <p>Kami menyediakan tanaman hias berkualitas dengan harga terbaik.</p>
</section>

<section class="product" id="produk">
    <h2>Tanaman Populer</h2>

    <div class="grid">

        <?php foreach($tanaman as $t): ?>
        <div class="card">
            <img src="assets/images/<?= $t['gambar']; ?>">

            <div class="card-body">
                <h3><?= $t['nama']; ?></h3>
                <p><?= $t['jenis']; ?></p>
                <p><?= $t['harga']; ?></p>
            </div>
        </div>
        <?php endforeach; ?>

        <?php
        if(file_exists("tanaman.txt")){

            $baris = file("tanaman.txt");

            foreach($baris as $b){

                list($nama, $jenis, $harga, $gambar) = explode("|", trim($b));
        ?>

        <div class="card">
            <img src="assets/images/<?= $gambar; ?>">

            <div class="card-body">
                <h3><?= $nama; ?></h3>
                <p><?= $jenis; ?></p>
                <p><?= $harga; ?></p>
            </div>
        </div>

        <?php
            }
        }
        ?>

    </div>
</section>

<section class="order">
    <div class="order-container">
        <h2>Tambah Tanaman</h2>

        <form class="order-form" method="POST" enctype="multipart/form-data">

            <input type="text" name="nama" placeholder="Nama Tanaman" required>

            <input type="text" name="jenis" placeholder="Jenis Tanaman" required>

            <input type="text" name="harga" placeholder="Harga Tanaman" required>

            <input type="file" name="gambar" required>

            <button type="submit" name="tambah_tanaman">Tambah Tanaman</button>

        </form>
    </div>
</section>

<section class="order">
    <div class="order-container">
        <h2>Pemesanan Tanaman</h2>

        <form class="order-form" method="POST" enctype="multipart/form-data">

            <input type="text" name="nama_pembeli" placeholder="Nama Pembeli" required>

            <input type="text" name="nama_tanaman" placeholder="Nama Tanaman Yang Dibeli" required>

            <input type="number" name="jumlah" placeholder="Jumlah Pembelian" required>

            <label>Upload Struk Pembayaran</label>
            <input type="file" name="struk" required>

            <button type="submit" name="pesan_tanaman">Pesan Sekarang</button>

        </form>
    </div>
</section>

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

                <a class="download-btn"
                   href="assets/images/<?= $struk; ?>"
                   download>
                   Download Struk
                </a>
            </div>
        </div>

        <?php
            }
        }
        ?>

    </div>
</section>
