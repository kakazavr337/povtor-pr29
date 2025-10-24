<?php 

	namespace Back\Catalog\Models;

	use \Core\Db\ActiveRecord;
	use \Back\Files\File;
	use \Back\Files\Config;

	class CatalogCats extends ActiveRecord{

		public $id = null;
		public $cid = null;
		public $title = 'Новый каталог';
		public $hash = '';
		public $sort = 0;
		public $visible = true;
		public $picture = null;
		public $chpu = '';

		public static $table = 'catalogCats';

		public function getRules(){
			return [
				[ ['id', 'chpu'], 'required'],
				[ ['id', 'cid'], 'match', 'exp' => '/^\w*$/'],
				[ ['title', 'cid', 'sort', 'picture'], 'native'],
				[ 'sort', 'int'],
				[ ['hash', 'picture'], 'striplace', 'on' => ['create', 'update'] ],
				[ ['title', 'preview', 'chpu'], 'stripTags', 'on' => ['create', 'update'] ],
				['title', 'length', 'min' => 2,
					'message' => 'Для созания товара, название должно быть более 2х символов'],
				['visible', 'boolean'],
				['about', 'pass'],
				['chpu', 'match', 'exp' => '/^[\/\w\-]+$/']
			];
		}

		public function getPicture($resolution = '150x150'){

			$file = File::find(['id' => $this->picture])->get();
			if($file->isPicture())
				return Config::PREFIX_PATH.'/'.$file->getPicture($resolution);
			else return null;

		}

		public function subCats(){

			return self::find(['cid' => $this->id])
				->order(['sort ASC']);

		}

		public function getSubCats(){

			return self::find(['cid' => $this->id])->genAll();

		}

		public function getSubCatsCount(){

			return self::find(['cid' => $this->id])->count();

		}

		public function products(){

			return CatalogProducts::find(['cid' => $this->id])
				->order(['sort ASC']);

		}

		public function getProducts(){

			return CatalogProducts::find(['cid' => $this->id])->genAll();

		}

		public function getProductsCount(){

			return CatalogProducts::find(['cid' => $this->id])->count();

		}

	}
