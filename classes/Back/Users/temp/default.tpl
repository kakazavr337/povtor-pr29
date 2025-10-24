<form class="add-form inline-t" action="<?= $this->url.'/add-new-user';?>" name="users-add-new-user-form>" method="POST" autocomplete="off">
	<div class="block-title">Добавление нового пользователя</div>
	<table class="table">
		<tr>
			<td class="td"><span class="field">Логин:</span></td>
			<td class="td">
				<input type="text" tabindex="1" class="text-text" name="newUser[login]" placeholder="Administrator" autocomplete="off" required />
			</td>
		</tr>
		<tr>
			<td class="td"><span class="field">Пароль:</span></td>
			<td class="td">
				<input type="password" tabindex="1" class="text-text" name="newUser[pass_1]" placeholder="*************" autocomplete="off" required />
			</td>
		</tr>
		<tr>
			<td class="td"><span class="field">Подтвердите пароль:</span></td>
			<td class="td">
				<input type="password" tabindex="1" class="text-text" name="newUser[pass_2]" placeholder="*************" autocomplete="off" required />
			</td>
		</tr>
		<tr>
			<td class="td"><span class="field">Номер телефона:</span></td>
			<td class="td">
				<input type="text" class="text-text inline-t phone pre" value="+7" readonly />
				<input type="tel" tabindex="1" onfocus="users.makeInputMask(this, '(nnn) nnn-nn-nn')" class="text-text inline-t phone" name="newUser[phone]" placeholder="(xxx) xxx-xx-xx" autocomplete="off" required pattern="^\(?([0-9]{3})\)?\s?([0-9]{3})\-?([0-9]{2})\-?([0-9]{2})$" />
			</td>
		</tr>
		<tr>
			<td class="td"><span class="field">E-mail:</span></td>
			<td class="td">
				<input type="email" tabindex="1" class="text-text" name="newUser[email]" placeholder="test-email@yandex.ru" autocomplete="off" required />
			</td>
		</tr>
		<tr>
			<td class="td"><span class="field">Права на модули:</span></td>
			<td class="td">
				<?php
					foreach(\Back\Layout\LayoutModel::getModules() as $module) {
						$module['name'] = strtolower($module['name']);
						echo $this->render(__DIR__.'/module-label.tpl', $module);
					}
				?>
			</td>
		</tr>
		<tr>
			<td class="td" colspan="2">
				<input type="submit" onclick="settings.post(document.forms['users-add-new-user-form>']); return false;" tabindex="1" class="goodBtn" value="Добавить" />
			</td>
		</tr>
	</table>
</form>

<div class="current inline-t">
	<div class="block-title">Cуществующие пользователи</div>
	<?php
		foreach(\Core\Users::$_USERS as $user) {
			$data['user'] = $user->login;
			$data['pass'] = $user->password;
			$data['phone'] = preg_replace('/([\d]{3})([\d]{3})([\d]{2})([\d]{2})/', '($1) $2-$3-$4', $user->phone);
			$data['email'] = $user->email;
			$data['modules'] = $user->modules;

			if ($user == \Core\Users::get()) {
				echo (strtolower($user->login) == $this->update)
					? $this->render(__DIR__.'/static-user-edit.tpl', $data)
					: $this->render(__DIR__.'/static-user-line.tpl', $data);
			}
			else {
				echo (strtolower($user->login) == $this->update)
					? $this->render(__DIR__.'/user-edit.tpl', $data)
					: $this->render(__DIR__.'/user-line.tpl', $data);
			}
		}
	?>

</div>
