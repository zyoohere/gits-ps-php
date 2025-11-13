<?php
// Soal 2: Ranking di Arcade

function arcadeRangking($ranked, $pemain)
{
    $uniqueRanked = array_values(array_unique($ranked));
    rsort($uniqueRanked);

    $hasil = [];
    $i = count($uniqueRanked) - 1;

    foreach ($pemain as $skor) {
        while ($i >= 0 && $skor >= $uniqueRanked[$i]) {
            $i--;
        }
        $hasil[] = $i + 2;
    }
    return $hasil;
}

echo "Masukkan jumlah pemain: ";
$handle = fopen("php://stdin", "r");
$n = (int)trim(fgets($handle));

echo "Masukkan daftar skor: ";
$ranked = array_map('intval', explode(' ', trim(fgets($handle))));

echo "Masukkan jumlah permainan: ";
$m = (int)trim(fgets($handle));

echo "Masukkan skor : ";
$pemain = array_map('intval', explode(' ', trim(fgets($handle))));

$ranks = arcadeRangking($ranked, $pemain);

echo "Hasil ranking: " . implode(" ", $ranks) . "\n";
