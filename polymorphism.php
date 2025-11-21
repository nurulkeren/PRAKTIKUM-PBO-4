<?php

class Dasar {
    private int $x;

    public function __construct(int $x) {
        $this->x = $x;
    }

    public function getX(): int {
        return $this->x;
    }

    public function tampilkanInformasi(): void {
        echo "Method dari class induk" . PHP_EOL;
        echo "x=" . $this->x . PHP_EOL;
    }
}

class Turunan extends Dasar {
    private int $y;

    public function __construct(int $x, int $y) {
        parent::__construct($x);
        $this->y = $y;
    }

    public function tampilkanInformasi(): void {
        echo "Method dari class turunan" . PHP_EOL;
        echo "nilai x=" . $this->getX() . PHP_EOL;
        echo "nilai y=" . $this->y . PHP_EOL;
    }
}

$a = new Dasar(3);
$a->tampilkanInformasi();
echo PHP_EOL; // pemisah

$b = new Turunan(4, 5);
$b->tampilkanInformasi();
