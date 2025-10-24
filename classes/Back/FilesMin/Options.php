<?php

	namespace Back\FilesMin;

	use \Core\Misc\Validator;

	class Options extends Validator{

		public $multiple = false;
		public $checkable = false;
		public $draggable = false;
		public $optional = false;
		public $onchange = '';
		public $types = '';

		public function getRules(){

			return [

				[
					[
						'multiple',
						'checkable',
						'optional',
						'draggable',
						'onchange',
						'types',
					],
					'native'
				],
				[ ['multiple', 'checkable', 'draggable', 'optional'], 'boolean'],

			];

		}

		public function getTypes() {

			if($this->types) return explode(',', $this->types);
			else return [];

		}

	}

