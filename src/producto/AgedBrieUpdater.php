<?php
namespace GildedRose\producto;

use GildedRose\Item;

final class AgedBrieUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
        $item->sellIn--;
        $item->quality = min(50, $item->quality + 1);
    }
}
