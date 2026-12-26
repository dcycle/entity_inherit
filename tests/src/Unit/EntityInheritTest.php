<?php

namespace Drupal\Tests\entity_inherit\Unit;

use PHPUnit\Framework\Attributes\Group;
use Drupal\entity_inherit\EntityInherit;

/**
 * Test EntityInherit.
 *
 * @group entity_inherit
 */
#[Group('entity_inherit')]
class EntityInheritTest extends EntityInheritTestBase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(EntityInherit::class)
      // NULL = no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
