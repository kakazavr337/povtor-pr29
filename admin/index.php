<?php
	ini_set('display_errors','1');
	ini_set('display_startup_errors','1');
	ini_set('error_reporting', E_ALL);
	session_start();

	include __DIR__.'/../vendor/autoload.php';
	// include __DIR__.'/../connect.php';
	include __DIR__.'/../classes/Core/Psr4AutoloaderClass.php';

	$loader = new Psr4AutoloaderClass;
	$loader->register();
	$loader->addNamespace('Core', '../classes/Core');
	$loader->addNamespace('Back', '../classes/Back');
	$loader->addNamespace('Components', 'classes/Components');

	use \Core\Router;
	use \Core\Config;

	Config::init(include __DIR__.'/config.php');

	\Core\Users::init();
	\Core\Misc\Notify::init();

	$router = Router::init();

	$router->set('response', new \Core\Response);

	$router->addAll(_PWD, [new \Back\Auth\Auth(), 'init']);

	$router->addAll(_PWD, [new \Back\Layout\Layout(), 'init']);

	$router->start();
