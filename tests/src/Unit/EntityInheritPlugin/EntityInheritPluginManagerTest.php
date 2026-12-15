<?php

namespace Drupal\Tests\entity_inherit\Unit\EntityInheritPlugin;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\entity_inherit\EntityInheritPlugin\EntityInheritPluginManager;

/**
 * Test EntityInheritPluginManager.
 *
 * @group entity_inherit
 */
#[Group('entity_inherit')]
class EntityInheritPluginManagerTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(EntityInheritPluginManager::class)
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
