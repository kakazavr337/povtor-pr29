<?php

	namespace Core\Misc;

	class Path{

		protected $link; /**< Объект Mysqli.*/
		protected $table; /**< Таблица для выборки.*/
		protected $id; /**< Идентификатор конечного раздела.*/
		protected $data = []; /**< Для хранения рекурсивной информации о разделах.*/

		/**
		 * @brief Конструктор класса.
		 * @param $_link Объект Mysqli.
		 * @param $table Таблица для выборки.
		 * @param $id Идентификатор конечного раздела.
		 */

		public function __construct( $table, $id){
			$this->link = $_link;
			$this->table = $table;
			$this->id = $id;
		}

		/**
		 * @brief Рекурсивно достаёт информацию из базы данных.
		 * @param $data Массив для хранения информации о разделах.
		 * @param $id Идентификатор раздела.
		 * @return Void
		 */

		protected function gen(Array &$data, $id){
			if($id == null) 
				$query = $this->link->prepare('SELECT * FROM `'.$this->table.'` WHERE `id` IS NULL LIMIT 1');
			else{
				$query = $this->link->prepare('SELECT * FROM `'.$this->table.'` WHERE `id`=? LIMIT 1');
				$query->bind_param(getType($id)[0], $id);
			}
			$query->execute();
			$result = $query->get_result();
			if($result->num_rows>0){
				$f = $result->fetch_assoc();
				$this->gen($data, $f['cid']);
				$data[] = $f;
			}
		}

		/**
		 * @brief Вернёт собранную информацию о разделах.
		 * @return Array
		 */

		public function get(){
			$this->gen($this->data, $this->id);
			return $this->data;
		}

	}

