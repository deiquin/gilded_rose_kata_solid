<?php
namespace GildedRose\producto;

use GildedRose\Item;

class ConjuredUpdater implements ItemUpdater{
    public function update(Item $item): void {
        $item->sellIn--;

        $item->quality -= ($item->sellIn < 0) ? 4 : 2;
        $item->quality = max(0, $item->quality);
    }
}