<?php

declare(strict_types=1);

namespace Fixpunkt\FpBase\EventListener;

use Fixpunkt\FpBaseRegistrars\Event\CollectColorClassesEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;

/**
 * Adds the Bootstrap 5 background utility classes to the "background color"
 * select of the Container element.
 *
 * Projects that ship their own theme colors can register a listener running
 * after this one and add, rename or remove entries.
 *
 * If you want to use these color you also have to define them in the _colors.scss file!
 * packages/fp_base/Resources/Public/Css/Bootstrap/_colors.scss
 */
#[AsEventListener(
    identifier: 'fp-base/color-classes',
    after: 'fp-base-registrars/bootstrap-color-classes'
)]
class ColorClassesListener
{
    private const COLORS = [
        "kaminrot",
        "petrol",
        "mint",
        "hyazinthe",
        //...
    ];

    public function __invoke(CollectColorClassesEvent $event): void
    {
        // uncomment if you want to use only the colors of the COLORS array of this listener,
        // otherwise your colors are added to the default bootstrap colors provided by
        // \Fixpunkt\FpBaseRegistrars\EventListener\BootstrapColorClassesListener
        // $event -> resetClasses();

        foreach (self::COLORS as $class) {
            $event->addClass($class, $class);
        }
    }
}
