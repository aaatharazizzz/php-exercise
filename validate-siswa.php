<?php
function validate_siswa($nama, $alamat, $kelamin, $agama_id) : bool {
    $nama_len = strlen($nama);
    $alamat_len = strlen($alamat);
    if($nama_len <= 0 || $nama_len > 100) {
        return false;
    }
    if($alamat_len <= 0 || $alamat_len > 255) {
        return false;
    }
    if($kelamin != "L" && $kelamin != "P") {
        return false;
    }
    if(filter_var($agama_id, FILTER_VALIDATE_INT) == false) {
        return false;
    }
    return true;
}