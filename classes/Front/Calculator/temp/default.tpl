<?php

?>
<form action="calculate" method="GET">
	<div class="inline-t left">
		<div>
			<div class="inline-m name">Назначение здания:</div>
			<div class="inline-m dannie">
				<select name="section">
				</select>
			</div>
		</div>
		<div>
			<div class="inline-m name">Габариты(м):</div>
			<div class="inline-m dannie">
				<input type="text" class="pole_vvoda inline-m razmer" name="length" placeholder="длина">
				<div class="inline-m size">X</div>
				<input type="text" class="pole_vvoda inline-m razmer" name="width" placeholder="ширина">
			</div>
		</div>
		<div>
			<div class="inline-m name">Количество этажей:</div>
			<div class="inline-m dannie">
				<input type="text" class="pole_vvoda inline-m" name="count" placeholder="0">
			</div>
		</div>
		<div>
			<div class="inline-m name">Высота этажа(м):</div>
			<div class="inline-m dannie">
				<input type="text" class="pole_vvoda inline-m" name="height" placeholder="0">
			</div>
		</div>
		<div>
			<div class="inline-m name">Наличие подвала:</div>
			<div class="inline-m dannie podval">
				<label class="inline-m">
					<input type="radio" class="inline-m" name="nalichie">
					<div class="inline-m radio">есть</div>
				</label>
				<label class="inline-m">
					<input type="radio" class="inline-m" name="nalichie">
					<div class="inline-m radio">нет</div>
				</label>
			</div>
		</div>
		<div>
			<div class="inline-m name">
				<input type="submit" class="button send" name="send" value="Рассчитать">
			</div>
			<div class="inline-m dannie text">
				Сумма: <a href="#">0 руб.</a>
			</div>
		</div>
	</div>
	<div class="inline-t right">
		<input type="text" class="pole_vvoda" name="name" placeholder="Ваше имя:">
		<input type="text" class="pole_vvoda" name="mail" placeholder="e-mail:">
		<input type="text" class="pole_vvoda" name="phone" placeholder="Телефон:">
		<textarea placeholder="Сообщение"></textarea>
		<input type="submit" class="button send" name="send" value="Отправить заявку">
	</div>
</form>
