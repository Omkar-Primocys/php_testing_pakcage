<?php
require __DIR__ . '/vendor/autoload.php';

use Omkar\TestingCurrencyConvertor\Hello;

$hello = new Hello();
echo $hello->sayHello("Omkar") . PHP_EOL;
