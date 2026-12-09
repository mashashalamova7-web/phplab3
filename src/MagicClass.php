<?php
namespace App;

class MagicClass {
    public function __construct() { echo "__construct вызван (создание объекта)\n"; }
    public function __destruct() { echo "__destruct вызван (удаление объекта)\n"; }
    public function __call($name, $arguments) { echo "__call вызван: метод $name не существует\n"; }
    public function __get($name) { echo "__get вызван: чтение свойства $name\n"; return null; }
    public function __set($name, $value) { echo "__set вызван: запись в свойство $name\n"; }
    public function __isset($name) { echo "__isset вызван: проверка свойства $name\n"; return false; }
    public function __unset($name) { echo "__unset вызван: удаление свойства $name\n"; }
    public function __toString() { return "__toString вызван (объект как строка)\n"; }
    public function __invoke() { echo "__invoke вызван (объект как функция)\n"; }
    public function __clone() { echo "__clone вызван (клонирование)\n"; }
}