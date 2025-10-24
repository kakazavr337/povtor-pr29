<?php

	namespace Core\Router;

	class Pattern {

		protected $_pattern = '/';
		protected $_regExp = '//';
		protected $_matches = [];

		protected $_options = [
			'sensitive' => false,
			'strict'    => false,
			'end'       => true,
		];

		protected $_expForKeys = [];

		public function __construct($pattern = '/', Array $options = []) {

			if(!is_string($pattern))
				throw new \Exception('$pattern is not string.');

			$this->_pattern = $pattern;
			$this->setOptions($options);

		}

		public function __toString() {

			return $this->toRegExp();

		}

		public function setOptions(Array $options = []) {

			$this->_options = array_merge($this->_options, $options);
			$this->toRegExp();
			return $this;

		}

		public function setExpForKeys(Array $data) {

			$this->_expForKeys = $data;
			$this->toRegExp();
			return $this;

		}

		protected function clearSlashes(&$pattern) {

			$pattern = preg_replace('/\/+/', '/', $pattern);

		}

		protected function normalize(&$pattern) {

			$pattern = preg_replace('/\\\*\//m', '\/', $pattern);

		}

		protected function setEnding(&$pattern) {

			if(!$this->_options['strict']){

				$pattern = preg_replace('/^(.*?)\\\*\/*$/', '$1(?:\/(?=$))?', $pattern);

			}

			if(!$this->_options['end']) {

				$pattern = preg_replace('/^(.*?[^\/])$/', '$1(?=\/|$)', $pattern);

			}
			else $pattern .= '$';

		}

		protected function expByKey($key) {

			$exp = &$this->_expForKeys[$key];
			return $exp ?: '[^/]+?';

		}

		protected function replaceKeys(&$pattern) {

			$handler = function($matches){

				$exp = $this->expByKey($matches['key']);

				switch($matches['mod']) {

					case '?':

						return '(?:'.$matches['slash'].'(?<'.$matches['key'].'>'.$exp.'))?';

					case '+':

						return $matches['slash'].'(?<'.$matches['key'].'>'.$exp.'(?:/'.$exp.')*)';


					case '*':

						return '(?:'.$matches['slash'].'(?<'.$matches['key'].'>'.$exp.'(?:/'.$exp.')*))?';


					default:

						return $matches['slash'].'(?<'.$matches['key'].'>'.$exp.')';


				}

			};

			$pattern = preg_replace_callback('/(?<slash>\/)?\:(?<key>\w+)(?<mod>[\+\*\?]?)/iu', $handler, $pattern);

		}

		public function toRegExp() {

			extract($this->_options, EXTR_SKIP);

			$pattern = $this->_pattern;

			$this->clearSlashes($pattern);

			$this->replaceKeys($pattern);

			$this->setEnding($pattern);

			$this->normalize($pattern);

			$sensitive = $sensitive ? '' : 'i';

			$pattern = '/^'.$pattern.'()/'.$sensitive;

			$this->_regExp = $pattern;

			return $pattern;

		}

		public function match($path = '') {

			if(!is_string($path))
				throw new \Exception('$path is not string.');

			if(preg_match($this->toRegExp(), $path, $this->_matches))
				return $this->_matches;

			else return false;

		}

		public function toPath(Array $replaces = [], $pretty = false) {

			$pattern = $this->_pattern;
			$replaces = array_merge($this->_matches, $replaces);

			foreach($replaces as $key => $value){

				$value = $pretty ? $value : urlencode($value);
				$pattern = preg_replace('/\:'.$key.'/i', $value, $pattern);

			}

			$pattern = preg_replace('/[^\w\/\-]/', '', $pattern);

			return $pattern;

		}

	}
