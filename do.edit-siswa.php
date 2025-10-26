<?php
include $_SERVER['DOCUMENT_ROOT'] . "/config.php";
include $_SERVER['DOCUMENT_ROOT'] . "/validate-siswa.php";

$connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
if(!$connection) {
    die("Connection to MySQL Failed : " . $connection -> connect_error);
}
if(isset($_POST["edit-submit"])) {
    $id = $_POST["id"];
    $nama = filter_var($_POST["nama"], FILTER_SANITIZE_STRING);
    $alamat = filter_var($_POST["alamat"], filter: FILTER_SANITIZE_STRING);
    $kelamin = $_POST["kelamin"];
    $agama_id = $_POST["agama"];
    if(filter_var($id, FILTER_VALIDATE_INT) == false
        || validate_siswa($nama, $alamat, $kelamin, $agama_id) == false) {
        header("Location: /list-siswa.php?editstatus=error");
        exit();
    }
    $stmt = $connection->prepare("UPDATE Siswa SET nama = ?, alamat = ?, kelamin = ?, agama_id = ? WHERE id = ?");
    $stmt->bind_param("sssii", $nama, $alamat, $kelamin, $agama_id, $id);
    try {
        $edit_success = $stmt->execute();
        if($edit_success) {
            header("Location: /list-siswa.php?editstatus=success");
            exit();
        } else {
            header("Location: /list-siswa.php?editstatus=error");
            exit();
        }
    } catch(Exception $e) {
        header("Location: /list-siswa.php?editstatus=error");
        exit();
    }
   

} else {
    http_response_code(403);
    die("403 Forbidden");
}