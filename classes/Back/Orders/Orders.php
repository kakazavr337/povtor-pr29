<?php

	namespace Back\Orders;

	use \Core\Misc as Misc;
	use \Core\Db\Qb;

	class Orders extends \Core\Response implements \Core\Module {

		protected $url = 'orders';
		protected $title = 'Заказы';
		protected $orders;

		public function __construct( &$props = []) {}

		public function init(Array $req, $resp, callable $next, \Core\Router $router) {

			/***
			* Pushing $resp
			*/
			$resp->css = ['css/orders.css'];
			$resp->js = ['js/orders.js'];

			$router->greedy();

			$router->addDelete('/delete-order-:id', function($req) {

				$result = Qb::table(OrdersModel::getTable())
					->delete()
					->where(['id' => $req['id']])
					->execute();

				$result
					? Misc\Notify::push('Заказ успешно удален.', 'ok')
					: Misc\Notify::push('Ошибка удаления заказа.', 'err');

				$this->back();

			});

			$next();

			$this->genContent();

		}

		public function genContent() {

			$this->orders = Qb::table(OrdersModel::getTable())
				->select()
				->order(['nomer ASC'])
				->getAll();

		}

		public function getContent() {

			return $this->render(__DIR__.'/temp/default.tpl');

		}

		public function getSettings($name = '', Array $permitions) {}

	}
