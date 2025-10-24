<?php

	namespace Back\Feedback;

	use \Core\Db\ActiveRecord;

	class Question extends ActiveRecord{

		public $id = null;
		public $allowed = true;

		protected function getRules(){
			return [

				['id', 'pass'],
				[
					['name', 'message'],
					['striplace', 'required'],
				],
				[
					'message', 'length', 'min' => 5,
					'message' => 'Сообщение должно быть более 5и символов.',
				],
				['user_email', 'email',],
				['user_phone', 'phone'],
				['allowed', 'boolean', 'on' => 'visibility'],
				
			];
		}

		public function getAnswers(){

			return Answer::find(['question' => $this->id])
				->order(['date DESC'])
				->genAll();

		}

		public function getFeed() {

			$gen = Feed_Quest::find(['quest_id' => $this->id])->get();
			return Feed::find(['id' => $gen->feed_id])->get();

		}
	
	}
