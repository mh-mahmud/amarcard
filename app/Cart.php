<?php

namespace App;

class Cart {
	public $items = null;
	public $totalQty = 0;
	public $totalPrice = 0;

	public function __construct($oldCart) {
		if($oldCart) {
			$this->items = $oldCart->items;
			$this->totalQty = $oldCart->totalQty;
			$this->totalPrice = $oldCart->totalPrice;

			$this->prizeBond = 0;
			$this->cake = 0;
			$this->chocolate = 0;
			$this->flowerBouquet = 0;
			$this->cardTotal = 0;
		}
	}

	public function add($item, $client_data, $id) {
		$storedItem = ['qty'=>0, 'price'=>$item->price, 'client_data'=>$client_data, 'item'=>$item];
		if($this->items) {
			if( array_key_exists($id, $this->items) ) {
				$storedItem = $this->items[$id];
			}
		}

		$storedItem['qty']++;
		$storedItem['price'] = $item->price * $storedItem['qty'];
		$this->items[$id] = $storedItem;
		$this->totalQty++;
		$this->totalPrice += $item->price;

		$this->prizeBond = 0;
		$this->cake = 0;
		$this->chocolate = 0;
		$this->flowerBouquet = 0;
		$this->cardTotal = 0;
	}
}