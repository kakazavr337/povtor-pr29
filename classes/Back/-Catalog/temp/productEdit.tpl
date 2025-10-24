<div class="product-edit">
	<div class="editing">
		<div class="edit-head relative">
			<div class="edit-head-title">Редактирование товара "<?= $product->title; ?>"</div>
			<a href="<?= $this->url.($this->cat ? '/cat-'.$this->cat : '');?>" onclick="catalog.moveTo(this.href); return false;" class="edit-head-closer absolute" title="Закрыть редактирование"></a>
		</div>
		<div class="edit-data box">

			<form action="<?= $this->url.($this->cat ? '/cat-'.$this->cat : '').'/update-product-'.$product->id; ?>" name="catalog-form-<?= $product->id; ?>" method="POST">
				<input type="hidden" name="_method" value="PUT" />
				<div class="img-data inline relative">

					<?php $picture = $product->getPicture('150x150'); ?>

					<div class="img" <?= $picture ? 'style="background-image:url('.$picture.');"' : ''; ?> ></div>
					<input type="checkbox" name="new-images-view" onchange="catalog.closeEmemy(this, 'image-search');" class="hidden min-images" id="image-explorer" />
					<input type="checkbox" name="new-images-view" onchange="catalog.closeEmemy(this, 'image-explorer');" class="hidden search-images" id="image-search" />
					<input type="radio" name="checked-mini-files" onchange="catalog.changeImage(this);" class="hidden" id="image-remove" />
					<div class="actions">
						<label for="image-explorer" class="action inline add" title="Выбрать новое изображение"></label>
						<label for="image-search" class="action inline search" title="Подобрать / найти новое изображение"></label>
						<label for="image-remove" class="action inline remove" title="Удалить текущее изображение"></label>
					</div>
					<div class="popup absolute files-min-manager hidden">
						<div class="tit relative">Файлы<label for="image-explorer" class="close absolute" title="Закрыть"></label></div>
						<div class="cont box filesMin" data-optional="true" data-types="jpg,bmp,png,gif" data-checkable="true" data-onchange="catalog.changeImage(this);"></div>
					</div>
					<div class="popup absolute search-images hidden">
						<div class="tit relative">Подбор изображений<label for="image-search" class="close absolute" title="Закрыть"></label></div>
						<div class="cont box"></div>
					</div><br />

					<div class="additional">
						<label class="toggler">
							<input class="toggle-trigger" type="checkbox" name="update[popular]" <?= $product->popular ? 'checked' : ''; ?> />
							<div class="icon"></div>
							В популярные
						</label>

						<label class="toggler">
							<input class="toggle-trigger" type="checkbox" name="update[novelty]" <?= $product->novelty ? 'checked' : ''; ?> />
							<div class="icon"></div>
							В новинки
						</label>
					</div>

				</div>
				<div class="descr-data inline">
					<div class="mini-title">Название</div>
					<div class="mini-content">
						<input type="text" class="text-text" name="update[title]" value="<?= htmlspecialchars($product->title); ?>" placeholder="Название товара" />
					</div>
					<div class="mini-title">Количество</div>
					<div class="mini-content">
						<input type="text" class="text-text" name="update[count]" value="<?= $product->count; ?>" placeholder="Количество товара" />
					</div>
					<div class="mini-title">Цена</div>
					<div class="mini-content">
						<input type="text" class="text-text" name="update[price]" value="<?= $product->price; ?>" placeholder="Цена товара" />
					</div>
					<div class="mini-title">Краткое описание</div>
					<div class="mini-content">
						<div class="text box">
							<textarea name="update[preview]" class="preview"><?= $product->preview; ?></textarea>
						</div>
					</div>
					<div class="mini-title">Полное описание</div>
					<div class="mini-content">
						<div class="text box">
							<textarea name="update[about]" class="ckeditor"><?= $product->about; ?></textarea>
						</div>
					</div>
					<div class="btns">
						<a href="<?= $this->url.($this->cat ? '/cat-'.$this->cat : '');?>" onclick="catalog.moveTo(this.href); return false;" class="cancelBtn anim inline">Отмена</a>
						<input type="submit" onclick="catalog.post(document.forms['catalog-form-<?= $product->id; ?>']); return false;" class="goodBtn anim inline" value="Сохранить" />
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
