<div class="item">
	<div class="picture"></div>
	<div class="container">
		<div class="title"><?= $title; ?></div>
		<div class="about-and-actions">
			<div class="about">
				<?= trim($preview) ?: 'Нет описания для товара.' ; ?>
			</div>
			<div class="actions">
				Количество: 
				<input type="button" class="btn" value="-" onclick="cart.dec('<?= $id; ?>');" />
				<input type="text" class="count" value="<?= $_cart_count; ?>" onblur="cart.count('<?= $id; ?>', this.value);" />
				<input type="button" class="btn" value="+" onclick="cart.inc('<?= $id; ?>');" />
				<br />
				<b>Цена: <?= $price; ?> руб.</b>
				<b>В сумме: <?= \Components\Cart\Cart::getSumm($id); ?> руб.</b>
			</div>
		</div>
		<?php if(isset($_last) && $_last){ ?>
		<div class="order-actions">
			<input class="border" type="text" value="" placeholder="Для покупки введите номер телефона" />
			<input type="submit" class="border" value="Купить" />
		</div>
		<?php } ?>
	</div>
</div>
