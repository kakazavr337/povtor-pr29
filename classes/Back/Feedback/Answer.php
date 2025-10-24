<?php

	namespace Back\Feedback;

	use \Core\Db\ActiveRecord;

	class Answer extends ActiveRecord {

		public $id = null;
		public $allowed = true;

		protected function getRules() {

			return [

				[ ['id', 'question'], ['required'] ],

				[ ['message', 'user_name'], ['striplace', 'required'] ],

				[ 'message', 'length', 'min' => 5,
					'message' => 'Сообщение должно быть более 5и символов.' ],

				['allowed', 'boolean', 'on' => 'visibility'],

			];

		}

	}
