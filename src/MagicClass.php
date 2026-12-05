<?php
namespace App;

class MagicClass
{
    private $data = [];

    public function __construct() { echo "__construct вызван<br>\n"; }
    public function __destruct() { echo "__destruct вызван<br>\n"; }
    public function __get($name) { echo "__get: $name<br>\n"; return null; }
    public function __set($name, $value) { echo "__set: $name = $value<br>\n"; $this->data[$name] = $value; }
    public function __isset($name) { echo "__isset: $name<br>\n"; return isset($this->data[$name]); }
    public function __unset($name) { echo "__unset: $name<br>\n"; unset($this->data[$name]); }
    public function __call($name, $args) { echo "__call: $name<br>\n"; }
    public static function __callStatic($name, $args) { echo "__callStatic: $name<br>\n"; }
    public function __toString() { return "__toString вызван<br>\n"; }
    public function __invoke() { echo "__invoke вызван<br>\n"; }
    public function __clone() { echo "__clone вызван<br>\n"; }
}