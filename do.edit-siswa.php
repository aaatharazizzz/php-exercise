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
    $input_pasfoto_name = $_FILES["pasfoto"]["name"]; 
    $temp_pasfoto_path = $_FILES["pasfoto"]["tmp_name"];
    if(filter_var($id, FILTER_VALIDATE_INT) == false
        || validate_siswa($nama, $alamat, $kelamin, $agama_id) == false) {
        header("Location: /list-siswa.php?editstatus=error");
        exit();
    }
    try {
        if(empty($input_pasfoto_name)) {
            $stmt = $connection->prepare("UPDATE Siswa SET nama = ?, alamat = ?, kelamin = ?, agama_id = ? WHERE id = ?");
            $stmt->bind_param("sssii", $nama, $alamat, $kelamin, $agama_id, $id);
        } else {
            $pasfoto_ext = pathinfo($input_pasfoto_name, PATHINFO_EXTENSION);
            $pasfoto_image_type = exif_imagetype($temp_pasfoto_path);
            if(!($pasfoto_image_type == IMAGETYPE_JPEG || $pasfoto_image_type == IMAGETYPE_PNG)) {
                header("Location: /list-siswa.php?editstatus=error");
                exit();
            }
            $stmt = $connection->prepare("SELECT pasfoto_path FROM Siswa WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $target_pasfoto_name = $stmt->get_result()->fetch_assoc()["pasfoto_path"];
            if(empty($target_pasfoto_name)) {
                do {
                    $target_pasfoto_name = uniqid("pasfoto_") . "." . $pasfoto_ext;
                } while(file_exists("images/" . $target_pasfoto_name));
            }

            if(move_uploaded_file($temp_pasfoto_path, "images/" . $target_pasfoto_name) == false) {
                header("Location: /list-siswa.php?editstatus=error");
                exit(); 
            } 
            $stmt = $connection->prepare("UPDATE Siswa SET nama = ?, alamat = ?, kelamin = ?, agama_id = ?, pasfoto_path = ? WHERE id = ?");
            $stmt->bind_param("sssisi", $nama, $alamat, $kelamin, $agama_id, $target_pasfoto_name, $id);
        }
    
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