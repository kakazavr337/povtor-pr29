<?php

	namespace Back\Catalog;

	use \Core\Db\Qb;
	use \Back\Catalog\Models\CatalogCats;
	use \Back\Catalog\Models\CatalogProducts;
	use \Back\Files\Picture;
	use \Core\Misc\Notify;
	use \Core\Misc\NewSort;
	use \Core\Misc\NewChpu;
	use \Core\Misc\NewPath\NewPath;
	use \Core\Misc\Pager\Pager;
	use \Core\Response;
	use \Core\Module;

	class Catalog extends Response implements Module  {

		private $link;

		protected $model;
		protected $cat = null;
		protected $catalog;
		protected $product;
		protected $path = '';
		protected $pager = '';
		protected $page = 1;
		protected $parent = null;
		protected $updateProduct;
		protected $url = 'catalog';
		protected $title = 'Каталог';

		protected $topForm;

		protected $cats = [];
		protected $products = [];

		public function __construct( &$props = []) {

			$this->link = $_link;
			$this->model = new CatalogModel($_link);

		}

		public function init($req, $resp, callable $next, \Core\Router $router) {

			/***
			* Pushing $resp
			*/

			$resp->css = [
				'css/catalog.css',
				'css/filesMin.css',
			];

			$resp->js = [
				'plugins/ckeditor/ckeditor.js',
				'js/catalog.js',
				'js/filesMin.js',
				'js/pagesMin.js',
			];

			$router->greedy();

			$router->addPost('/upload-prices', function(){

				if(isset($_FILES['price']) && $_FILES['price']['error'] == 0){
					try{
						Parsers\CeramicParser::parse($_FILES['price']['tmp_name']);
						Parsers\TreeParser::parse($_FILES['price']['tmp_name']);
						Parsers\EmbroideryParser::parse($_FILES['price']['tmp_name']);
						Parsers\KnitwearParser::parse($_FILES['price']['tmp_name']);
					}
					catch(\Exception $e){
						Notify::push('Произошла ошибка при обновлении каталога.', 'err');
					}
				}

				Notify::push('Каталог успешно обновлён.', 'ok');

				$this->back();

			});

			$actions = $router->addAll('(/cat-:id)?', function($req) {

				$this->catalog = CatalogCats::find(['id' => $req['id']])->get();

				$this->path = NewPath::init($this->catalog)
					->setTemplates([
						'item'   => __DIR__.'/temp/path/item.tpl',
						'layout' => __DIR__.'/temp/path/layout.tpl',
					])
					->setData(['url' => $this->url])
					->getHtml();

				$this->cat = $req['id'];
				$this->page = &$_GET['page'];

				$ar = CatalogCats::find()
					->where(['id' => $req['id']])
					->get();

				if(!$ar->isNewRecord()){

					$this->parent = $ar->cid;

					$data = [
						'catalog' => $ar,
						'picture' => '',
					];

					$this->topForm = $this->render(__DIR__.'/temp/catInfo.tpl', $data);

				}

			})->where(['id' => '[\w\-]+']);

			$actions->addGet('/new-product', function($req) {

				$this->topForm = $this->render(__DIR__.'/temp/productNew.tpl');

			});

			$actions->addGet('/update-product-:id', function($req) {

				$this->updateProduct = $req['id'];

				$ar = CatalogProducts::find()
					->where(['id' => $req['id']])
					->get();

				if(!$ar->isNewRecord()){

					$data = [
						'product' => $ar,
						'picture' => '',
					];

					$this->topForm = $this->render(__DIR__.'/temp/productEdit.tpl', $data);

				}

			});

			$actions->addGet('/update-cat-:id', function($req) {

				$ar = CatalogCats::find()
					->where(['id' => $req['id']])
					->get();

				$data = [
					'catalog' => $ar,
					'picture' => '',
				];

				$this->topForm = $this->render(__DIR__.'/temp/catEdit.tpl', $data);

			});

			$actions->addGet('/update-cid/id-:id/cid-:cid', function($req) {

				$ar = CatalogProducts::find(['id' => $req['id']])->get();

				$ar->cid = $req['cid'];
				$ar->sort = 0;

				if($ar->save()){

					Notify::push('Товар успешно перемещен.', 'ok');
					$sort = NewSort::init($ar);
					$sort->in($req['cid'])->normalise();
					$sort->in($this->page)->normalise();

				}
				else Notify::push('Ошибка перемещения товара.', 'err');

			})->where(['id' => '[\w\-]+', 'cid' => '[\w\-]+'])->reverse();

			$actions->addGet('/update-image/id-:id/image-:imageId', function($req) {

				$result = Qb::table(CatalogProducts::getTable())
					->update(['picture' => ($req['imageId'] ?: null)])
					->where(['id' => $req['id']])
					->execute();

				$result
					? Notify::push('Картинка товара успешно изменена.', 'ok')
					: Notify::push('Ошибка изменения картинки товара.', 'err');

				$this->back();

			})->where(['id' => '[\w\-]+', 'imageId' => '[\w\-]+'])->reverse();

			$actions->addPost('/create-product', function($req) {

				$ar = new CatalogProducts('create');
				$ar->bind($_POST['create']);

				$ar->id = md5(uniqid());
				$ar->cid = $this->cat;
				$ar->hash = md5($ar->title);
				NewChpu::inject($ar, ['cid' => 'category']);

				isset($_POST['file']) &&
					$ar->picture = $_POST['file'];

				if($ar->save()){

					Notify::push('Товар успешно создан.', 'ok'); 
					NewSort::init($ar)->normalise();

				}
				else {

					Notify::push('Ошибка создания товара.', 'err');
					foreach($ar->getErrors() as $errors)
						Notify::pushArray($errors);

				}

				$this->back();

			});

			$actions->addPost('/create-cat', function($req) {

				$ar = new CatalogCats('create');
				$ar->bind($_POST['create']);

				$ar->id = md5(uniqid());
				$ar->cid = $this->cat;
				$ar->hash = md5($ar->title);
				NewChpu::inject($ar);

				isset($_POST['file']) &&
					$ar->picture = $_POST['file'];

				if($ar->save()){

					Notify::push('Категория успешно создана.', 'ok');
					NewSort::init($ar)->normalise();

				}
				else {

					Notify::push('Ошибка создания категории.', 'err');
					foreach($ar->getErrors() as $errors)
						Notify::pushArray($errors);

				}

				$this->back();

			});

			$actions->addPut('/update-product-:id', function($req) {

				$ar = CatalogProducts::find()
					->where(['id' => $req['id']])
					->get();

				$ar->scenario('update');

				if(!$ar->isNewRecord()) {
				
					$ar->bind($req['body']['update']);
					$ar->hash = md5($ar->title);
					$ar->popular = &$req['body']['update']['popular'];
					$ar->novelty = &$req['body']['update']['novelty'];

					isset($_POST['file']) &&
						$ar->picture = $req['body']['file'];

					if($ar->save()) { Notify::push('Товар успешно изменен.', 'ok'); }
					else {

						Notify::push('Ошибка изменения товара.', 'err');
						foreach($ar->getErrors() as $errors)
							Notify::pushArray($errors);

					}

				}

				$this->back();

			});

			$actions->addPut('/update-cat-:id', function($req) {

				$ar = CatalogCats::find()
					->where(['id' => $req['id']])
					->get();

				$ar->scenario('update');

				if(!$ar->isNewRecord()) {

					$ar->bind($req['body']['update']);
					$ar->hash = md5($ar->title);
					isset($_POST['file']) &&
						$ar->picture = $req['body']['file'];

					if($ar->save()) { Notify::push('Категория успешно изменена.', 'ok'); }
					else {

						Notify::push('Ошибка изменения категории.', 'err');
						foreach($ar->getErrors() as $errors)
							Notify::pushArray($errors);

					}

				}

				$this->back();

			});

			$actions->addPut('/update-sort-product-:id', function($req) {

				$ar = CatalogProducts::find(['id' => $req['id']])->get();

				if(!$ar->isNew()) {

					NewSort::init($ar)
						->move($req['body']['sort'])
						->normalise();

				}
				else Notify::push('Товар не существует.', 'err');

				$this->back();

			});

			$actions->addPut('/update-sort-cat-:id', function($req) {

				$ar = CatalogCats::find(['id' => $req['id']])->get();

				if(!$ar->isNew()) {

					NewSort::init($ar)
						->move($req['body']['sort'])
						->normalise();

				}
				else Notify::push('Категория не существует.', 'err');

				$this->back();

			});

			$actions->addPut('/update-visibility-product-:id', function($req) {

				$ar = CatalogProducts::find(['id' => $req['id']])->get();

				if(!$ar->isNew()) {

					$ar->visible = $ar->visible ? 0 : 1;
					if(!$ar->save()) Notify::push('Ошибка изменеия видимости товара.', 'err');

				}
				else Notify::push('Товар не существует.', 'err');

				$this->back();

			});

			$actions->addPut('/update-visibility-cat-:id', function($req) {

				$ar = CatalogCats::find(['id' => $req['id']])->get();

				if(!$ar->isNew()) {

					$ar->visible = $ar->visible ? 0 : 1;
					if(!$ar->save()) Notify::push('Ошибка изменеия видимости категории.', 'err');

				}
				else Notify::push('Категория не существует.', 'err');

				$this->back();

			});

			$actions->addDelete('/delete-product-:id', function($req) {

				$ar = CatalogProducts::find(['id' => $req['id']])->get();

				if(!$ar->isNew()) {

					if($ar->delete()) {

						Notify::push('Товар успешно удален.', 'ok');
						NewSort::init($ar)->normalise();

					}
					else Notify::push('Ошибка удаления товара.', 'err');

				}
				else Notify::push('Товар не существует.', 'err');

				$this->back();

			});

			$actions->addDelete('/delete-cat-:id', function($req) {

				$ar = CatalogCats::find(['id' => $req['id']])->get();

				if(!$ar->isNew()) {

					if($ar->delete()) {

						Notify::push('Категория успешно удалена.', 'ok');
						NewSort::init($ar)->normalise();

					}
					else Notify::push('Ошибка удаления категории.', 'err');

				}
				else Notify::push('Категория не существует.', 'err');

				$this->back();

			});

			$next();

			/* $this->genContent(); */

		}

		/* public function genContent() { */

		/* 	$this->path = (new Misc\Path($this->link, $this->model->catsTable, $this->cat))->get(); */

		/* 	$this->model->setOrderBy(['sort ASC']); */

		/* 	$this->cats = $this->model->genResult($this->model->getCats($this->cat)); */
		/* 	$this->products = $this->model->genResult($this->model->getProducts($this->cat)); */

		/* } */

		public function getContent() {

			/* $this->cats = $this->catalog->getSubCats(); */
			/* $this->products = $this->catalog->getProducts(); */

			$products = $this->catalog->products();

			$data = [];
			$data['cats'] = $this->catalog->subCats();
			$data['products'] = $products;

			$url = !$this->catalog->isNew() ? 'cat-'.$this->catalog->id : '';

			$this->pager = Pager::init()
				->pagesQb($products, 20, (int)$this->page)
				->href($this->url.'/'.$url.'/?page=:page')
				->get([
					'layout' => __DIR__.'/temp/pager/layout.tpl',
					'item'   => __DIR__.'/temp/pager/item.tpl',
				]);

			return $this->render(__DIR__.'/temp/default.tpl', $data);

		}

		public function getSettings($name = '', Array $permitions) {}
	}
