<div class="path">
	<a href="/" class="path-link">Главная</a> / <span class="path-link">Поиск</span>
</div>
<div class="container catalog">
	<?php
		if ( $query ) {
			$data = [];

			$data['pages'] = \Back\Pages\PagesModel::find()
				->where('`text` LIKE :like OR `title` LIKE :like ', [':like' => '%'.$query.'%'])
				->order('`sort`')
				->genAll();

			$data['cats'] = \Core\Db\Qb::table('catalogCats')
				->select()
				->where('`about` LIKE :like OR `preview` LIKE :like OR `title` LIKE :like ', [':like' => '%'.$query.'%'])
				->order('`sort`')
				->genAll();

			$data['products'] = \Core\Db\Qb::table('catalogProducts')
				->select()
				->where('`about` LIKE :like OR `preview` LIKE :like OR `title` LIKE :like ', [':like' => '%'.$query.'%'])
				->order('`sort`')
				->genAll();

			echo $this->render(__DIR__.'/results.tpl', $data);
		}
		else echo $this->render(__DIR__.'/err.tpl');
	?>
</div>
