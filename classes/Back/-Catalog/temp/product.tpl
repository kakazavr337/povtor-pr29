<input type="checkbox" class="hidden preRemove" id="preRemove-product-<?= $product->id;?>" />
<div class="product relative box <?= $product->visible ? '' : 'unvis';?><?= ($product->id == $this->updateProduct) ? 'edit' : '';?>" data-link="object-<?= $product->id;?>">
	<div class="actions">
		<div class="hand-mover inline" title="Схватить и переместить товар" data-class="drag-item" data-id="<?= $product->id;?>" data-link="<?= $product->id;?>"></div>

		<form name="catalog-update-sort-product-form-<?= $product->id;?>" action="<?= $this->url.($this->cat ? '/cat-'.$this->cat : '').'/update-sort-product-'.$product->id; ?>" method="POST" class="inline"
			onsubmit="catalog.post(document.forms['catalog-update-sort-product-form-<?= $product->id;?>']); return false;">
			<input type="hidden" name="_method" value="PUT" />
			<input type="text" class="num" name="sort" value="<?= (int)$product->sort; ?>" title="Порядковый номер товара" />
		</form>

		<a href="<?= $this->url.($this->cat ? '/cat-'.$this->cat : '').'/update-product-'.$product->id; ?>" onclick="catalog.moveTo(this.href); return false;" class="action inline edit" title="Редактировать товар"></a>

		<form action="<?= $this->url.($this->cat ? '/cat-'.$this->cat : '').'/update-visibility-product-'.$product->id; ?>" name="catalog-update-visibility-product-form-<?= $product->id;?>" method="POST" class="inline action">
			<input type="hidden" name="_method" value="PUT" />
			<input type="submit" onclick="catalog.post(document.forms['catalog-update-visibility-product-form-<?= $product->id;?>']); return false;" class="action inline visible" title="Видимость товара" />
		</form>

		<label for="preRemove-product-<?= $product->id;?>" class="action inline delete" title="Удалить товар"></label>

		<input type="checkbox" name="checked[]" id="mark-<?= $product->id;?>" value="<?= $product->id;?>" class="hidden checker" />
		<label for="mark-<?= $product->id;?>" class="action inline check" title="Отметить"></label>
	</div>
	<div class="del-form hidden">
		<form action="<?= $this->url.($this->cat ? '/cat-'.$this->cat : '').'/delete-product-'.$product->id; ?>" name="catalog-form-<?= $product->id;?>" method="POST" class="quest">
			<input type="hidden" name="_method" value="DELETE" />
			<input type="submit" onclick="catalog.post(document.forms['catalog-form-<?= $product->id;?>']); return false;" value="" title="Удалить" class="inline yes icon" />
			<label for="preRemove-product-<?= $product->id;?>" title="Отмена" class="inline no icon"></label>
		</form>
	</div>

	<input type="radio" name="file-manager-toggler" id="file-manager-toggler-null-<?= $product->id;?>" class="hidden" />
	<input type="radio" name="file-manager-toggler" id="file-manager-toggler-<?= $product->id;?>" class="hidden fileToggler" />
	<div class="popup absolute files-min-manager hidden">
		<div class="tit relative">Файлы<label for="file-manager-toggler-null-<?= $product->id;?>" class="close absolute" title="Закрыть"></label></div>
		<div id="file-manager-<?= $product->id; ?>" class="cont filesMin" autoload="false" data-optional="true" data-types="jpg,bmp,png,gif" data-checkable="true" data-onchange="catalog.smartChangeImage(this, '<?= $product->id; ?>');"></div>
	</div>

	<?php $picture = $product->getPicture('250x250'); ?>

	<label for="file-manager-toggler-<?= $product->id;?>" onclick="FilesMin.load(sf('#file-manager-<?= $product->id; ?>')[0]);" class="image" <?= $picture ? 'style="background-image:url('.$picture.');"' : '';?>></label>
	<div class="product-body">
		<div class="title"><?= $product->title; ?></div>
		<div class="descr"><?= $product->preview ?: 'Нет краткого описания товара.';?></div>
		<div class="price">Цена: <b><?= $product->price; ?> руб</b></div>
		<div class="date">
			<div class="icon inline"></div>
			<div class="d inline"><?= $product->date; ?></div>
		</div>
	</div>

</div>
