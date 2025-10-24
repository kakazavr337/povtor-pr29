<form action="/feedback/send-message" method="POST" onsubmit="sendForm(this);return false;">
	<div class="inline-t right">
		<input type="text" class="pole_vvoda" name="user[name]" placeholder="Ваше имя:">
		<input type="text" class="pole_vvoda" name="user[user_email]" placeholder="e-mail:">
		<input type="text" class="pole_vvoda" name="user[user_phone]" placeholder="Телефон:">
		<div id="req_place1"></div>
		<textarea placeholder="Сообщение" name="user[message]"></textarea>
		<input type="submit" class="button send" name="send" value="Отправить заявку" style="margin-top:32px;">
	</div>
</form>
