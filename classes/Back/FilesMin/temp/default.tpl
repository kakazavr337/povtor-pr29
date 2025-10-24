<div class="path">
	<?= $this->path;?>
</div>
<?= $this->folders;?>
<?php

	foreach($this->folder->getFolders() as $folder) {

		echo $this->render(__DIR__.'/folder.tpl', [ 'folder' => $folder ]);

	}

?>
<input id="file-<?= $this->uniqid; ?>" class="hidden" type="file" name="files[]" onchange="this.parentNode.filesMin.uploadFiles(this);" multiple />
<label for="file-<?= $this->uniqid; ?>" class="uploadBtn goodBtn" title="Загрузить файл"></label>

<?php if($this->options->optional){?>

	<input 
		type="<?= $this->options->multiple ? 'checkbox' : 'radio'; ?>"
		class="hidden"
		name="file<?= $this->options->multiple ? '[]' : ''; ?>"
		value=""
		id="mini-file-empty-<?= $this->uniqid; ?>"
		<?= 'onchange="'.$this->options->onchange.'"'; ?>
	/>
	<label <?= $this->options->checkable ? 'for="mini-file-empty-'.$this->uniqid.'"' : ''; ?> class="file-block" title="Пусто">
		<div class="file-block-icon"></div>
		<div class="file-block-title" title="Пусто">Пусто</div>
	</label>

<?php } ?>

<?php

	$ar = $this->folder->files();
	$types = $this->options->getTypes();
	if($types) $ar->andWhere(['ext' => $types]);
	$files = $ar->genAll();

	foreach($files as $file) {

		echo $this->render(__DIR__.'/file.tpl', [ 'file' => $file ]);

	}

?>
<br />
