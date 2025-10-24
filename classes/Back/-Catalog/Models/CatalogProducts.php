<?php 

	namespace Back\Catalog\Models;

	use \Core\Db\ActiveRecord;
	use \Back\Files\File;
	use \Back\Files\Config;

	class CatalogProducts extends ActiveRecord{

		public static $table = 'catalogProducts';

		public $id = '';
		public $cid = null;
		public $title = 'Новый товар';
		public $about = '';
		public $preview = '';
		public $count = 0;
		public $price = 0;
		public $sort = 0;
		public $picture = null;
		public $visible = true;
		public $chpu = '';
		public $sizes = '';
		public $popular = false;
		public $novelty = false;

		public function getRules(){
			return [

				[ ['id', 'cid'], 'match', 'exp' => '/^\w*$/'],
				[ ['id', 'chpu'], 'required'],
				['cid', 'native'],
				[ ['count', 'price', 'sort', 'title', 'picture'], 'native'],
				[ ['title', 'preview', 'chpu'], 'stripTags', 'on' => ['create', 'update'] ],
				['title', 'length', 'min' => 2,
					'message' => 'Для созания товара, название должно быть более 2х символов'],
				['price', 'numeric'],
				[ ['count', 'sort'], 'int'],
				[ ['hash', 'picture'], 'striplace', 'on' => ['create', 'update'] ],
				[ ['about', 'sizes'], 'pass'],
				['visible', 'boolean'],
				['chpu', 'match', 'exp' => '/^[\/\w\-]+$/'],
				[ ['popular', 'novelty'], ['native', 'boolean'] ],

			];
		}

		public function getCategory(){

			return CatalogCats::find(['id' => $this->cid])->get();

		}

		public function getPicture($resolution = '150x150'){

			$file = File::find(['id' => $this->picture])->get();
			if($file->isPicture())
				return Config::PREFIX_PATH.'/'.$file->getPicture($resolution);
			else return null;

		}

	}
