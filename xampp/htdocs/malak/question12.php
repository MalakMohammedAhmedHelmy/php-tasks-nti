<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $price = $_POST["price"];
    $quantity = $_POST["quantity"];

    if (!is_numeric($price) || !is_numeric($quantity)) {
        echo "من فضلك ادخل أرقام فقط";
    }
    elseif ($price < 0 || $quantity < 0) {
        echo "لا يمكن إدخال أرقام سالبة";
    }
    else {

        $total = $price * $quantity;

        if ($total < 1000) {
            $discount = $total * 0.10;
        }
        else {
            $discount = $total * 0.15;
        }

        $finalPrice = $total - $discount;

        echo "السعر الكلي: " . $total . "<br>";
        echo "قيمة الخصم: " . $discount . "<br>";
        echo "السعر بعد الخصم: " . $finalPrice;
    }
}

?>
