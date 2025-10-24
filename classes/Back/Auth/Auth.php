<?php

	namespace Back\Auth;

	use \Core\Misc as Misc;

	class Auth extends \Core\Response {

		protected $link;
		protected $model;

		public function __construct(){

			// $this->link = $_link;
			$this->model = new AuthModel();
			$this->journal = new \Back\Journal\JournalModel();
			// $this->memcach = new \Memcached();
			// $this->memcach->addServer('localhost',0);

		}

		public function init(Array $req, $resp, callable $next, \Core\Router $router){

			$router->addAjax('/.*', function($req, $resp, $next){

				if($this->model->isLocked()){
					$resp->actions = 'window.location.reload();';
					$resp->json();
				}
				$next();

			});

			$router->addAll('/.*', function($req, $resp, $next){

				$this->model->isLocked() && die($this->render(__DIR__.'/temp/locked.tpl'));
				$next();

			});

			$router->addAjax('/login', function($req, $resp, $next){

				!$this->login() && $resp->auth = true;
				$resp->notify = Misc\Notify::shiftAll();
				$resp->json();

			});

			$router->addAjax('/.*', function($req, $resp, $next){

				$user = &$this->model->get();
				$login = isset($user['login']) ? $user['login'] : '';
				\Core\Users::exists($login) && \Core\Users::set(\Core\Users::$_USERS[$login]);

				if(!$this->model->isAuth() || !$this->model->isCurrentSession(\Core\Users::get())){
					$resp->auth = true;
					$resp->json();
				}
				$next();

			});

			$router->addPost('/login', function(){

				$this->login();
				$this->back();

			});

			$router->addPost('/exit', function(Array $req, $resp, callable $next){

				$this->model->deAuth();
				Misc\Notify::push('Был совершен выход.');
				$this->back();

			});

			$router->addPost('/remind', function(Array $req, $resp, callable $next){

				$login = &$_POST['login'];
				\Core\Users::exists($login) && \Core\Users::set(\Core\Users::$_USERS[$login]);
				$user = \Core\Users::get();
				if($user && ($phone = $user->phone)){
					\Core\Misc\Sms::send($phone, 'Пароль:'.$user->password);
					Misc\Notify::push('Пароль был выслан на Ваш телефон.');
				}
				else Misc\Notify::push('Нет возможности напомнить пароль для данного пользователя.', 'err');
				$this->back();

			});

			$router->addAll('/.*', function(Array $req, $resp, callable $next){

				$user = &$this->model->get();
				$login = isset($user['login']) ? $user['login'] : '';
				\Core\Users::exists($login) && \Core\Users::set(\Core\Users::$_USERS[$login]);

				if(!$this->model->isAuth() || !$this->model->isCurrentSession(\Core\Users::get())) die($this->render(__DIR__.'/temp/default.tpl'));
				$next();

			});

			$next();

		}

		public function login(){

			$login = &$_POST['login'];
			\Core\Users::exists($login) && \Core\Users::set(\Core\Users::$_USERS[$login]);
			$user = \Core\Users::get();

			if($user){
				if($user->password!=$this->model->getPass()){
					$this->model->decrTry();
					$this->model->setBan();
					$this->journal->add('warning', 'Введен неверный пароль для входа в панель для логина: <b>'.$user->login.'</b>', 'Авторизация');
					Misc\Notify::push('Неверный пароль.', 'err');
					$resp = new \Core\Response;
				}
				else{
					$this->model->setCurentSession($user);
					$this->model->set($user);
					$this->journal->add('notice', 'Удачный вход в панель под логином: <b>'.$user->login.'</b>', 'Авторизация');
					$this->model->rmBan();
					return true;
				}
			}
			else{
				$this->model->decrTry();
				$this->model->setBan();
				$this->journal->add('warning', 'Попытка входа под несуществующим пользователем: <b>'.$login.'</b>', 'Авторизация');
				Misc\Notify::push('Пользователь не существует.', 'err');
			}

		}

	}
