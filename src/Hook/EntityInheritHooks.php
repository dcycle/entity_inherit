<?php

namespace Drupal\entity_inherit\Hook;

use Drupal\Core\Entity\EntityInterface;
use Drupal\entity_inherit\EntityInherit;
use Drupal\Core\Hook\Attribute\Hook;

/**
 * Hook implementations for entity_inherit.
 */
class EntityInheritHooks {
  // @codingStandardsIgnoreEnd
  /**
   * Implements hook_entity_presave().
   */
  #[Hook('entity_presave')]
  public function entityPresave(\Drupal\Core\Entity\EntityInterface $entity) {
    entity_inherit()->hookPresave($entity);
  }

}
