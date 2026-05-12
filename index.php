<!DOCTYPE html>
<html>
<head>
    <title>Absensi Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Form Absensi Mahasiswa</h2>

    <form method="POST">
        <label>Nama Mahasiswa</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Status Kehadiran</label><br>

        <select name="status">
            <option value="Hadir">Hadir</option>
            <option value="Izin">Izin</option>
            <option value="Sakit">Sakit</option>
            <option value="Tidak Hadir">Tidak Hadir</option>
        </select>

        <br><br>

        <button type="submit">Submit</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $nama = $_POST['nama'];
        $status = $_POST['status'];

        echo "<div class='hasil'>";
        echo "<h3>Hasil Absensi</h3>";
        echo "Nama Mahasiswa : $nama <br>";
        echo "Status : $status <br><br>";

        if ($status == "Hadir") {
            echo "Anda hadir hari ini";
        } 
        else if ($status == "Izin") {
            echo "Anda izin";
        } 
        else if ($status == "Sakit") {
            echo "Semoga cepat sembuh";
        } 
        else {
            echo "Anda tidak hadir hari ini";
        }

        echo "</div>";
    }
    ?>

</div>

</body>
</html>