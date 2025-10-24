<?php
	$items = \Front\Cart\CartModel::getCart();
	$count = count($items);

	if ($count) echo '
		<div class="steps">
			<a href="/cart" class="inline '.(!$this->step ? 'active' : '').'">Оформление заказа</a><span class="selector inline"></span>
			<a href="/cart/payment" class="inline '.($this->step == 'payment' ? 'active' : '').'">Оплата</a>
		</div>
	';
?>
