<?php
	$cat = \Core\Db\Qb::table('catalogCats')
		->select()
		->where(['id' => $cid])
		->get();
?>
<div class="good-block product-item-<?= $id;?>" >
	<form method="POST" id="product-form-<?= $id;?>">
		<input type="hidden" name="cart[id]" value="<?= $id;?>" />
		<div class="good" >
			<a class="good-link" href="/produkciya/<?= $cat['chpu']; ?>/product-<?= $id; ?>" title="Перейти к подробному описанию товара" >
				<div class="image" ></div>
				<div class="title" ><?= $title; ?></div>
			</a>
			
		</div>
		<?php
			$sizes = unserialize($sizes);
			if($sizes){
				echo '<b>Размеры:</b>';
				$sizesHtml = '';
				$i = 0;
				foreach($sizes as $size => $prices){
					$sizeId = uniqid();
					$sizesHtml .= '
						<input id="size-'.$sizeId.'" type="radio" name="cart[size]" value="'.$size.'" '.(!$i ? 'checked' : '').' />
						<label for="size-'.$sizeId.'">'.$size.'</label>
						<div class="prices">
							<div class="price">Цена: '.(double)$prices['retail'].' руб.</div>
							'.(isset($prices['wholesale'])
								? '<div class="price">Опт. цена: '.(double)$prices['wholesale'].' руб.</div>' : '').'
						</div>
					';
					$i++;
				}

				echo '<div class="sizes">'.$sizesHtml.'</div>';

			}
			else echo ' <div class="price">Цена: '.$price.' руб.</div>';
		?>
	</form>
</div>
