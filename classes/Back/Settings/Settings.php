<?php

	namespace Back\Settings;

	use \Core\Misc as Misc;

	class Settings extends \Core\Response implements \Core\Module {

		private $link;

		protected $nameSubModule = '';
		protected $content = '';
		protected $subModules = [];
		protected $url = 'settings';
		protected $title = 'Настройки';

		public function __construct( &$props = []) {

			// $this->link = $_link;

		}

		public function init(Array $req, $resp, callable $next, \Core\Router $router) {

			/***
			* Pushing $resp
			*/
			$resp->css = [
				'css/settings.css'
			];

			$resp->js = [
				'js/settings.js'
			];
			$allModules = \Back\Layout\LayoutModel::getModules();
			$moduleName = \Back\Layout\LayoutModel::getModuleName($this);
			$this->subModules = &\Back\Layout\LayoutModel::getModuleByName($moduleName)['dependencies'];

			foreach ($this->subModules as $key => &$moduleName) {
				$moduleName = strtolower($moduleName);
				if ( !isset($allModules[$moduleName]) || (isset($allModules[$moduleName]['disabled']) && $allModules[$moduleName]['disabled'] == 1) )
					unset($this->subModules[$key]);
			}

			if (count($this->subModules) > 0) {
				$router->addAll('/:module?', function($req, $resp, $next) use ($router) {

					reset($this->subModules);
					$this->nameSubModule = $req['module'] ?: current($this->subModules);

					if ( array_search($this->nameSubModule, $this->subModules) !== false ) {
						$data = &\Back\Layout\LayoutModel::getModuleByName($this->nameSubModule);
						$subModule = \Back\Layout\LayoutModel::initModule($data);

						$router->addAll('/'.$req['module'], [$subModule, 'init']);
						$next();

						$this->content = $subModule->getContent();
					}

				});
			}

			$next();

		}

		public function getContent() {

			return $this->render(__DIR__.'/temp/default.tpl');

		}

		public function getSettings($name = '', Array $permitions) {}
	}
