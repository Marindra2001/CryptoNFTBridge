<?php
/**
 * Tests for CryptoNFTBridge
 */

use PHPUnit\Framework\TestCase;
use Cryptonftbridge\Cryptonftbridge;

class CryptonftbridgeTest extends TestCase {
    private Cryptonftbridge $instance;

    protected function setUp(): void {
        $this->instance = new Cryptonftbridge(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Cryptonftbridge::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
