<?php
require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nama_pasien = $_POST['nama_pasien'];
    $alamat = $_POST['alamat'];
    $kontak_nama = $_POST['kontak_nama'];         
    $kontak_telepon = $_POST['kontak_telepon'];   
    $kontak_hubungan = $_POST['kontak_hubungan']; 

    try {
        
        $pdo->beginTransaction();       
        $sqlPasien = "INSERT INTO pasien (nama_pasien, alamat) VALUES (?, ?)";
        $stmtPasien = $pdo->prepare($sqlPasien);
        $stmtPasien->execute([$nama_pasien, $alamat]);
        $id_pasien_baru = $pdo->lastInsertId();
        $sqlKontak = "INSERT INTO kontak_darurat (id_pasien_fk, nama_kontak, telepon, hubungan) VALUES (?, ?, ?, ?)";
        $stmtKontak = $pdo->prepare($sqlKontak);

        
        for ($i = 0; $i < count($kontak_nama); $i++) {
            
            if (!empty($kontak_nama[$i])) {
                $stmtKontak->execute([
                    $id_pasien_baru,
                    $kontak_nama[$i],
                    $kontak_telepon[$i],
                    $kontak_hubungan[$i]
                ]);
            }
        }

        
        $pdo->commit();

        
        header("Location: detail_pasien.php?id=" . $id_pasien_baru . "&status=success");
        exit();

    } catch (Exception $e) {
        
        $pdo->rollBack();
        
        
        die("Terjadi Kesalahan Fatal: " . $e->getMessage() . "<br><a href='form_pasien.php'>Kembali</a>");
    }
} else {
    header("Location: form_pasien.php");
}
?>