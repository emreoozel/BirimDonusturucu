<?php
	require("baglanti.php");

	if (isset($_POST["kutle1deger"])){
		$kutle1deger = $_POST["kutle1deger"];
        $kutle1birim = $_POST["kutle1birim"];
        $kutle2birim = $_POST["kutle2birim"];
        if ($kutle1deger == null){
            $kutle1deger = 0;
        }
        $ilkDeger = null;
        if ($kutle1birim == "Ton"){
            $ilkDeger = $kutle1deger * 1000000000;
            setcookie("kutle1birim", "Ton");
        }
        elseif ($kutle1birim == "Kilogram"){
            $ilkDeger = $kutle1deger * 1000000;
            setcookie("kutle1birim", "Kilogram");
        }
        elseif ($kutle1birim == "Gram"){
            $ilkDeger = $kutle1deger * 1000;
            setcookie("kutle1birim", "Gram");
        }
        elseif ($kutle1birim == "Miligram"){
            $ilkDeger = $kutle1deger;
            setcookie("kutle1birim", "Miligram");
        }
        $sonDeger = null;
        if ($kutle2birim == "Ton"){
            $sonDeger = $ilkDeger / 1000000000;
            setcookie("kutle2birim", "Ton");
        }
        elseif ($kutle2birim == "Kilogram"){
            $sonDeger = $ilkDeger / 1000000;
            setcookie("kutle2birim", "Kilogram");
        }
        elseif ($kutle2birim == "Gram"){
            $sonDeger = $ilkDeger / 1000;
            setcookie("kutle2birim", "Gram");
        }
        elseif ($kutle2birim == "Miligram"){
            $sonDeger = $ilkDeger;
            setcookie("kutle2birim", "Miligram");
        }
        $donusturme = "$kutle1deger $kutle1birim => $sonDeger $kutle2birim";
        $kullaniciID = $_SESSION["kullaniciID"];
        $sql = "INSERT INTO donusturmegecmisi VALUES('$kullaniciID', '$donusturme', CURRENT_TIME())";
        mysqli_query($conn, $sql);
	}
?>

<form id="form1" action="donusturucu.php" method="post">
    <input type="hidden" name="kutle2deger" value="<?= $sonDeger ?>">
</form>

<script>
    document.getElementById("form1").submit();
</script>