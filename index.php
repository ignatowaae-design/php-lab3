<?php
require 'vendor/autoload.php';

use App\MagicClass;
use App\Point;
use App\Vector;

echo "<h3>Демонстрация магических методов</h3>";
$obj = new MagicClass();          // __construct
$obj->someProperty = 'value';     // __set
echo $obj->someProperty;          // __get
isset($obj->someProperty);        // __isset
unset($obj->someProperty);        // __unset
$obj->someMethod();               // __call
MagicClass::someStaticMethod();   // __callStatic
echo $obj;                        // __toString
$obj();                           // __invoke
$clone = clone $obj;              // __clone

echo "<h3>Геометрия</h3>";

// a. Точка T1
$t1 = new Point(3, 4);
echo "Точка T1: ({$t1->x}, {$t1->y})<br>\n";

// b. Вектор V1
$v1 = new Vector(3, 4);
echo "Длина V1: " . $v1->length() . "<br>\n";

// c. Нулевой вектор V2
$v2 = new Vector(0, 0);
echo "V2 нулевой? " . ($v2->isZero() ? 'Да' : 'Нет') . "<br>\n";

// d. Вектор V3, перпендикулярный V1 (например, (-4, 3))
$v3 = new Vector(-4, 3);
echo "Длина V3: " . $v3->length() . "<br>\n";

// Проверка перпендикулярности
echo "V3 перпендикулярен V1? " . ($v3->isPerpendicular($v1) ? 'Да' : 'Нет') . "<br>\n";

// Перенос точки T1 на вектор V1
$t1->moveX($v1->x);
$t1->moveY($v1->y);
echo "Точка T1 после переноса на V1: ({$t1->x}, {$t1->y})<br>\n";