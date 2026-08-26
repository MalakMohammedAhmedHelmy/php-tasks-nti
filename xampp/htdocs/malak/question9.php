<?php

$tests = array(1, "tariq", 1.5, true, 7, "s", false);

foreach ($tests as $test) {
    if (!is_bool($test)) {
        echo $test . "<br>";
    }
}

?>
