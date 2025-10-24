<li class="item <?= $this->nameSubModule == strtolower($name) ? 'active' : '';?>" >
	<a href="<?= $this->url.'/'.strtolower($name);?>" onclick="settings.moveTo(this.href); return false;" class="link"><?= $title;?></a>
</li>
