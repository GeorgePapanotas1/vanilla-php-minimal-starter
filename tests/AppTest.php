<?php

declare(strict_types=1);

namespace App\Tests;

use App\App;
use PHPUnit\Framework\TestCase;

class AppTest extends TestCase
{
    public function testGreet(): void
    {
        $app = new App();
        $this->assertSame('Hello, George!', $app->greet('George'));
    }
}
