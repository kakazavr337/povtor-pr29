<?php

	namespace Front\Cart;
	use \Core\Db\Qb;

	class CartModel {

		private static $schema = ['_cart_count' => 1];

		public static function init(){

			if(!isset($_SESSION)) session_start();
			$_SESSION['cart'] = isset($_SESSION['cart'])
				? $_SESSION['cart'] : [];

		}


		private static function verifyGood($id = ''){

			return Qb::table('catalogProducts')
				->select()
				->where(['id' => $id])
				->get();

		}

		public static function getCount(){

			$count = 0;
			foreach ($_SESSION['cart'] as $key => $value) {
				$count = $count + $value['_cart_count'];
			}
			return $count;

		}

		public static function &getItem($hash){

			$default = [];

			if(isset($_SESSION['cart'][$hash])) return $_SESSION['cart'][$hash];
			else return $default;

		}

		public static function getSumm($hash = null, $field = 'price'){

			if($hash && ($cnt = self::inCart($hash)))
				return ((double)$cnt*(double)$_SESSION['cart'][$hash][$field]);
			else {
				$summ = 0;
				foreach ($_SESSION['cart'] as $good => $data) {
					$summ = $summ + ((double)$data[$field] * (double)$data['_cart_count']);
				}
				return $summ;
			}

		}

		public static function getCart(){

			return $_SESSION['cart'];

		}

		public static function inCart($hash){

			if(isset($_SESSION['cart'][$hash]))
				return $_SESSION['cart'][$hash]['_cart_count'];
			else return false;

		}

		public static function incCount($hash){

			if($cnt = self::inCart($hash)){
				self::setCount($hash, ++$cnt);
			}
			else return false;

		}

		public static function decCount($hash){

			if($cnt = self::inCart($hash)){
				self::setCount($hash, --$cnt);
			}
			else return false;

		}

		public static function setCount($hash, $cnt = 1){

			if($cnt <= 0) self::rm($hash);
			elseif(self::inCart($hash))
				$_SESSION['cart'][$hash]['_cart_count'] = (int)$cnt;
			else return false;

		}

		public static function rm($hash){

			if(self::inCart($hash)){
				unset($_SESSION['cart'][$hash]);
				return true;
			}
			else return false;

		}

		public static function add($id = 0, $data = []) {

			if ($product = self::verifyGood($id)) {

				$cartProduct = array_merge($product, $data);
				$hash = md5(implode('', $cartProduct));

				$cartProduct['_cart_hash'] = $hash;
				$cartProduct['_price_original'] = $cartProduct['price'];

				$all = array_merge($cartProduct, self::$schema);

				isset($_SESSION['cart'][$hash])
					? $_SESSION['cart'][$hash]['_cart_count'] ++
					: $_SESSION['cart'][$hash] = $all;
				return $hash;

			}
			else return false;

		}

		public static function destroy(){

			unset($_SESSION['cart']);

		}
	}
