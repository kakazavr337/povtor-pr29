<?php

	use \Components\Price\Price;

	$price = new Price;

?>
<meta name="viewport" content="inital-scale=1.0">
<meta charset="utf-8">
<div class="content" id="port">
	<div class="headUslug">А так же мы предоставляем услуги:</div>
	<div class="line"></div>
	<div class="uslugi">
		<div>
			<div class="unitUslug inline-m one">Авторский надзор и сопровождение проекта</div>
			<div class="unitUslug inline-m two">Инжиниринговые услуги</div>
			<div class="unitUslug inline-m three">Устройство отдельных входов</div>
		</div>
		<div>
			<div class="unitUslug inline-m four">Генеральный план и благоустройство</div>
			<div class="unitUslug inline-m five">Консультации по вопросам проектирования</div>
			<div class="unitUslug inline-m six">Составление сметной документации, согласование</div>
		</div>
	</div>
	<div class="info">
		Также у нас на сайте вы сможете сразу же рассчитать стоимость<br>
		проектных работ с помощью нашего калькулятора<br>
		и отправить заявку нашим специалистам
	</div>
	<input type="checkbox" class="hidden" name="registr" id="raschet">
	<label for="raschet"><div class="buttonRas">РАССЧИТАТЬ</div></label>
	<div class="back_one">
		<div class="v-align"></div>
		<div class="calculator">
			<div class="text inline-m">Форма рассчета стоимости проектирования</div>
			<label for="raschet" class="inline-m"><div class="close"></div></label>
			<div class="opisanie">
				После ввода необходимых данных в форму, Вы сможете рассчитать стоимость проектирования,
				а также отправлять заявку нашим специалистам с Вашими введенными данными
			</div>
			<div class="inline-m image">
				<div id="req_price" class="calc_num">0</div>
				<div class="fon"></div>
			</div>
			<div class="inline-m form">
			<!---->
			<form action="calculate" method="GET" name="calculator"  onsubmit="updateCalc(this);return false;">
			<?= $this->render(__DIR__.'/calculator_send.tpl', [
				'activeSection' => $activeSection,
				'sections'      => $sections,
				'price'         => $price,
				'sectionMap'    => $sectionMap,
			]); ?>
			</form>
				<?= $this->render(__DIR__.'/form.tpl'); ?>
			<!---->
			</div>
			<div class="price">
				<a href="<?= $price->getLink(); ?>" download>Скачать прайс-лист стоимости услуг</a>
			</div>
		</div>
	</div>
</div>
<div class="blockAll blue" id="uslugi">
	<div class="bg"></div>
	<div class="head">Наши проекты</div>
	<div class="text">
		Специалисты нашей компании не связаны обязательствами с поставщиками<br>
		тех или иных строительных материалов или инженерного оборудования,длагодаря этому<br>
		все проектные решения формируются из пожеланий и бюджета заказчика, учитывая опыт реализации<br>
		предыдущих объектов и исходя из соотношения цена-качество.
	</div>
	<div class="content slider">
		<div class="strelka_left" href="javascript:void(0)" id="prev"></div>
		<div class="strelka_right" href="javascript:void(0)" id="next"></div>
		<div class="cycle-slideshow slide" 
			data-cycle-fx="carousel"
			data-cycle-timeout="0"
			data-cycle-carousel-visible="3"
			data-cycle-slides="> .item"
			data-cycle-next="#next"
			data-cycle-prev="#prev"
			data-cycle-pager="#pager"
			data-cycle-pager-template="<span class='f_dot'></span>"
			data-allow-wrap="false"
			style="margin-left:75px;"
			>
			<div class="item photo" style="background-image:url(/images/1.jpg)" onclick="sf.zoomImg('/images/1.jpg')">
				<div class="background">
					<div class="zoom"></div>
				</div>
				<div class="opisanie">
					Административное здание<br>
					ОАО "РЖД"
				</div>
			</div>
			<div class="item photo" style="background-image:url(/images/2.jpg)" onclick="sf.zoomImg('/images/2.jpg')">
				<div class="background">
					<div class="zoom"></div>
				</div>
				<div class="opisanie">
					Главный корпус ГБУЗ АО <br> "Детская клиническая больница <br>
					им. П.Г.Выжлецова"
				</div>
			</div>
			<div class="item photo" style="background-image:url(/images/3.jpg)" onclick="sf.zoomImg('/images/3.jpg')">
				<div class="background">
					<div class="zoom"></div>
				</div>
				<div class="opisanie">
					Модульное здание<br>
					УФМС г.Архангельска
				</div>
			</div>
			<div class="item photo" style="background-image:url(/images/1.jpg)" onclick="sf.zoomImg('/images/1.jpg')">
				<div class="background">
					<div class="zoom"></div>
				</div>
				<div class="opisanie">
					Административное здание<br>
					ОАО "РЖД"
				</div>
			</div>
			<div class="item photo" style="background-image:url(/images/2.jpg)" onclick="sf.zoomImg('/images/2.jpg')">
				<div class="background">
					<div class="zoom"></div>
				</div>
				<div class="opisanie">
					Главный корпус ГБУЗ АО <br> "Детская клиническая больница <br>
					им. П.Г.Выжлецова"
				</div>
			</div>
			<div class="item photo" style="background-image:url(/images/3.jpg)" onclick="sf.zoomImg('/images/3.jpg')">
				<div class="background">
					<div class="zoom"></div>
				</div>
				<div class="opisanie">
					Модульное здание<br>
					УФМС г.Архангельска
				</div>
			</div>
		</div>
		<div class="cycle-pager dot_footer" id="pager"></div>
	</div>
