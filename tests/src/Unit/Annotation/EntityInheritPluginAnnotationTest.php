<?php

namespace Drupal\Tests\entity_inherit\Unit\Annotation;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\entity_inherit\Annotation\EntityInheritPluginAnnotation;

/**
 * Test EntityInheritPluginAnnotation.
 *
 * @group entity_inherit
 */
#[Group('entity_inherit')]
class EntityInheritPluginAnnotationTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(EntityInheritPluginAnnotation::class)
      // NULL = no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
