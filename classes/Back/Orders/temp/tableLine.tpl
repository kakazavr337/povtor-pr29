<div class="line">
	<input type="checkbox" class="hidden info-togler" id="info-togler-<?= $id;?>">
	<input type="checkbox" class="hidden preRemove" id="preRemove-<?= $id;?>" />
	<div class="short-info">
		<div class="zelle inline-m"><?= $nomer;?></div>
		<div class="zelle inline-m"><?= preg_replace('/(\d{4})-(\d{2})-(\d{2})/', '$3.$2.$1 ', $date);?></div>
		<div class="zelle inline-m"><?= $code;?></div>
		<div class="zelle inline-m"><?= $user['lastName'].' '.$user['firstName'].' '.$user['fatherName'];?></div>
		<div class="zelle inline-m"><?= number_format($summ, 0, '.', ' ');?> руб</div>
		<div class="zelle inline-m"><?= $status;?></div>
		<div class="zelle inline-m actions">
			<label class="inline-t action more anim" for="info-togler-<?= $id;?>" title="Подробнее"></label>
			<label for="preRemove-<?= $id;?>" class="action inline delete" title="Удалить"></label>
		</div>
		<div class="zelle inline-m del-form hidden">
			<form action="<?= $this->url.'/delete-order-'.$id;?>" name="delete-form-<?= $id;?>" method="POST" class="quest">
				<input type="hidden" name="_method" value="DELETE" />
				<input type="submit" onclick="orders.post(document.forms['delete-form-<?= $id;?>']); return false;" title="Удалить" class="inline-m yes icon" />
				<label for="preRemove-<?= $id;?>" title="Отмена" class="inline-m no icon"></label>
			</form>
		</div>
	</div>
	<div class="full-info anim">
		<div class="user-data">
			<div class="inline-t">
				<div class="bold">Плательщик:</div>
				<div>ФИО: <?= $user['lastName'].' '.$user['firstName'].' '.$user['fatherName'];?></div>
				<div>Телефон: +7<?= $user['phone'];?></div>
				<div>E-mail: <?= $user['email'];?></div>
			</div>
			<div class="inline-t">
				<div class="bold">Доставка:</div>
				<div>Способ: <?= $user['deliveryType'];?></div>
				<div>Город: <?= $user['deliveryCity'];?></div>
				<div>Адрес: <?= $user['deliveryIndex'].', '.$user['deliveryStreet'].', '.$user['deliveryHomeNumber'].', '.$user['deliveryFlatNumber'];?></div>
			</div>
			<div class="inline-t">
				<div class="bold">Комментарий:</div>
				<div><?= $user['differentInfo'] ? htmlspecialchars($user['differentInfo']) : 'Нет';?></div>
			</div>
		</div>
		<table class="receipt" border="1">
			<thead>
				<tr>
					<th class="center">№</th>
					<th class="center">Наименование товара</th>
					<th class="center">Размер</th>
					<th class="center">Кол-во,<br />шт</th>
					<th class="center">Цена,<br />руб</th>
					<th class="center">Сумма,<br />руб</th>
				</tr>
			</thead>
			<tbody>
				<?php
					$i = 1;
					$allCount = 0;
					foreach($products as $product) {
						echo '
							<tr>
								<td class="center">'.$i.'</td>
								<td>'.$product['title'].'</td>
								<td class="center">'.$product['_cart_size'].'</td>
								<td class="center">'.$product['_cart_count'].'</td>
								<td class="right">'.number_format($product['price'], 2, '.', ' ').'</td>
								<td class="right">'.number_format(($product['price'] * $product['_cart_count']), 2, '.', ' ').'</td>
							</tr>
						';
						$allCount = $allCount + $product['_cart_count'];
						$i++;
					}
				?>
				<tr>
					<td colspan="3" class="bold">Итого</td>
					<td class="center bold"><?= $allCount;?></td>
					<td colspan="2" class="right bold"><?= number_format($summ, 2, '.', ' ');?></td>
				</tr>
			</tbody>
		</table>
	</div>
</div>
