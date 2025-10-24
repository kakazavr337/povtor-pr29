<input type="checkbox" class="hidden preRemove" id="preRemove-user-<?= strtolower($user);?>" />
<div class="user box">
	<div class="user-name inline-m" title="Логин пользователя"><?= $user;?></div>
	<div class="user-phone inline-m" title="Телефон пользователя">+7 <?= $phone;?></div>
	<div class="actions inline-m">
		<a href="<?= $this->url.'/update-user-'.strtolower($user) ?>" onclick="settings.moveTo(this.href); return false;" class="action inline-m edit" title="Посмотреть данные пользователя"></a>
		<label for="preRemove-user-<?= strtolower($user);?>" class="action inline-m delete" title="Удалить пользователя"></label>
	</div>
	<div class="del-form hidden inline-m">
		<form action="<?= $this->url.'/delete-user';?>" name="users-delete-form-<?= strtolower($user);?>" method="POST" class="quest">
			<input type="hidden" name="_method" value="DELETE" />
			<input type="hidden" name="deleteUser[login]" value="<?= $user;?>" />
			<input type="submit" onclick="settings.post(document.forms['users-delete-form-<?= strtolower($user);?>']); return false;" title="Удалить" class="inline-m yes icon" />
			<label for="preRemove-user-<?= strtolower($user);?>" title="Отмена" class="inline-m no icon"></label>
		</form>
	</div>
</div>
