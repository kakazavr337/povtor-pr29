<?php

	namespace Back\Files;

	class FilesModel extends \SQLite3{

		use \Core\DbTrait;

		public $count=0;
		private $root='';
		public $foldersTable='folders';
		public $filesTable='files';

		protected $resolutions = [
			'50x50', '150x150', '250x250', '1000x1000'
		];

		protected $mime = [
			'text/plain'=>'txt',
			'application/pdf'=>'pdf',
			'application/zip'=>'zip',
			'application/x-rar'=>'rar',
			'application/vnd.openxmlformats-officedocument.wordprocessingml.document'=>'docx',
			'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'=>'xlsx',
			'application/msword'=>'doc',
			'application/vnd.ms-excel'=>'xls',
			'application/vnd.ms-office'=>'xls',
			'application/vnd.ms-powerpoint'=>'ppt',
			'application/vnd.openxmlformats-officedocument.presentationml.presentation'=>'pptx',
			'application/vnd.oasis.opendocument.spreadsheet'=>'ods',
			'application/vnd.oasis.opendocument.text'=>'odt',
			'application/vnd.oasis.opendocument.presentation'=>'odp',
			'image/png'=>'png',
			'image/jpeg'=>'jpg',
			'image/pjpeg'=>'jpg',
			'image/bmp'=>'bmp',
			'image/gif'=>'gif',
		];

		public function __construct($db = 'files.db'){
			$this->root = _SHARED_DATA;
			$this->open($this->root.'/'.$db);
			$this->createFunction('RLIKE', 'preg_match', 2);
			$this->createFunction('COUNT', [$this, 'count'], 0);
			$this->exec('
				PRAGMA foreign_keys = "1";
				CREATE TABLE IF NOT EXISTS `'.$this->foldersTable.'` (
				  `id` TEXT,
				  `cid` TEXT REFERENCES '.$this->foldersTable.'(id) ON DELETE CASCADE,
				  `title` TEXT,
				  `date` INTEGER,
				  `keywords` TEXT,
				  `user` TEXT,
				  PRIMARY KEY(id),
				  FOREIGN KEY(`cid`) REFERENCES `'.$this->foldersTable.'` ( `id` ) ON DELETE CASCADE
				);
				CREATE TABLE IF NOT EXISTS `'.$this->filesTable.'` (
				  `id` TEXT,
				  `cid` TEXT,
				  `title` TEXT,
				  `size` INTEGER,
				  `type` TEXT,
				  `ext` TEXT,
				  `date` INTEGER,
				  `text_date` TEXT,
				  `keywords` TEXT,
				  `user` TEXT,
				  `no_del` TEXT DEFAULT 0,
				  FOREIGN KEY(`no_del`) REFERENCES `'.$this->foldersTable.'` ( `id` ) ON DELETE SET NULL
				);
			');
		}

		/**
		 * @brief Проверяет разрешены ли mime типы.
		 * @param $mimes одномерный массив содержащий mime типы.
		 * @return Bool
		 */

		public function isMimes(Array $mimes){
			foreach($mimes as $mime)
				if(!in_array($mime, $this->mime)) return false;
			return true;
		}

		public function count(){$this->count++;}

		public function getCount(){return $this->count;}

		public function setCount($count = 0){$this->count=$count;}

		/**
		 * @brief Создает генератор результата.
		 * @return Generator
		 */

		public function genResult(\SQLite3Result $result){
			while($ret=$result->fetchArray(SQLITE3_ASSOC))yield $ret;
		}

		/**
		 * @brief Создает запись о загруженном файле и производит необходимые операции.
		 * @param $cid Идентификатор папки.
		 * @param $title Имя загруженного файла.
		 * @param $file Расположение файла.
		 * @return Bool
		 */

		public function createFile($cid = '', $title = '', $file = ''){
			if(!preg_match('/^(.*)\.([^\.]+)$/Uui', $title, $match)) return false;
			$date = mktime(0,0,0, date('m'), date('d'), date('Y'));
			$textDate = date('Y-m-d H:i:s');
			$cidType = $cid ? SQLITE3_TEXT : SQLITE3_NULL;
			$cid = $cid ? $cid : 'NULL';
			$id = md5(uniqid());
			$title = $match[1];
			$ext = $match[2];
			$size = filesize($file);
			$finfo = new \finfo(FILEINFO_MIME_TYPE);
			$type = $finfo->file($file);
			$type = isset($this->mime[$type]) ? $this->mime[$type] : false;
			$dstFile=_SHARED_DATA.'/'.$id.'.'.$ext;
			$query = $this->prepare('INSERT INTO `'.$this->filesTable.'` (`id`,`cid`,`title`,`size`,`type`,`ext`,`date`,`text_date`,`user`,`no_del`) VALUES (:id, :cid, :title, :size, :type, :ext, :date, :text_date, :user, :no_del)');
			if($query && $type && file_exists($file)){
				if (preg_match('/^(png|jpg|jpeg|bmp|gif|)$/i',$type)){
					foreach($this->resolutions as $res){
						$resolution = explode('x', $res);
						\Core\Misc\ImgResize::resize($file, _SHARED_DATA.'/'.$id.'_'.$res.'.'.$ext, $resolution[0], $resolution[1]);
					}
				}
				else  move_uploaded_file($file, $dstFile);
				$query->bindValue(':id', $id, SQLITE3_TEXT);
				$query->bindValue(':cid', $cid, $cidType);
				$query->bindValue(':title', $title, SQLITE3_TEXT);
				$query->bindValue(':size', $size, SQLITE3_INTEGER);
				$query->bindValue(':type', $type, SQLITE3_TEXT);
				$query->bindValue(':ext', $ext, SQLITE3_TEXT);
				$query->bindValue(':date', $date, SQLITE3_INTEGER);
				$query->bindValue(':text_date', $textDate, SQLITE3_TEXT);
				$query->bindValue(':user', \Core\Users::get()->login, SQLITE3_TEXT);
				$query->bindValue(':no_del', $cid, $cidType);
				$query->execute();
			}
			else return false;
			return $this->lastErrorCode() ? false : true;
		}

		/**
		 * @brief Создает папку.
		 * @param $cid идентификатор корнеаой папки.
		 * @param $title Название папки.
		 * @return Bool
		 */

		public function createDir($cid = '', $title = ''){
			$id = md5(uniqid());
			$title = $title ? $title : $id;
			$cidType = $cid ? SQLITE3_TEXT : SQLITE3_NULL;
			$cid = $cid ? $cid : 'NULL';
			$query = $this->prepare('INSERT INTO `'.$this->foldersTable.'` (`id`,`cid`,`title`,`user`,`date`) VALUES (:id, :cid, :title, :user, :date)');
			if($query){
				$query->bindValue(':id', $id, SQLITE3_TEXT);
				$query->bindValue(':cid', $cid, $cidType);
				$query->bindValue(':title', $title, SQLITE3_TEXT);
				$query->bindValue(':user', \Core\Users::get()->login, SQLITE3_TEXT);
				$query->bindValue(':date', date('U'), SQLITE3_INTEGER);
				$query->execute();
			}
			return $this->lastErrorCode() ? false : true;
		}

		/**
		 * @brief Вернет информацию о подпапках.
		 * @param $cid Идентификатор папки.
		 * @return SQLite3Result
		 */

		public function getFolders($cid = ''){
			$where = $cid ? '`cid` = :cid' : '`cid` IS NULL';
			$query = $this->prepare('SELECT '.$this->fields.' FROM `'.$this->foldersTable.'` WHERE '.$where.' '.$this->where.' '.$this->orderBy.' '.$this->groupBy.' '.$this->limit);
			if($query){
				$cid && $query->bindValue(':cid', $cid, SQLITE3_TEXT);
				return $query->execute();
			}
		}

		/**
		 * @brief Вернет информацию о файлах.
		 * @param $cid Идентификатор папки.
		 * @return SQLite3Result
		 */

		public function getFiles($cid = ''){
			$where = $cid ? '`cid` = :cid' : '`cid` IS NULL';
			$query = $this->prepare('SELECT '.$this->fields.' FROM `'.$this->filesTable.'` WHERE '.$where.' '.$this->where.' '.$this->orderBy.' '.$this->groupBy.' '.$this->limit);
			if($query){
				$cid && $query->bindValue(':cid', $cid, SQLITE3_TEXT);
				return $query->execute();
			}
		}

		/**
		 * @brief Вернет информацию о папке по ее идентификатору.
		 * @param $id Идентификатор папки.
		 * @return SQLite3Result
		 */

		public function getFolderById($id = ''){
			return $this->getById($id, $this->foldersTable);
		}

		/**
		 * @brief Вернет информацию о файле по его идентификатору.
		 * @param $id Идентификатор файла.
		 * @return SQLite3Result
		 */

		public function getFileById($id = ''){
			return $this->getById($id, $this->filesTable);
		}

		/**
		 * @brief Общая функция для получения информации о папках или файлах по идентификаторам.
		 * @param $id Идентификатор файла или папки.
		 * @return SQLite3Result
		 */

		private function getById(&$id, &$table){
			$query = $this->prepare('SELECT '.$this->fields.' FROM `'.$table.'` WHERE `id`=:id '.$this->where.' LIMIT 1');
			$query->bindValue(':id', $id, SQLITE3_TEXT);
			return $query->execute();
		}

		/**
		 * @brief Удаляет файлы.
		 * @param $ids Массив идентификаторов файлов.
		 * @return Bool
		 */

		public function deleteFiles(Array $ids){
			$query = $this->prepare('DELETE FROM `'.$this->filesTable.'` WHERE `id` = :id');
			if($query){
				foreach($ids as &$id){
					$query->bindValue(':id', $id, SQLITE3_TEXT);
					$query->execute();
					array_map('unlink', glob(_SHARED_DATA.'/'.$id.'*'));
				}
			}
			return $this->lastErrorCode() ? false : true;
		}

		/**
		 * @brief Удаляет папки с подлежащими ей файлами.
		 * @param $ids Массив идентификаторов папок.
		 * @return Bool
		 */

		public function deleteFolders(Array $ids){
			$query = $this->prepare('DELETE FROM `'.$this->foldersTable.'` WHERE `id` = :id');
			if($query){
				foreach($ids as &$id){
					$query->bindValue(':id', $id, SQLITE3_TEXT);
					$query->execute();
				}
				$ids = [];
				$query = $this->prepare('SELECT `id` FROM `'.$this->filesTable.'` WHERE `cid` IS NOT NULL AND `no_del` IS NULL');
				$result = $query->execute();
				while($f = $result->fetchArray(SQLITE3_ASSOC))$ids[]=$f['id'];
				$this->deleteFiles($ids);
			}
			return $this->lastErrorCode() ? false : true;
		}

		/**
		 * @brief Проверяет на существование файла.
		 * @param $id Идентификатор файла.
		 * @return Bool
		 */

		public function fileExists($id = ''){
			if(!$id) return false;
			$query = $this->prepare('SELECT `ext` FROM `'.$this->filesTable.'` WHERE `id` = :id');
			if($query){
				$query->bindValue(':id', $id, SQLITE3_TEXT);
				$result = $query->execute();
				$f = $result->fetchArray(SQLITE3_ASSOC);
				return $f && glob(_SHARED_DATA.'/'.$id.'*');
			}
		}

		/**
		 * @brief Проверяет на существование папки.
		 * @param $id
		 * @return Bool
		 * @see exists
		 */

		public function folderExists($id = ''){
			if(!$id) return false;
			$query = $this->prepare('SELECT `ext` FROM `'.$this->foldersTable.'` WHERE `id` = :id AND COUNT()');
			if($query){
				$query->bindValue(':id', $id, SQLITE3_TEXT);
				$query->execute();
				return $this->count;
			}
		}

		/**
		 * @brief Устанавливает новые разрешения для изображений.
		 * @param $res Массив новых разрешений.
		 * @return Bool
		 *
		 * Пример использования:
		 * @code
		 * 	$files = new FilesModel;
		 * 	$files->setResolutions(['100x100', '200x200', '1000x1000']); // true
		 * 	$files->setResolutions(['100*100', '200 200', '1000-1000']); // false
		 * @endcode
		 */

		public function setResolutions(Array $res){
			foreach($res as $resolution)
				if(!preg_match('/^\dx\d$/')) return false;
			$this->resolutions = $res;
			return true;
		}

		/**
		 * @brief Проверяет соответствует ли файл указанным типам.
		 * @param $id Идентификатор файла.
		 * @param $types Массив содержащий типы файлов.
		 * @return Bool
		 */

		public function typeOf($id = '', $types = []){
			if(!$id || !$types) return false;
			$query = $this->prepare('SELECT `type` FROM `'.$this->filesTable.'` WHERE `id` = :id');
			if($query){
				$query->bindValue(':id', $id, SQLITE3_TEXT);
				$result = $query->execute();
				$f = $result->fetchArray(SQLITE3_ASSOC);
				return $f && in_array($f['type'], $types);
			}
			return false;
		}

		/**
		 * @brief Возвращает имя файла миниатюры изображения если она существует.
		 * @param $data Массив содержащий информацию об оригинальном файле.
		 * @param $suffix Суффикс имени миниатюры.
		 * @return Mixed
		 *
		 * Пример использования:
		 *
		 * @code
		 * 	$files = new FilesModel;
		 * 	$miniature = $files->getPicture(['id' => 'qwerty', 'ext' => 'jpg'], '320x240');
		 * 	echo $miniature; // qwerty_320x240.jpg
		 * @endcode
		 */

		public function getPicture(Array $data = [], $suffix = '50x50'){
			if(!$data || !$suffix) return false;
			$data = array_merge(['id' => '', 'ext' => ''], $data);
			$file = $data['id'].'_'.$suffix.'.'.$data['ext'];
			return file_exists(_SHARED_DATA.'/'.$file) ? $file : false ;
		}

		public function getHref($id = '') {
			if ($pic = Picture::get($id, '1000x1000')) {
				return $pic;
			}
			else {
				$tmp = $this->genResult($this->getFileById($id));
				return '/data/'.$id.'.'.$tmp->current()['type'];
			}

		}

		public function genPath(Array &$data, &$id = 0){
			$query = $this->prepare('SELECT * FROM `'.$this->foldersTable.'` WHERE `id`= :id LIMIT 1');
			$query->bindValue(':id', $id , SQLITE3_TEXT);
			$result = $query->execute();
			if(($f = $result->fetchArray(SQLITE3_ASSOC))){
				$this->genPath($data, $f['cid']);
				$data[]=$f;
			}
		}

		/**
		 * @brief Метод для обновления информации о папках.
		 * @return Bool
		 * @see update
		 */

		public function updateFolders(Array $struct = [], Array $ids = []){
			return $this->update($this->foldersTable, $struct, $ids);
		}

		/**
		 * @brief Метод для обновления информации о файлах.
		 * @return Bool
		 * @see update
		 */

		public function updateFiles(Array $struct = [], Array $ids = []){
			return $this->update($this->filesTable, $struct, $ids);
		}

		/**
		 * @brief Общая функция для обновления информации о файлах или папках.
		 * @param $table Имя таблицы содержащая данные которые нужно обновить.
		 * @param $struct Массив содержащий имена столбцов в качестве ключей и новые значения в качестве значений ключей.
		 * @param $ids
		 *
		 * Массив $struct Может выглядеть так:
		 *
		 * @code
		 * $struct = [
		 * 	'field' => 'value',
		 * 	'field1' => 'value1',
		 * 	'field2' => 'value2',
		 * ];
		 * @endcode
		 *
		 * Массив $ids должен выглядеть примерно так:
		 *
		 * @code
		 * 	$ids = [45, 20, 104];
		 * @endcode
		 */

		private function update(&$table='', Array &$struct = [],Array &$ids = []){
			$types=[
				'double'=>SQLITE3_FLOAT,
				'integer'=>SQLITE3_INTEGER,
				'boolean'=>SQLITE3_INTEGER,
				'NULL'=>SQLITE3_NULL,
				'string'=>SQLITE3_TEXT,
			];
			$update=$this->prepare('UPDATE `'.$table.'` SET `'.implode('`=?,',array_keys($struct)).'`=? WHERE `id` IN ('.preg_replace('/\,$/','',str_repeat('?,',count($ids))).') '.$this->where.' '.$this->limit);
			if($update){
				$i=1;
				foreach($struct as &$val){
					$update->bindValue($i, $val , $types[getType($val)]);
					$i++;
				}
				foreach($ids as &$val){
					$update->bindValue($i, $val , $types[getType($val)]);
					$i++;
				}
				$update->execute();
			}
			return $this->lastErrorCode() ? false : true;
		}

	}
?>
