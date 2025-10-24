<?php

	namespace Core\Misc;

	class Sort{

		protected $_link;
		protected $_table;

		/**
		 * @brief Конструктор класса.
		 * @param $link Объект Mysqli.
		 * @param $table Имя таблици бд.
		 * @return Void
		 */

		public function __construct(\Mysqli $link, $table = ""){
			$this->_link = $link;
			$this->_table = $table;
		}

		/**
		 * @brief Приводит значения сортировок к нормальному виду.
		 * @param $cid Идентификатор категории.
		 * @return Void
		 *
		 * Пример использования:
		 *
		 * @code
		 * 	$sort = new Sort($_link, 'pages');
		 * 	// Нормализируем знвчения сортировок в главной категории.
		 * 	$sort->normalise();
		 * 	// Нормализируем знвчения сортировок
		 * 	// в категории с идентификатором '30a14dd2b9c91e523a28e6e0476e039b'.
		 * 	$sort->normalise('30a14dd2b9c91e523a28e6e0476e039b');
		 * @endcode
		 */

		public function normalise($cid = null){

			$query = $cid
				? $this->_link->prepare('SELECT * FROM `'.$this->_table.'` WHERE `cid` = ? ORDER BY `sort` ')
				: $this->_link->prepare('SELECT * FROM `'.$this->_table.'` WHERE `cid` IS NULL ORDER BY `sort` ');

			$cid && $query->bind_param('s', $cid);
			$query->execute();
			$result = $query->get_result();

			$i = 1;
			$queryUpdate = $this->_link->prepare('UPDATE `'.$this->_table.'` SET `sort` = ? WHERE `id` = ? ');
			while($f = $result->fetch_assoc()){
				$queryUpdate->bind_param('is', $i, $f['id']);
				$queryUpdate->execute();
				$i++;
			}

		}

		/**
		 * @brief Возвращает данные(sort, cid) из бд,по идентификатору.
		 * @param $id Идентификатор строки из бд.
		 * @return Array
		 */

		protected function getData($id){

			$query = $this->_link->prepare('SELECT `sort`, `cid` FROM `'.$this->_table.'` WHERE `id` = ? LIMIT 1');
			$query->bind_param('s', $id);
			$query->execute();
			if($this->_link->error)
				throw new \Exception($this->_link->error);
			$query->bind_result($sort, $cid);
			$query->fetch();
			return [$sort, $cid];

		}

		/**
		 * @brief Выставляет новую позицию сортировки по идентификатору.
		 * @param $id Иденитфикатор строки из бд.
		 * @param $pos Новая позиция сортировки.
		 * @return Void
		 *
		 * Пример использования:
		 *
		 * @code
		 * 	$sort = new Sort($_link, 'pages');
		 * 	// Перемещаем раздел с идентификатором 30a14dd2b9c91e523a28e6e0476e039b
		 * 	// на позицию 5.
		 * 	$sort->move('30a14dd2b9c91e523a28e6e0476e039b', 5);
		 * @endcode
		 */

		public function move($id, $pos){

			list($sort, $cid) = $this->getData($id);

			$whereCid = $cid
				? '`cid` = "'.mysqli_real_escape_string($this->_link, $cid).'"'
				: '`cid` IS NULL';

			if($sort >= $pos)
				$query = $this->_link->prepare('UPDATE `'.$this->_table.'` SET `sort` = `sort` + 1 WHERE
					'.$whereCid.' AND `sort` >= ? and `sort` <= ?');

			else
				$query = $this->_link->prepare('UPDATE `'.$this->_table.'` SET `sort` = `sort` - 1 WHERE
					'.$whereCid.' AND `sort` <= ? AND `sort` >= ? ');

			$query->bind_param('ii', $pos, $sort);
			$query->execute();

			if($this->_link->error) return false;

			$query = $this->_link->prepare('UPDATE `'.$this->_table.'` SET `sort`= ? WHERE `id` = ?');
			$query->bind_param('is', $pos, $id);
			$query->execute();

			return $this->_link->error ? false : true;

		}

	}
