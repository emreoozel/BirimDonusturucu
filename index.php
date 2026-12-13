<?php
    require("baglanti.php");

    if (isset($_POST["kullaniciAdi"]) && isset($_POST["sifre"]))
    {
        $sql = "Select * From kullanicilar";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result))
        {
            if($_POST["kullaniciAdi"] == $row["kullaniciAdi"] && password_verify($_POST["sifre"], $row["kullaniciSifre"]))
            {
                $_SESSION["kullaniciID"] = $row["kullaniciID"];
                header("Location: donusturucu.php");
                return;
            }
        }
        header("Location: index.html");
    }
?>