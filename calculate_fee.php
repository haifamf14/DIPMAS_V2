<?php
function calculateFee($hours, $type="Standard") {
    if ($type=="Standard") {
        if ($hours <= 2) return 0;
        elseif ($hours > 2 && $hours <= 6) return ($hours - 2);
        else return 23;
    }
    if ($type=="Premium") return 30;
    if ($type=="VIP") return 50;
    return 0;
}
?>
