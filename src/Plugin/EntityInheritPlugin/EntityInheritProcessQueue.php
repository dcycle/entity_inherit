<?php

namespace Drupal\entity_inherit\Plugin\EntityInheritPlugin;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\entity_inherit\Attribute\EntityInheritPluginAttribute;
use Drupal\entity_inherit\EntityInherit;
use Drupal\entity_inherit\EntityInheritEntity\EntityInheritEntitySingleInterface;
use Drupal\entity_inherit\EntityInheritPlugin\EntityInheritPluginBase;

/**
 * Processes a queue.
 *
 * Notice the weight 0, which means this is processed, as it needs to be,
 * after the EntityInheritChild and EntityInheritParent plugins have had their
 * chance to put entities in the queue.
 */
#[EntityInheritPluginAttribute(
  id: 'entity_inherit_queue',
  description: new TranslatableMarkup('Processes a queue.'),
  weight: 0,
)]
class EntityInheritProcessQueue extends EntityInheritPluginBase {

  /**
   * {@inheritdoc}
   */
  public function presave(EntityInheritEntitySingleInterface $entity, EntityInherit $app) {
    if ($entity->triggersQueue()) {
      $app->getQueue()->process();
    }
  }

}
