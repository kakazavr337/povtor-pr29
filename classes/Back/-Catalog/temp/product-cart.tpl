<div class="product box new">
	<div class="actions"></div>
	<a href="<?= $this->url.($this->cat ? '/cat-'.$this->cat : '').'/new-product';?>" onclick="catalog.moveTo(this.href); return false;" class="image">
		<div class="goodBtn">
			<div class="goodBtn in"></div>
		</div>
		<div class="tit anim">Добавить новый товар</div>
	</a>
	<div class="product-body fake"></div>
</div>
