	<div class="inline-t left">
		<div>
			<div class="inline-m name">Назначение здания:</div>
			<div class="inline-m dannie">
				<select name="section">
					<?php foreach($sections as $section):?>
						<option <?= ($activeSection->id == $section->id) ? 'selected' : '' ?> value="<?= $section->id; ?>"><?= $section->name; ?></option>
					<?php endforeach;?>
				</select>
			</div>
		</div>
		<div>
			<div class="inline-m name">Стадия:</div>
			<div class="inline-m dannie">
				<select name="type">
				<?php
					$temp = [];
					foreach($activeSection->getTypes() as $key=>$value) {
						if(!in_array($value->type, $temp)) {
							echo '<option value="'.$value->id.'">'.$value->type.'</option>';
							$temp[] = $value->type;
						}
					}
				?>
				</select>
			</div>
		</div>
		<div>
			<div class="inline-m name">Габариты(м):</div>
			<div class="inline-m dannie">
				<input type="text" class="pole_vvoda inline-m razmer" name="length" placeholder="длина" value="0">
				<div class="inline-m size">X</div>
				<input type="text" class="pole_vvoda inline-m razmer" name="width" placeholder="ширина" value="0">
			</div>
		</div>
		<div>
			<div class="inline-m name">Количество этажей:</div>
			<div class="inline-m dannie">
				<input type="text" class="pole_vvoda inline-m" name="count" placeholder="0" value="0">
			</div>
		</div>
		<div>
			<div class="inline-m name">Высота этажа(м):</div>
			<div class="inline-m dannie">
				<input type="text" class="pole_vvoda inline-m" name="height" placeholder="0" value="0">
			</div>
		</div>
		<div>
			<div class="inline-m name">Наличие подвала:</div>
			<div class="inline-m dannie podval">
				<label class="inline-m">
				<input type="radio" class="inline-m" name="nalichie" value="0">
					<div class="inline-m radio">есть</div>
				</label>
				<label class="inline-m">
					<input type="radio" class="inline-m" name="nalichie" value="1" checked>
					<div class="inline-m radio">нет</div>
				</label>
			</div>
		</div>
		<div>
			<div class="inline-m dannie text">
				Сумма: <a href="#" id="price">0 руб.</a>
			</div>
		</div>
		<div>
			<div class="inline-m name" style="width:100%; text-align:center;">
				<input type="submit" class="button send" name="end" value="Рассчитать" >
			</div>
		</div>
	</div>
