<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>işlem.php</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>

    <div class="container">
        <?php
        $sayi1 = $_GET["sayi1"];
        $sayi2 = $_GET["sayi2"];
        $islem = $_GET["islem"];

        if ($islem == "topla") {
            $t = $sayi1 + $sayi2;
            echo "sayi1: $sayi1, sayi2: $sayi2 dir. <br><hr>";
            echo "$sayi1 + $sayi2 = $t";
        } else if ($islem == "cikar") {
            $t = $sayi1 - $sayi2;
            echo "sayi1: $sayi1, sayi2: $sayi2 dir. <br><hr>";
            echo "$sayi1 - $sayi2 = $t";

        } else if ($islem == "carp") {
            $t = $sayi1 * $sayi2;
            echo "sayi1: $sayi1, sayi2: $sayi2 dir. <br><hr>";
            echo "$sayi1 * $sayi2 = $t";

        } else if ($islem == "bol") {
            $t = $sayi1 / $sayi2;
            echo "sayi1: $sayi1, sayi2: $sayi2 dir. <br><hr>";
            echo "$sayi1 / $sayi2 = $t";

        } else if ($islem == "mod") {
            $t = $sayi1 % $sayi2;
            echo "sayi1: $sayi1, sayi2: $sayi2 dir. <br><hr>";
            echo "$sayi1 % $sayi2 = $t";

        }

        ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

</body>

</html>