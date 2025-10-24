<div class="answer">	
	<div class="message">
		<div class="textAdmin">
		<div class="name">Назначение здания: <?= $params->name; ?></div>
		<div class="name">Стадия: <?= $params->type; ?></div>
		<div class="name">Габариты(м): <?= $params->size; ?></div>
		<div class="name">Количество этажей: <?= $params->count; ?></div>
		<div class="name">Высота этажа(м): <?= $params->height; ?></div>
		<div class="name">Наличие подвала: <?= ($params->basement) ? 'Нет' : 'Есть' ?></div>
		<div class="name">Сумма: <?= $params->price; ?></div>
		</div>
	</div>
</div>
