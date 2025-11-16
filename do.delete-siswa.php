<?php
include $_SERVER['DOCUMENT_ROOT'] . "/config.php";
include $_SERVER['DOCUMENT_ROOT'] . "/validate-siswa.php";

$connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
if(!$connection) {
    die("Connection to MySQL Failed : " . $connection -> connect_error);
}
if(isset($_POST["delete-submit"])) {
    $id = $_POST["id"];
    if(filter_var($id, FILTER_VALIDATE_INT) == false) {
        header("Location: /list-siswa.php?deletestatus=error");
        exit();
    }
    
    $stmt = $connection->prepare("SELECT pasfoto_path FROM Siswa WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $pasfoto = $stmt->get_result()->fetch_assoc();
    if($pasfoto["pasfoto_path"] != null && is_file("images/" . $pasfoto["pasfoto_path"])) {
        unlink("images/" . $pasfoto["pasfoto_path"]);
    }

    $stmt = $connection->prepare("DELETE FROM Siswa WHERE id = ?");
    $stmt->bind_param("i", $id);
    try {
        $delete_success = $stmt->execute();
        if($delete_success) {
            header("Location: /list-siswa.php?deletestatus=success");
            exit();
        } else {
            header("Location: /list-siswa.php?deletestatus=error");
            exit();
        }
    } catch(Exception $e) {
        header("Location: /list-siswa.php?deletestatus=error");
        exit();
    }
   

} else {
    http_response_code(403);
    die("403 Forbidden");
}