<div class="content">
	<div class="container">
		<div class="katalog-path">
			<a href="/" class="path-link">Главная</a> / <span class="path-link">Корзина</span>
		</div>
	</div>
	<div class="katalog-under-path"></div>
	<div class="container">
		<?= $this->render(__DIR__.'/steps.tpl');?>
		<?= $this->step == 'payment' ? $this->render(__DIR__.'/payment.tpl') : $this->render(__DIR__.'/fullCart.tpl');?>
	</div>
</div>
