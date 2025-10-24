<?php
	
	namespace Core\Misc;
	use \Core\Db\Qb;

	class Chpu{

		protected $link; /**<Mysqli объект.*/
		protected $prefix = ''; /**< Префикс для чпу.*/
		protected $title = ''; /**< наименование раздела.*/

		/**
		 * @brief Конструктор класса.
		 * @param $_link Объект Mysqli
		 * @param $title заголовок раздела для перевода в чпу.
		 * @return Void
		 */

		public function __construct( $title = ''){
			$this->link = $_link;
			$this->title = $title;
		}

		/**
		 * @brief устанавливает заголовок для перевода в чпу.
		 * @param $title Заголовок раздела.
		 * @return Object
		 */

		public function setTitle($title){
			$this->title = $title;
			return $this;
		}

		/**
		 * @brief устанавливает свой префикс.
		 * @param $prefix префикс для chpu.
		 * @return Object
		 */

		public function setPrefix($prefix){
			$this->prefix = $prefix;
			return $this;
		}

		/**
		 * @brief Для преобразования объекта в строку.
		 * @return String
		 */

		public function __toString(){ return $this->get(); }

		/**
		 * @brief Получает префикс чпу из базы данных.
		 * @param $table Таблица базы данных.
		 * @param $cid Идентификатор каталога.
		 * @return Object
		 *
		 * Пример использования:
		 *
		 * @code
		 * $chpu = new Chpu($_link, 'Привет мир!');
		 * echo $chpu->getPrefix('pages', 24)->get();
		 * @endcode
		 */

		public function getPrefix($table = '', $id){

			if(!$id) return $this;

			$query = $this->link->prepare('SELECT `chpu` FROM `'.$table.'` WHERE `id`=? LIMIT 1');
			if($query){
				$query->bind_param(getType($id)[0], $id);
				$query->bind_result($this->prefix);
				$query->execute();
				$query->fetch();
				$this->prefix .= $this->prefix ? '/' : '';
			}
			return $this;

		}

		/**
		 * @brief Возвращает чпу.
		 * @return String
		 */

		public function get(){
			return $this->prefix.preg_replace('/[^\w\-]/u', '', \Core\Misc\Cyr2Lat::conv($this->title));
		}

	}
