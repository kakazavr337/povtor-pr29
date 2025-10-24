<?php

	namespace Back\Calculator\Models;

	use \Core\Db\ActiveRecord;

	class TypeSection extends ActiveRecord{
		public static $table = 'TypeSection';
		public $id = '';
		public $name = '';

		public function getRules() {

			return [
				[ 'id', 'required' ],
				[ 'name', 'required' ],
			];

		}

		public function getPrice() {

			$gen = SectionMap::find(['section_id' => $this->id])->genAll();

			$result = [];
			foreach($gen as $price) {
				$result[] = Price::find(['id' => $price->price_id])->get();
			}
			return $result;

		}

		public function getTypes() {

			$gen = SectionMap::find(['section_id' => $this->id])->genAll();

			$result = [];
			foreach($gen as $price) {
				$result[] = Price::find(['id' => $price->price_id])->get();
			}
			return $result;

		}

	}
