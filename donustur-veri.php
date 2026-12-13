<?php
    require("baglanti.php");

    if (isset($_POST["veri1deger"])){
        $veri1deger = $_POST["veri1deger"];
        $veri1birim = $_POST["veri1birim"];
        $veri2birim = $_POST["veri2birim"];
        if ($veri1deger == null){
            $veri1deger = 0;
        }
        $ilkDeger = null;
        if ($veri1birim == "TeraByte"){
            $ilkDeger = $veri1deger * 1000000000;
            setcookie("veri1birim", "TeraByte");
        }
        elseif ($veri1birim == "GigaByte"){
            $ilkDeger = $veri1deger * 1000000;
            setcookie("veri1birim", "GigaByte");
        }
        elseif ($veri1birim == "MegaByte"){
            $ilkDeger = $veri1deger * 1000;
            setcookie("veri1birim", "MegaByte");
        }
        elseif ($veri1birim == "KiloByte"){
            $ilkDeger = $veri1deger;
            setcookie("veri1birim", "KiloByte");
        }
        $sonDeger = null;
        if ($veri2birim == "TeraByte"){
            $sonDeger = $ilkDeger / 1000000000;
            setcookie("veri2birim", "TeraByte");
        }
        elseif ($veri2birim == "GigaByte"){
            $sonDeger = $ilkDeger / 1000000;
            setcookie("veri2birim", "GigaByte");
        }
        elseif ($veri2birim == "MegaByte"){
            $sonDeger = $ilkDeger / 1000;
            setcookie("veri2birim", "MegaByte");
        }
        elseif ($veri2birim == "KiloByte"){
            $sonDeger = $ilkDeger;
            setcookie("veri2birim", "KiloByte");
        }
        $donusturme = "$veri1deger $veri1birim => $sonDeger $veri2birim";
        $kullaniciID = $_SESSION["kullaniciID"];
        $sql = "INSERT INTO donusturmegecmisi VALUES('$kullaniciID', '$donusturme', CURRENT_TIME())";
        mysqli_query($conn, $sql);
    }

?>
<form id="form1" action="donusturucu.php" method="post">
    <input type="hidden" name="veri2deger" value="<?= $sonDeger ?>">
</form>

<script>
    document.getElementById("form1").submit();
</script>