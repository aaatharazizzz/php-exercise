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
    if(validate_siswa($nama, $alamat, $kelamin, $agama_id) == false) {
        header("Location: /form-daftar.php?status=error");
        exit();
    }
    $stmt = $connection->prepare("INSERT INTO Siswa (nama, alamat, kelamin, agama_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $nama, $alamat, $kelamin, $agama_id);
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