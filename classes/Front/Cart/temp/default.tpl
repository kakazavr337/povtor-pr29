<h1 class="page-title">Корзина</h1>
<div class="container border white padding-40">
	<?= $this->render(__DIR__.'/fullCart.tpl'); ?>
	<div class="payments">
		<?php
			if(\Front\Cart\CartModel::getCount()){
				$this->inlineJs = 'sf.ready(function(){ cart.getOrderForm("invoice"); });';
		?>
		<input type="radio" class="hidden" id="mode-invoice" name="payment-method" onclick="cart.getOrderForm('invoice')" checked />
		<input type="radio" class="hidden"  id="mode-after" name="payment-method" onclick="cart.getOrderForm('after')" />
		<label class="payment-method" for="mode-invoice">
			<div class="img invoice"></div>
			Расчётный счет
		</label>
		<label class="payment-method" for="mode-after">
			<div class="img after"></div>
			Оплата при получении
		</label>
		<?php } ?>
	</div>
	<div class="border"></div>
	<div id="order-form"></div>
</div>
<div class="part-bound margin"></div>
<div class="text">
	<p>Отправляем заказы транспорными компаниями и ж/д траспортом.</p>
	<p>Все транспортные расходы и тара оплачиваются покупателем. Их размер зависит от Вашего местоположения
	веса и объема.</p>
	<p>Срок отправки: 1-5 недель (<a href="#">каргопольский сувенир</a> до 4-х месяцев).</p>
	<p>При заказе, пожалуйста, уточняйте: размер, цвет, роспись и другие параметры, важные для Вас, так
	как на сайте представлены лишь образцы.</p>
	<br />
	<p>По вопросам заказов и наличия товара звоните по телефону: <span class="warn">8 (8182) 65-22-89</span>.</p>
</div>
