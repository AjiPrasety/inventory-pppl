<?php
session_start();

$conn = mysqli_connect("localhost","root","","stockbarang");

function koneksi() {
    global $conn;
    return $conn;
}

if(isset($_POST['addnewbarang'])){
    $namabarang = $_POST['namabarang'];
    $deskripsi = $_POST['deskripsi'];
    $stok = $_POST['stok'];

    $addtotable = mysqli_query($conn, "insert into stokbarang (namabarang, deskripsi, stok) values('$namabarang','$deskripsi','$stok')");
    if($addtotable){
        header('location:index.php');
    } else {
        echo 'Gagal insert: '.mysqli_error($conn);
        header('location:index.php');
    }
}

if(isset($_POST['barangmasuk'])){
    $barang = $_POST['barang'];
    $penerima = $_POST['penerima'];
    $qty = $_POST['qty'];

    $cekstoksekarang = mysqli_query($conn, "select * from stokbarang where idbarang='$barang'");
    $ambildatanya = mysqli_fetch_array($cekstoksekarang);

    $stoksekarang = $ambildatanya['stok'];
    $tambahkanstoksekarangdenganquantity = $stoksekarang+$qty;

    $addtomasuk = mysqli_query($conn,"insert into `barang masuk` (idbarang, keterangan, qty) values ('$barang', '$penerima','$qty')");
    $updatestokmasuk = mysqli_query($conn, "update stokbarang set stok='$tambahkanstoksekarangdenganquantity' where idbarang='$barang'");
     if($addtomasuk&&$updatestokmasuk){
        header('location:masuk.php');
    } else {
        echo 'Gagal';
        header('location:masuk.php');
    }
}

if(isset($_POST['addbarangkeluar'])){
    $barang = $_POST['barang'];
    $penerima = $_POST['penerima'];
    $qty = $_POST['qty'];

    $cekstoksekarang = mysqli_query($conn, "select * from stokbarang where idbarang='$barang'");
    $ambildatanya = mysqli_fetch_array($cekstoksekarang);

    $stoksekarang = $ambildatanya['stok'];

    if($stoksekarang >= $qty){

    $tambahkanstoksekarangdenganquantity = $stoksekarang-$qty;

    $addtokeluar = mysqli_query($conn,"insert into barangkeluar (idbarang, penerima, qty) values ('$barang', '$penerima','$qty')");
    $updatestokmasuk = mysqli_query($conn, "update stokbarang set stok='$tambahkanstoksekarangdenganquantity' where idbarang='$barang'");
     if($addtokeluar&&$updatestokmasuk){
        header('location:keluar.php');
    } else {
        echo 'Gagal';
        header('location:keluar.php');
    }
} else {
    echo '
    <script>
        alert("stok saat ini tidak mencukupi");
        window.location.href="keluar.php"
    </script>
    ';
}

}

if(isset($_POST['updatebarang'])){
    $idb = $_POST['idb'];
    $namabarang = $_POST['namabarang'];
    $deskripsi = $_POST['deskripsi'];
    $stok = $_POST['stok'];

    $update = mysqli_query($conn, "update stokbarang set namabarang= '$namabarang', deskripsi= '$deskripsi', stok='$stok' where idbarang ='$idb'");
    if($update){
         header('location:index.php');
    } else {
        echo 'Gagal update: '.mysqli_error($conn);
        header('location:index.php');
    }
}

if(isset($_POST['hapusbarang'])){
    $idb = $_POST['idb'];

    $hapus = mysqli_query($conn, "delete from stokbarang where idbarang='$idb'");
    if($hapus){
         header('location:index.php');
    } else {
        echo 'Gagal';
        header('location:index.php');
    }
}

//datamasuk

