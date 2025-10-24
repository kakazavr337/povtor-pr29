	<?php

		function sort_obj($a, $b) {
			if($a->size == $b->size){ return 0 ; }
			return ($a->size < $b->size) ? -1 : 1;
		}

		$s = $req['length'] * $req['width'];
		$activePrice = [];
		$cost = 0;
		foreach($prices as $price) {
			if($price->type == $stad->type)
				$activePrice[] = $price;
		}

		usort($activePrice, 'sort_obj');

		$score = 0;
		foreach($activePrice as $price) {
			if(($s > $score && $s <= $price->size) || ($s > $score && $s >= $price->size)) {
				$cost = $price->price;
			}
			else {
				$score = $price->size;
			}
		}

		$s_price = $cost * $s;
	
	?>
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
							$select = ($value->type == $req['type']) ? 'selected' : '';
							echo '<option '.$select.' value="'. $value->id .'">'.$value->type.'</option>';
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
				<input type="text" class="pole_vvoda inline-m razmer" name="length" placeholder="длина" value="<?= $req['length']; ?>">
				<div class="inline-m size">X</div>
				<input type="text" class="pole_vvoda inline-m razmer" name="width" placeholder="ширина" value="<?= $req['width']; ?>">
			</div>
		</div>
		<div>
			<div class="inline-m name">Количество этажей:</div>
			<div class="inline-m dannie">
				<input type="text" class="pole_vvoda inline-m" name="count" placeholder="0" value="<?= $req['count']; ?>">
			</div>
		</div>
		<div>
			<div class="inline-m name">Высота этажа(м):</div>
			<div class="inline-m dannie">
				<input type="text" class="pole_vvoda inline-m" name="height" placeholder="0" value="<?= $req['height']; ?>">
			</div>
		</div>
		<div>
			<div class="inline-m name">Наличие подвала:</div>
			<div class="inline-m dannie podval">
				<label class="inline-m">
					<input type="radio" class="inline-m" name="nalichie" value="0" <?= $req['nalichie'] == 0 ? 'checked' : ''?>>
					<div class="inline-m radio">есть</div>
				</label>
				<label class="inline-m">
					<input type="radio" class="inline-m" name="nalichie" value="1" <?= $req['nalichie'] == 1 ? 'checked' : ''?>>
					<div class="inline-m radio">нет</div>
				</label>
			</div>
		</div>
		<div>
			<div class="inline-m dannie text">
				Сумма: <a href="#" id="price"><?= $s_price; ?> руб.</a>
			</div>
		</div>
		<div>
			<div class="inline-m name" style="width:100%; text-align:center;">
				<input type="submit" class="button send" name="send" value="Рассчитать" >
			</div>
		</div>
	</div>
