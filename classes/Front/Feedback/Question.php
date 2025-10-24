<?php

	namespace Front\Feedback;

	use \Back\Feedback\Answer;

	class Question extends \Back\Feedback\Question{

		public function getAnswers(){

			return Answer::find(['question' => $this->id, 'allowed' => 1])
				->genAll();

		}
	
	}
