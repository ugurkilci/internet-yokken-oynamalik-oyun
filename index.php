<style>
    body {
        text-align: center;
        font-size: 50px !important;
        margin-top: 20px;
    }
    input, button {
        font-size: 50px;
    }
</style>

<?php

session_start();

$sayi = $_SESSION["sayi"] ?? null;
$hak = $_SESSION["hak"] ?? null;

if (empty($hak)) {
    $_SESSION["hak"] = 1;
}

if ($sayi) {
    if ($_POST) {
        $s = $_POST["s"]; 
        
        $_SESSION["hak"] = $hak + 1;
        echo 'Hakkın: ' . $hak . '/10<br>';
        
        if ($_SESSION["hak"] > 10) {
            echo 'Oyun bitti! Tüm haklarını bitirdin! :/
            <br>Cevap aslında "' . $_SESSION["sayi"] . '"dı... 
            <br><br><a href="index.php">Yeni oyun!</a>';
            
            $_SESSION["hak"] = 1;
            $_SESSION["sayi"] = rand(100, 999);
            exit;
        }
        
        if ($s == $sayi) {
            echo $s . '==' . $sayi . '<br>Tebrikler kazandın!<br><a href="index.php">Yeni oyun!</a><br>';
            $_SESSION["sayi"] = rand(100, 999); 
        } elseif ($s < $sayi) {
            echo 'Daha büyük!<br>';
        } elseif ($s > $sayi) {
            echo 'Daha küçük!<br>';
        }
    }
} else {
    $_SESSION["sayi"] = rand(100, 999);
}
?>

<form action="" method="post">
    <input type="number" name="s" autofocus>
    <button type="submit">Gönder</button>
</form>
