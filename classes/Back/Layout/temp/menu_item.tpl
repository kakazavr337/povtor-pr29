<li class="item">
	<a class="link <?= ($module == $active ? 'active' : '');?>" href="<?= strtolower($name);?>" onclick="layout.openModule(this);return false;" title="<?= $title;?>">
		<div class="name inline"><?= $title;?></div>
		<div class="icon inline" style="background-image: url(<?= $icon;?>);"></div>
	</a>
</li>
