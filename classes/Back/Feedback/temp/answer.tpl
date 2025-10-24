<div class="answer">	
	<div class="name"><?= $answer->user_name; ?></div>
	
	<div class="message">
		
		<div class="textAdmin">
				<?= $answer->message; ?>
		</div>

		<div class="actions">

			<form method="POST" class="button inline" action="<?= $this->href; ?>/answer-<?= $answer->id; ?>">
				<input type="hidden" name="_method" value="PUT" >
				<input type="submit" class="<?= $answer->allowed ? 'action inline visible':'action inline unvisible' ;?>" onclick="feedback.showMessageAdmin('<?= $answer->id; ?>'); return false;">
			</form>

			<form method="POST" class="button inline" action="<?= $this->href; ?>/answer-<?= $answer->id; ?>">
				<input type="hidden" name="_method" value="DELETE" />
				<input type="submit" class="action inline delete" value="Удалить"  onclick="feedback.deleteAnswer('<?= $answer->id; ?>'); return false;" />
			</form>

		</div>

	</div>
		
	<div class="date"><span class="dateAnswer">Дата ответа:</span><?= $answer->date; ?></div>	
</div>
