<!DOCTYPE html>
<html lang="ru-RU">
	<head>
		<meta charset="UTF-8" />
		<title>Альянс-Проект</title>
		<link rel="stylesheet" href="foundation/css/foundation.min.css" />
		<link rel="stylesheet" type="text/css" href="css/style.css">
		<link rel="stylesheet" type="text/css" href="css/fonts.css">
		<meta name="yandex-verification" content="c2aac5825b983a5f" />
		<script src="js/min/sf.js"></script>
		<meta name = "format-detection" content = "telephone=no" />
		<meta name="keywords" content="
			проектирование, проект, перепланировка, архитектура, дизайн, вентиляция, строительство,
			электроснабжение, отопление, водоснабжение, реконструкция, ремонт, экспертиза,
			документация, смета 
		"> 
	</head>
	<body>
		<div class="header">
				<a href="/"><div class="logo inline-m"></div></a>
				<div class="adress inline-m text">
					Архангельск, ул. Попова, д. 14, 3 этаж, офис № 2
				</div>
				<div class="mail inline-m text">
					aproject@bk.ru
				</div>
				<a href="<?= $link; ?>" download style="text-decoration:none;"><div class="inline-m price text">Прайс-лист</div></a>
				<div class="kontakts inline-m text">
					+7 (8182) 42-44-62<br>
					+7-921-240-58-10
				</div>
		</div>
		<div class="block">
			<div  id="trailer" class="is_overlay">
				<video autoplay loop preload>
					 <source src="video/head.mp4" />
				</video>
			</div>
			<div class="bg"></div>
			<div class="content usl">
				<div class="headUpper">Сохраняем традиции - </div>
				<div class="headLower">смотрим в будущее.</div>
				<div>
					<div class="line inline-m"></div>
					<div class="text inline-m">Услуги</div>
					<div class="line inline-m"></div>
				</div>
				<div class="row unit">
					<div class="indoorUnit small-12 large-expand columns one">Разработка<br>эскизных проектов</div>
					<div class="indoorUnit small-12 large-expand columns two">Архитектурно-<br>строительное<br>проектирование</div>
					<div class="indoorUnit small-12 large-expand columns three">Проектирование<br>инженерных<br>сетей и систем зданий</div>
					<div class="indoorUnit small-12 large-expand columns four">проекты перепланировки</div>
					<div class="indoorUnit small-12 large-expand columns five">дизайн-проекты<br>интерьеров</div>
				</div>
			</div>
		</div>
		<input type="checkbox" class="trigger" id="menu_trigger" />
		<div class="row" id="row">
			<div class="button columns small-12">
				<div class="row">
					<div class="small-11 columns"></div>
					<label for="menu_trigger" class="small-1 columns">
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</label>
				</div>
			</div>
		</div>
		<!--menu-->
		<div class="blockMenu">
			<ul class="row menu">
				<li class="small-12 large-expand columns"><a href="#kontakti">Контакты</a></li>
				<li class="small-12 large-expand columns"><a href="#about">О компании</a></li>
				<li class="small-12 large-expand columns"><a href="#lin">Лицензии</a></li>
				<li class="small-12 large-expand columns"><a href="#uslugi">Портфолио</a></li>
				<li class="small-12 large-expand columns"><a href="#port">Услуги</a></li>
				<li class="small-12 large-expand columns"><a href="/">Главная</a></li>
			</ul>
		</div>
		<?//= $menu; ?>
		<div class="main">
			<?= $this::$content;?>
		<div>
		<div class="footer">ООО "Альянс-проект"</div>

		<?php
			foreach($this->js as $js)
				echo '<script src="'.$js.'"></script>';
			while($data = \Core\Misc\Notify::shift())
				echo '<script>sf.alert.delay=5000;sf.alert(\''.$data['text'].'\', \''.$data['type'].'\');</script>';
		?>
	</body>
	<script type="text/javascript">
		var widgetId1;
		var widgetId2;
		var onloadCallback = function() {
			widgetId1 = grecaptcha.render('rec_place', {
				'sitekey' : '6Lc05g8TAAAAAD3PnGuaxtNV5LgZVqYUda_bQY30',
			});
			widgetId2 = grecaptcha.render('req_place1', {
				'sitekey' : '6Lc05g8TAAAAAD3PnGuaxtNV5LgZVqYUda_bQY30'
			});
		};
	</script>
	<script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async defer></script>
	</html>
