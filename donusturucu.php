<?php
    require("baglanti.php");

    if($_SESSION["kullaniciID"] == null){
        header("Location: index.html");
    }
    if(isset($_GET["sil"])){
        $tarih = $_GET["sil"];
        $sql="DELETE FROM donusturmegecmisi WHERE tarih = '$tarih'";
        mysqli_query($conn, $sql);
        header("Location: donusturucu.php");
    }
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="donusturucu.css">
    <title>Birim Dönüştürücü</title>
</head>
<body>
    <a style="float: right;" href="cıkıs.php">Çıkış</a>
    <h1 style="text-align: center;">Birim Dönüştürücü</h1>
    <div id="main">
    <div id="container">
        <div id="content">
            <form method="post" action="donustur-uzunluk.php">
            <div class="border"><table>
                <tr>
                    <th style="font-family:Arial, Helvetica, sans-serif;">
                        Uzunluk
                    </th>
                    <th>
                         <button>Dönüştür</button>
                    </th>
                    <td></td>
                    <td>
                        <?php if (!empty($_POST["uzunluk2deger"])): ?>
                        <?= $_POST["uzunluk2deger"]; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td>
                        <select name="uzunluk1birim">
                            <?php if ($_COOKIE["uzunluk1birim"] == "Kilometre"): ?>
                            <?php echo "<option selected>Kilometre</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Kilometre</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["uzunluk1birim"] == "Metre"): ?>
                            <?php echo "<option selected>Metre</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Metre</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["uzunluk1birim"] == "Santimetre"): ?>
                            <?php echo "<option selected>Santimetre</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Santimetre</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["uzunluk1birim"] == "Milimetre"): ?>
                            <?php echo "<option selected>Milimetre</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Milimetre</option>"; ?>
                            <?php endif; ?>
                        </select>
                    </td>
                    <td>
                        <input type="number" name="uzunluk1deger">
                    </td>
                    <th>></th>
                    <td>
                        <select name="uzunluk2birim">
                            <?php if ($_COOKIE["uzunluk2birim"] == "Kilometre"): ?>
                            <?php echo "<option selected>Kilometre</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Kilometre</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["uzunluk2birim"] == "Metre"): ?>
                            <?php echo "<option selected>Metre</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Metre</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["uzunluk2birim"] == "Santimetre"): ?>
                            <?php echo "<option selected>Santimetre</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Santimetre</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["uzunluk2birim"] == "Milimetre"): ?>
                            <?php echo "<option selected>Milimetre</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Milimetre</option>"; ?>
                            <?php endif; ?>
                        </select>
                    </td>
                </tr>
            </table></div></form>
            <form method="post" action="donustur-kutle.php">
            <div class="border"><table>
                 <tr>
                    <th style="font-family:Arial, Helvetica, sans-serif;">
                        Kütle
                    </th>
                    <th>
                         <button>Dönüştür</button>
                    </th>
                    <td></td>
                    <td>
                        <?php if (!empty($_POST["kutle2deger"])): ?>
                        <?= $_POST["kutle2deger"]; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td>
                        <select name="kutle1birim">
                            <?php if ($_COOKIE["kutle1birim"] == "Ton"): ?>
                            <?php echo "<option selected>Ton</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Ton</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["kutle1birim"] == "Kilogram"): ?>
                            <?php echo "<option selected>Kilogram</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Kilogram</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["kutle1birim"] == "Gram"): ?>
                            <?php echo "<option selected>Gram</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Gram</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["kutle1birim"] == "Miligram"): ?>
                            <?php echo "<option selected>Miligram</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Miligram</option>"; ?>
                            <?php endif; ?>
                        </select>
                    </td>
                    <td>
                        <input type="number" name="kutle1deger">
                    </td>
                    <th>></th>
                    <td>
                        <select name="kutle2birim">
                            <?php if ($_COOKIE["kutle2birim"] == "Ton"): ?>
                            <?php echo "<option selected>Ton</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Ton</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["kutle2birim"] == "Kilogram"): ?>
                            <?php echo "<option selected>Kilogram</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Kilogram</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["kutle2birim"] == "Gram"): ?>
                            <?php echo "<option selected>Gram</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Gram</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["kutle2birim"] == "Miligram"): ?>
                            <?php echo "<option selected>Miligram</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Miligram</option>"; ?>
                            <?php endif; ?>
                        </select>
                    </td>
                </tr>
            </table></div></form>
            <form method="post" action="donustur-sicaklik.php">
            <div class="border"><table>
                <tr>
                    <th style="font-family:Arial, Helvetica, sans-serif;">
                        Sıcaklık
                    </th>
                    <th>
                         <button>Dönüştür</button>
                    </th>
                    <td></td>
                    <td>
                        <?php if (!empty($_POST["sicaklik2deger"])): ?>
                        <?= $_POST["sicaklik2deger"]; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td>
                        <select name="sicaklik1birim">
                            <?php if ($_COOKIE["sicaklik1birim"] == "Celsius"): ?>
                            <?php echo "<option selected>Celsius</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Celsius</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["sicaklik1birim"] == "Fahrenheit"): ?>
                            <?php echo "<option selected>Fahrenheit</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Fahrenheit</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["sicaklik1birim"] == "Kelvin"): ?>
                            <?php echo "<option selected>Kelvin</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Kelvin</option>"; ?>
                            <?php endif; ?>
                        </select>
                    </td>
                    <td>
                        <input type="number" name="sicaklik1deger">
                    </td>
                    <th>></th>
                    <td>
                        <select name="sicaklik2birim">
                            <?php if ($_COOKIE["sicaklik2birim"] == "Celsius"): ?>
                            <?php echo "<option selected>Celsius</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Celsius</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["sicaklik2birim"] == "Fahrenheit"): ?>
                            <?php echo "<option selected>Fahrenheit</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Fahrenheit</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["sicaklik2birim"] == "Kelvin"): ?>
                            <?php echo "<option selected>Kelvin</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>Kelvin</option>"; ?>
                            <?php endif; ?>
                        </select>
                    </td>
                </tr>
            </table></div></form>
            <form method="post" action="donustur-veri.php">
            <div class="border"><table>
                <tr>
                    <th style="font-family:Arial, Helvetica, sans-serif;">
                        Veri
                    </th>
                    <th>
                         <button>Dönüştür</button>
                    </th>
                    <td></td>
                    <td>
                        <?php if (!empty($_POST["veri2deger"])): ?>
                        <?= $_POST["veri2deger"]; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td>
                        <select name="veri1birim">
                            <?php if ($_COOKIE["veri1birim"] == "TeraByte"): ?>
                            <?php echo "<option selected>TeraByte</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>TeraByte</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["veri1birim"] == "GigaByte"): ?>
                            <?php echo "<option selected>GigaByte</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>GigaByte</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["veri1birim"] == "MegaByte"): ?>
                            <?php echo "<option selected>MegaByte</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>MegaByte</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["veri1birim"] == "KiloByte"): ?>
                            <?php echo "<option selected>KiloByte</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>KiloByte</option>"; ?>
                            <?php endif; ?>
                        </select>
                    </td>
                    <td>
                        <input type="number" name="veri1deger">
                    </td>
                    <th>></th>
                    <td>
                        <select name="veri2birim">
                            <?php if ($_COOKIE["veri2birim"] == "TeraByte"): ?>
                            <?php echo "<option selected>TeraByte</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>TeraByte</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["veri2birim"] == "GigaByte"): ?>
                            <?php echo "<option selected>GigaByte</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>GigaByte</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["veri2birim"] == "MegaByte"): ?>
                            <?php echo "<option selected>MegaByte</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>MegaByte</option>"; ?>
                            <?php endif; ?>
                            <?php if ($_COOKIE["veri2birim"] == "KiloByte"): ?>
                            <?php echo "<option selected>KiloByte</option>"; ?>
                            <?php else: ?>
                            <?php echo "<option>KiloByte</option>"; ?>
                            <?php endif; ?>
                        </select>
                    </td>
                </tr>
            </table></div></form>
        </div>
    </div>
    <div id="gecmis">
        <?php 
            $kullanici = $_SESSION["kullaniciID"];
            $sql = "SELECT * FROM donusturmegecmisi WHERE kullaniciID = $kullanici";
            $sonuc = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($sonuc)){
                echo $row["donusturme"];
                $tarih = $row["tarih"];
                echo "<a style='float:right;' href='donusturucu.php?sil=$tarih'>Sil</a>";
                echo "<br>";
            }
        ?>
    </div>
    </div>
</body>
</html>