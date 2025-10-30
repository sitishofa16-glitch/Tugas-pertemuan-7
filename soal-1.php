<?php
echo "<h4>Daftar Buah :</h4>";

$buah = ["Apel", "Jeruk", "Mangga", "Pisang", "Anggur"];

for ($i = 0; $i < count($buah); $i++) {
    echo ($i + 1) . ". " . $buah[$i] . "<br>";
}
?>
