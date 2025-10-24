<?php
	namespace Front\Pages;

	use \Core\Response;
	use \Front\Layout\Layout;
	use \Core\Db\Qb;

	class Pages extends Response{

		protected $_db; /**< Объект Mysqli*/

		/**
		 * @brief Конструктор класса.
		 * @param $_db Mysqli объект.
		 */


		public function __construct(){

			// die();
			// $this->_db = $_db;

		}

		/**
		 * @brief Функция инициализации модуля.
		 * @param $props Массив параметров переданных маршрутизатором /Core/Router .
		 * @param $next Функция обратного вызова для вызова следующего обработчика маршрута.
		 * @return Void
		 */

		public function init($req){

			$ar = PagesModel::find()
				->where(['chpu' => $req['chpu']])
				->get();

			$ar->title = $ar->title ?: 'Безымянная страница';
			$ar->text = trim($ar->text) ?: '<p>Данная страница пока что не заполнена информацией.</p>';
			Layout::$content = $this->render(__DIR__.'/temp/default.tpl', (Array)$ar);

		}

	}
?>
