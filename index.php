<?php

	ini_set('display_errors','1');
	ini_set('display_startup_errors','1');
	ini_set('error_reporting', E_ALL);


	include __DIR__.'/vendor/autoload.php';
	// include __DIR__.'/connect.php';
	include __DIR__.'/classes/Core/Psr4AutoloaderClass.php';

	$loader = new Psr4AutoloaderClass;
	$loader->register();
	$loader->addNamespace('Core', 'classes/Core');
	$loader->addNamespace('Back', 'classes/Back');
	$loader->addNamespace('Front', 'classes/Front');
	$loader->addNamespace('Components', 'classes/Components');

	use \Core\Config;
	use \Core\Misc\Notify;
	use \Core\Router;

	use \Components\MainMenu\MainMenu;

	use \Front\Layout\Layout;
	use \Front\Search\Search;
	use \Front\Feedback\Feedback;
	use \Front\Main\Main;
	use \Front\Cart\Cart;
	use \Front\Pages\Pages;
	use \Components\Price\Price;


	Config::init(include __DIR__.'/admin/config.php');
	Notify::init();

	$router = Router::init();

	// Компоненты
	$router->addAll('/.*', [new \Components\MainMenu\MainMenu('a2edc398e65a07e7c535fa7a5d4b2959'), 'init']);

	// Модули
	$search      = new Search;
	$feedback    = new Feedback;
	$main        = new Main;

	$router->mount('/', $main->getRoutes());
	$router->addAll('/(?<chpu>.+)', [new Pages(), 'init']);

	$link = new Price;
	$link->setTemplate();

	$router->start();

	(new Layout)->renderPage();
