<?php
namespace App;

class Point {
    public float $x;
    public float $y;

    public function __construct(float $x, float $y) {
        $this->x = $x;
        $this->y = $y;
    }

    // Перенос точки по оси X
    public function moveX(float $dx): void {
        $this->x += $dx;
    }

    // Перенос точки по оси Y
    public function moveY(float $dy): void {
        $this->y += $dy;
    }

    public function __toString(): string {
        return "Point({$this->x}, {$this->y})";
    }
}