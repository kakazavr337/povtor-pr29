<?php

	namespace Back\Feedback;

	use \Core\Module;
	use \Core\Response;
	use \Core\Router;
	use \Back\Layout\Layout;
	use \Core\Misc\Notify;
	use \Back\Feedback\Answer;
	use \Core\Users;
	use \Back\Feedback\Question;

	class Feedback extends Response implements Module {

		public $href = 'feedback';

		public function __construct(&$props=[]) { }

		public function init($req, $res, $next) {

			$this->css = [ 'css/feedback.css' ];
			$this->js = ['js/feedback.js'];

			$router = Router::init();

			$router->addDelete('/question-:id', [$this, 'deleteQuestion'])
				->isAjax([$this, 'deleteQuestionWithAjax']);

			$router->addDelete('/answer-:id', [$this, 'deleteAnswer'])
				->isAjax([$this, 'deleteAnswerWithAjax']);

			$router->addPut('/question-:id', [$this, 'show'])
				->isAjax([$this, 'showQuestionWithAjax']);

			$router->addPut('/answer-:id', [$this, 'showMessageAdmin'])
				->isAjax([$this, 'showMessageAdminWithAjax']);

			$router->addPost('/question-:id', [$this, 'sendAnswer'])
				->isAjax([$this, 'sendAnswerWithAjax']);

			$next();

		}

		public function deleteQuestionWithAjax($req) {

			$ar = Question::find(['id' => $req['id']])->get();	

			if ($ar->delete()) {

				Notify::push('Сообщение удалено.', 'ok');

			}
			else {

				Notify::push('Ошибка.', 'err');

				foreach($ar->getErrors() as $error)
					Notify::pushArray($error);

			}

		}

		public function deleteAnswerWithAjax($req) {

			$ar = Answer::find(['id' => $req['id']])->get();

			if ($ar->delete()) {

				Notify::push('Сообщение удалено.', 'ok');

			}	
			else {

				Notify::push('Ошибка.', 'err');

				foreach($ar->getErrors() as $error)
					Notify::pushArray($error);

			}

		}

		public function showQuestionWithAjax($req) {

			$ar = Question::find(['id' => $req['id']])->get();
			$ar->scenario('visibility');
			$ar->allowed = $ar->allowed ? 0 : 1;

			if($ar->save())
				Notify::push('Изменена видимость.', 'ok');

			else {

				Notify::push('Ошибка.', 'err');

				foreach($ar->getErrors() as $error)
					Notify::pushArray($error);

			}

		}

		public function showMessageAdminWithAjax($req) {

			$ar = Answer::find(['id' => $req['id']])->get();
			$ar->scenario('visibility');
			$ar->allowed = $ar->allowed ? 0 : 1;

			if ($ar->save())
				Notify::push('Видимость изменена.', 'ok');

			else {

				Notify::push('Ошибка.', 'err');

				foreach($ar->getErrors() as $error)
					Notify::pushArray($error);

			}

		}

		public function sendAnswerWithAjax($req) {

			$ar = new Answer('create');
			$ar->bind($_POST['answer']);
			$ar->id = md5(uniqid());
			$ar->question = $req['id'];
			$ar->user_name = Users::get()->login;

			if($ar->save()) {
				Notify::push('Сообщение успешно отправлено.', 'ok');
			}
			else {

				Notify::push('Ошибка отправки сообщения.', 'err');

				foreach($ar->getErrors() as $error)
					Notify::pushArray($error);

			}

		}

		public function sendAnswer($req) {

			$ar = new Answer;
			$ar->bind($_POST['answer']);
			$ar->id = md5(uniqid());
			$ar->question = $req['id'];
			$ar->user_name = Users::get()->login;

			if($ar->save()) {
				Notify::push('Сообщение успешно отправлено.', 'ok');
			}
			else {

				Notify::push('Ошибка отправки сообщения.', 'err');

				foreach($ar->getErrors() as $error)
					Notify::pushArray($error);

			}

			$this->back();

		}

		public function show($req) {

			$ar = Question::find(['id' => $req['id']])->get();
			$ar->scenario('visibility');
			$ar->allowed = $ar->allowed ? 0 : 1;
		
			if($ar->save()) {
				Notify::push('Сообщение показано.', 'ok');
			}
			else {

				Notify::push('Ошибка.', 'err');

				foreach($ar->getErrors() as $error)
					Notify::pushArray($error);
			}

			$this->back();

		}

		public function showAnswerAdmin($req) {

			$ar = Answer::find(['id' => $req['id']])->get();
			$ar->scenario('visibility');
			$ar->allowed = $ar->allowed ? 0 : 1;

			if ($ar->save()) {

				Notify::push('Сообщение показано.', 'ok');

			}
			else {

				Notify::push('Ошибка.', 'err');

				foreach($ar->getErrors() as $error)
					Notify::pushArray($error);

			}

			$this->back();

		}

		public function deleteQuestion($req) {

			$ar = Question::find(['id' => $req['id']])->get();

			if ($ar->delete()) {

				Notify::push('Сообщение удалено.', 'ok');

			}
			else {

				Notify::push('Ошибка.', 'err');

				foreach($ar->getErrors() as $error)
					Notify::pushArray($error);

			}

			$this->back();

		}

		public function deleteAnswer($req) {

			$ar = Answer::find(['id' => $req['id']])->get();

			if ($ar->delete()) {

				Notify::push('Сообщение удалено.', 'ok');

			}	
			else {

				Notify::push('Ошибка.', 'err');

				foreach($ar->getErrors() as $error)
					Notify::pushArray($error);

			}

			$this->back();
			
		}
			

		public function getContent() {

			$data = [
				'questions' =>  Question::find()
					->order(['date DESC'])
					->genAll(),
			];

			return $this->render(__DIR__.'/temp/default.tpl', $data);

		}

		public function getSettings($name = '', Array $permitions){ }

	}
