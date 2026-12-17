<?php
/**
 * Tests for NeuralNFTRoyalty
 */

use PHPUnit\Framework\TestCase;
use Neuralnftroyalty\Neuralnftroyalty;

class NeuralnftroyaltyTest extends TestCase {
    private Neuralnftroyalty $instance;

    protected function setUp(): void {
        $this->instance = new Neuralnftroyalty(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Neuralnftroyalty::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
