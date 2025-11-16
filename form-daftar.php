<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="/style.css" rel="stylesheet">
    <script src="jquery-3.7.1.min.js"></script>
</head>
<body>
    <?php
    include_once("header.php");
    ?>
    <div class="container col-12 col-md-6 col-lg-4">
        
        <h1>Pendaftaran Siswa</h1>
        <hr>
        
        <?php
        if(isset($_GET["status"])) {
            $status = $_GET["status"];
            if($status == "success") {
                ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Pendaftaran siswa telah sukses!
                </div>
                <?php
            } else if($status == "error"){
                ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Pendaftaran siswa telah gagal!
                </div>
                <?php
            }
        }
        ?>
        <fieldset>
            <form id="daftar-form" action="/do.add-siswa.php" method="POST" enctype="multipart/form-data">
                <div>
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" required maxlength="100" name="nama" id="daftar-nama" class="form-control mb-3" placeholder="Nama Lengkap">
                </div>

                <label for="alamat" class="form-label">Alamat Domisili</label>
                <textarea required maxlength="255" name="alamat" id="daftar-alamat" class="form-control mb-3" placeholder="Alamat"></textarea>
                <label for="kelamin" class="form-label">Kelamin</label>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="kelamin" id="daftar-kelamin-l" value="L" required>
                    <label class="form-check-label" for="daftar-kelamin-l">Laki-Laki</label>
                </div>
                <div class="form-check mb-3">
                    <input type="radio" class="form-check-input" name="kelamin" id="daftar-kelamin-p" value="P">
                    <label class="form-check-label" for="daftar-kelamin-p">Perempuan</label>
                </div>
                <label for="agama" class="form-label">Agama</label>
                <select name="agama" id="daftar-agama" class="form-select mb-3">
                    <option value="1">Islam</option>
                    <option value="2">Kristen</option>
                    <option value="3">Katolik</option>
                    <option value="4">Hindu</option>
                    <option value="5">Buddha</option>
                    <option value="6">Khonghucu</option>
                    <option value="7">Kepercayaan</option>
                </select>
                <label for="daftar-pasfoto" class="form-label">Pasfoto 3x4. format *.png, *.jpg, *.jpeg</label>
                <input required type="file" class="form-control mb-3" name="pasfoto" id="daftar-pasfoto" accept="image/png,image/jpeg">
                <input type="submit" name="daftar-submit" class="btn btn-primary" value="Daftar">
            </form>
        </fieldset>
    </div>
    
    <script>
        
    </script>
</body>
</html>