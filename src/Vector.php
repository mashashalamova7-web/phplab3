<?php
namespace App;

class Vector {
    public float $x;
    public float $y;

    public function __construct(float $x, float $y) {
        $this->x = $x;
        $this->y = $y;
    }

    // Длина вектора
    public function length(): float {
        return sqrt($this->x ** 2 + $this->y ** 2);
    }

    // Проверка на нулевой вектор
    public function isZero(): bool {
        return $this->x == 0 && $this->y == 0;
    }

    // Проверка на перпендикулярность (скалярное произведение = 0)
    public function isPerpendicular(Vector $other): bool {
        return ($this->x * $other->x + $this->y * $other->y) == 0;
    }

    public function __toString(): string {
        return "Vector({$this->x}, {$this->y})";
    }
}