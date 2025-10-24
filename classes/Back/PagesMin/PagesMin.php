<?php

	namespace Back\PagesMin;
	use \Core\Response;
	use \Core\Db\Qb;
	use \Back\Pages as Pages;

	class PagesMin extends Response implements \Core\Module{

		public function __construct( &$props = []){
		}

		public function init($req, $res, $next, $router){
		
		}

		public function getContent(){
			return '';
		}

		public function getSettings($name, array $permitions){}

	}
