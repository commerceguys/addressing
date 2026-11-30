<?php

namespace CommerceGuys\Addressing\Tests\Subdivision;

use CommerceGuys\Addressing\Subdivision\SubdivisionUpdater;
use PHPUnit\Framework\TestCase;

/**
 * @coversDefaultClass \CommerceGuys\Addressing\Subdivision\SubdivisionUpdater
 */
final class SubdivisionUpdaterTest extends TestCase
{
    /**
     * @covers ::updateValue
     * @covers ::getUpdateMap
     */
    public function testUpdateValue(): void
    {
        // No predefined subdivisions.
        $this->assertEquals('Test', SubdivisionUpdater::updateValue('RS', 'Test'));
        // Unknown value.
        $this->assertEquals('CA', SubdivisionUpdater::updateValue('JP', 'CA'));
        // Mapping.
        $this->assertEquals('01', SubdivisionUpdater::updateValue('JP', 'Hokkaido'));
        $this->assertEquals('Assú', SubdivisionUpdater::updateValue('BR', 'Açu'));
    }

    /**
     * @covers ::updateValue
     * @covers ::getUpdateMap
     */
    public function testEveryMappedCountryIsUpdated(): void
    {
        foreach (SubdivisionUpdater::getUpdateMap() as $countryCode => $map) {
            $oldValue = (string) array_key_first($map);
            $this->assertEquals($map[$oldValue], SubdivisionUpdater::updateValue($countryCode, $oldValue), $countryCode);
        }
    }
}
