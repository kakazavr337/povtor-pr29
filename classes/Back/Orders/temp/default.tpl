<div class="head-line relative">
	<div class="path inline">
		<a class="path-link" href="<?= $this->url;?>" onclick="orders.moveTo(this.href); return false;">Корень</a>
	</div>
	<div class="main-title inline"><?= $this->title;?></div>
</div>
<div class="data-content">
	<div class="module-data inline">
		<div class="table box">
			<div class="header">
				<div class="zelle inline-m">Номер</div>
				<div class="zelle inline-m">Дата и время</div>
				<div class="zelle inline-m">Код операции</div>
				<div class="zelle inline-m">Заказчик</div>
				<div class="zelle inline-m">Сумма</div>
				<div class="zelle inline-m">Статус</div>
				<div class="zelle inline-m">Действие</div>
			</div>
			<?php
				foreach($this->orders as $data) {
					$data['user'] = unserialize($data['user']);
					$data['products'] = unserialize($data['products']);
					echo $this->render(__DIR__.'/tableLine.tpl', $data);
				}
			?>
		</div>
	</div>
</div>
