<?php

	namespace Back\Catalog;

	class CatalogModel{

		use \Core\DbTrait;

		protected $link; /**< Mysqli объект.*/

		public $productsTable = 'catalogProducts'; /**< Имя таблицы содержащей только товары.*/
		public $catsTable = 'catalogCats'; /**< Имя таблицы содержащей только категории.*/

		/**
		 * @brief Конструктор класса.
		 * @param $_link Mysqli объект.
		 */

		public function __construct(\Mysqli $_link){
			$this->link = $_link;
		}

		/**
		 * @brief Создаёт генератор.
		 * @return Generator
		 */

		public function genResult(\mysqli_result $result){
			while($ret = $result->fetch_assoc())yield $ret;
		}

		/**
		 * @brief Генерериует типы и аргументы для Mysqli::bind_param().
		 * @param $struct Указатель на массив содержащий отправляемые значения.
		 * @param $types Указатель на пустую строковую переменную для заполнения типами данных.
		 * @param $args Указатель на пустой массив для заполнения подаваемыми значениями.
		 * @return Void
		 */

		protected function forBind(Array &$struct, &$types, Array &$args){
			foreach($struct as &$val){
				$types.=getType($val)[0];
				$args[] = $val;
			}
		}

		/**
		 * @brief Получает из базы данных товары подлежащие определённой вложенности.
		 * @param $сid Идентификатор вложенности.
		 * @see get
		 */

		public function getProducts($cid = ''){
			return $this->get($cid, $this->productsTable);
		}

		/**
		 * @brief Получает из базы данных категории подлежащие определённой вложенности.
		 * @param $сid Идентификатор вложенности.
		 * @see get
		 */

		public function getCats($cid = ''){
			return $this->get($cid, $this->catsTable);
		}

		/**
		 * @brief Получает из базы данных элементы подлежащие определённой вложенности.
		 * @param $сid Идентификатор вложенности.
		 * @param $table Имя таблицы из базы данных.
		 * @return mysqli_result
		 */

		protected function get($cid = '', $table = ''){
			if($cid){
				$query = $this->link->prepare('SELECT '.$this->fields.' FROM `'.$table.'` WHERE `cid`=? '.$this->where.' '.$this->orderBy.' '.$this->groupBy.' '.$this->limit);
				$query->bind_param('s',$cid);
			}
			else $query = $this->link->prepare('SELECT '.$this->fields.' FROM `'.$table.'` WHERE `cid` IS NULL '.$this->where.' '.$this->orderBy.' '.$this->groupBy.' '.$this->limit);
			$query->execute();
			return $query->get_result();
		}

		/**
		 * @brief Получает товар по идентификатору.
		 * @param $id Идентификатор товара.
		 * @return mysqli_result
		 * @see getByColumn
		 */

		public function getProductById($id = ''){
			return $this->getByColumn($id, $this->productsTable, 'id');
		}

		 /**
		 * @brief Получает категорию по идентификатору.
		 * @param $id Идентификатор категории.
		 * @return mysqli_result
		 * @see getByColumn
		 */

		public function getCatById($id = ''){
			return $this->getByColumn($id, $this->catsTable, 'id');
		}

		/**
		 * @brief Получает товар по чпу.
		 * @param $chpu Чпу товара.
		 * @return mysqli_result
		 * @see getByColumn
		 */

		public function getProductByChpu($chpu = ''){
			return $this->getByColumn($chpu, $this->productsTable, 'chpu');
		}

		/**
		 * @brief Получает категории по чпу.
		 * @param $chpu Чпу категории.
		 * @return mysqli_result
		 * @see getByColumn
		 */

		public function getCatByChpu($chpu = ''){
			return $this->getByColumn($chpu, $this->catsTable, 'chpu');
		}

		/**
		 * @brief Получает строку из таблицы базы данных по искомому значению в столбце.
		 * @param $find Искомое значение.
		 * @param $table Название таблицы базы данных.
		 * @param $column Столбец для поиска.
		 * @return mysqli_result
		 */

		protected function getByColumn($find = '', $table = '', $column = 'id'){
			$query = $this->link->prepare('SELECT '.$this->fields.' FROM `'.$table.'` WHERE `'.$column.'` = ? '.$this->where.' '.$this->orderBy.' '.$this->groupBy.' '.$this->limit);
			$find = [$find];
			$types = '';
			$args = [];
			$this->forBind($find, $types, $args);
			$query->bind_param($types, ...$args);
			$query->execute();
			return $query->get_result();
		}

		/**
		 * @brief Функция для создания записи о товаре.
		 * @param $struct Асоциативный, многомерный массив содержащий имена столбцов и их значения.
		 * @see create
		 */

		public function createProducts(Array $struct){
			return $this->create($struct, $this->productsTable);
		}

		/**
		 * @brief Функция для создания записи о категории товаров.
		 * @param $struct Асоциативный, многомерный массив содержащий имена столбцов и их значения.
		 * @see create
		 */

		public function createCats(Array $struct){
			return $this->create($struct, $this->catsTable);
		}

		/**
		 * @brief Создает запись в базе данных.
		 * @param $struct Массив содержащий имена столбцов таблицы и их значения.
		 * @return Bool
		 *
		 * Массив $struct должен выглядеть примерно так:
		 *
		 * @code
		 * 	$data = [[
		 * 		'field'=>'value',
		 * 	]];
		 * @endcode
		 *
		 * Пример где полей польше одного:
		 *
		 * @code
		 * 	$data = [[
		 * 		'field1'=>'value1',
		 * 		'field2'=>'value2',
		 * 	]];
		 * @endcode
		 *
		 * За один раз может быть создано несколько записей.
		 *
		 * @code
		 * 	$data = [[
		 * 		'field'=>'value',
		 * 	],
		 * 	[
		 * 		'field'=>'value',
		 * 	]];
		 * @endcode
		 */

		protected function create(Array $struct, $table){
			foreach($struct as $data){
				$insert = $this->link->prepare('INSERT INTO `'.$table.'` (`'.implode('`,`',array_keys($data)).'`) VALUES ('.preg_replace('/\,$/','',str_repeat('?,',count($data))).')');
				if($insert){
					$types='';
					$args = [];
					$this->forBind($data, $types, $args);
					$insert->bind_param($types, ...$args);
					$insert->execute();
				}
			}
			return $this->link->error ? false : true;
		}

		/**
		 * @brief Удаляет категории товаров.
		 * @param $ids Массив идентификаторов категорий.
		 * @return Bool
		 * @see delete
		 */

		public function deleteCats(Array $ids){
			return $this->delete($ids, $this->catsTable);
		}

		/**
		 * @brief Удаляет товары.
		 * @param $ids Массив идентификаторов товаров.
		 * @return Bool
		 * @see delete
		 */

		public function deleteProducts(Array $ids){
			return $this->delete($ids, $this->productsTable);
		}

		/**
		 * @brief Удаляет записи из базы данных по их идентификаторам.
		 * @param $ids Массив содержащий иденитфикаторы записей.
		 * @param $table название таблицы.
		 */

		protected function delete(Array $ids, $table = ''){
			$delete = $this->link->prepare('DELETE FROM `'.$table.'` WHERE `id` IN ('.implode(',', array_fill(0, count($ids), '?')).') '.$this->where.' '.$this->orderBy.' '.$this->groupBy.' '.$this->limit);
			if($delete){
				$types = '';
				$args = [];
				$this->forBind($ids, $types, $args);
				$delete->bind_param($types, ...$args);
				$delete->execute();
			}
			return $this->link->error ? false : true;
		}

		/**
		 * @brief Обновляет информацию у категорий.
		 * @param $struct Массив содержащий имена столбцов и их новые значения.
		 * @param $ids Массив содержащий идентификаторы категорий для обновления.
		 * @return Bool
		 * @see update
		 */

		public function updateCats(Array $struct, Array $ids){
			return $this->update($struct, $ids, $this->catsTable);
		}

		/**
		 * @brief Обновляет информацию у товаров.
		 * @param $struct Массив содержащий имена столбцов и их новые значения.
		 * @param $ids Массив содержащий идентификаторы категорий для обновления.
		 * @return Bool
		 * @see update
		 */

		public function updateProducts(Array $struct, Array $ids){
			return $this->update($struct, $ids, $this->productsTable);
		}

		/**
		 * @brief Обновляет записи в таблице
		 * @param $struct Одномерный массив содержащий имена полей в качестве ключей
		 * и их значения.
		 * @param $ids Одномерный массив идентификаторов полей.
		 * @param $table Название таблицы.
		 * @return Bool
		 *
		 * Массив $struct должен выглядеть примерно так:
		 *
		 * @code
		 * 	$struct = [
		 * 		'field'=>'value',
		 * 	];
		 * @endcode
		 *
		 * Массив $ids должен выглядеть примерно так:
		 *
		 * @code
		 * 	$ids = [45, 20, 104];
		 * @endcode
		 */

		protected function update(Array $struct = [], Array $ids = [], $table = ''){
			$update=$this->link->prepare('UPDATE `'.$table.'` SET '.implode('=?,',array_keys($struct)).'=? WHERE `id` IN ('.implode(',', array_fill(0, count($ids), '?')).') '.$this->where.' '.$this->limit);
			if($update){
				$types = '';
				$args = [];
				$this->forBind($struct, $types, $args);
				$this->forBind($ids, $types, $args);
				$update->bind_param($types, ...$args);
				$update->execute();
			}
			return $this->link->error ? false : true;
		}

	}
