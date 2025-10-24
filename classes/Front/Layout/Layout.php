<?php

	namespace Front\Layout;

	class Layout extends \Core\Response{

		public static $header = '';
		public static $content = '';
		public static $footer = '';
		private static $details = [];

		public static function set($key = '', $val = ''){
			self::$details[$key] = $val;
		}

		public function renderPage(){
			die($this->render(__DIR__.'/temp/default.tpl', self::$details));
		}
	}
?>
