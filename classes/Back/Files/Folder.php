<?php

	namespace Back\Files;

	use \Core\Db\ActiveRecord;
	use \Core\Config as GConfig;
	use \Core\Users;
	use \Core\Misc\ImgResize;

	class Folder extends ActiveRecord{

		public $id = null;
		public $cid = null;
		public $title = 'Без имени';
		
		public static function getDb(){

			return GConfig::get('files');

		}

		public function getRules(){

			return [

				['id', 'required'],
				['cid', 'native'],
				['title', ['stripTags', 'native']],
				[
					'title', 'length', 'min' => 2,
					'message' => 'Название папки длжно быть минимум 2 символа.',
				],
				['date', 'numeric'],
				[['user', 'keywords'], 'stripTags'],

			];

		}

		public function getFiles(){

			return File::find(['cid' => $this->id])
				->order(['date DESC'])
				->genAll();

		}

		public function getFolders(){

			return self::find(['cid' => $this->id])
				->order(['date DESC'])
				->genAll();

		}

		public function files(){

			return File::find(['cid' => $this->id])
				->order(['date DESC']);

		}

		public function getLastFile() {

			return File::find(['cid' => $this->id])
				->order(['date DESC'])
				->get();

		}

		public function folders(){

			return self::find(['cid' => $this->id])
				->order(['date DESC']);

		}

		public function delete(){

			$result = parent::delete();
			if(!$result) return false;

			$gen = File::find('`no_del` IS NULL AND `cid` IS NOT NULL')->genAll();

			foreach($gen as $file){
				$file->delete();
			}

			return true;

		}

		public function createFile($src, $title = 'Без имени'){

			if(!file_exists($src) || !is_file($src))
				throw new \Exception('$src is not file.');

			$file = new File;
			$file->id = md5(uniqid());
			$file->cid = $this->id;
			$file->no_del = $this->id;
			$file->date = date('U');
			$file->text_date = date('Y-m-d H:i:s');

			preg_match('/^(?<title>.*)(\.(?<ext>\w+))?$()/Uu', $title, $matches);
			$file->title = $matches['title'];

			$file->ext = $matches['ext'];
			$file->size = filesize($src);

			$user = Users::get();
			if($user) $file->user = $user->login;

			$finfo = new \finfo(FILEINFO_MIME_TYPE);
			$file->type = $finfo->file($src);

			if($file->save()){

				if($file->isPicture()){

					ImgResize::resize($src, Config::DATA_PATH.'/'.$file->getPictureName());

					foreach(Config::RESOLUTIONS as $res){
						$resolution = explode('x', $res);
						ImgResize::resize($src, Config::DATA_PATH.'/'.$file->getPictureName($res), $resolution[0], $resolution[1]);
					}

				}
				else rename($src, Config::DATA_PATH.'/'.$file->id.'.'.$file->ext);

				return $file;

			}
			else{

				$this->_errors = $file->_errors;
				return false;

			}

		}

	}
