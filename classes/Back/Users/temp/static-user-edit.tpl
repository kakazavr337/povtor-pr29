<form class="editing" action="<?= $this->url.'/update-static-user';?>" name="users-edit-static-form-<?= strtolower($user);?>" method="POST" autocomplete="off">
	<input type="hidden" name="_method" value="PUT" />
	<div class="edit-head relative">
		<div class="edit-head-title">Просмотр данных пользователя "<?= $user?>"</div>
		<a href="<?= $this->url;?>" onclick="settings.moveTo(this.href); return false;" class="edit-head-closer absolute" title="Закрыть редактирование"></a>
	</div>
	<div class="edit-data box">
		<table class="table">
			<tr>
				<td class="td"><span class="field">Логин:</span></td>
				<td class="td">
					<input type="text" value="<?= $user;?>" tabindex="1" class="text-text" name="updateUser[login]" placeholder="Administrator" autocomplete="off" required readonly />
				</td>
			</tr>
			<tr>
				<td class="td"><span class="field">Пароль:</span></td>
				<td class="td">
					<input type="text" value="<?= $pass;?>" tabindex="1" class="text-text" name="updateUser[pass_1]" placeholder="*************" autocomplete="off" required readonly />
				</td>
			</tr>
			<!-- <tr>
				<td class="td"><span class="field">Подтвердите пароль:</span></td>
				<td class="td">
					<input type="text" value="<?= $pass;?>" tabindex="1" class="text-text" name="updateUser[pass_2]" placeholder="*************" autocomplete="off" required readonly />
				</td>
			</tr> -->
			<tr>
				<td class="td"><span class="field">Номер телефона:</span></td>
				<td class="td">
					<input type="text" class="text-text inline-t phone pre" value="+7" readonly />
					<input type="tel" value="<?= $phone;?>" tabindex="1" onfocus="users.makeInputMask(this, '(nnn) nnn-nn-nn')" class="text-text inline-t phone" name="updateUser[phone]" placeholder="(xxx) xxx-xx-xx" autocomplete="off" required pattern="^\(?([0-9]{3})\)?\s?([0-9]{3})\-?([0-9]{2})\-?([0-9]{2})$" readonly />
				</td>
			</tr>
			<tr>
				<td class="td"><span class="field">E-mail:</span></td>
				<td class="td">
					<input type="email" value="<?= $email;?>" tabindex="1" class="text-text" name="updateUser[email]" placeholder="test-email@yandex.ru" autocomplete="off" required readonly />
				</td>
			</tr>
			<tr>
				<td class="td"><span class="field">Права на модули:</span></td>
				<td class="td">
					<?php
						foreach(\Back\Layout\LayoutModel::getModules() as $module) {
							$module['checked'] = true;
							if (isset($modules[$module['name']])
								&& isset($modules[$module['name']]['disabled'])
								&& $modules[$module['name']]['disabled']
							) $module['checked'] = false;

							$module['name'] = strtolower($module['name']);

							echo $this->render(__DIR__.'/module-label-edit.tpl', $module);
						}
					?>
				</td>
			</tr>
			<!-- <tr>
				<td class="td" colspan="2">
					<input type="submit" onclick="settings.post(document.forms['users-edit-static-form-<?= strtolower($user);?>']); return false;" tabindex="1" class="goodBtn" value="Сохранить" />
				</td>
			</tr> -->
		</table>
	</div>
</form>
