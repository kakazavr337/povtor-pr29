<?php

	namespace Back\FilesMin;

	use \Core\Response;
	use \Core\Router;
	use \Core\Module;
	use \Core\Misc\NewPath\NewPath;
	use \Core\Misc\Notify;
	use \Back\Files\Config;
	use \Back\Files\Folder;
	use \Back\Files\File;

	class FilesMin extends Response implements Module {

		public $options;
		public $uniqid = '';
		public $href = 'filesmin';
		public $path = '';
		public $title = 'Корень';
		public $cid = '';

		public function __construct( &$props =[]) {

			$this->uniqid = uniqid();

		}

		public function init(Array $req, $resp, callable $next) {

			$resp->css = [
				'css/filesMin.css'
			];

			$resp->js = [
				'js/filesMin.js'
			];

			$router = Router::init();

			$router->addAll('/(:folder)?', function($req, $res, $next) {

				$this->options = new Options();
				$this->options->bind($req['body']);
				$this->options->validate();

				$next();

			});

			$actions = $router->addAll('/(:folder)?', function($req, $res, $next) {

				$this->folder = Folder::find(['id' => $req['folder']])->get();

				$this->path = NewPath::init($this->folder)
					->setTemplates([
						'item' => __DIR__.'/temp/path/item.tpl',
						'layout' => __DIR__.'/temp/path/layout.tpl',
					])
					->setData([ 'url' => $this->href ])
					->getHtml();

				$next();

			});

			$actions->addPost('/', function() {

				$folder = $this->folder;

				foreach ($_FILES['files']['name'] as $key => $name) {

					$folder->createFile($_FILES['files']['tmp_name'][$key], $name);

					foreach($folder->getErrors() as $error)
						Notify::pushArray($error);

				}

			})->withAjax();

			$next();

		}

		public function getContent() {

			return $this->render(__DIR__.'/temp/default.tpl');

		}

		public function getSettings($name = '', Array $permitions) {}

	}
