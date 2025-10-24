<div class="full-cart">
	<?php
		$items = \Components\Cart\Cart::getCart();
		$i = count($items);
		if($i == 0) echo '<div class="empty">Ваша корзина пуста.</div>'; 
		foreach($items as $key => $item){
			$i--;
			$i == 0 && $item['_last'] = true;
			echo $this->render(__DIR__.'/item.tpl', $item);
		}
	?>
	<div class="total">
		Общее количество товаров: <?= \Components\Cart\Cart::getCount(); ?> шт.<br />
		В сумме: <?= \Components\Cart\Cart::getSumm(); ?> руб.
	</div>
</div>
