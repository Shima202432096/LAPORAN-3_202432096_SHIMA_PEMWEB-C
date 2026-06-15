
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Informasi Mata Kuliah</title>
</head>
<div style="text-align: center; color: #888; font-size: 0.8em; margin-top: 50px; padding: 20px; border-top: 1px solid #ccc;">
    SHIMA – 202432096
</div>
<body>

    <h2>Informasi Mata Kuliah Laboratorium</h2>
    <p>Nama: Shima</p>
    <p>Nim: 202432096</p>

    <form method="POST" action="">
        <label>Nama Mata Kuliah :</label><br>
        <input type="text" name="nama_matkul" placeholder="Contoh: Data Warehouse" required>
        <br><br>
        <button type="submit" name="submit">Cari</button>
    </form>

    <br>

    <?php
    if (isset($_POST['submit'])) {
        // 1. Tangkap nilai, gunakan strtolower dan trim sesuai instruksi
        $input = strtolower(trim($_POST['nama_matkul']));
        
        $ditemukan = false;
        $info = "";

        // 2. Gunakan struktur if/elseif/else untuk 8 mata kuliah
        if ($input == "data warehouse") {
            $info = "Laboratorium : Information Retrieval Laboratory <br> Nama Mata Kuliah : Data Warehouse <br> Kode : IR-001 <br> SKS : 3 SKS <br> Deskripsi : Mempelajari konsep dan implementasi gudang data.";
            $ditemukan = true;
        } elseif ($input == "data mining") {
            $info = "Laboratorium : Information Retrieval Laboratory <br> Nama Mata Kuliah : Data Mining <br> Kode : IR-002 <br> SKS : 3 SKS <br> Deskripsi : Mempelajari teknik ekstraksi informasi dari data besar.";
            $ditemukan = true;
        } elseif ($input == "pengantar big data") {
            $info = "Laboratorium : Information Retrieval Laboratory <br> Nama Mata Kuliah : Pengantar Big Data <br> Kode : IR-003 <br> SKS : 3 SKS <br> Deskripsi : Pengenalan teknologi pemrosesan data skala besar.";
            $ditemukan = true;
        } elseif ($input == "pemrograman mobile") {
            $info = "Laboratorium : Information Retrieval Laboratory <br> Nama Mata Kuliah : Pemrograman Mobile <br> Kode : IR-004 <br> SKS : 3 SKS <br> Deskripsi : Pengembangan aplikasi untuk perangkat bergerak.";
            $ditemukan = true;
        } elseif ($input == "pemrograman visual") {
            $info = "Laboratorium : Software Engineering Laboratory <br> Nama Mata Kuliah : Pemrograman Visual <br> Kode : SE-101 <br> SKS : 3 SKS <br> Deskripsi : Membangun aplikasi desktop dengan antarmuka grafis.";
            $ditemukan = true;
        } elseif ($input == "rekayasa perangkat lunak") {
            $info = "Laboratorium : Software Engineering Laboratory <br> Nama Mata Kuliah : Rekayasa Perangkat Lunak <br> Kode : SE-102 <br> SKS : 3 SKS <br> Deskripsi : Prinsip-prinsip pengembangan software sistematis.";
            $ditemukan = true;
        } elseif ($input == "pemrograman web") {
            $info = "Laboratorium : Software Engineering Laboratory <br> Nama Mata Kuliah : Pemrograman Web <br> Kode : SE-103 <br> SKS : 3 SKS <br> Deskripsi : Mempelajari pengembangan aplikasi berbasis web. Mencakup HTML, CSS, PHP, dan koneksi ke database.";
            $ditemukan = true;
        } elseif ($input == "basis data") {
            $info = "Laboratorium : Software Engineering Laboratory <br> Nama Mata Kuliah : Basis Data <br> Kode : SE-104 <br> SKS : 3 SKS <br> Deskripsi : Perancangan dan manajemen database relasional.";
            $ditemukan = true;
        }

        // 3. Tampilkan hasil dengan <fieldset> atau pesan error
        if ($ditemukan) {
            echo "<fieldset>";
            echo "<legend>Hasil Pencarian</legend>";
            echo $info;
            echo "</fieldset>";
        } else {
            // Sesuai instruksi: Mata kuliah "[input]" tidak ditemukan.
            echo "Mata kuliah \"$input\" tidak ditemukan.";
        }
    }
    ?>

</body>
</html>