<?php
include 'config/database.php';

if(isset($_POST['daftar'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $ortu = mysqli_real_escape_string($conn, $_POST['nama_orangtua']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    
    // Upload file
    $target_dir = "assets/css/uploads/";
    $file_name = time() . "_" . basename($_FILES["bukti"]["name"]);
    $target_file = $target_dir . $file_name;
    
    if(move_uploaded_file($_FILES["bukti"]["tmp_name"], $target_file)) {
        $query = "INSERT INTO pendaftar (nama_lengkap, nama_orangtua, alamat, no_hp, bukti_pembayaran) 
                  VALUES ('$nama', '$ortu', '$alamat', '$no_hp', '$file_name')";
        
        if(mysqli_query($conn, $query)) {
            header("Location: index.php?pesan=Pendaftaran berhasil! Silahkan cek status melalui No. HP");
        } else {
            header("Location: index.php?pesan=Gagal mendaftar, silahkan coba lagi");
        }
    } else {
        header("Location: index.php?pesan=Gagal upload file");
    }
}
?>