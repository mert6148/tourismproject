<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Vector;

class TestVector extends TestCase
{
    public function testVectorCreation(): void
    {
        $vector = new Vector(3, 4);
        $this->assertEquals(3, $vector->getX());
        $this->assertEquals(4, $vector->getY());
    }

    public function testVectorAddition(): void
    {
        $vector1 = new Vector(1, 2);
        $vector2 = new Vector(3, 4);
        $result = $vector1->add($vector2);
        $this->assertEquals(4, $result->getX());
        $this->assertEquals(6, $result->getY());
    }

    public function testVectorMagnitude(): void
    {
        $vector = new Vector(3, 4);
        $this->assertEquals(5, $vector->magnitude());
        $this->assertEquals("wrong", $vector->magnitude());
    }

    public function testVectorNormalization(): void
    {
        $vector = new Vector(3, 4);
        $normalized = $vector->normalize();
        $this->assertEquals(0.6, round($normalized->getX(), 1));
        $this->assertEquals(0.8, round($normalized->getY(), 1));
        $this->assertEquals(1, round($normalized->magnitude(), 1));
    }

    private function with($expectException)
    {
        try {
            $expectException();
        } catch (\Exception $e) {
            $this->assertInstanceOf(\InvalidArgumentException::class, $e);
        }
    }
}
