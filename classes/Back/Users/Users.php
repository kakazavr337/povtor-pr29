<?php

	namespace Back\Users;

	use \Core\Misc as Misc;

	class Users extends \Core\Response implements \Core\Module {

		private $link;

		protected $model;
		protected $url = 'settings/users';
		protected $title = 'Журнал';
		protected $update = '';
		protected $allModules = [];
		protected $allUsers = [];
		protected $currentUser = [];

		public function __construct( &$props = []) {

			// $this->link = $_link;
			$this->model = new UsersModel();

		}

		public function init(Array $req, $resp, callable $next, \Core\Router $router) {
			/***
			* Pushing $resp
			*/
			$resp->css = array_merge($resp->css, [
				'css/users.css'
			]);

			$resp->js = array_merge($resp->js, [
				'js/users.js'
			]);


			$router->greedy();

			$router->addGet('/update-user-:user', function($req) {

				$this->update = $req['user'];

			});

			$router->addPost('/add-new-user', function() {

				$form = new Forms\UserForm('user');
				$form->bind($_POST['newUser']);

				if ($form->validate()) {

					$this->model->create($form);
					Misc\Notify::push('Пользователь успешно создан.', 'ok');

				}
				else foreach($form->getErrors() as $errors)
					Misc\Notify::pushArray($errors);

				$this->back();

			});

			$router->addPut('/update-user', function() {

				$form = new Forms\UserForm('user');
				$form->bind($_POST['updateUser']);

				if ($form->validate()) {

					$this->model->update($form);
					Misc\Notify::push('Пользователь успешно изменен.', 'ok');

				}
				else foreach($form->getErrors() as $errors)
					Misc\Notify::pushArray($errors);

				$this->back();

			});

			// $router->addPut('/update-static-user', function() {
			//
			// 	$form = new Forms\UserForm('user-static');
			// 	$form->bind($_POST['updateUser']);
			//
			// 	if ($form->validate()) {
			//
			// 		$this->model->update($form, true);
			// 		Misc\Notify::push('Пользователь успешно изменен.', 'ok');
			//
			// 	}
			// 	else foreach($form->getErrors() as $errors)
			// 		Misc\Notify::pushArray($errors);
			//
			// 	$this->back();
			//
			// });

			$router->addDelete('/delete-user', function() {

				$form = new Forms\UserForm('delete');
				$form->bind($_POST['deleteUser']);

				if ($form->validate()) {
					if ($form->login != \Core\Users::get()) {

						$this->model->delete($form->login);
						Misc\Notify::push('Пользователь успешно удален.', 'ok');

					}
					else Misc\Notify::push('Вы не можете удалить сами себя.', 'err');
				}
				else foreach($form->getErrors() as $errors)
					Misc\Notify::pushArray($errors);

				$this->back();

			});

			$next();

		}

		public function getContent() {

			return $this->render(__DIR__.'/temp/default.tpl');

		}

		public function getSettings($name = '', Array $permitions) {}
	}
