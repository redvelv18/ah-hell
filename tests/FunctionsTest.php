<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require dirname(__DIR__) . '/lib/functions.php';

final class FunctionsTest extends TestCase{
    public function testAddPosInt():void{
        $this->assertSame(5,addInt(2,3));
    }
    public function testAddNegInt():void{
        $this->assertSame(-5, addInt(-2,-3));
    }
    public function testAddZeroInt():void{
        $this->assertSame(3, addInt(0,3));
        $this->assertSame(2, addInt(2,0));
    }
}


