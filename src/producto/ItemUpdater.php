<?php
namespace GildedRose\producto;

use GildedRose\Item;

interface ItemUpdater
{
    public function update(Item $item): void;
}