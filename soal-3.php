<?php

$nilai = [
    [
        "nama" => "Jaka",
        "tugas" => 80,
        "uts" => 75,
        "uas" => 85
    ],
    [
        "nama" => "Sinta",
        "tugas" => 90,
        "uts" => 88,
        "uas" => 92
    ],
    [
        "nama" => "Budi",
        "tugas" => 70,
        "uts" => 65,
        "uas" => 88
    ]
];

echo "<h4>Nilai Mahasiswa :</h4>";

foreach ($nilai as $n) {
    echo "Nama : " . $n["nama"] . "<br>";
    echo "Nilai Tugas : " . $n["tugas"] . "<br>";
    echo "Nilai UTS : " . $n["uts"] . "<br>";
    echo "Nilai UAS : " . $n["uas"] . "<br><br>";
}
?>
