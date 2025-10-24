<?php

	namespace Back\Orders;

	use \Core\Db\ActiveRecord;

	class OrdersModel extends ActiveRecord {

		public static $table = 'orders';

		public $id = '';
		public $code = '';
		public $payment = '';
		public $status = '';
		public $user = '';
		public $products = '';
		public $summ = 0;

		public function getRules() {

			return [
				['id', 'required'],
				[ ['id', 'code'], 'match', 'exp' => '/\w+/'],
				[ ['user', 'products'], 'pass' ],
				[ ['payment', 'status'], 'striplace'],
				['summ', 'numeric'],
			];

		}

	}
