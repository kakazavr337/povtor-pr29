<?php

	namespace Back\Calculator\Models;

	use \Core\Db\ActiveRecord;

	class Price extends ActiveRecord{

		public static $table = 'Price';

		public $id    = '';
		public $type  = '';
		public $size  = '';
		public $price = '';

		public function getRules(){
			return [

				[ 'id', 'required' ],
				[ 'type', 'required' ],
				[ 'size', 'required' ],
				[ 'price', 'required' ],

			];
		}

	}