</div>
<div class="blockAll white">
	<div class="head">Наши партнеры</div>
	<div class="text">
		Компания "Альянс-проект" работает на рынке проектных услуг г. Архангельска и<br>
		Архангельской области с 2008 года. За время работы у компании сложились прочные партнерские<br>
		отношения с государственными и коммерческими заказчиками региона.<br>
	</div>
	<div class="content slider">
		<!--<div class="partner">
			<div class="center">
				<div class="photo four inline-m"></div>
				<div class="photo five inline-m"></div>
				<div class="photo six inline-m"></div>
				<div class="photo seven inline-m"></div>
			</div>
		</div>
		<?php

			$slider = '';
			$dot    = '';
			foreach($slides as $slide) {
				$slider .= $this->render(__DIR__.'/slider/slide.tpl', ['article' => $slide]);
				$dot .= $this->render(__DIR__.'/slider/dot.tpl');
			}
			$slider = $this->render(__DIR__.'/slider/layout.tpl', [
				'slides' => $slider,
				'dot' => $dot,
			]);
			//echo $slider;

		?>-->
		<div class="right_white" href="javascript:void(0)" id="n_slide"></div>
		<div class="left_white" href="javascript:void(0)" id="p_slide"></div>
		<div class="slide_white cycle-slideshow"
			data-cycle-fx="carousel"
			data-cycle-timeout="0"
			data-cycle-carousel-visible="4"
			data-cycle-slides="> .item_white"
			data-cycle-next="#n_slide"
			data-cycle-prev="#p_slide"
			data-cycle-pager="#page"
			data-cycle-pager-template="<span class='s_dot'></span>"
			data-allow-wrap="false"
				>
					<!--<div class="photo four inline-m"></div>
					<div class="photo five inline-m"></div>
					<div class="photo six inline-m"></div>
					<div class="photo seven inline-m"></div>-->
				<div class="item_white" style="background-image: url(../images/4.jpg);"></div>
				<div class="item_white" style="background-image: url(../images/5.jpg);"></div>
				<div class="item_white" style="background-image: url(../images/6.jpg);"></div>
				<div class="item_white" style="background-image: url(../images/7.jpg);"></div>
				<div class="item_white" style="background-image: url(../images/4.jpg);"></div>
				<div class="item_white" style="background-image: url(../images/5.jpg);"></div>
		</div>
		<div class="cycle-page block_dot" id="page"></div>
	</div>
