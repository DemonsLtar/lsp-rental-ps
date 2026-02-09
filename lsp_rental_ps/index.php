<?php
session_start();

$ps = [
  ["ps3", 150000, "img/ps3.jpg"],
  ["ps4", 250000, "img/ps4.webp"],
  ["ps5", 400000, "img/ps5.webp"]
];

$nama        = $_POST['nama'] ?? "";
$jk          = $_POST['jk'] ?? "";
$identitas   = $_POST['no-identitas'] ?? "";
$tipeps      = $_POST['tipeps'] ?? "";
$tanggal     = $_POST['tanggal'] ?? "";
$durasi      = $_POST['durasi'] ?? 0;
$snack       = isset($_POST['snack']);

$harga = 0;
$total = "";

foreach ($ps as $p) {
  if ($p[0] == $tipeps) {
    $harga = $p[1];
    break;
  }
}

function hitungTotal($harga, $durasi, $snack) {
  $total = $harga * $durasi;

  if ($durasi >= 3) {
    $total -= 0.10 * $total;
  }

  if ($snack) {
    $total += 20000 * $durasi;
  }

  return $total;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  if (isset($_POST['hitung'])) {
    $total = hitungTotal($harga, $durasi, $snack);
  }

  if (isset($_POST['simpan'])) {
    $total = hitungTotal($harga, $durasi, $snack);

    $_SESSION['pesanan'][] = [
      "nama" => $nama,
      "jk" => $jk,
      "identitas" => $identitas,
      "ps" => $tipeps,
      "tanggal" => $tanggal,
      "durasi" => $durasi,
      "snack" => $snack ? "Ya" : "Tidak",
      "total" => $total
    ];

    echo "<script>alert('Data berhasil disimpan');</script>";
  }

}
?> 
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>RENTAL PS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">RENTAL PS</a>
      <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#">Home</a>
            </li>
            </li>
          <li class="nav-item">
              <a class="nav-link" href="#pesan">RENTAL PS</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#tentang">Tentang Kami</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </div>
</nav>

<section class="hero">
  <div class="container py-5">
    <div class="row align-item-center">
      <div class="col-lg-7">
        <h1 class="py-5">Selamat Datang di Rental PS</h1>
        <p class="py-3">Pilih PS yang kamu inginkan</p>
        <a href="#pesan" class="btn btn-primary btn-lg">Lihat PS</a>
      </div>
      <div class="col-lg-5">
        <img class="img-thumbnail" src="<?= $ps[0][2] ?>" alt="hero image">
      </div>
    </div>
  </div>
</section>



<section class="produk py-5 bg-dark">
  <div class="container">
    <h1 class="fw-bold text-center bg-secondary text-light">Paket PS</h1>
    <div class="row">
      <?php foreach ($ps as $p): ?>
      <div class="col-md-4">
        <div class="card" style="width: 18rem;">
          <center><img src="<?= $p[2] ?>" class="card-img-top"></center>
          <div class="card-body">
            <h4 class="fw-bold"><?= $p[0] ?></h4>
            <p>Rp. <?= number_format($p[1]) ?></p>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<br>
<section id="pesan" class="pesan-ps">
    <div class="container">
      <div class="card">
        <div class="card-header">Pemesanan Rental PS</div>
          <div class="card-body">

            <form method="post" action="#pesan">

            <div class="mb-3">
            <label>Nama</label>
            <input type="text" class="form-control" name="nama" value="<?= $nama ?>" required>
            </div>

            <div class="mb-3">
            <label>Jenis Kelamin</label><br>
            <input type="radio" name="jk" value="Laki-laki" <?= $jk=="Laki-laki"?"checked":"" ?> required> Laki-laki
            <input type="radio" name="jk" value="Perempuan" <?= $jk=="Perempuan"?"checked":"" ?> required> Perempuan
            </div>

            <div class="mb-3">
            <label>No Identitas</label>
            <input type="text" class="form-control" name="no-identitas" value="<?= $identitas ?>" minlength="16" maxlength="16" required>
            </div>

            <div class="mb-3">
            <label>Tipe PS</label>
            <select class="form-select" name="tipeps" onchange="this.form.submit()">
            <option value="">-- Pilih PS --</option>
            <?php foreach ($ps as $p): ?>
            <option value="<?= $p[0] ?>" <?= $tipeps==$p[0]?'selected':'' ?>>
            <?= ucfirst($p[0]) ?> <!--uppercase first letter -->
            </option>
            <?php endforeach; ?>
            </select>
            </div>

            <div class="mb-3">
            <label>Harga / Jam</label>
            <input type="text" class="form-control" value="<?= $harga ?>" readonly>
            </div>

            <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" class="form-control" name="tanggal" value="<?= $tanggal ?>" required>
            </div>

            <div class="mb-3">
            <label>Durasi (jam)</label>
            <input type="number" class="form-control" name="durasi" value="<?= $durasi ?>" required>
            </div>

            <div class="mb-3">
            <input type="checkbox" name="snack" <?= $snack?"checked":"" ?>>
            <label>snack (+20. 000 / Jam)</label>
            </div>

            <div class="mb-3">
            <label>Total Harga</label>
            <input type="text" class="form-control" value="<?= $total ?>" readonly>
            </div>

            <button type="submit" name="hitung" class="btn btn-primary">Hitung Total</button>
            <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
            <button type="submit" name="cancel" class="btn btn-danger">Cancel</button>

            </form>
          </div>
        </div>
      </div>
    </section>

<section id="tentang" class="container mt-5">
    <h3 class="mb-3">Tentang Kami</h3>
    <p>Kami adalah jasa rental PS yang berlokasi di Jakarta.</p>
    <ul>
      <li>Alamat : Jl. Contoh No. 123</li>
      <li>Telp : 0812-3456-7890</li>
      <li>Email : rentalPS@email.com</li>
    </ul>
  </section>

</body>
</html>