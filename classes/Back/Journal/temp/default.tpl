<div class="block-title">Журнал работы с панелью</div>
<div class="table box">
	<div class="header">
		<div class="zelle inline-m">Дата и время</div>
		<div class="zelle inline-m">Действие</div>
		<div class="zelle inline-m">IP адрес</div>
	</div>
	<?php

		foreach($this->data as $line) {
			$line = (array)$line;
			$line['date'] = preg_replace('/(\d{4})\-(\d{2})\-(\d{2})(\s\d{2}:\d{2}:\d{2})/', '$3.$2.$1 $4', $line['date']);
			echo $this->render(__DIR__.'/tableLine.tpl', $line);
		}
	?>
</div>
