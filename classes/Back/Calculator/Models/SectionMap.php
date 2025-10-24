<?php

	namespace Back\Calculator\Models;

	use \Core\Db\ActiveRecord;

	class SectionMap extends ActiveRecord{
		
		public static $table = 'SectionMap';
		public $id = '';
		public $section_id = '';
		public $price_id = '';
	
		public function getRules(){
			return [

				[
					['id', 'section_id', 'price_id'], 'required',
				],

			];
		}

	}
