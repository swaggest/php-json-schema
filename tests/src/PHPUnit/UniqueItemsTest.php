<?php

namespace Swaggest\JsonSchema\Tests\PHPUnit;

use Swaggest\JsonSchema\Constraint\UniqueItems;

class UniqueItemsTest extends \PHPUnit_Framework_TestCase
{
    public function testNullHasItsOwnIndexKey()
    {
        $this->assertTrue(UniqueItems::isValid(array(null, '', '_N', false, 0)));
        $this->assertFalse(UniqueItems::isValid(array(null, null)));
    }
}
