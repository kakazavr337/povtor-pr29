<?php
	namespace Front\Pages;

	class PagesModel extends \Back\Pages\PagesModel{

		/**
		 * @brief Достаёт из базы данных информацию о странице по полю chpu.
		 * @param $chpu маршрут по которому находится страница.
		 * @return mysqli_result
		 */

		public function getByChpu($chpu){
			$query = $this->link->prepare('SELECT '.$this->fields.' FROM `'.$this->table.'` WHERE `chpu`=? '.$this->where.' LIMIT 1');
			$query->bind_param('s', $chpu);
			$query->execute();
			return $query->get_result();
		}

	}
?>
