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
<div class="cart">
	<div class="products payment inline">
		<div class="payment-modes">
			<div class="title">Выберите удобный способ оплаты:</div>
			<div class="modes">
				<input type="radio" name="paymentMode" id="mode-sberbank" class="hidden" checked />
				<label for="mode-sberbank" class="mode inline">
					<div class="img sber"></div>
					<div class="name">Сбербанк</div>
				</label>
				<input type="radio" name="paymentMode" id="mode-cardToCard" class="hidden" />
				<label for="mode-cardToCard" class="mode inline">
					<div class="img card"></div>
					<div class="name">С карты на карту</div>
				</label>
				<input type="radio" name="paymentMode" id="mode-invoice" class="hidden" />
				<label for="mode-invoice" class="mode inline">
					<div class="img invoice"></div>
					<div class="name">Расчетный счет</div>
				</label>
				<input type="radio" name="paymentMode" id="mode-after" class="hidden" />
				<label for="mode-after" class="mode inline">
					<div class="img after"></div>
					<div class="name">Оплата при получении</div>
				</label>
			</div>
		</div>
	</div>
	<div class="info inline">
		<div class="title">Корзина</div>
		<div class="count">Товаров в корзине: <span id="cart-products-count"><?= \Front\Cart\CartModel::getCount();?></span></div>
		<div class="miti-tag">К оплате:</div>
		<div class="price"><?= \Front\Cart\CartModel::getSumm();?> руб.</div>
		<a href="/cart/delivery" class="buy-btn">Оплатить</a>
	</div>
</div>
<?php } ?>
