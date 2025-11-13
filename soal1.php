<?php
// Soal 1: A000124 of Sloane’s OEIS
//- Input: 7
//- Output : 1-2-4-7-11-16-22

function sloane($n)
{
    $hasil = [];
    for ($i = 0; $i < $n; $i++) {
        $hasil[] = (int)(($i * ($i + 1)) / 2 + 1);
    }
    return implode(" - ", $hasil);
}

echo "A000124 of Sloane’s OEIS." . PHP_EOL;
echo "-------------------------" . PHP_EOL;
echo "Masukan Input : ";

$input = trim(fgets(STDIN));
if (is_numeric($input) && $input > 0) {
    $output = sloane((int)$input);
    echo "Output: " . $output . PHP_EOL;
} else {
    echo "Input harus berupa angka positif." . PHP_EOL;
}
