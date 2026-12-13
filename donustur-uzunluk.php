<?php
    require("baglanti.php");

    if (isset($_POST["uzunluk1deger"])){
        $uzunluk1deger = $_POST["uzunluk1deger"];
        $uzunluk1birim = $_POST["uzunluk1birim"];
        $uzunluk2birim = $_POST["uzunluk2birim"];
        if ($uzunluk1deger == null){
            $uzunluk1deger = 0;
        }
        $ilkDeger = null;
        if ($uzunluk1birim == "Kilometre"){
            $ilkDeger = $uzunluk1deger * 1000000;
            setcookie("uzunluk1birim", "Kilometre");
        }
        elseif ($uzunluk1birim == "Metre"){
            $ilkDeger = $uzunluk1deger * 1000;
            setcookie("uzunluk1birim", "Metre");
        }
        elseif ($uzunluk1birim == "Santimetre"){
            $ilkDeger = $uzunluk1deger * 10;
            setcookie("uzunluk1birim", "Santimetre");
        }
        elseif ($uzunluk1birim == "Milimetre"){
            $ilkDeger = $uzunluk1deger;
            setcookie("uzunluk1birim", "Milimetre");
        }
        $sonDeger = null;
        if ($uzunluk2birim == "Kilometre"){
            $sonDeger = $ilkDeger / 1000000;
            setcookie("uzunluk2birim", "Kilometre");
        }
        elseif ($uzunluk2birim == "Metre"){
            $sonDeger = $ilkDeger / 1000;
            setcookie("uzunluk2birim", "Metre");
        }
        elseif ($uzunluk2birim == "Santimetre"){
            $sonDeger = $ilkDeger / 10;
            setcookie("uzunluk2birim", "Santimetre");
        }
        elseif ($uzunluk2birim == "Milimetre"){
            $sonDeger = $ilkDeger;
            setcookie("uzunluk2birim", "Milimetre");
        }
        $donusturme = "$uzunluk1deger $uzunluk1birim => $sonDeger $uzunluk2birim";
        $kullaniciID = $_SESSION["kullaniciID"];
        $sql = "INSERT INTO donusturmegecmisi VALUES('$kullaniciID', '$donusturme', CURRENT_TIME())";
        mysqli_query($conn, $sql);
    }

?>
<form id="form1" action="donusturucu.php" method="post">
    <input type="hidden" name="uzunluk2deger" value="<?= $sonDeger ?>">
</form>

<script>
    document.getElementById("form1").submit();
</script>