if(isset($_POST['updatebarangmasuk'])){
    $idb = $_POST['idb'];
    $idm = $_POST['idm'];
    $deskripsi = $_POST['keterangan'];
    $qty = $_POST['qty'];

    $lihatstok = mysqli_query($conn, "select * from stokbarang where idbarang='$idb'");
    $stoknya = mysqli_fetch_array($lihatstok);
    $stokskrg = $stoknya['stok'];

    $qtyskrng = mysqli_query($conn, "select * from `barang masuk` where idmasuk='$idm'");
    $qtynya = mysqli_fetch_array($qtyskrng);
    $qtyskrng = $qtynya['qty'];

    if($qty>$qtyskrng){
        $selisih = $qty-$qtyskrng;
        $kurangin = $stokskrg + $selisih;
        $kurangistoknya = mysqli_query($conn, "update stokbarang set stok='$kurangin' where idbarang='$idb'");
        $updatenya = mysqli_query($conn, "update `barang masuk` set qty='$qty', keterangan='$deskripsi' where idmasuk='$idm'");
        if($kurangistoknya&&$updatenya){
            header('location:masuk.php');
    } else {
            echo 'Gagal';
            header('location:masuk.php');
        }
    } else {
         $selisih = $qtyskrng-$qty;
        $kurangin = $stokskrg - $selisih;
        $kurangistoknya = mysqli_query($conn, "update stokbarang set stok='$kurangin' where idbarang='$idb'");
        $updatenya = mysqli_query($conn, "update `barang masuk` set qty='$qty', keterangan='$deskripsi' where idmasuk='$idm'");
        if($kurangistoknya&&$updatenya){
            header('location:masuk.php');
    } else {
            echo 'Gagal';
            header('location:masuk.php');
        }
    }
}
 

if(isset($_POST['hapusbarangmasuk'])){
    $idb = $_POST['idb'];
    $qty = $_POST['qty'];
    $idm = $_POST['idm'];

    $getdatastokbarang = mysqli_query($conn, "select * from stokbarang where idbarang='$idb'");
    $data = mysqli_fetch_array($getdatastokbarang);
    $stokbarang = $data['stok'];

    $selisih = $stokbarang-$qty;

    $update = mysqli_query($conn, "update stokbarang set stok='$selisih' where idbarang='$idb'");
    $hapusdata = mysqli_query($conn, "delete from `barang masuk` where idmasuk='$idm'");

    if($update&&$hapusdata){
        header('location:masuk.php');
    } else {
         header('location:masuk.php');
    }

}

//datakeluar

if(isset($_POST['updatebarangkeluar'])){
    $idb = $_POST['idb'];
    $idk = $_POST['idk'];
    $penerima = $_POST['penerima'];
    $qty = $_POST['qty'];

    $lihatstok = mysqli_query($conn, "select * from stokbarang where idbarang='$idb'");
    $stoknya = mysqli_fetch_array($lihatstok);
    $stokskrg = $stoknya['stok'];

    $qtyskrng = mysqli_query($conn, "select * from barangkeluar where idkeluar='$idk'");
    $qtynya = mysqli_fetch_array($qtyskrng);
    $qtyskrng = $qtynya['qty'];

    if($qty>$qtyskrng){
        $selisih = $qty-$qtyskrng;
        $kurangin = $stokskrg - $selisih;
        $kurangistoknya = mysqli_query($conn, "update stokbarang set stok='$kurangin' where idbarang='$idb'");
        $updatenya = mysqli_query($conn, "update barangkeluar set qty='$qty', penerima='$penerima' where idkeluar='$idk'");
        if($kurangistoknya&&$updatenya){
            header('location:keluar.php');
    } else {
            echo 'Gagal';
            header('location:keluar.php');
        }
    } else {
         $selisih = $qtyskrng-$qty;
        $kurangin = $stokskrg + $selisih;
        $kurangistoknya = mysqli_query($conn, "update stokbarang set stok='$kurangin' where idbarang='$idb'");
        $updatenya = mysqli_query($conn, "update barangkeluar set qty='$qty', penerima='$penerima' where idkeluar='$idk'");
        if($kurangistoknya&&$updatenya){
            header('location:keluar.php');
    } else {
            echo 'Gagal';
            header('location:keluar.php');
        }
    }
}
 

if(isset($_POST['hapusbarangkeluar'])){
    $idb = $_POST['idb'];
    $qty = $_POST['qty'];
    $idk = $_POST['idk'];

    $getdatastokbarang = mysqli_query($conn, "select * from stokbarang where idbarang='$idb'");
    $data = mysqli_fetch_array($getdatastokbarang);
    $stokbarang = $data['stok'];

    $selisih = $stokbarang+$qty;

    $update = mysqli_query($conn, "update stokbarang set stok='$selisih' where idbarang='$idb'");
    $hapusdata = mysqli_query($conn, "delete from barangkeluar where idkeluar='$idk'");

    if($update&&$hapusdata){
        header('location:keluar.php');
    } else {
         header('location:keluar.php');
    }

}


?>