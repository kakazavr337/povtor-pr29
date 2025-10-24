<input class="hidden" type="checkbox" id="part-<?= $question->id; ?>">

<div class="question">

	<div class="box">
		
		<div class="name" ><?= $question->name; ?></div>
		
		<div class="message">

			<div class="text">
				<?= $question->message; ?>
			</div>

			<div class="date" ><?= $question->date; ?></div>	

			<div class="actions">

				<!--<label class="info" for="part-<?= $question->id; ?>">
					<div class="action inline edit"></div>
				</label>-->

				<form method="POST" class="button inline" action="<?= $this->href; ?>/question-<?= $question->id; ?>">
					<input type="hidden" name="_method" value="PUT" />
					<input type="submit" class="<?= $question->allowed ? 'action inline visible':'action inline unvisible' ;?>"  onclick="feedback.show('<?= $question->id; ?>'); return false;"/>
				</form>

				<form method="POST" class="button inline" action="<?= $this->href; ?>/question-<?= $question->id; ?>">
					<input type="hidden" name="_method" value="DELETE" />
					<input type="submit" value="Удалить" class="action inline delete" onclick="feedback.deleteQuestion('<?= $question->id; ?>'); return false;" />
  				</form>

			</div>

		</div>

		<div class="contacts">
			<div class="email"><span class="titleEmail">E-mail:</span><?= $question->user_email; ?></div>		
			<div class="phone"><span class="titlePhone">Телефон:</span><?= $question->user_phone; ?></div>		
		</div>
		
		<?php
			//foreach ($question->getAnswers() as $answer) {
			//	echo $this->render(__DIR__.'/answer.tpl', ['answer' => $answer]);
			//}
		?>
		<?php
			if(!$question->getFeed()->isNew())
				echo $this->render(__DIR__.'/params.tpl', ['params' => $question->getFeed()]);
		?>

	</div>
</div>

<div class="repeat">

	<div class="wideLine">	
		<label class="info" for="part-<?= $question->id; ?>">
			<div class="close"></div>
		</label>
	</div>
	
	<div class=selectedQuestion>
		<span class="titleQuestion">Вопрос</span>
		<br><?= $question->message; ?>
	</div>

	<form method="POST" name="answer-for-<?= $question->id; ?>" class="add-new" action="<?= $this->href; ?>/question-<?= $question->id; ?>">
		<span class="titleAnswer">Ответ</span>
		<br>
		<textarea name="answer[message]" class="answer"></textarea>
		<br>
		<input type="submit" value="Отправить" class="goodBtn inline" onclick="feedback.sendAnswer('<?= $question->id; ?>'); return false;"/>
	</form>
</div>
