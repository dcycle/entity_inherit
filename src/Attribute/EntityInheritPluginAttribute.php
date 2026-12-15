<?php

namespace Drupal\entity_inherit\Attribute;

use Drupal\Component\Plugin\Attribute\Plugin;

/**
 * Defines an Entity Inherit Plugin attribute.
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class EntityInheritPluginAttribute extends Plugin {

  /**
   * A brief, human-readable description of the modifier.
   *
   * @var \Drupal\Core\StringTranslation\TranslatableMarkup|null
   */
  public $description;

  /**
   * Examples of how to use the plugin.
   *
   * @var array
   */
  public $examples;

  /**
   * How this modifier should be ordered.
   *
   * @var float
   */
  public $weight;

  /**
   * Constructs an EntityInheritPlugin attribute.
   *
   * @param string $id
   *   The plugin ID.
   * @param string|\Drupal\Core\StringTranslation\TranslatableMarkup|null $description
   *   A brief description of the plugin.
   * @param array $examples
   *   Examples of how to use the plugin.
   * @param float $weight
   *   The plugin weight.
   */
  public function __construct(
    public readonly string $id,
    $description = NULL,
    array $examples = [],
    float $weight = 0,
  ) {
    parent::__construct($id);

    $this->description = $description;
    $this->examples = $examples;
    $this->weight = $weight;
  }

}
