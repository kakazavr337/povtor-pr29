<?php
	$catalog = \Back\Pages\PagesModel::find()
		->where(['id' => '7d17512b8d0be64eed08dc23fd4d22e5'])
		->get();

	$pages_print = '';
	foreach($pages as $page)
		$pages_print .=  $this->render(__DIR__.'/pageItem.tpl', (Array)$page);

	$cats_print = '';
	foreach($cats as $cat) {
		$cat['url'] = $catalog->chpu;
		$cats_print .=  $this->render(__DIR__.'/catItem.tpl', $cat);
	}

	$products_print = '';
	foreach($products as $product) {
		$product['url'] = $catalog->chpu;
		$products_print .= $this->render(__DIR__.'/productItem.tpl', $product);
	}
?>

<?= $pages_print ? '
	<div class="title">Найденные страницы:</div>
	<div class="cats">
		<div class="text">
			'.$pages_print.'
		</div>
	</div>
' : '';?>

<?= $cats_print ? '
	<div class="title">Найденные категории:</div>
	<div class="row cats">
		'.$cats_print.'
	</div>
' : '';?>

<?= $products_print ? '
	<div class="title">Найденные товары:</div>
	<div class="row goods">
		'.$products_print.'
	</div>
' : '';?>
