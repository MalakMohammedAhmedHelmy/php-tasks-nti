<? php 
function RouteBubble($array) 
{
    $n = count($array);

    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($array[$j] > $array[$j + 1]) {
                $temp = $array[$j];
                $array[$j] = $array[$j + 1];
                $array[$j + 1] = $temp;
            }
        }
    }

    return $array;
}

$numbers = array(5, 3, 8, 2, 1);

$result = RouteBubble($numbers);

print_r($result);
?>
