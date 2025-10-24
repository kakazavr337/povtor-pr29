<?php

	namespace Back\Pages;

	use \Core\Db\ActiveRecord;

	class PagesModel extends ActiveRecord {

		public static $table = 'pages';

		public $static = 0;
		public $id;
		public $cid;
		public $title;
		public $text;
		public $keywords;
		public $date;
		public $visible;
		public $sort;
		public $hash;
		public $chpu;

		public function getRules(){
			return [
				[ ['id', 'cid'], 'match', 'exp' => '/^(\w+)?$/',
					'message' => 'Не коректный идентификатор.' ],
				['sort', 'int'],
				['title', 'stripTags'],
				['title', 'length', 'on' => 'create', 'min' => 2,
					'message' => 'Для созания раздела, название должно быть более 2х символов'],
				['title', 'length', 'on' => 'update', 'min' => 2,
					'message' => 'Для изменения раздела, название должно быть более 2х символов'],
				[['chpu', 'hash', 'static'], 'pass'],
				['text', 'pass', 'on' => 'update'],
				['sort', 'int', 'on' => 'sort' , 'message' => 'Значение должно быть целым положительным числом'],
				['sort', 'limit', 'on' => 'sort', 'min' => 0, 'message' => 'Значение должно быть целым положительным числом'],
				['visible', 'int', 'on' => 'visibility'],
				['visible', 'limit', 'on' => 'visibility', 'min' => 0, 'max' => 1],
			];

		}

	}
