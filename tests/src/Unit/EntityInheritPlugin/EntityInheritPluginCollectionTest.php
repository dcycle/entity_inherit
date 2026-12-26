<?php

namespace Drupal\Tests\entity_inherit\Unit\EntityInheritPlugin;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\entity_inherit\EntityInheritPlugin\EntityInheritPluginCollection;

/**
 * Test EntityInheritPluginCollection.
 *
 * @group entity_inherit
 */
#[Group('entity_inherit')]
class EntityInheritPluginCollectionTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(EntityInheritPluginCollection::class)
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
