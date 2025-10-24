<div class="head-line relative">
	<div class="path inline">
		<a class="path-link" href="<?= $this->href; ?>" >Корень</a>
	</div>
	<div class="main-title inline"><?= $this->title;?></div>
</div>

<div class="data-content">
	<div class="module-data">
		<?php

			foreach ($questions as $question){

				echo $this->render(__DIR__.'/question.tpl', ['question' => $question]);

			}

		?>
	</div>
</div>
