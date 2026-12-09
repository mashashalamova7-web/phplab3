<?php
require 'vendor/autoload.php';

use App\MagicClass;

echo "Демонстрация магических методов\n";

// 1. __construct
$obj = new MagicClass();

// 2. __set и __get
$obj->testProperty = 'value';
$val = $obj->nonExistent;

// 3. __isset и __unset
isset($obj->anotherProp);
unset($obj->anotherProp);

// 4. __call
$obj->nonExistentMethod();

// 5. __toString
echo $obj;

// 6. __invoke
$obj();

// 7. __clone
$obj2 = clone $obj;

echo "Конец скрипта\n";