<?php
/**
 * Tests for coveblock
 */

use PHPUnit\Framework\TestCase;
use Coveblock\Coveblock;

class CoveblockTest extends TestCase {
    private Coveblock $instance;

    protected function setUp(): void {
        $this->instance = new Coveblock(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Coveblock::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
