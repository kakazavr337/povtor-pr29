<div class="product-edit">
	<div class="editing">
		<div class="edit-head relative">
			<div class="edit-head-title">Создание нового товара</div>
			<a href="<?= $this->url.($this->cat ? '/cat-'.$this->cat : '');?>" onclick="catalog.moveTo(this.href); return false;" class="edit-head-closer absolute" title="Закрыть создание"></a>
		</div>
		<div class="edit-data box">
			<form action="<?= $this->url.($this->cat ? '/cat-'.$this->cat : '').'/create-product'?>" name="catalog-form-new-product" method="POST">
				<div class="img-data inline relative">
					<div class="img"></div>
					<input type="checkbox" name="new-images-view" onchange="catalog.closeEmemy(this, 'image-search')" class="hidden min-images" id="image-explorer" />
					<input type="checkbox" name="new-images-view" onchange="catalog.closeEmemy(this, 'image-explorer')" class="hidden search-images" id="image-search" />
					<div class="actions">
						<label for="image-explorer" class="action inline add" title="Выбрать новое изображение"></label>
						<label for="image-search" class="action inline search" title="Подобрать / найти новое изображение"></label>
					</div>
					<div class="popup absolute files-min-manager hidden">
						<div class="tit relative">Файлы<label for="image-explorer" class="close absolute" title="Закрыть"></label></div>
						<div class="cont box filesMin" data-files-types="jpg,bmp,png,gif" data-files-checkable="true" data-files-callback="catalog.changeImage(this);"></div>
					</div>
					<div class="popup absolute search-images hidden">
						<div class="tit relative">Подбор изображений<label for="image-search" class="close absolute" title="Закрыть"></label></div>
						<div class="cont box"></div>
					</div><>

					<div class="additional">
						<label class="toggler">
							<input class="toggle-trigger" type="checkbox" name="create[popular]" />
							<div class="icon"></div>
							В популярные
						</label>

						<label class="toggler">
							<input class="toggle-trigger" type="checkbox" name="create[novelty]" />
							<div class="icon"></div>
							В новинки
						</label>
					</div>

				</div>
				<div class="descr-data inline">
					<div class="mini-title">Название</div>
					<div class="mini-content">
						<input type="text" class="text-text" name="create[title]" value="" placeholder="Название товара" />
					</div>
					<div class="mini-title">Количество</div>
					<div class="mini-content">
						<input type="text" class="text-text" name="create[count]" value="" placeholder="Количество товара" />
					</div>
					<div class="mini-title">Цена</div>
					<div class="mini-content">
						<input type="text" class="text-text" name="create[price]" value="" placeholder="Цена товара" />
					</div>
					<div class="mini-title">Краткое описание</div>
					<div class="mini-content">
						<div class="text box">
							<textarea name="create[preview]" class="preview"></textarea>
						</div>
					</div>
					<div class="mini-title">Полное описание</div>
					<div class="mini-content">
						<div class="text box">
							<textarea name="create[about]" class="ckeditor"></textarea>
						</div>
					</div>
					<div class="btns">
						<a href="<?= $this->url.($this->cat ? '/cat-'.$this->cat : '');?>" onclick="catalog.moveTo(this.href); return false;" class="cancelBtn anim inline">Отмена</a>
						<input type="submit" onclick="catalog.post(document.forms['catalog-form-new-product']); return false;" class="goodBtn anim inline" value="Сохранить" />
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
