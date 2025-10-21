15 - <?php
echo "Números primos entre 1 e 50:\n";

for ($num = 2; $num <= 50; $num++) {
    $ehPrimo = true;

    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) {
            $ehPrimo = false;
            break;
        }
    }

    if ($ehPrimo) {
        echo $num . "\n";
}
}
?>