<?php
    if(isset($_GET['code'])){
        $code = $_GET['code'];
        $sql = "SELECT * FROM mahasiswa where verif_code = '$code'";
        $query = mysqli_query($con,$sql);
        if(mysqli_num_rows($query) > 0){
            $user = mysqli_fetch_assoc($query);
            $id = $user['id_mahasiswa'];
            $sql =  "UPDATE mahasiswa set verif_status=1 where id_mahasiswa=$id";
            $query = mysqli_query($con,$sql);
            if($query){
                echo "VERIFIKASI BERHASIL ";
            }else{
                echo "VERIFIKASI GAGAL ERROR : ".$query;
            }
        }else {
            echo "CODE TIDAK DITEMUKAN ATAU TIDAK VALID";
        }
    }else {
        echo "code ga nih";
    }

    header('location: login.php');
?>