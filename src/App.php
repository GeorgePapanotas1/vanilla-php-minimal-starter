<?php

declare(strict_types=1);

namespace App;

class App
{
    public function greet(string $name): string
    {
        return "Hello, {$name}!";
    }
}
