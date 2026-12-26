<?php

namespace Drupal\Tests\entity_inherit\Unit;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\entity_inherit\EntityInherit;

/**
 * Base class for testing.
 */
#[Group('entity_inherit')]
class EntityInheritTestBase extends TestCase {

  /**
   * Get dummy (mock) app.
   *
   * @return \Drupal\entity_inherit\EntityInherit
   *   A dummy (mock) app.
   */
  public function mockApp() : EntityInherit {
    // @codingStandardsIgnoreStart
    return new class() extends EntityInherit {
      public function __construct() {}
    };
    // @codingStandardsIgnoreEnd
  }

}
