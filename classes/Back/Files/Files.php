<?php

	namespace Back\Files;

	use \Core\Misc\Notify;
	use \Core\Users;
	use \Core\Response;
	use \Core\Router;
	use \Core\Misc\NewPath\NewPath;
	use \Core\Misc\Pager\Pager;

	class Files extends Response implements \Core\Module {

		private $link;

		protected $folder;
		protected $file;
		protected $path;
		protected $parent;
		protected $url = 'files';
		protected $title = 'Файлы';
		protected $page = 1;

		protected $folders = [];
		protected $files = [];

		public function __construct(&$props=[]) {

			// $this->link = $_link;

		}

		public function init(Array $req, $resp, callable $next) {

			$this->css = [
				'css/files.css'
			];

			$this->js = [
				'js/files.js'
			];

			$router = Router::init();

			/* $router->greedy(); */

			$actions = $router->addAll('(/folder-:id(/page-:page)?)?', function($req, $res, $next) {

				$this->folder = Folder::find(['id' => $req['id']])->get();
				$this->page = $req['page'] ?: 1;

				$templates = [
					'layout' => __DIR__.'/temp/path/layout.tpl',
					'item'   => __DIR__.'/temp/path/item.tpl'
				];

				$this->path = NewPath::init($this->folder)
					->setTemplates($templates)
					->setData([ 'url' => $this->url ])
					->getHtml();

				$next();

			});

			$actions->addPut('/update-cid/id-:id/cid-:cid', function($req, $res, $next) {

				$file = File::find(['id' => $req['id']])->get();
				$file->cid = $req['cid'];

				if($file->save())
					Notify::push('Файл успешно перемещен.', 'ok');
				else Notify::push('Ошибка перемещения файла.', 'err');

			})
				->where(['id' => '[\w\-]+', 'cid' => '[\w\-]+'])
				->withAjax();

			/* $actions->addGet('/update-cid/id-:id/cid-:cid', function($req) { */

			/* 	$this->model->updateFiles(['cid' => ($req['cid'] ?: null)], [$req['id']]) */
			/* 		? Notify::push('Файл успешно перемещен.', 'ok') */
			/* 		: Notify::push('Ошибка перемещения файла.', 'err'); */

			/* 	$this->back(); */

			/* })->where(['id' => '[\w\-]+', 'cid' => '[\w\-]+'])->reverse(); */

			$actions->addPost('/create-file', function($req) {

				$folder = $this->folder;

				foreach ($_FILES['files']['name'] as $key => $name) {

					$folder->createFile($_FILES['files']['tmp_name'][$key], $name);

					foreach($folder->getErrors() as $error)
						Notify::pushArray($error);

				}

				$this->back();

			});

			$actions->addPost('/create-folder', function($req) {

				$ar = new Folder();
				$ar->bind($_POST['create']);
				$ar->id = md5(uniqid());
				$ar->cid = $this->folder->id;
				$ar->date = date('U');
				$ar->user = Users::get()->login;

				if($ar->save())
					Notify::push('Папка успешно создана.', 'ok');

				else {

					Notify::push('Ошибка создания папки', 'err');

					foreach($form->getErrors() as $errors)
						Notify::pushArray($errors);

				}

				$this->back();

			});

			$actions->addPut('/update-title-file-:id', function($req) {

				$file = File::find(['id' => $req['id']])->get();

				if($file->isNew()){

					Notify::push('Файл не существует.', 'err');
					$this->back();

				}

				$file->title = $_POST['update-title'];

				if($file->save()) Notify::push('Название файла успешно изменено.', 'ok');

				else{

					Notify::push('Ошибка изменения названия файла.', 'err');

					foreach($file->getErrors() as $error)
						Notify::pushArray($errors);

				}

				$this->back();

			});

			$actions->addPut('/update-title-folder-:id', function($req) {

				$ar = Folder::find(['id' => $req['id']])->get();

				if($ar->isNew()){

					Notify::push('Папка не существует.', 'err');
					$this->back();

				}

				$ar->title = $_POST['update-title'];

				if($ar->save()) Notify::push('Название папки успешно изменено.', 'ok');

				else{

					Notify::push('Ошибка изменения названия папки.', 'err');

					foreach($ar->getErrors() as $error)
						Notify::pushArray($errors);

				}

				$this->back();

			});

			$actions->addDelete('/delete-file-:id', function($req) {

				$file = File::find(['id' => $req['id']])->get();

				if(!$file->isNew()){

					$result = $file->delete();
					$result ? Notify::push('Файл успешно удален.', 'ok')
						: Notify::push('Ошибка удаления файла.', 'err');

				}
				else Notify::push('Файл не существует.', 'err');

				$this->back();

			});

			$actions->addDelete('/delete-folder-:id', function($req) {

				$folder = Folder::find(['id' => $req['id']])->get();

				if($folder->isNew()) Notify::push('Папка не существует.', 'err');

				elseif($folder->delete()) 
					Notify::push('Папка и её содержимое успешно удалены.', 'ok');

				else Notify::push('Произошла ошибка при удалении папки.', 'err');

				$this->back();

			});

			$next();

		}

		public function getContent() {

			/* $data = [ */
			/* 	'folder' => $this->folder, */
			/* 	'folders' => $this->folder->getFolders(), */
			/* ]; */

			/* $files = $this->folder->files(); */

			/* $this->pager = Pager::init() */
			/* 	->pagesQb($files, 10, $this->page) */
			/* 	->href($this->url.'/folder-'.$this->folder->id.'/page-:page') */
			/* 	->get([ */
			/* 		'layout' => __DIR__.'/temp/pager/layout.tpl', */
			/* 		'item'   => __DIR__.'/temp/pager/item.tpl', */
			/* 	]); */

			/* $data['files'] = $files->genAll(); */

			$data = [];

			$files = $this->folder->files();

			$data['files'] = $files;
			$data['folders'] = $this->folder->folders();

			$this->pager = Pager::init()
				->pagesQb($files, 20, $this->page)
				->href($this->url.'/folder-'.$this->folder->id.'/page-:page')
				->get([
					'layout' => __DIR__.'/temp/pager/layout.tpl',
					'item'   => __DIR__.'/temp/pager/item.tpl',
				]);

			return $this->render(__DIR__.'/temp/default.tpl', $data);

		}

		public function getSettings($name = '', Array $permitions) {}

	}
