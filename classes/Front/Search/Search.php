<?php
	namespace Front\Search;

	use \Core\Router;
	use \Core\Response;
	use \Front\Layout\Layout;

	class Search extends Response {

		public function __construct() {

			Router::init()->mount('/search', $this->getRoutes());

		}

		public function getRoutes(){

			$router = new Router();

			$router->addGet('/', [$this, 'getResult']);

			return $router;

		}

		public function getResult(){

			$this->css = ['/css/search.css'];
			$this->js = [
				'/js/catalog.js',
				'/js/cart.js',
			];
			$this->inlineJs .= $this->render(__DIR__.'/../Catalog/js/catalog.js');

			$query = $_GET ? $_GET[key($_GET)] : '';
			$query = strip_tags(htmlspecialchars($query));
			Layout::$content = $this->render(__DIR__.'/temp/default.tpl', ['query' => $query]);

		}

		public static function genSearchForm() {

			$self = new self;
			return $self->render(__DIR__.'/temp/search-form.tpl');

		}

	}
