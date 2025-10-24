<?php
	use \Back\Files\File;
?>
<div class="head-line relative">
	<div class="path inline">
		<?= $this->path; ?>
	</div>
	<div class="main-title inline"><?= $this->title; ?></div>

	<div class="absolute inline popup">

		<input type="checkbox" class="hidden" id="toggler-catalog-parsers"/>
		<label for="toggler-catalog-parsers">Обновление каталогов</label>
		<div class="catalog-parsers box">

			<form action="<?= $this->url; ?>/upload-prices" method="POST" enctype="multipart/form-data">
				Выберете файл в формате xls/xlsx:
				<input type="file" id="file-ceramic-parser" name="price" class="hidden" />
				<label for="file-ceramic-parser" class="mini-upload-btn" ></label>
				<input type="submit" class="standart-btn" value="Загрузить" />
			</form>

		</div>

	</div>
</div>
<div class="data-content">
	<nav class="module-menu inline">
		<ul class="ul">
			<?php

				if(!$this->catalog->isNew()){

					echo '
						<li class="item back" data-id="'.($this->catalog->cid ?: '0').'" data-class="drag-drop-place">
							<a href="'.$this->url.($this->catalog->cid ? '/cat-'.$this->catalog->cid : '').'" onclick="catalog.moveTo(this.href); return false;" class="link">Назад</a>
						</li>
					';

				}

				foreach($cats->genAll() as $catalog){

					echo $this->render(__DIR__.'/cat.tpl', ['catalog' => $catalog]);

				}

			?>
		</ul>
		<form action="<?= $this->url.($this->cat ? '/cat-'.$this->cat : '').'/create-cat';?>" name="catalog-form-new-cat" method="POST" class="add-new relative">
			<input type="text" value="" name="create[title]" placeholder="Название новой категории" class="text-row inline anim text-focus" />
			<input type="submit" onclick="catalog.post(document.forms['catalog-form-new-cat']); return false;" class="goodBtn inline" title="Создать" />
		</form>
	</nav>
	<div class="module-data inline">

		<?= $this->topForm; ?>

		<?= $this->render(__DIR__.'/repeat.tpl');?>

		<!--form action="" method="POST">
			<input type="checkbox" id="dop-options" class="hidden check-options" />
			<div class="sorting relative">
				<div class="sort">
					<span div class="name inline">Сортировать по:</span>
					<a href="#" class="var inline active">Номеру</a>
					<a href="#" class="var inline">Названию</a>
					<a href="#" class="var inline">Цене</a>
					<a href="#" class="var inline">Дате добавления</a>
				</div>
				<div class="options absolute">
					<label for="dop-options" title="Показать дополнительные опции" class="options-btn"></label>
				</div>

				<?= $this->render(__DIR__.'/popup.tpl');?>

			</div>

		</form-->
		<!-- Товары -->
		<div class="data-place">

			<?= $this->render(__DIR__.'/product-cart.tpl'); ?>

			<?php
				foreach($products->genAll() as $product) {

					echo $this->render(__DIR__.'/product.tpl', ['product' => $product]);

				}
			?>
		</div>
		<!-- /Товары -->

		<?= $this->render(__DIR__.'/repeat.tpl');?>

	</div>
</div>
