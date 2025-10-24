<?php

	namespace Back\Layout;

	use \Core\Misc as Misc;

	class Layout extends \Core\Response {

		private $link;
		public $content = '';
		public $modules = '';
		public $menu = '';
		public $systemMenu = '';

		public function __construct(){

			// $this->link = $_link;

		}

		public function init(Array $req, $resp, callable $next, $router){

			LayoutModel::init($this->link);

			$router->addAll(['/:module?', 'init'], function(Array $req, $resp, callable $next) use ($router) {

				if ( !$req['module'] ) {
					$name = strtolower(LayoutModel::getCurrent()['name']);
					$resp->location($name);
				}
				$active = &LayoutModel::getModuleByName($req['module']);
				$module = LayoutModel::initModule($active);

				$router->addAll('/'.$req['module'], [$module, 'init']);

				$next();

				$this->content = $module->getContent();

				foreach(LayoutModel::getModules() as $name => &$data) {
					if ($data['hidden'] || $data['disabled']) continue;

					$data['active'] = $module;

					$data['system']
					? $this->systemMenu .= $this->render(__DIR__.'/temp/menu_item.tpl', $data)
					: $this->menu .= $this->render(__DIR__.'/temp/menu_item.tpl', $data);
				}

				die($this->render(__DIR__.'/temp/default.tpl'));

			})->isAjax(function(Array $req, $resp, callable $next) use ($router) {

				$active = &LayoutModel::getModuleByName($req['module']);

				if($active){

					$module = LayoutModel::initModule($active);
					$router->addAll(['/'.$req['module'], 'init'], [$module, 'init']);

					$next();

					$resp->content = $module->getContent();

				}
				else Misc\Notify::push('Модуль не найден или у вас нет на него прав.', 'err');

				$resp->notify = Misc\Notify::shiftAll();
				$resp->json();
				die();
			});

			$next();

		}

	}
