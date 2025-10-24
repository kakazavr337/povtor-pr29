<?php

	namespace Components\Cart;
	use \Components\Cart\Cart;
	use \Core\Misc;
	use \Front\Layout\Layout;

	class CartPublic extends \Core\Response{

		public function __construct(\Mysqli $_link){

			Cart::init($_link);

		}

		public function init($req, $resp, $next, $router){

			$this->js = ['/js/cart.js'];

			$router->addAjax('/inc', function(){

				Cart::incCount($_POST['id']) !== false
					? Misc\Notify::push('Количество товара успешно изменено.', 'ok')
					: Misc\Notify::push('Произошла ошибка изменения количества товара.', 'err');

				$this->notify = Misc\Notify::shiftAll();
				$this->json();

			})->via('PUT');

			$router->addAjax('/dec', function(){

				Cart::decCount($_POST['id']) !== false
					? Misc\Notify::push('Количество товара успешно изменено.', 'ok')
					: Misc\Notify::push('Произошла ошибка изменения количества товара.', 'err');

				$this->notify = Misc\Notify::shiftAll();
				$this->json();

			})->via('PUT');

			$router->addAjax('/add', function(){

				Cart::add($_POST['id'])
					? Misc\Notify::push('Товар успешно добавлен в корзину.', 'ok')
					: Misc\Notify::push('Произошла ошибка добавления товара.', 'err');

				$this->notify = Misc\Notify::shiftAll();
				$this->json();

			})->via('POST');

			$router->addAjax('/rm', function(){

				Cart::rm($_POST['id'])
					? Misc\Notify::push('Товар успешно удален из корзины.', 'ok')
					: Misc\Notify::push('Произошла ошибка удаления товара.', 'err');

				$this->notify = Misc\Notify::shiftAll();
				$this->json();

			})->via('DELETE');

			$router->addAjax('/set-count', function(){
				
				Cart::setCount($_POST['id'], $_POST['count']) !== false
					? Misc\Notify::push('Количество товара успешно изменено.', 'ok')
					: Misc\Notify::push('Произошла ошибка изменения количества товара.', 'err');

				$this->notify = Misc\Notify::shiftAll();
				$this->json();

			})->via('PUT');

			$router->addAjax('/full', function(){

				$this->content = $this->render(__DIR__.'/temp/fullCart.tpl');
				$this->json();

			})->via('GET');

			$next();

			Layout::$content = $this->render(__DIR__.'/temp/default.tpl');

		}

	}
