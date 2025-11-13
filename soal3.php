<?php
// Fungsi rekursif untuk membentuk palindrome tertinggi
function highestPalindromeRecursive(&$s, $left, $right, &$k, &$changed)
{
    if ($left > $right) {
        return true;
    }

    if ($s[$left] != $s[$right]) {
        if ($k <= 0) return false;
        $maxChar = max($s[$left], $s[$right]);
        $s[$left] = $s[$right] = $maxChar;
        $changed[$left] = $changed[$right] = true;
        $k--;
    }

    $res = highestPalindromeRecursive($s, $left + 1, $right - 1, $k, $changed);
    if (!$res) return false;
    if ($k > 0) {
        if ($left == $right && $s[$left] != '9') {
            // Tengah ganjil
            $s[$left] = '9';
            $k--;
        } elseif ($s[$left] != '9') {
            if ($changed[$left] || $changed[$right]) {
                if ($k >= 1) {
                    $s[$left] = $s[$right] = '9';
                    $k--;
                }
            } else {
                if ($k >= 2) {
                    $s[$left] = $s[$right] = '9';
                    $k -= 2;
                }
            }
        }
    }

    return true;
}


function highestPalindrome($s, $k)
{
    $arr = str_split($s);
    $changed = array_fill(0, strlen($s), false);

    $res = highestPalindromeRecursive($arr, 0, strlen($s) - 1, $k, $changed);
    if (!$res) return -1;

    return implode('', $arr);
}


$s1 = "3943";
$k1 = 1;
echo highestPalindrome($s1, $k1) . "\n";

$s2 = "932239";
$k2 = 2;
echo highestPalindrome($s2, $k2) . "\n";

$s3 = "1234";
$k3 = 1;
echo highestPalindrome($s3, $k3) . "\n";
