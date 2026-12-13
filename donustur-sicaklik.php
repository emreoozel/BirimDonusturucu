<?php
	require("baglanti.php");

	if (isset($_POST["sicaklik1deger"])){
		$sicaklik1deger = $_POST["sicaklik1deger"];
        $sicaklik1birim = $_POST["sicaklik1birim"];
        $sicaklik2birim = $_POST["sicaklik2birim"];
        if ($sicaklik1deger == null){
            $sicaklik1deger = 0;
        }
        $ilkDeger = null;
        if ($sicaklik1birim == "Celsius"){
            $ilkDeger = $sicaklik1deger;
            setcookie("sicaklik1birim", "Celsius");
        }
        elseif ($sicaklik1birim == "Kelvin"){
            $ilkDeger = $sicaklik1deger - 273.15;
            setcookie("sicaklik1birim", "Kelvin");
        }
        elseif ($sicaklik1birim == "Fahrenheit"){
            $ilkDeger = ($sicaklik1deger - 32) / 1.8;
            setcookie("sicaklik1birim", "Fahrenheit");
        }

        $sonDeger = null;
        if ($sicaklik2birim == "Celsius"){
            $sonDeger = $ilkDeger;
            setcookie("sicaklik2birim", "Celsius");
        }
        elseif ($sicaklik2birim == "Kelvin"){
            $sonDeger = $ilkDeger + 273.15;
            setcookie("sicaklik2birim", "Kelvin");
        }
        elseif ($sicaklik2birim == "Fahrenheit"){
            $sonDeger = $ilkDeger * 1.8 + 32;
            setcookie("sicaklik2birim", "Fahrenheit");
        }
        $donusturme = "$sicaklik1deger $sicaklik1birim => $sonDeger $sicaklik2birim";
        $kullaniciID = $_SESSION["kullaniciID"];
        $sql = "INSERT INTO donusturmegecmisi VALUES('$kullaniciID', '$donusturme', CURRENT_TIME())";
        mysqli_query($conn, $sql);
	}
?>

<form id="form1" action="donusturucu.php" method="post">
    <input type="hidden" name="sicaklik2deger" value="<?= $sonDeger ?>">
</form>

<script>
    document.getElementById("form1").submit();
</script>