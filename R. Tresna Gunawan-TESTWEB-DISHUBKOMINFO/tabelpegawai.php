<!DOCTYPE html>
<?php
$koneksi = mysqli_connect("localhost","root","","db_pegawai");

// check connection
if (mysqli_connect_errno()) {
    echo "koneksi database gagal : " . mysqli_connect_error();
} 

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>R. Tresna Gunawan</title>
</head>
<link rel="stylesheet" href="style.css">
<body>
<table>
    <h1>Daftar Tabel Jabatan</h1>
    <thead>
      <tr>
        <th>ID</th>
        <th>Jabatan</th>
      </tr>
    </thead>
    <tbody>


<?php
    $sql = "SELECT * FROM jabatan";
    $result = $koneksi->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo 
            "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["jabatan"]."</td>
              </tr>";
            }
    }
?>




<table>
    <h1>Daftar Tabel Kepegawaian</h1>
    <thead>
      <tr>
        <th>ID</th>
        <th>NIP</th>
        <th>Nama Lengkap</th>
        <th>Jenis Kelamin</th>
        <th>Jabatan</th>
        <th>SKPD</th>
        <th>Unit Kerja</th>
        <th>Golongan</th>
        <th>Pangkat</th>
        <th>Alamat</th>
      </tr>
    </thead>
    <tbody>

<?php
    $sql = "SELECT * FROM pegawai";
    $result = $koneksi->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo 
            "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["nip"]."</td>
                <td>".$row["nama_lengkap"]."</td>
                <td>".$row["jenis_kelamin"]."</td>
                <td>".$row["jabatan_id"]."</td>
                <td>".$row["skpd_id"]."</td>
                <td>".$row["unit_kerja_id"]."</td>
                <td>".$row["nama_golongan"]."</td>
                <td>".$row["nama_pangkat"]."</td>
                <td>".$row["alamat_lengkap"]."</td>
              </tr>";
            }
    }
?>

<table>
    <h1>Daftar Tabel SKPD</h1>
    <thead>
      <tr>
        <th>ID</th>
        <th>SKPD</th>
      </tr>
    </thead>
    <tbody>


<?php
    $sql = "SELECT * FROM skpd";
    $result = $koneksi->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo 
            "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["skpd"]."</td>
              </tr>";
            }
    }
?>

<table>
    <h1>Daftar Tabel Unit Kerja</h1>
    <thead>
      <tr>
        <th>ID</th>
        <th>Unit Kerja</th>
        <th>SKPD ID</th>
      </tr>
    </thead>
    <tbody>


<?php
    $sql = "SELECT * FROM unit_kerja";
    $result = $koneksi->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo 
            "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["unit_kerja"]."</td>
                <td>".$row["skpd_id"]."</td>
              </tr>";
            }
    }
?>
</body>
</html>