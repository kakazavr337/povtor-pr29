<?php
	$items = \Front\Cart\CartModel::getCart();
	$count = count($items);

	if (!$count) echo '
		<div class="text" style="text-align: center;">
			<p>Ваша корзина пока что пуста.</p>
		</div>
	';
	else {
?>
<div class="cart full-cart relative">
	<div class="loader absolute hidden"></div>
	<div class="products table inline">
		<div class="th">
			<div class="photo">Фото</div>
			<div class="name">Наименование</div>
			<div class="size">Размер</div>
			<div class="color">Цвет</div>
			<div class="count">Количество</div>
			<div class="price">Цена</div>
			<div class="remove">Удаление</div>
		</div>
		<?php
			foreach($items as $key => $item)
				echo $this->render(__DIR__.'/item.tpl', $item);
		?>
	</div>
	<div class="info inline">
		<div class="title">Корзина</div>
		<div class="count">Товаров в корзине: <span id="cart-products-count"><?= \Front\Cart\CartModel::getCount();?></span></div>
		<div class="miti-tag">К оплате:</div>
		<div class="price"><?= \Front\Cart\CartModel::getSumm();?> руб.</div>
		<a href="/cart/payment" class="buy-btn">Перейти к оплате</a>
	</div>
</div>
<?php } ?>
