<!doctype html>
<html>

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-
scale=1">

    <title>Laravel</title>
</head>

<body>
    @extends('template')
    @section('main')
    <h4>Hai !!!</h4>
    Selamat datang di Vokasi UB, Prodi kita :
    <?php if (!empty($namaprodi)) { ?>
        <ul>
            <?php foreach ($namaprodi as $prodi) { ?>
                <li><?= $prodi; ?></li>
            <?php } ?>
        </ul>
    <?php } else { ?>

        <p>Tidak ada memiliki prodi</p>
    <?php } ?>
    @endsection
    @section('footer')
    <footer>© 2025 Vokasi UB</footer>
    @endsection
</body>

</html>