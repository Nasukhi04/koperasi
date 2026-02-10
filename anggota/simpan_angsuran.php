<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

/* ==========================
   VALIDASI INPUT
========================== */
if(empty($_POST['id']) || empty($_POST['bayar'])){
    echo "<script>
        alert('Data tidak lengkap!');
        window.location='bayar_angsuran.php';
    </script>";
    exit;
}

$id    = mysqli_real_escape_string($conn, $_POST['id']);
$bayar = mysqli_real_escape_string($conn, $_POST['bayar']);

/* ==========================
   SIMPAN ANGSURAN
========================== */
$query = mysqli_query($conn, "
    INSERT INTO angsuran 
    (id_angsuran, id_pinjaman, tanggal, jumlah_bayar, sisa)
    VALUES 
    (NULL, '$id', CURDATE(), '$bayar', '0')
");

/* ==========================
   FEEDBACK USER
========================== */
if($query){
    echo "<script>
        alert('✅ Angsuran berhasil disimpan');
        window.location='dashboard.php';
    </script>";
} else {
    echo "<script>
        alert('❌ Gagal menyimpan angsuran');
        window.location='bayar_angsuran.php';
    </script>";
}
