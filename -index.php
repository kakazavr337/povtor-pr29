<!DOCTYPE html>
<html lang="ru-RU">
	<head>
		<meta charset="UTF-8" />
		<title>Альянс</title>
		<link rel="stylesheet" href="foundation/css/foundation.min.css" />
		<link rel="stylesheet" type="text/css" href="css/style.css">
		<link rel="stylesheet" type="text/css" href="css/fonts.css">
		<meta name = "format-detection" content = "telephone=no" />
	</head>
	<body>
		<div class="header">
				<div class="logo inline-m"></div>
				<div class="adress inline-m text">
					Архангельск, пр.Ломоносова 209 офис 510
				</div>
				<div class="mail inline-m text">
					info@project29.ru
				</div>
				<div class="inline-m price text">Прайс-лист</div>
				<div class="kontakts inline-m text">
					+7 (921) 240 58 10<br>
					+7 (8182) 42 44 62<br>
					+7 (8182) 42 18 40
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
		<div class="row">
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
		<div class="blockMenu">
			<ul class="row menu">
				<li class="small-12 large-expand columns"><a href="#">главная</a></li>
				<li class="small-12 large-expand columns"><a href="#">услуги</a></li>
				<li class="small-12 large-expand columns"><a href="#">портфолио</a></li>
				<li class="small-12 large-expand columns"><a href="#">партнеры</a></li>
				<li class="small-12 large-expand columns"><a href="#">лицензии</a></li>
				<li class="small-12 large-expand columns"><a href="#">о компании</a></li>
				<li class="small-12 large-expand columns no"><a href="#">контакты</a></li>
			</ul>
		</div>
		<div class="content">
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
						<div class="fon"></div>
					</div>
					<div class="inline-m form">
						<form action="" method="POST">
							<div class="inline-t left">
								<div>
									<div class="inline-m name">Назначение здания:</div>
									<div class="inline-m dannie">
										<select>
											<option>жилое</option>
											<option>...</option>
											<option>...</option>
										</select>
									</div>
								</div>
								<div>
									<div class="inline-m name">Габариты(м):</div>
									<div class="inline-m dannie">
										<input type="text" class="pole_vvoda inline-m razmer" name="name" placeholder="длина">
										<div class="inline-m size">X</div>
										<input type="text" class="pole_vvoda inline-m razmer" name="name" placeholder="ширина">
									</div>
								</div>
								<div>
									<div class="inline-m name">Количество этажей:</div>
									<div class="inline-m dannie">
										<input type="text" class="pole_vvoda inline-m" name="name" placeholder="0">
									</div>
								</div>
								<div>
									<div class="inline-m name">Высота этажа(м):</div>
									<div class="inline-m dannie">
										<input type="text" class="pole_vvoda inline-m" name="name" placeholder="0">
									</div>
								</div>
								<div>
									<div class="inline-m name">Наличие подвала:</div>
									<div class="inline-m dannie podval">
										<label class="inline-m">
											<input type="radio" class="inline-m" name="nalichie">
											<div class="inline-m radio">есть</div>
										</label>
										<label class="inline-m">
											<input type="radio" class="inline-m" name="nalichie">
											<div class="inline-m radio">нет</div>
										</label>
									</div>
								</div>
								<div>
									<div class="inline-m name">
										<input type="submit" class="button send" name="send" value="Рассчитать">
									</div>
									<div class="inline-m dannie text">
										Сумма: <a href="#">150000 руб.</a>
									</div>
								</div>
							</div>
							<div class="inline-t right">
								<input type="text" class="pole_vvoda" name="name" placeholder="Ваше имя:">
								<input type="text" class="pole_vvoda" name="mail" placeholder="e-mail:">
								<input type="text" class="pole_vvoda" name="phone" placeholder="Телефон:">
								<textarea placeholder="Сообщение"></textarea>
								<input type="submit" class="button send" name="send" value="Отправить заявку">
							</div>
						</form>
					</div>
					<div class="price">
						<a href="#">Скачать прайс-лист стоимости услуг</a>
					</div>
				</div>
			</div>
		</div>
		<div class="blockAll blue">
			<div class="bg"></div>
			<div class="head">Наши проекты</div>
			<div class="text">
				Специалисты нашей компании не связаны обязательствами с поставщиками<br>
				тех или иных строительных материалов или инженерного оборудования,длагодаря этому<br>
				все проектные решения формируются из пожеланий и бюджета заказчика, учитывая опыт реализации<br>
				предыдущих объектов и исходя из соотношения цена-качество.
			</div>
			<div class="content">
				<div class="slider">
					<div class="slide">
						<div class="strelka left inline-m"></div>
						<div class="center inline-m">
							<div class="photo one inline-m">
								<div class="background">
									<div class="zoom"></div>
								</div>
								<div class="opisanie">
									Административное здание<br>
									ОАО "РЖД"
								</div>
							</div>
							<div class="photo two inline-m">
								<div class="background">
									<div class="zoom"></div>
								</div>
								<div class="opisanie">
									Главный корпус ГБУЗ АО "Детская клиническая больница
									им. П.Г.Выжлецова"
								</div>
							</div>
							<div class="photo three inline-m">
								<div class="background">
									<div class="zoom"></div>
								</div>
								<div class="opisanie">
									Модульное здание<br>
									УФМС г.Архангельска
								</div>
							</div>
						</div>
						<div class="strelka right inline-m"></div>
					</div>
					<div class="allSwitch">
						<div class="switch active inline-m"></div>
						<div class="switch inline-m"></div>
						<div class="switch inline-m"></div>
					</div>
				</div>
			</div>
		</div>
		<div class="blockAll white">
			<div class="head">Наши партнеры</div>
			<div class="text">
				Компания "Альянс-проект" работает на рынке проектных услуг г. Архангельска и<br>
				Архангельской области с 2008 года. За время работы у компании сложились прочные партнерские<br>
				отношения с государственными и коммерческими заказчиками региона.<br>
			</div>
			<div class="content">
				<div class="partner">
					<div class="center">
						<div class="photo four inline-m"></div>
						<div class="photo five inline-m"></div>
						<div class="photo six inline-m"></div>
						<div class="photo seven inline-m"></div>
					</div>
				</div>
				<div class="slider">
					<div class="slide">
						<div class="strelka left inline-m"></div>
						<div class="center inline-m">
							<div class="photo four inline-m"></div>
							<div class="photo five inline-m"></div>
							<div class="photo six inline-m"></div>
							<div class="photo seven inline-m"></div>
						</div>
						<div class="strelka right inline-m"></div>
					</div>
					<div class="allSwitch">
						<div class="switch active inline-m"></div>
						<div class="switch inline-m"></div>
						<div class="switch inline-m"></div>
					</div>
				</div>
			</div>
		</div>
		<div class="blockAll blue">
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
					<div class="ramka inline-m">
						<div class="gvozd"></div>
						<div class="nitka one"></div>
						<div class="nitka two"></div>
						<label for="photo">
							<div class="doc one">
								<div class="background">
									<div class="zoom"></div>
								</div>
							</div>
						</label>
					</div>
					<div class="ramka  inline-m">
						<div class="gvozd"></div>
						<div class="nitka one"></div>
						<div class="nitka two"></div>
						<div class="doc two">
							<div class="background">
								<div class="zoom"></div>
							</div>
						</div>
					</div>
					<div class="ramka  inline-m">
						<div class="gvozd"></div>
						<div class="nitka one"></div>
						<div class="nitka two"></div>
						<div class="doc three">
							<div class="background">
								<div class="zoom"></div>
							</div>
						</div>
					</div>
					<div class="ramka  inline-m">
						<div class="gvozd"></div>
						<div class="nitka one"></div>
						<div class="nitka two"></div>
						<div class="doc four">
							<div class="background">
								<div class="zoom"></div>
							</div>
						</div>
					</div>
					<div class="ramka  inline-m">
						<div class="gvozd"></div>
						<div class="nitka one"></div>
						<div class="nitka two"></div>
						<div class="doc five">
							<div class="background">
								<div class="zoom"></div>
							</div>
						</div>
					</div>
					<div class="ramka  inline-m">
						<div class="gvozd"></div>
						<div class="nitka one"></div>
						<div class="nitka two"></div>
						<div class="doc six">
							<div class="background">
								<div class="zoom"></div>
							</div>
						</div>
					</div>
					<div class="ramka  inline-m">
						<div class="gvozd"></div>
						<div class="nitka one"></div>
						<div class="nitka two"></div>
						<div class="doc seven">
							<div class="background">
								<div class="zoom"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="blockAll white">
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
		<div class="blockAll blue">
			<div class="bg"></div>
			<div class="head kontakt">Контакты</div>
			<div class="subtitleKontakt">Проектная компания ООО "Альянс-проект"</div>
			<div class="content">
				<div class="kontaktn_dannie inline-m">
					<div>
						<div class="inline-t text left">Адрес:</div>
						<div class="inline-t text">
							163000, г.Архангельск,<br>
							пр. Ломоносова, д.209,<br>
							5 этаж, офис 510
						</div>
					</div>
					<div>
						<div class="inline-t text left">Телефон:</div>
						<div class="inline-t text">
							+7 (8182) 42 44 62<br>
							+7 (8182) 42 18 40<br>
							+7 (921) 240 58 10
						</div>
					</div>
					<div>
						<div class="inline-t text left">e-mail:</div>
						<div class="inline-t text">info@project29.ru</div>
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
				<div class="map inline-m"></div>
			</div>
		</div>
		<div class="feedback">
			<div class="content">
				<div class="head">напишите нам</div>
				<div>
					<div class="inline-t personal_data">
						<input type="text" placeholder="Ваше имя:">
						<input type="text" class="center" placeholder="Ваш e-mail:">
						<input type="text" placeholder="Ваше контактный телефон:">
					</div>
					<div class="inline-m sms">
						<textarea placeholder="Текст Вашего сообщения"></textarea>
					</div>
					<div class="inline-m knopka">
						<div class="button">Отправить сообщение</div>
					</div>
				</div>
			</div>
		</div>
		<div class="footer">ООО "Альянс-проект"</div>
	</body>
</html>