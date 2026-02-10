<?php
namespace GildedRose\producto;

use GildedRose\Item;

final class NormalItemUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
        $item->sellIn--;
        $item->quality = max(0, $item->quality - 1);
    }
}