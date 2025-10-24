<?php
	namespace Front\Calculator;

	use \Core\Response;
	use \Front\Layout\Layout;
	use \Core\Router;
	use \Back\Pages\Pages;
	use \Back\Pages\PagesModel;
	use \Back\Calculator\Models\TypeSection;
	use \Back\Calculator\Models\Price;
	use \Back\Calculator\Models\SectionMap;

	class Calculator extends Response {

		public function __construct() {

			Router::init()->mount('/$', $this->getRoutes());

		}

		public function getRoutes() {

			$group = Router::group();

			$group->addGet('/$', [$this, 'getContent']);

			return $group;

		}

		public function getContent($req) {

			Layout::$content = $this->render(__DIR__.'/temp/default.tpl');

		}


	} 
