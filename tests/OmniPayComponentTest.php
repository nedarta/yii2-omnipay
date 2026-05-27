<?php

namespace nedarta\omnipay\tests;

use PHPUnit\Framework\TestCase;
use nedarta\omnipay\OmniPayComponent;
use yii\base\InvalidConfigException;

/**
 * OmniPayComponentTest tests the single-gateway OmniPayComponent.
 *
 * @author Edgars Karlsons <edgars@nedarta.com>
 */
class OmniPayComponentTest extends TestCase
{
    /**
     * Test that initializing with an empty gateway throws an exception.
     */
    public function testInitThrowsExceptionForEmptyGateway()
    {
        $this->expectException(InvalidConfigException::class);
        $this->expectExceptionMessage('Gateway must be a non-empty string');

        new OmniPayComponent([
            'gateway' => '',
        ]);
    }

    /**
     * Test that initializing with an invalid gateway type throws a TypeError.
     */
    public function testInitThrowsExceptionForNonStringGateway()
    {
        $this->expectException(\TypeError::class);

        // @phpstan-ignore-next-line
        new OmniPayComponent([
            'gateway' => null,
        ]);
    }
}
