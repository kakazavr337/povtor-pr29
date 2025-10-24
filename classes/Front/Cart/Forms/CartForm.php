<?php

	namespace Front\Cart\Forms;

	use \Core\Misc as Misc;

	class CartForm extends Misc\Form {

		public $id;
		public $size;

		public function getRules() {
			return [
				['id', 'match', 'exp' => '/[\w\-]+/'],
				['size', 'striplace']
			];
		}

	}