</div>
<div class="blockAll blue" id="lin">
	<div class="bg"></div>
	<div class="head licenziya">Наши лицензии</div>
	<div class="text">
		Компания "Альянс-проект" имеет свидетельство о допуске к видам<br>
		работ, которые оказывают влияние на безопасность объектов<br>
		капитального строительства № 0023.03-2010-2901174084-П-111 и<br>
		гарантирует полную защиту выпущенной проектной документации<br>
		во всех согласующих инстанциях.
	</div>

	<input type="checkbox" class="hidden" name="registr" id="photo">

	<div class="back_two">
		<div class="v-align"></div>
		<div class="license">
			<label for="photo">
				<div class="img one"></div>
			</label>
		</div>
	</div>

	<div class="content">
		<div class="block_for_doc">
			<?php
			
				if(!$folder->isNew()) {
					foreach($folder->files as $key => $file) {
						echo $file->isPicture() ? $this->render(__DIR__ . '/doc.tpl', ['file' => $file]) : '';
					}
				}
			
			?>
		</div>
	</div>
</div>
<div class="blockAll white" id="about">
	<div class="head company">О компании</div>
	<div class="text">
		Как известно, строительство объекта любой сложности должно начинаться с проектных работ,<br>
		так как качественная проработка технических решений исключает возможные ошибки в<br>
		дальнейшей реализации проекта, позволяет снизить затраты и повысить безопасность при<br>
		эксплуатации объекта строительства.
	</div>
	<div class="subtitle">Обращаясь в нашу компанию Вы получаете:</div>
	<div class="advantages">
		<div class="unitAdvantages inline-m one">Экономия вашего времени и денег</div>
		<div class="unitAdvantages inline-m two">Поиск оптимального решения</div>
		<div class="unitAdvantages inline-m three">Гарантия качества</div>
		<div class="unitAdvantages inline-m four">Полная защита проектной документации</div>
		<div class="unitAdvantages inline-m five">Гарантийная и послегарантийная поддержка</div>
	</div>
</div>
<div class="blockAll blue" id="kontakti">
	<div class="bg"></div>
	<div class="head kontakt">Контакты</div>
	<div class="subtitleKontakt">Проектная компания ООО "Альянс-проект"</div>
	<div class="content">
		<div class="split">
			<div class="kontaktn_dannie inline-m">
				<div>
					<div class="inline-t text left">Адрес:</div>
					<div class="inline-t text">
					Россия, 163000, г. Архангельск, ул. Попова, д. 14, 3 этаж , офис № 2
					</div>
				</div>
				<div>
					<div class="inline-t text left">Телефон:</div>
					<div class="inline-t text">
						+7 (8182) 42-44-62,<br>
						+7-921-240-58-10
					</div>
				</div>
				<div>
					<div class="inline-t text left">e-mail:</div>
					<div class="inline-t text">aproject@bk.ru</div>
				</div>
				<div>
					<div class="inline-t text left">Время работы:</div>
					<div class="inline-t text">
						<div>
							<div class="inline-t text mode">пн-пт</div>
							<div class="inline-t text time"> с 9:00 до 18:00</div>
						</div>
						<div>
							<div class="inline-t text mode">обед</div>
							<div class="inline-t text time">с 12:30 до 13:30</div>
						</div>
						<div>
							<div class="inline-t text mode">сб, вс</div>
							<div class="inline-t text red">выходные</div>
						</div>
					</div>
				</div>
			</div>
			<div id="map" style="width:500px;height:500px;display:inline-block;"></div>
				<script type="text/javascript">


					function initMap(){
						coord = {lat: 64.547353, lng: 40.523191};

						var map = new google.maps.Map(document.getElementById('map'), {
							center: coord,
							zoom: 15
						});

						var marker = new google.maps.Marker({
							position: coord,
							map: map,
						});
					}

				</script>
				<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBI6dxT3-2GHIKPWLYRbKdtOFxTP5beoS4&callback=initMap" async defer></script>
			</div>
	</div>
</div>
<form class="feedback" action="/feedback/send-message" method="POST">
	<div class="content">
		<div class="head">напишите нам</div>
		<div>
			<div class="inline-t personal_data">
				<input type="text" name="question[name]"  placeholder="Ваше имя:">
				<input type="text" name="question[user_email]" class="center" placeholder="Ваш e-mail:">
				<input type="text" name="question[user_phone]" placeholder="Ваше контактный телефон:">
			</div>
			<div class="inline-m sms">
				<textarea placeholder="Текст Вашего сообщения" name="question[message]"></textarea>
			</div>
			<div id="rec_place"></div>
			<div class="inline-m knopka">
				<input class="button" type="submit" value="Отправить сообщение">
			</div>
		</div>
	</div>
</form>
