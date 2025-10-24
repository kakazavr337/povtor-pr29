<?php

	namespace Core;

	class Router{

		protected static $current;
		protected static $named = [];
		protected static $data = ['response' => []]; /**< Глобальные переменные маршрутизатора. */

		protected $url;
		protected $route;
		protected $exp;
		protected $allowed = false; /**< Разрешение выполнить в очереди. */
		protected $reverse = false;
		protected $greedy = false;
		protected $isTrue = true;
		protected $queue = [];
		protected $call;
		protected $parent;

		public static function init($url = null){

			if(!$url && self::$current) return self::$current;
			$router = new self;
			$router->url = $url ?: rawurldecode($_SERVER['REQUEST_URI']);
			$router->url = self::normalizeUrl($router->url);
			self::$current = $router;
			return $router;

		}

		public static function group(){ return (new self); }

		public static function normalizeUrl($url = ''){

			!preg_match('/^\//', $url) && $url = '/'.$url;
			preg_match('/^(.*)(\?|#|$)/iU', $url, $matches);
			$url = $matches[1];
			return $url;

		}

		public static function byName($name){

			if(!$name)
				throw new \Exception('$name is empty.');

			if(!is_string($name))
				throw new \Exception('$name is not string.');

			if(!isset(self::$named[$name]))
				throw new \Exception('Is not defined.');

			return self::$named[$name];

		}

		public function set($key, $data){ self::$data[$key] = $data; }

		public function &get($key){ return self::$data[$key]; }

		public function add($method = 'GET', $route = '', $call, $props = []){

			$request = isset($_POST['_method']) ? $_POST['_method'] : $_SERVER['REQUEST_METHOD'];
			$allowed = preg_match('/^('.$method.')$/i', $request);
			return $this->addAll($route, $call, $props, $allowed);

		}

		public function addGet($route = '', $call, $props = []){

			return $this->add('GET', $route, $call, $props);

		}

		public function addPost($route = '', $call, $props = []){

			return $this->add('POST', $route, $call, $props);

		}

		public function addAjax($route = '', $call, $props = []){

			$allowed = isset($_SERVER['HTTP_X_REQUESTED_WITH'])
				&& $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest';
			return $this->addAll($route, $call, $props, $allowed);

		}

		public function addPut($route = '', $call, $props = []){

			return $this->add('PUT', $route, $call, $props);

		}

		public function addDelete($route = '', $call, $props = []){

			return $this->add('DELETE', $route, $call, $props);

		}

		public function isAjax(callable $call) {

			isset($_SERVER['HTTP_X_REQUESTED_WITH'])
				&& $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest'
				&& $this->call = $call;

			return $this;

		}

		public function withAjax(){

			if($this->allowed){

				$this->allowed = isset($_SERVER['HTTP_X_REQUESTED_WITH']) and
					$_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest';

			}

			return $this;

		}

		public function via($method = 'GET'){

			if($this->allowed){

				$request = isset($_POST['_method'])
					? $_POST['_method']
					: $_SERVER['REQUEST_METHOD'];

				$this->allowed = preg_match('/^('.$method.')$/i', $request);

			}

			return $this;

		}

		public function isTrue($data){

			$this->isTrue = $data;
			return $this;

		}

		public function addAll($route = '', $call, Array $props = [], $allowed = true){

			if(is_array($route)) list($route, $name) = $route;

			$router = new self;
			$router->setRoute($route);
			$router->parent = $this;
			$router->reverse = $this->reverse;
			$router->greedy = $this->greedy;
			$router->call = $call;
			$router->allowed = $allowed;

			if(isset($name)){
				self::$named[$name] = $this->queue[$name] = $router;
			}
			else $this->queue[] = $router;

			return $router;

		}

		public function setName($name){

			if(!$name)
				throw new \Exception('$name is empty.');

			if(!is_string($name))
				throw new \Exception('$name is not string.');

			self::$named[$name] = $this;
			return $this;

		}

		public function before($name = ''){

			$key = array_search($this, $this->parent->queue);
			unset($this->parent->queue[$key]);
			$this->insertBefore($name, $this);
			return $this;

		}

		private function insertBefore($before, self $router){

			$before = self::$named[$before];
			$queue = &$before->parent->queue;
			$router->parent = $before->parent;
			$router = [$router];

			$key = array_search($before, $queue);
			$keys = array_keys($queue);
			$pos = array_search($key, $keys, true);

			array_splice($queue, $pos, 0, $router);

			return true;

		}

		public function reverse($state = true){

			$this->reverse = !!$state;
			$this->setRoute($this->route);
			return $this;

		}

		public function greedy($state = true){

			$this->greedy = !!$state;
			return $this;

		}

		public function where($vars, $exp = null){

			!is_array($vars) && $vars = [$vars => $exp];
			foreach ($vars as $var => $exp) {

				$var = preg_quote($var);
				$this->setRoute( preg_replace('/:('.$var.')/i', '(?<$1>'.$exp.')', $this->route) );

			}
			return $this;

		}

		public function mount($route, self $router){

			$router->setRoute($route);
			$router->parent = $this;
			$router->allowed = true;
			$this->queue[] = $router;
			return $router;

		}

		public function _compileRoute($route){

			if(!is_string($route))
				throw new \Exception('$route is not string.');

			$route = preg_replace('/\/$/', '', $route);
			$route = preg_replace('/\/\:(\w+)\?/i', '(?:/(?<$1>[^/]+?))?', $route);
			$route = preg_replace('/\:(\w+)/i', '(?<$1>[^/]+?)', $route);
			$route = preg_replace('/[\/]/', '\/', $route);

			$route = '/^'.$route.'(?=\/|$)/i';

			echo $route."\n";

			return $route;

		}

		public function compileRoute($route){

			if(!is_string($route))
				throw new \Exception('$route is not string.');

			$route = preg_replace('/[\/]/', '\/', $route);
			$route = preg_replace('/\:(\w+)/i', '(?<$1>[^\/]+)', $route);

			if($this->reverse) $route = '/'.$route.'()$/i';
			else{
	
				$route .= (preg_match('/\/$/', $route)) ? '()' : '(\/|$)';
				$route = '/^'.$route.'/i';

			}

			return $route;

		}

		public function setRoute($route){

			$this->route = $route;
			$this->exp = $this->compileRoute($route);
			return $this;

		}

		public function parent(){

			return $this->parent;

		}

		public function toUrl(Array $replaces = []){

			$route = $this->route;

			foreach($replaces as $key => $value){
				$route = preg_replace('/\:'.$key.'/i', $value, $route);
			}

			return $route;

		}

		public function start(){

			$current = array_shift($this->queue);

			if(!$current){ return $this->parent ? $this->parent->start() : false; }

			if(preg_match($current->exp, $this->url, $req) && $current->allowed){

				$req['body'] = &$_REQUEST;

				$current->url = preg_replace($current->exp, '', $this->url);
				$current->url = self::normalizeUrl($current->url);

				$isTrue = $current->isTrue;
				$isTrue = is_callable($isTrue) ? $isTrue($this->url, $curret) : $isTrue;

				if($isTrue){
				
					self::$current = $current;
					if(is_callable($current->call)){

						$res = call_user_func($current->call, $req, $this->get('response'), [$current, 'start'], $current);
						if($this->greedy) $res !== false && $current->start();
						else return $res;

					}
					else $current->start();

				}
				else $this->start();

			}
			else $this->start();

		}

	}
