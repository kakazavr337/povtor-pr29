<div id="right-line-place-<?= $id;?>">
	<div class="edit-line">
		<div class="editing">
			<div class="edit-head relative">
				<div class="edit-head-title">Редактирование страницы "<?= $title; ?>"</div>
				<a href="<?= $this->url.($this->page ? '/page-'.$this->page : '');?>" onclick="pages.moveTo(this.href); return false;" class="edit-head-closer absolute" title="Закрыть редактирование"></a>
			</div>
			<div class="edit-data box">
				<form action="<?= $this->url.($this->page ? '/page-'.$this->page : '').'/update-page-'.$id; ?>" method="POST" name="pages-update-form-<?= $id;?>">
					<input type="hidden" name="_method" value="PUT" />
					<div class="mini-title">Название</div>
					<div class="mini-content">
						<input type="text" class="text-text" name="update[title]" value="<?= $title;?>" placeholder="Название страницы" />
					</div>
					<div class="mini-title">Описание</div>
					<div class="mini-content">
						<div class="text inline box">
							<textarea name="update[text]" id="update-<?=$id;?>" class="ckeditor"><?= $text;?></textarea>
						</div>
						<div class="files inline">
							<span class="mini-title">Файловый менеджер</span>
							<div class="this-files filesMin" data-draggable="true"></div>
						</div>
					</div>
					<div class="btns">
						<a href="<?= $this->url.($this->page ? '/page-'.$this->page : '');?>" onclick="pages.moveTo(this.href); return false;" class="cancelBtn anim inline">Отмена</a>
						<input type="submit" onclick="pages.post(document.forms['pages-update-form-<?= $id;?>']); return false;" class="goodBtn anim inline" value="Сохранить" />
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
