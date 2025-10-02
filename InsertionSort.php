<?php
function insertionSort($array) {
    $n = count($array);
    for ($i = 1; $i < $n; $i++) {
        $key = $array[$i];
        $j = $i - 1;
        while ($j >= 0 && strcasecmp($array[$j], $key) > 0) {
            $array[$j + 1] = $array[$j];
            $j--;
        }
        $array[$j + 1] = $key;
    }
    return $array;
}
$nombres = ["Carlos", "ana", "Pedro", "maria", "Luis"];
print_r($nombres);
print_r(insertionSort($nombres));
?>
