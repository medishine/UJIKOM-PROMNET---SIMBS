<?php
session_start();

// koneksi
$host = "localhost";
$user = "root";
$pass = "";
$db   = "simbs";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) die("Koneksi gagal: " . mysqli_connect_error());


// ----------------------
// USER REGISTER & LOGIN
// ----------------------
function register($data){
    global $conn;
    
    $username = strtolower(trim(mysqli_real_escape_string($conn, $data['username'])));
    $email = strtolower(trim(mysqli_real_escape_string($conn, $data['email'])));
    $password = $data['password'];
    $confirm = $data['confirm_password'];

    // cek username/email
    $cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' OR email='$email'");
    if(mysqli_num_rows($cek) > 0){
        return "username atau email sudah terdaftar!";
    }

    if ($password !== $confirm){
        return "konfirmasi password tidak sesuai!";
    }

    if (strlen($password) < 8){
        return "password minimal 8 karakter!";
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO user (username,email,password) 
                         VALUES ('$username','$email','$hash')");
    return true;
}

function login($data){
    global $conn;

    $username = strtolower(trim(mysqli_real_escape_string($conn,$data['username'])));
    $password = $data['password'];

    $result = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
    if (mysqli_num_rows($result) != 1) {
        return "username salah";
    }

    $row = mysqli_fetch_assoc($result);
    if (!password_verify($password, $row['password'])){
        return "password salah";
    }

    $_SESSION['login'] = true;
    $_SESSION['username'] = $row['username'];
    $_SESSION['id_user'] = $row['id_user'];

    return true;
}


// ----------------------
// GENERIC QUERY
// ----------------------
function query($sql){
    global $conn;
    $res = mysqli_query($conn, $sql);
    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) $rows[] = $r;
    return $rows;
}


// ----------------------
// KATEGORI CRUD
// ----------------------
function get_all_kategori(){
    return query("SELECT * FROM kategori ORDER BY tanggal_input DESC");
}

function get_kategori_by_id($id){
    $id = (int)$id;
    $res = query("SELECT * FROM kategori WHERE id_kategori=$id");
    return $res ? $res[0] : null;
}

function tambah_kategori($data){
    global $conn;

    $nama = mysqli_real_escape_string($conn, $data['nama_kategori']);
    mysqli_query($conn, "INSERT INTO kategori (nama_kategori, tanggal_input)
                         VALUES('$nama', NOW())");
    return mysqli_affected_rows($conn);
}

function ubah_kategori($data){
    global $conn;

    $id = (int)$data['id_kategori'];
    $nama = mysqli_real_escape_string($conn, $data['nama_kategori']);

    mysqli_query($conn, "UPDATE kategori SET nama_kategori='$nama' WHERE id_kategori=$id");
    return mysqli_affected_rows($conn);
}

function hapus_kategori($id){
    global $conn;

    $id = (int)$id;
    mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori=$id");
    return mysqli_affected_rows($conn);
}



// ----------------------
// UPLOAD COVER
// ----------------------
function upload_cover(){
    if (!isset($_FILES['cover'])) return null;

    $nama = $_FILES['cover']['name'];
    $size = $_FILES['cover']['size'];
    $err  = $_FILES['cover']['error'];
    $tmp  = $_FILES['cover']['tmp_name'];

    if ($err === 4){
        return null; // tidak upload
    }

    $extValid = ['jpg','jpeg','png','webp'];
    $ext = strtolower(pathinfo($nama, PATHINFO_EXTENSION));

    if (!in_array($ext, $extValid)){
        return false;
    }

    if ($size > 2000000){ // 2MB
        return false;
    }

    if (!is_dir("img")) mkdir("img");

    $namaBaru = uniqid("cover_") . "." . $ext;

    move_uploaded_file($tmp, "img/".$namaBaru);

    return $namaBaru;
}



// ----------------------
// BUKU CRUD
// ----------------------
function get_buku_paginated($limit, $offset){
    return query("SELECT b.*, k.nama_kategori
                  FROM buku b 
                  LEFT JOIN kategori k ON b.id_kategori=k.id_kategori 
                  ORDER BY b.tanggal_input DESC
                  LIMIT $limit OFFSET $offset");
}

function count_buku(){
    global $conn;
    $r = mysqli_query($conn,"SELECT COUNT(*) AS total FROM buku");
    $a = mysqli_fetch_assoc($r);
    return (int)$a['total'];
}

function get_buku_by_id($id){
    return query("SELECT * FROM buku WHERE id_buku=$id")[0] ?? null;
}


// INSERT BUKU
function tambah_buku($data){
    global $conn;

    $judul = mysqli_real_escape_string($conn,$data['judul']);
    $penulis = mysqli_real_escape_string($conn,$data['penulis']);
    $penerbit = mysqli_real_escape_string($conn,$data['penerbit']);
    $harga = (int)$data['harga'];
    $kategori = (int)$data['id_kategori'];
    $ket = mysqli_real_escape_string($conn,$data['keterangan']);

    $cover = upload_cover();
    if ($cover === false){
        return 0; // gagal validasi upload
    }

    mysqli_query($conn, 
        "INSERT INTO buku (judul,penulis,penerbit,harga,id_kategori,cover,tanggal_input,keterangan)
         VALUES ('$judul','$penulis','$penerbit',$harga,$kategori,'$cover',NOW(),'$ket')");

    return mysqli_affected_rows($conn);
}


// UPDATE BUKU
function ubah_buku($data){
    global $conn;

    $id = (int)$data['id_buku'];
    $judul = mysqli_real_escape_string($conn,$data['judul']);
    $penulis = mysqli_real_escape_string($conn,$data['penulis']);
    $penerbit = mysqli_real_escape_string($conn,$data['penerbit']);
    $harga = (int)$data['harga'];
    $kategori = (int)$data['id_kategori'];
    $ket = mysqli_real_escape_string($conn,$data['keterangan']);

    // cover lama
    $old = $data['cover_lama'];

    // cek apakah user upload cover baru?
    $cover = upload_cover();
    if ($cover === false){
        return 0; // gagal validasi
    }

    // jika tidak upload, tetap pakai yang lama
    if ($cover === null){
        $cover = $old;
    }

    mysqli_query($conn,
        "UPDATE buku SET 
            judul='$judul',
            penulis='$penulis',
            penerbit='$penerbit',
            harga=$harga,
            id_kategori=$kategori,
            cover='$cover',
            keterangan='$ket'
         WHERE id_buku=$id");

    return mysqli_affected_rows($conn);
}


// DELETE BUKU
function hapus_buku($id){
    global $conn;

    $id = (int)$id;
    mysqli_query($conn,"DELETE FROM buku WHERE id_buku=$id");
    return mysqli_affected_rows($conn);
}
?>
