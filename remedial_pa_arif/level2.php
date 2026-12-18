<?php
//level2 - rekap nilai

$nilai = [78,55,90,64,82,47];
$kkm = 75;

$lulus = 0;
$belumLulus = 0;
$total = 0;

// menampilkan status setiap nilai
foreach ($nilai as $n) {
    if ($n >= $kkm) {
        echo "$n - Lulus<br>";
        $lulus++;
    } else {
        echo "$n - Belum Lulus<br>";
        $belumLulus++;
    }
  $total += $n; 
}

// menghitung rata-rata
$rataRata = $total / count($nilai);

// menampilkan rekap
echo "Lulus: $lulus, Belum lulus: $belumLulus<br>";
echo "Rata-rata:" . number_format($rataRata,2);
?>