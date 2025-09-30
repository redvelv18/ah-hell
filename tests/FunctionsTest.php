<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require dirname(__DIR__) . '/lib/functions.php';

final class FunctionsTest extends TestCase{
    public function testAddInt():void{
        $this->assertSame(5,addInt(2,3));
        $this->assertSame(-5, addInt(-2,-3));
    }
}