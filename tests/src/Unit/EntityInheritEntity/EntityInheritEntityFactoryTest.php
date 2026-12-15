<?php

namespace Drupal\Tests\entity_inherit\Unit\EntityInheritEntity;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\entity_inherit\EntityInheritEntity\EntityInheritEntityFactory;

/**
 * Test EntityInheritEntityFactory.
 *
 * @group entity_inherit
 */
#[Group('entity_inherit')]
class EntityInheritEntityFactoryTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(EntityInheritEntityFactory::class)
      ->setMethods([])
      ->disableOriginalConstructor()
      ->getMockForAbstractClass();

    $this->assertTrue(is_object($object));
  }

}
