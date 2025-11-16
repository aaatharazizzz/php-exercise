<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link href="/style.css" rel="stylesheet">
</head>
<body>
    <?php
    include_once $_SERVER['DOCUMENT_ROOT'] . "/header.php";
    include $_SERVER['DOCUMENT_ROOT'] . "/config.php";
    ?>
    <?php
    $connection = mysqli_connect(DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
    if($connection -> connect_errno) {
        echo "Connection to MySQL Failed : " . $connection -> connect_error;
        exit();
    }
    

    ?>
    <div class="container">
        <h1>List Siswa</h1>
        <?php
        if(isset($_GET["editstatus"])) {
            $status = $_GET["editstatus"];
            if($status == "success") {
                ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Pengubahan data siswa telah sukses!
                </div>
                <?php
            } else if($status == "error"){
                ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Pengubahan data siswa telah gagal!
                </div>
                <?php
            }
        }
        if(isset($_GET["deletestatus"])) {
            $status = $_GET["deletestatus"];
            if($status == "success") {
                ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Penghapusan data siswa telah sukses!
                </div>
                <?php
            } else if($status == "error"){
                ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Penghapusan data siswa telah gagal!
                </div>
                <?php
            }
        }
        ?>
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-sm" style="table-layout:fixed">
                <thead class="text-center">
                    <tr>
                        <th scope="col" width="5%">ID</th>
                        <th scope="col" width="10%">Foto</th>
                        <th scope="col" width="20%">Nama</th>
                        <th scope="col" width="30%">Alamat</th>
                        <th scope="col" width="5%">Kelamin</th>
                        <th scope="col" width="10%">Agama</th>
                        <th scope="col" width="20%">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="text-break">
                    <?php
                    $row_limit = 10;
                    $page = 1;
                    if(isset($_GET["page"]) && (int)$_GET["page"] != 0) {
                        $page = (int)$_GET["page"];
                    }
                    $prev_page = $page - 1;
                    $next_page = $page + 1;
                    $begin_row = ($page > 1) ? ($row_limit * ($page - 1)) : 0;
                    $size_query = mysqli_query($connection, "SELECT COUNT(*) as total FROM Siswa");
                    $total_rows = mysqli_fetch_assoc($size_query)["total"];
                    $total_pages = ceil($total_rows / $row_limit);

                    $query = "SELECT s.id, s.nama, s.alamat, s.kelamin, a.nama AS agama, s.pasfoto_path
                    FROM Siswa s
                    JOIN Agama a ON s.agama_id = a.id
                    ORDER BY s.id DESC
                    LIMIT $begin_row, $row_limit";
                    $query_result = mysqli_query($connection, $query);
                    $result_length = mysqli_num_rows($query_result);
                    
                    while($row = mysqli_fetch_array($query_result)) {
                        $id = $row["id"];
                        $pasfoto_path = filter_var($row["pasfoto_path"], FILTER_SANITIZE_STRING);
                        $nama = filter_var($row["nama"], FILTER_SANITIZE_STRING);
                        $alamat = filter_var($row["alamat"], FILTER_SANITIZE_STRING);
                        $kelamin = filter_var($row["kelamin"], FILTER_SANITIZE_STRING);
                        $agama = filter_var($row["agama"], filter: FILTER_SANITIZE_STRING);
                        ?>
                        <tr>
                            <td id="siswa-row-<?=$id?>-id" class="text-center"><?=$row["id"]?></td>
                            <td id="siswa-row-<?=$id?>-foto" class="text-center">
                                <img src="images/<?=$pasfoto_path == null ? "placeholder_pasfoto.png" : $pasfoto_path?>" class="pasfoto-entry">
                            </td>
                            <td id="siswa-row-<?=$id?>-nama"><?=$nama?></td>
                            <td id="siswa-row-<?=$id?>-alamat" class="text-truncate"><?=$alamat?></td>
                            <td id="siswa-row-<?=$id?>-kelamin" class="text-center"><?=$kelamin?></td>
                            <td id="siswa-row-<?=$id?>-agama"><?=$agama?></td>
                            <td>
                                <button class="btn btn-primary" onclick="start_edit_popup(<?=$id?>)">Edit</button>
                                <button class="btn btn-danger" onclick="start_delete_popup(<?=$id?>)">Hapus</button>
                            </td>
                            
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
            <nav>
                <ul class="pagination justify-content-center">
                    <li class="page-item">
                        <a class="page-link" <?php if($page > 1) {echo "href=?page=$prev_page"; } ?>>Previous</a>
                    </li>
                    <?php
                    for($i = 1; $i <= $total_pages; $i++) {
                        ?>
                        <li class="page-item"><a class="page-link" href="?page=<?=$i?>"><?=$i?></a></li>
                        <?php
                    }
                    ?>
                    <li class="page-item">
                        <a class="page-link" <?php if($page < $total_pages) {echo "href=?page=$next_page"; } ?>>Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>

    <div class="modal fade" id="edit-modal" tabindex="-1" aria-labelledby="edit-modal-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="edit-modal-label">Edit Data</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="edit-form" action="/do.edit-siswa.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit-id" value="">
                    <div>
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" required maxlength="100" name="nama" id="edit-nama" class="form-control mb-3" placeholder="Nama Lengkap">
                    </div>

                    <label for="alamat" class="form-label">Alamat Domisili</label>
                    <textarea required maxlength="255" name="alamat" id="edit-alamat" class="form-control mb-3" placeholder="Alamat"></textarea>
                    <label for="kelamin" class="form-label">Kelamin</label>
                    <div class="form-check">
                        <input type="radio" class="form-check-input" name="kelamin" id="edit-kelamin-l" value="L" required>
                        <label class="form-check-label" for="edit-kelamin-l">Laki-Laki</label>
                    </div>
                    <div class="form-check mb-3">
                        <input type="radio" class="form-check-input" name="kelamin" id="edit-kelamin-p" value="P">
                        <label class="form-check-label" for="edit-kelamin-p">Perempuan</label>
                    </div>
                    <label for="agama" class="form-label">Agama</label>
                    <select name="agama" id="edit-agama" class="form-select">
                        <option value="1">Islam</option>
                        <option value="2">Kristen</option>
                        <option value="3">Katolik</option>
                        <option value="4">Hindu</option>
                        <option value="5">Buddha</option>
                        <option value="6">Khonghucu</option>
                        <option value="7">Kepercayaan</option>
                    </select>
                    <label for="edit-pasfoto" class="form-label">Pasfoto 3x4. format *.png, *.jpg, *.jpeg</label>
                    <input type="file" class="form-control mb-3" name="pasfoto" id="edit-pasfoto" accept="image/png,image/jpeg">

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" form="edit-form" name="edit-submit" class="btn btn-primary">Simpan</button>
            </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="delete-modal" tabindex="-1" aria-labelledby="delete-modal-label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="delete-modal-label">Hapus Data</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="delete-message">
                Apakah yakin ingin menghapus data siswa dengan id
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <form id="delete-form" action="/do.delete-siswa.php" method="POST">
                    <input type="hidden" name="id" id="delete-id">
                </form>
                <button type="submit" form="delete-form" name="delete-submit" class="btn btn-danger">Hapus</button>
            </div>
            </div>
        </div>
    </div>


    <script src="/list-siswa.js"></script>
    
    
</body>
</html>