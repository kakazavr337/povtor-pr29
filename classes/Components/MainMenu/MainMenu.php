<?php

	namespace Components\MainMenu;

	use \Core\Misc\Menu\Menu;
	use \Front\Pages\PagesModel;
	use \Front\Layout\Layout;

	class MainMenu extends \Core\Response {

		protected $page_id;

		public function __construct($page_id) {
			$this->page_id = $page_id;
		}

		public function init($req, $resp, $next, $router) {

			$templates = [
				'item'   => __DIR__.'/temp/item.tpl',
				'layout' => __DIR__.'/temp/layout.tpl',
			];
			$qb   = PagesModel::find(['cid' => $this->page_id]);
			$menu = Menu::init($qb, 1, true);
			$menu->setTemplates($templates);
			Layout::set('menu', $menu->get());
			$next();
		}
	
	}

?>
