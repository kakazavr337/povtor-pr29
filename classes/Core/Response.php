<?php

	namespace Core;

	class Response{

		private static $responseData = [
			'css' => [],
			'js' => [],
			'inlineJs' => '',
			'inlineCss' => '',
			'notify' => [],
			'content' => '',
			'actions' => '',
		];

		public function __set($key, $data){ self::$responseData[$key] = $data; }

		public function &__get($key){ return self::$responseData[$key]; }

		public function setLink($key, &$data){ self::$responseData[$key] = &$data; }

		public function send($data = ''){ die($data); }

		public function render($temp = '', Array $data = []){

			if(is_file($temp)){
				$data && extract($data, EXTR_REFS);
				ob_start();
				include $temp;
				return ob_get_clean();
			}
			return false;

		}

		public function back(){

			header('Location: '.$_SERVER['HTTP_REFERER']);
			die();

		}

		public function location($location = '/'){

			header('Location: '.$location);
			die();

		}

		public function json($data = []){

			die(json_encode($data ? $data : (Object)self::$responseData));

		}

		public function jsonp($data = [], $callback = ''){

			!$callback && $callback = &$_GET['callback'];
			$callback = $callback ? $callback : 'var lastResponse = ';
			die($callback.'('.json_encode($data ? $data : (Object)self::$responseData).');');

		}

	}
