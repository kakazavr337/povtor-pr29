<?php

	namespace Back\Pages;

	use \Core\Misc as Misc;
	use \Core\Misc\NewSort;
	use \Core\Misc\Chpu;
	use \Core\Misc\NewChpu;
	use \Core\Misc\Path;
	use \Core\Misc\NewPath\NewPath;
	use \Core\Misc\Pager\Pager;

	class Pages extends \Core\Response implements \Core\Module {

		protected $model;
		protected $page = null;
		protected $path;
		protected $parent = null;
		protected $update;
		protected $url = 'pages';
		protected $title = 'Страницы';

		protected $pageNumber = 1;

		protected $leftItems = [];
		protected $pages = [];
		protected $pager;

		public function __construct( &$props = []) {}

		public function init(Array $req, $resp, callable $next, \Core\Router $router) {
			/***
			* Pushing $resp
			*/

			$resp->css = [
				'css/pages.css',
				'css/filesMin.css'
			];

			$resp->js = [
				'plugins/ckeditor/ckeditor.js',
				'js/pages.js',
				'js/filesMin.js'
			];

			$router->greedy();

			$actions = $router->addAll('(/page-:id)?', function($req) {

				$this->page = $req['id'] ?: null ;
				$this->parent = PagesModel::find(['id' => $this->page])
					->get()->cid;

			})->where(['id' => '\w+']);

			$actions->addGet('/update-page-:id', function($req) {

				$this->update = $req['id'];

			});

			$actions->addGet('/page-number-:page', function($req){

				$this->pageNumber = (int)$req['page'];

			});

			$actions->addGet('/update-cid/id-:id/cid-:cid', function($req){

				$ar = PagesModel::find(['id' => $req['id']])->get();

				$ar->cid = $req['cid'] ?: null;
				$ar->sort = 0;

				$ar->save()
					? Misc\Notify::push('Страница успешно перемещена.', 'ok')
					: Misc\Notify::push('Ошибка перемещения страницы.', 'err');

				$sort = NewSort::init($ar);
				$sort->in($req['cid'])->normalise();
				$sort->in($this->page)->normalise();

				$this->back();

			})->where(['id' => '\w+', 'cid' => '\w+'])->reverse();

			$actions->addPost('/create-page', function($req) {

				$ar = new PagesModel();

				$ar->scenario('create');
				$ar->bind($_POST['create']);
				$ar->id = md5(uniqid());
				$ar->cid = $this->page;
				$ar->hash = md5($ar->title);
				NewChpu::inject($ar);

				if($ar->save()) Misc\Notify::push('Страница успешно создана.', 'ok');
				else {
					Misc\Notify::push('Ошибка создания страницы.', 'err');
					foreach($ar->getErrors() as $errors)
						Misc\Notify::pushArray($errors);
				}

				NewSort::init($ar)->normalise();

				$this->back();

			});

			$actions->addPut('/update-page-:id', function($req) {

				$ar = PagesModel::find(['id' => $req['id']])
					->get();

				$ar->scenario('update');

				if($ar->isNewRecord()) $this->back();

				$ar->bind($_POST['update']);
				if ($ar->save()) Misc\Notify::push('Страница успешно изменена.', 'ok');
				else{
					Misc\Notify::push('Ошибка изменения страницы.', 'err');
					foreach($ar->getErrors() as $errors)
						Misc\Notify::pushArray($errors);
				}

				$this->back();

			});

			$actions->addPut('/update-sort-:id', function($req) {

				$ar = PagesModel::find(['id' => $req['id']])->get();

				NewSort::init($ar)
					->move($_POST['sort'])
					->normalise();

				$this->back();

			});

			$actions->addPut('/update-visibility-:id', function($req) {

				$ar = PagesModel::find(['id' => $req['id']])
					->get();

				$ar->scenario('visibility');
				if($ar->isNewRecord()) $this->back();
				$ar->visible = $ar->visible ? 0 : 1;

				if ($ar->save()) Misc\Notify::push('Видимость страницы успешно изменена.', 'ok');
				else {
					Misc\Notify::push('Ошибка изменения видимости страницы.', 'err');
					foreach($ar->getErrors() as $errors)
						Misc\Notify::pushArray($errors);
				}

				$this->back();

			});

			$actions->addDelete('/delete-page-:id', function($req) {

				$ar = PagesModel::find(['id' => $req['id']])->get();

				$ar->delete()
					? Misc\Notify::push('Страница успешно удалена.', 'ok')
					: Misc\Notify::push('Ошибка удаления страницы.', 'err');

				NewSort::init($ar)->normalise();

				$this->back();

			});

			$next();

			$this->genContent();
		}

		public function genContent() {

			$pathTemplats = [
				'layout' => __DIR__.'/Path/temp/layout.tpl',
				'item'   => __DIR__.'/Path/temp/item.tpl'
			];

			$ar = PagesModel::find(['id' => $this->page])
				->get();

			$newPath = NewPath::init($ar);
			$newPath->setTemplates($pathTemplats);
			$this->newPath = $newPath->getHtml();

			$qb = PagesModel::find(['cid' => $this->page])
				->order(['sort ASC']);

			$pagerTemplate = [
				'layout' => __DIR__.'/Pager/temp/layout.tpl',
				'item'   => __DIR__.'/Pager/temp/items.tpl',
			];

			$newPager = Pager::init()->pagesQb($qb, 10, $this->pageNumber)
				->href($this->url.'/page-number-:page');

			$this->pager = $newPager->get($pagerTemplate);

			$this->pages = $qb->genAll();

			$this->leftItems = PagesModel::find(['cid' => $this->parent])
				->order(['sort ASC'])
				->genAll();

		}

		public function getContent() {

			return $this->render(__DIR__.'/temp/default.tpl');

		}

		public function getSettings($name = '', Array $permitions) {}
	}
