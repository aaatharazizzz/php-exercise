<?php
include $_SERVER['DOCUMENT_ROOT'] . "/config.php";
include $_SERVER['DOCUMENT_ROOT'] . "/validate-siswa.php";

$connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
if(!$connection) {
    die("Connection to MySQL Failed : " . $connection -> connect_error);
}
if(isset($_POST["daftar-submit"])) {
    $nama = filter_var($_POST["nama"], FILTER_SANITIZE_STRING);
    $alamat = filter_var($_POST["alamat"], filter: FILTER_SANITIZE_STRING);
    $kelamin = $_POST["kelamin"];
    $agama_id = $_POST["agama"];
    if($_FILES["pasfoto"]["name"] == null) {
        header("Location: /form-daftar.php?status=error");
        exit();
    }
    $pasfoto_name = $_FILES["pasfoto"]["name"]; 
    $temp_pasfoto_path = $_FILES["pasfoto"]["tmp_name"];
    $pasfoto_image_type = exif_imagetype($temp_pasfoto_path);
    $pasfoto_ext = pathinfo($pasfoto_name, flags: PATHINFO_EXTENSION);
    if(validate_siswa($nama, $alamat, $kelamin, $agama_id) == false
    || !($pasfoto_image_type == IMAGETYPE_JPEG || $pasfoto_image_type == IMAGETYPE_PNG)) {
        header("Location: /form-daftar.php?status=error");
        exit();
    }
    do {
        $new_pasfoto_name = uniqid("pasfoto_") . "." . $pasfoto_ext;
    } while(file_exists("images/" . $new_pasfoto_name));
    if(move_uploaded_file($temp_pasfoto_path, "images/" . $new_pasfoto_name) == false) {
        header("Location: /form-daftar.php?status=error");
        exit(); 
    } 
    
    $stmt = $connection->prepare("INSERT INTO Siswa (nama, alamat, kelamin, agama_id, pasfoto_path) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssis", $nama, $alamat, $kelamin, $agama_id, $new_pasfoto_name);
    try {
        $insert_success = $stmt->execute();
        if($insert_success) {
            header("Location: /form-daftar.php?status=success");
            exit();
        } else {
            header("Location: /form-daftar.php?status=error");
            exit();
        }
    } catch(Exception $e) {
        header("Location: /form-daftar.php?status=error");
        exit();
    }
   

} else {
    http_response_code(403);
    die("403 Forbidden");
}