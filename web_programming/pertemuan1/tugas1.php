<?php
$hasil = null;
$kategori = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $berat = $_POST['berat'];
    $tinggi = $_POST['tinggi'] / 100;

    if ($tinggi > 0) {
        $hasil = $berat / ($tinggi * $tinggi);

            if($hasil < 18.49) {
            $kategori = "Underweight";
        } elseif ($hasil >= 18.49 && $hasil <= 24.9){
            $kategori = "Ideal / Normal";
        } elseif ($hasil >= 25 && $hasil <= 27){
            $kategori = "Berlebih (Overweight)";
        } else {
            $kategori = "Obesitas";
        }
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
                <div class="card-title text-center">IMT</div>
                <form method="POST">
                    <div class="mb-3">
                        <input class="form-control" type="number" name="berat" id="berat" placeholder="Berat Badan" value="<?php= $berat?>">
                    </div>
                    <div class="mb-3">
                        <input class="form-control" type="number" name="tinggi" id="tinggi" placeholder="Tinggi Badan" value="<?php= $tinggi?>">
                    </div>

                    <button class="btn btn-primary w-100">Hitung</button>
                </form>

                <?php if($hasil !== null) : ?>
                <div class="alert alert-success text-center mt-5">
                    <strong>IMT : </strong> <?= number_format($hasil, 2); ?><br>
                    <strong>Kategori : </strong> <?= $kategori; ?>
                </div>
                <?php endif; ?>


            </div>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>