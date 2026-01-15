<?php
$hasil = null;

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $bilangan1 = $_POST['angka1'];
    $bilangan2 = $_POST['angka2'];
    $operator = $_POST['operator'];

    if($operator == "+"){
        $hasil = $bilangan1 + $bilangan2;
    }
    if($operator == "-"){
        $hasil = $bilangan1 - $bilangan2;
    }
    if($operator == "*"){
        $hasil = $bilangan1 * $bilangan2;
    }
    if($operator == "/"){
        $hasil = $bilangan1 / $bilangan2;
    }

}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kalkulator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body class="bg-light d-flex justify-content-center align-items-center min-vh-100">
        <div class="card shadow" style="width: 30%">
            <div class="card-body">
                <div class="card-title text-center">Kalkulator</div>
                <form method="POST">
                    <div class="mb-3">
                        <input class="form-control" type="number" name="angka1" id="angka1" placeholder="angka pertama" value="<?php= $bilangan1?>">
                    </div>
                    <div class="mb-3">
                        <input class="form-control" type="number" name="angka2" id="angka2" placeholder="angka pertama" value="<?php= $bilangan2?>">
                    </div>
                    <select class="form-select mb-3" aria-labael="Default select example" name="operator">
                            <option selected>Pilih Metode hitung</option>
                            <option value="+">Tambah</option>
                            <option value="-">Kurang</option>
                            <option value="*">Kali</option>
                            <option value="/">Bagi</option>
                    </select>

                    <button class="btn btn-primary w-100">Hitung</button>
                </form>

                <?php if($hasil !== null) : ?>
                <div class="alert alert-success text-center mt-5">
                    Hasil : <?php echo $hasil?>
                </div>
                <?php endif; ?>


            </div>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>