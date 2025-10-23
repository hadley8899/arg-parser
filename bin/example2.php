<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use RHDevelopment\ArgParser\ArgParser;

$firstNum = ArgParser::prompt('What is your first number? ', '0');
$secondNum = ArgParser::prompt('What is your second number? ', '0');

$sum = (int)$firstNum + (int)$secondNum;

ArgParser::pause();

echo "The sum of $firstNum and $secondNum is: $sum" . PHP_EOL;
