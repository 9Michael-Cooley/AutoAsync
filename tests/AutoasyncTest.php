<?php
/**
 * Tests for AutoAsync
 */

use PHPUnit\Framework\TestCase;
use Autoasync\Autoasync;

class AutoasyncTest extends TestCase {
    private Autoasync $instance;

    protected function setUp(): void {
        $this->instance = new Autoasync(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Autoasync::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
