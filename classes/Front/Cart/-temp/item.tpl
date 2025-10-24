<div class="tr product">
	<?php
		$images = unserialize($picture);
		$image = isset($images[0]) ? \Back\Files\Picture::get($images[0], '1000x1000') : '';
	?>
	<div class="photo" <?= $image ? 'style="background-image: url('.$image.');" onclick="sf.zoomImg(\''.$image.'\')"' : 'style="cursor: default;"';?>></div>
	<div class="name">
		<a href="/catalog/cat/<?= $cid;?>/product/<?= $id;?>" target="_blank" title="Открыть в новом окне" class="self-name"><?= $title;?></a>
		<div class="self-articule">Артикул: <?= $article;?></div>
	</div>
	<div class="size"><?= $_cart_size;?></div>
	<?php $color = (isset($_cart_color) && $_cart_color)  ? $_cart_color : unserialize($colors)[0];?>
	<div class="color" title="<?= $color;?>"><?= $color;?></div>
	<div class="count">
		<input type="button" value="" class="count-btn minus inline" title="Уменьшить количество" onclick="cart.dec('<?= $_cart_hash;?>');" />
		<span class="count-number inline"><?= $_cart_count;?></span>
		<input type="button" value="" class="count-btn plus inline" title="Увеличить количество" onclick="cart.inc('<?= $_cart_hash;?>');" />
	</div>
	<div class="price"><?= \Front\Cart\CartModel::getSumm($_cart_hash);?> руб.</div>
	<div class="remove">
		<input type="button" onclick="cart.rm(function() { cart.ioLoader(sf('.full-cart')); }, null, '<?= $_cart_hash;?>'); return false;" value="" class="delete-btn" title="Удалить товар из корзины" />
	</div>
</div>
