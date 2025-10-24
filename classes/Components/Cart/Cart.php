<?php

	namespace Components\Cart;

	class Cart{

		private static $_db;

		public static function init($_db){

			self::$_db = $_db;
			if(!isset($_SESSION)) session_start();
			$_SESSION['cart'] = isset($_SESSION['cart']) 
				? $_SESSION['cart'] : [];

		}

		private static function verifyGood($id = ''){

			if(self::$_db && $id){
				
				$query = self::$_db->prepare('SELECT * FROM `catalogProducts` WHERE `id`=? LIMIT 1');
				$query->bind_param('s', $id);
				$query->execute();
				$result = $query->get_result();
				return $result->fetch_assoc();

			}
			else return false;

		}

		public static function getCount(){

			$count=0;
			foreach ($_SESSION['cart'] as $key => $value) {
				$count = $count+$value['_cart_count'];
			}
			return $count;

		}

		public static function getSumm($id = 0){

			if($id && ($cnt=self::inCart($id)))return ((double)$cnt*(double)$_SESSION['cart'][$id]['price']);
			else {
				$summ = 0;
				foreach ($_SESSION['cart'] as $good => $data) {
					$summ = $summ + ((double)$data['price'] * (double)$data['_cart_count']);
				}
				return $summ;
			}

		}

		public static function getCart(){

			return $_SESSION['cart'];

		}

		public static function inCart($id){

			if(isset($_SESSION['cart'][$id]))
				return $_SESSION['cart'][$id]['_cart_count'];
			else return false;

		}

		public static function incCount($id){

			if($cnt = self::inCart($id)){
				self::setCount($id, ++$cnt);
			}
			else return false;

		}

		public static function decCount($id){

			if($cnt = self::inCart($id)){
				self::setCount($id, --$cnt);
			}
			else return false;

		}

		public static function setCount($id, $cnt = 1){

			if($cnt <= 0) self::rm($id);
			elseif(self::inCart($id))
				$_SESSION['cart'][$id]['_cart_count'] = (int)$cnt;
			else return false;

		}

		public static function rm($id){

			if(self::inCart($id)){
				unset($_SESSION['cart'][$id]);
				return true;
			}
			else return false;

		}

		public static function add($id){

			if($data = self::verifyGood($id)){
				$_SESSION['cart'][$id] = $data;
				$_SESSION['cart'][$id]['_cart_count'] = 1;
				return true;
			}
			else return false;

		}

		public static function destroy(){

			unset($_SESSION['cart']);

		}
	}

