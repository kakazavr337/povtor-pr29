<?php
	namespace Front\Main;

	use \Core\Response;
	use \Front\Layout\Layout;
	use \Core\Router;
	use \Back\Pages\Pages;
	use \Back\Pages\PagesModel;
	use \Back\Calculator\Models\TypeSection;
	use \Back\Calculator\Models\Price;
	use \Back\Calculator\Models\SectionMap;
	use \Back\Files\Folder;

	class Main extends Response{

		public function __construct() {

			Router::init()->mount('/$', $this->getRoutes());

		}

		public function getRoutes() {

			$group = Router::group();

			$group->addGet('/calculate', [$this, 'calculator']);
			$group->addGet('/$', [$this, 'getContent']);

			return $group;

		}

		public function calculator ($req) {

			$activeSection = TypeSection::find(['id' => $req['body']['section']])->get();
			$types         = Price::find(['id' => $req['body']['type']])->get();

			$data = [
				'req'           => $req['body'],
				'activeSection' => $activeSection,
				'sections'      => TypeSection::find()->getAll(),
				'prices'        => $activeSection->getPrice(),
				'sectionMap'    => SectionMap::find()->getAll(),
				'types'         => $activeSection->getTypes(),
				'stad'          => $types,
			];

			echo $this->render(__DIR__.'/temp/calculator.tpl', $data);
			die();

		}

		public function getContent($req) {

			$slides = PagesModel::find(['cid' => '908fcd3c6f7f463a6da0725ab1fd93ee'])->getAll();

			$folder = Folder::find(['id' => 'a2edc398e65a07e7c535fa7a5d4b2959'])->get();

			$this->js = [
				'/js/min/sf.js',
				'/js/main.js',
			];

			$data = [
				'slides'        => $slides,
				'sections'      => TypeSection::find()->genAll(),
				'activeSection' => TypeSection::find(['id' => ''])->get(),
				'price'         => Price::find()->getAll(),
				'sectionMap'    => SectionMap::find()->getAll(),
				'folder'        => $folder,
			];

			if($data['activeSection']->isNew())
				$data['activeSection'] = $data['sections']->current();

			Layout::$content = $this->render(__DIR__.'/temp/default.tpl', $data);

		}

	}
