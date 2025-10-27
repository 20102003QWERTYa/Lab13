<?php
require_once __DIR__ . '/vendor/autoload.php';
use LabComposer\Hello;
use LabComposer\TimeApp;
use LabComposer\MathApp;

$hello = new Hello();
$time = new TimeApp();
$math = new MathApp();

echo $hello->say("Олег") . "<br>";
echo $hello->say("Ірина") . "<br>";
echo $time->now() . "<br>";
echo "Сума 5 + 7 = " . $math->sum(5, 7) . "<br>";
echo "Факторіал 5 = " . $math->factorial(5) . "<br>";