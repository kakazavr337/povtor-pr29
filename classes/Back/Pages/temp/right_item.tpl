<div id="right-line-place-<?= $id;?>">
	<input type="checkbox" class="hidden preRemove" id="preRemove-<?= $id;?>" />
	<div class="line-box relative box <?= $visible ? '' : 'unvis';?>" data-link="object-<?= $id;?>">
		<div class="short-row">
			<div class="hand-mover inline" title="Схватить и переместить страницу" data-class="drag-item" data-id="<?= $id;?>" data-link="<?= $id;?>"></div>
			<div class="title inline"><?= $title;?></div>
		</div>
		<div class="short-row">
			<?= $text ? \Core\Misc\StringF::cut($text, 10).' ...' : '---';?>
		</div>
		<div class="short-row">
			<?= $date;?>
		</div>
		<div class="short-row">
			<form name="pages-update-sort-form-<?= $id;?>" action="<?= $this->url.($this->page ? '/page-'.$this->page : '').'/update-sort-'.$id; ?>" method="POST"
				onsubmit="pages.post(document.forms['pages-update-sort-form-<?= $id;?>']); return false;">
				<input type="hidden" name="_method" value="PUT" />
				<input type="text" class="num" name="sort" value="<?= (int)$sort;?>" title="Порядковый номер страницы" />
			</form>
		</div>
		<div class="short-row actions">
			<a href="<?= $this->url.($this->page ? '/page-'.$this->page : '').'/update-page-'.$id; ?>"  onclick="pages.moveTo(this.href); return false;" class="action inline edit" title="Редактировать страницу"></a>

			<form action="<?= $this->url.($this->page ? '/page-'.$this->page : '').'/update-visibility-'.$id; ?>" name="pages-update-visibility-form-<?= $id;?>" method="POST" class="inline action">
				<input type="hidden" name="_method" value="PUT" />
				<input type="submit" onclick="pages.post(document.forms['pages-update-visibility-form-<?= $id;?>']); return false;" class="action inline visible" title="Видимость страницы" />
			</form>

			<?= !$static
			? '<label for="preRemove-'.$id.'" class="action inline delete" title="Удалить страницу"></label>'
			: '';?>

			<input type="checkbox" id="link-<?= $id;?>" class="hidden item-link" onchange="layout.sel('path-fo-page-<?= $id;?>')" />
			<label for="link-<?= $id;?>" class="action inline link relative" title="Показать ссылку">
				<input type="text" value="/<?= $chpu;?>" class="abs-link hidden absolute" id="path-fo-page-<?= $id;?>" />
			</label>

			<input type="checkbox" name="checked[]" id="mark-<?= $id;?>" value="<?= $id;?>" class="hidden checker" />
			<label for="mark-<?= $id;?>" class="action inline check" title="Отметить"></label>
		</div>
		<div class="short-row del-form hidden">
			<form action="<?= $this->url.($this->page ? '/page-'.$this->page : '').'/delete-page-'.$id; ?>" name="pages-delete-form-<?= $id;?>" method="POST" class="quest">
				<input type="hidden" name="_method" value="DELETE" />
				<input type="submit" onclick="pages.post(document.forms['pages-delete-form-<?= $id;?>']); return false;" title="Удалить" class="inline yes icon" />
				<label for="preRemove-<?= $id;?>" title="Отмена" class="inline no icon"></label>
			</form>
		</div>
		<a href="<?= $this->url.'/page-'.$id; ?>" onclick="pages.moveTo(this.href); return false;" class="absolute enter-link" title="Перейти в раздел"></a>
	</div>
</div>
