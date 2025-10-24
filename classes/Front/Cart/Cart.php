<?php

	namespace Front\Cart;

	use \Front\Cart\CartModel;
	use \Front\Layout\Layout;
	use \Core\Misc\Notify;

	class Cart extends \Core\Response {

		protected $url;
		protected $step = '';

		public function __construct(){

			CartModel::init();

		}

		public function init($req, $resp, $next, $router) {

			$this->url = $req[1];
			$this->js = ['/js/cart.js'];

			$router->addAjax('/inc', function() {


				CartModel::incCount($_POST['hash']) !== false
					? Notify::push('Количество товара успешно изменено.', 'ok')
					: Notify::push('Произошла ошибка изменения количества товара.', 'err');

				$this->swapPrice($_POST['hash']);
				$this->notify = Notify::shiftAll();
				$this->json();

			})->via('PUT');

			$router->addAjax('/dec', function() {


				CartModel::decCount($_POST['hash']) !== false
					? Notify::push('Количество товара успешно изменено.', 'ok')
					: Notify::push('Произошла ошибка изменения количества товара.', 'err');

				$this->swapPrice($_POST['hash']);
				$this->notify = Notify::shiftAll();
				$this->json();

			})->via('PUT');

			$router->addAjax('/add', function() {

				$form = new Forms\CartForm();
				$form->bind($_POST['cart']);

				if ($form->validate()) {
					$arr = [ '_cart_size' => $form->size, ];

					$hash = CartModel::add($form->id, $arr);

					if($hash) {
						Notify::push('Товар успешно добавлен в корзину.', 'ok');
						$this->swapPrice($hash);
					}
					else Notify::push('Произошла ошибка добавления товара.', 'err');

				}
				else foreach($form->getErrors() as $errors)
					Notify::pushArray($errors);

				$this->notify = Notify::shiftAll();
				$this->json();

			})->via('POST');

			$router->addAjax('/rm', function() {

				CartModel::rm($_POST['cart']['id'])
					? Notify::push('Товар успешно удален из корзины.', 'ok')
					: Notify::push('Произошла ошибка удаления товара.', 'err');

				$this->notify = Notify::shiftAll();
				$this->json();

			})->via('DELETE');

			$router->addAjax('/set-count', function() {


				CartModel::setCount($_POST['hash'], $_POST['count']) !== false
					? Notify::push('Количество товара успешно изменено.', 'ok')
					: Notify::push('Произошла ошибка изменения количества товара.', 'err');

				$this->swapPrice($_POST['hash']);
				$this->notify = Notify::shiftAll();
				$this->json();

			})->via('PUT');

			$router->addAjax('/full', function() {

				$this->content = $this->render(__DIR__.'/temp/fullCart.tpl');
				$this->json();

			})->via('GET');

			$router->addAjax('/mini', function() {

				$this->content = $this->render(__DIR__.'/../../Components/MiniCart/temp/default.tpl');
				$this->json();

			})->via('GET');

			$router->addAll('/.*', function() {
				Layout::$content = $this->render(__DIR__.'/temp/default.tpl');
			});

			$next();

		}

		public function swapPrice($hash){

			$data = &CartModel::getItem($hash);
			if(!$data) return false;
			$size = $data['_cart_size'];
			$sizes = unserialize($data['sizes']);

			if($sizes && isset($sizes[$size])) {

				$prices = $sizes[$size];
				if(isset($prices['wholesale'])){
				
					$data['price'] = CartModel::getSumm($hash, '_price_original') <= _CART_OPT_PRICE
						? $prices['retail'] : $prices['wholesale'];

				}
				else $data['price'] = $prices['retail'];

			}
			elseif(CartModel::getSumm($hash, '_price_original') > _CART_OPT_PRICE && $data['priceOpt']) {

					$data['price'] = $data['priceOpt'];

			}
			else $data['price'] = $data['_price_original'];

		}
	}
