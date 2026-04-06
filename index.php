<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>

<body>
    <div class="container">
        <h1>Hesap Makinesi</h1>
        <form action="islem.php" method="get" class="m-3">
            <label for="sayi1"> Sayı 1: </label><br>
            <input type="number" name="sayi1" id="sayi1"> <br>
            <label for="sayi2">Sayi 2:</label> <br>
            <input type="number" name="sayi2" id="sayi2"><br>
            <br>
            <input type="radio" id="topla" name="islem" value="topla">
            <label for="topla">+</label>
            <input type="radio" id="cikar" name="islem" value="cikar">
            <label for="cikar">-</label>
            <input type="radio" id="carp" name="islem" value="carp">
            <label for="carp">*</label>
            <input type="radio" id="bol" name="islem" value="bol">
            <label for="bol">/</label>
            <input type="radio" id="mod" name="islem" value="mod">
            <label for="mod">%</label>
            <br><br>

            <input type="submit" value="İşlem Yap">
        </form>
        <h1>Otomatik Tablo Formu</h1>
        <form action="tablo.php" method="get" class="m-3">
            <label for="satir">Satir</label><br>
            <input type="number" name="satir" id="satir"> <br>
            <label for="sutun">Sütun</label> <br>
            <input type="number" name="sutun" id="sutun"><br>
            <br>
            <input type="submit" value="Tablo Yap">
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmxc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

</body>

</html>