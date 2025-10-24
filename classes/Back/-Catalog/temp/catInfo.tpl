<div class="cat box">

	<?php $picture = $catalog->getPicture('150x150'); ?>

	<div class="image inline" <?= $picture ? 'style="background-image:url('.$picture.');"' : '';?>></div>
	<div class="cat-body inline">
		<div class="title"><?= $catalog->title; ?></div>
		<div class="descr"><?= $catalog->preview ?: 'Нет краткого описания категории.'; ?></div>
	</div>
	<div class="actions inline">
		<a href="<?= $this->url.'/cat-'.$this->cat.'/update-cat-'.$this->cat; ?>" onclick="catalog.moveTo(this.href); return false;" class="action edit inline" title="Редактировать категорию"></a>
	</div>
</div>
