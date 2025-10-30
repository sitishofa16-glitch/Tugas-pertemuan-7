<?php
$mahasiswa = [
    ["Roni Al-Gufron", "25001", "Pendidikan Sistem dan Teknologi Informasi", "roni@upi.edu"],
    ["Dava Amirul", "25002", "Sistem Telekomunikasi", "dava@gmail.com"],
    ["Pocut Syifa", "25003", "Mekatronika dan Kecerdasan Buatan", "pocut@yahoo.com"]
];

echo "<h4>Data Mahasiswa :</h4>";

echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
        <th>Email</th>
      </tr>";

foreach ($mahasiswa as $mhs) {
    echo "<tr>";
    echo "<td>$mhs[0]</td>";
    echo "<td>$mhs[1]</td>";
    echo "<td>$mhs[2]</td>";
    echo "<td>$mhs[3]</td>";
    echo "</tr>";
}
echo "</table>";
?>
