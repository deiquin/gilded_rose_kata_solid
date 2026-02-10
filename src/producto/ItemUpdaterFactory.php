<?php 
namespace GildedRose\producto;

use GildedRose\Item;


final class ItemUpdaterFactory
{
    public static function createFor(Item $item): ItemUpdater
    {
        return match ($item->name) {
            'Aged Brie' => new AgedBrieUpdater(),
            'Backstage passes to a TAFKAL80ETC concert' => new BackstagePassUpdater(),
            'Sulfuras, Hand of Ragnaros' => new SulfuraUpdater(),
            'Conjured Mana Cake' => new ConjuredUpdater(),
            default => new NormalItemUpdater(),
        };
    }
}
