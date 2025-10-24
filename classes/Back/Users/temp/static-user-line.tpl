<input type="checkbox" class="hidden preRemove" id="preRemove-user-<?= strtolower($user);?>" />
<div class="user box">
	<div class="user-name inline-m" title="Логин пользователя"><?= $user;?></div>
	<div class="user-phone inline-m" title="Телефон пользователя">+7 <?= $phone;?></div>
	<div class="actions inline-m">
		<a href="<?= $this->url.'/update-user-'.strtolower($user) ?>" onclick="settings.moveTo(this.href); return false;" class="action inline-m edit" title="Посмотреть данные пользователя"></a>
	</div>
</div>
