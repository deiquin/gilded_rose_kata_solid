<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\producto\ItemUpdaterFactory;

final class GildedRose
{
    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            ItemUpdaterFactory::createFor($item)->update($item);
        }
    }
}
