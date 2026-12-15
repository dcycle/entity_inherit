<?php

namespace Drupal\entity_inherit\Attribute;

use Drupal\Component\Plugin\Attribute\Plugin;

/**
 * Defines the Entity Inherit Plugin attribute.
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class EntityInheritPluginAttribute extends Plugin {

  /**
   * Constructs an EntityInheritPlugin attribute.
   *
   * @param mixed ...$values
   *   The plugin definition values.
   */
  public function __construct(...$values) {
    parent::__construct($values);
  }

}
