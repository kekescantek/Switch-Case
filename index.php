<?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $jenisGambar = $_POST['jenis'];

    switch($jenisGambar){
        case 'Realism':
            echo "<h1 style='color:white;'>Harga Commis Adalah Rp 80.000";
            break;
        case 'Semi Realism':
            echo "<h1 style='color:white;'>Harga Commis Adalah Rp50.000";
            break;
        case 'Cartoon':
            echo "<h1 style='color:white;'>Harga Commis Adalah Rp 40.000";
            break;
        default:
            echo "<h1 style='color:white;'>Silahkan pilih Jenis Gambar";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <div class="container">
    <form method="post">
        <h1>Commis Gambar</h1>
            <div class="info">
                <select name="jenis" id="">
                    <option value="Realism">Realism</option>
                    <option value="Semi Realism">Semi Realism</option>
                    <option value="Cartoon">Cartoon Style</option>
                </select>
            </div>

            <div class="button">
                <input type="submit" value="Kirim">
                <input type="reset" value="Reset">
            </div>
    </form>
    </div>
</body>
</html>