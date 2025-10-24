<?php

	namespace Back\FilesMin;

	use \Core\Misc as Misc;
	use \Core\Response;
	use \Core\Module;
	use \Back\Files\Folder;
	use \Back\Files\File;

	class FilesMin extends Response implements Module {

		private $link;
		private $model;

		public $types = [];
		public $files = '';
		public $folders = '';
		public $uniqid = '';
		public $href = 'filesmin/';
		public $dir = '/data/';
		public $path = '';
		public $title = 'Корень';
		public $cid = '';
		public $multiple = false;
		public $checkable = false;
		public $draggable = false;
		public $callback = '';

		public function __construct( &$props =[]) {

			$this->link = $_link;
			$this->model = new \Back\Files\FilesModel('files.db');
			$this->uniqid = uniqid();

		}

		public function setTypes(Array $types) {
			$this->types = $types;
		}

		public function init(Array $req, $resp, callable $next) {

			$resp->css = [
				'css/filesMin.css'
			];

			$resp->js = [
				'js/filesMin.js'
			];

			/* $_POST['settings'] = isset($_POST['settings']) ? json_decode($_POST['settings'], true) : []; */

			/* if ($_POST['settings']) { */
			/* 	$this->types = isset($settings['filesTypes']) */
			/* 	? explode(',', $settings['filesTypes']) : []; */

			/* 	$settings = [ */
			/* 		'filesMultiple' => false, */
			/* 		'filesCheckable' => false, */
			/* 		'filesDraggable' => false, */
			/* 	]; */

			/* 	$_POST['settings'] = array_merge($settings, $_POST['settings']); */

			/* 	$settings = &$_POST['settings']; */

			/* 	$this->multiple = $settings['filesMultiple'] === 'true'; */
			/* 	$this->checkable = $settings['filesCheckable'] === 'true'; */
			/* 	$this->draggable = $settings['filesDraggable'] === 'true'; */
			/* 	$this->callback = &$settings['filesCallback']; */
			/* } */

			$router = Router::init();

			$actions = $router->addAll('/(:folder)?', function($req, $res, $next){

				$this->folder = Folder::find(['id' => $req['folder']])->get();
				$next();

			});

			$actions->addPost('/', function(){
				
			});

			/* $router->addPost('/:folder?', function(Array $req, $resp, callable $next) { */

			/* 	if (isset($_FILES['file'])) { */

			/* 		foreach ($_FILES['file']['name'] as $k => &$file) { */
			/* 			$this->clear($file); */
			/* 			$tmp = &$_FILES['file']['tmp_name'][$k]; */
			/* 			if($_FILES['file']['error'][$k]){ */
			/* 				Misc\Notify::push('Файл "'.$file.'" не загружен.', 'err'); */
			/* 				continue; */
			/* 			} */
			/* 			$this->model->createFile($req['folder'], $file, $tmp) */
			/* 				? Misc\Notify::push('Файл "'.$file.'" загружен.', 'ok') */
			/* 				: Misc\Notify::push('Файл "'.$file.'" не загружен.', 'err'); */
			/* 		} */

			/* 	} */

			/* 	$next(); */

			/* }); */

			$router->addAll('/:folder?', function(Array $req, $resp, callable $next, $router) {

				$gen = $this->model->genResult($this->model->getFolders($req['folder']));
				foreach ($gen as $item) {

					$this->folders .= $this->render(__DIR__.'/temp/folder.tpl', $item);

				}

				if($this->types && $this->model->isMimes($this->types)){
					$this->model->setWhere('AND', '`type` IN ("'.implode('","', $this->types).'")');
				}

				$gen = $this->model->genResult($this->model->getFiles($req['folder']));
				foreach ($gen as $item) {

					$item['zoom'] = '';
					$item['href'] = $this->dir.$this->model->getPicture($item, '1000x1000');
					$item['size'] = ceil($item['size']/1024/1024).' Мb';
					$item['info'] = 'Тип файла: '.$item['type']."\r\n";
					$item['info'] .= 'Дата загрузки: '.date('d.m.Y',$item['date'])."\r\n";
					$item['info'] .= 'Пользователь: '.$item['user']."\r\n";
					$item['info'] .= 'Размер: '.$item['size'];

					if(preg_match('/^(png|jpg|jpeg|bmp|gif|)$/i',$item['type'])){
						$min = $this->model->getPicture($item, '50x50');
						$max = $this->model->getPicture($item, '1000x1000');
						$item['icon_title'] = 'Тип файла: '.$item['type']."\r\n".'Увеличить изображение';
						$item['zoom'] = $max ? 'onclick="sf.zoomImg(\''.$this->dir.$max.'\')"' : '';
						$item['icon'] = $min ? $this->dir.$min : 'icons/mime_none.svg';
						$item['drag'] = 'ondragstart="dragFile(event, \'image\', \''.$item['href'].'\');"';
					}
					else {
						$item['icon_title'] = 'Тип файла: '.$item['type'];
						$icon = 'mime_'.$item['type'].'.svg';
						$icon = file_exists(_ICONS.'/'.$icon) ? 'icons/'.$icon : 'icons/mime_none.svg';
						$item['icon'] = $icon;
						$item['drag'] = 'ondragstart="dragFile(event, \'href\', \''.$item['href'].'\', \''.htmlspecialchars($item['title'].'.'.$item['ext']).'\', \''.($item['id'].'.'.$item['ext']).'\');"';
					}

					$this->files .= $this->render(__DIR__.'/temp/file.tpl', $item);

				}

				$this->model->setWhere();

				$data = [];
				$this->model->genPath($data, $req['folder']);
				$this->path .= '<a href="'.$this->href.'" onclick="this.parentNode.parentNode.filesMin.cwd(\'\');return false;">Корень</a>';
				foreach ($data as &$item) {

					$this->path .= ' / <a href="'.$this->href.'/'.$item['id'].'" onclick="this.parentNode.parentNode.filesMin.cwd(\''.$item['id'].'\');return false;">'.$item['title'].'</a>';
					$this->title = $item['title'];

				}

			});

			$next();

		}

		public function clear(&$str) {

			$str = preg_replace('/[^\w\s\-\_\.]/u', '', $str);
			$str = trim($str);

		}

		public function getContent() {

			return $this->render(__DIR__.'/temp/default.tpl');

		}

		public function getSettings($name = '', Array $permitions) {}

	}
