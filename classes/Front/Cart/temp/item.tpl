<?php
	use \Back\Files\File;
	use \Back\Files\Config;
?>
<div class="item">
	<?php

		$pic = null;
		$bigPic = null;
		$file = File::find(['id' => $picture])->get();

		if($file->isPicture()){

			$pic = Config::PREFIX_PATH.'/'.$file->getPicture('250x250');
			$bigPic = Config::PREFIX_PATH.'/'.$file->getBigPicture();

		}

	?>
	<div class="picture" onclick="<?= $pic ? 'sf.zoomImg(\''.$bigPic.'\')' : ''; ?>" style="<?= $picture ? 'background-image:url('.$pic.');' : ''; ?>" ></div>
	<div class="container">
		<div class="title"><?= $title; ?></div>
		<div class="about-and-actions">
			<div class="about">
				<?= $_cart_size ? 'Выбранный размер: '.$_cart_size.'<br />' : '';?>
				<?= trim($preview) ?: 'Нет описания для товара.' ; ?>
			</div>
			<div class="actions">
				Количество: 
				<input type="button" class="btn" value="-" onclick="cart.dec('<?= $_cart_hash; ?>');" />
				<input type="text" class="count" value="<?= $_cart_count; ?>" onblur="cart.count('<?= $_cart_hash; ?>', this.value);" />
				<input type="button" class="btn" value="+" onclick="cart.inc('<?= $_cart_hash; ?>');" />
				<br />
				<b>Цена: <?= $price; ?> руб.</b>
				<b>В сумме: <?= \Components\Cart\Cart::getSumm($_cart_hash); ?> руб.</b>
			</div>
		</div>
		<!--?php if(isset($_last) && $_last){ ?>
		<div class="order-actions">
			<input class="border" type="text" value="" placeholder="Для покупки введите номер телефона" />
			<input type="submit" class="border" value="Купить" />
		</div>
		<!--?php } ?-->
	</div>
</div>
