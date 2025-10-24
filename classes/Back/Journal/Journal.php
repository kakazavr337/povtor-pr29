<?php

	namespace Back\Journal;

	use \Core\Misc as Misc;

	class Journal extends \Core\Response implements \Core\Module {

		private $link;

		protected $model;
		protected $url = 'settings/journal';
		protected $title = 'Журнал';
		protected $data = [];

		public function __construct( &$props = []) {

			// $this->link = $_link;
			$this->model = new JournalModel();

		}

		public function init(Array $req, $resp, callable $next, \Core\Router $router) {

			/***
			* Pushing $resp
			*/
			$resp->css = array_merge($resp->css, [
				'css/journal.css'
			]);

			$resp->js = array_merge($resp->js, [
				'js/journal.js'
			]);

			$router->greedy();

			$next();

			$this->genContent();

		}

		public function genContent() {

			$this->data = JournalModel::find()
				->limit(30)
				->order(['`date` DESC'])
				->genAll();

		}

		public function getContent(){

			return $this->render(__DIR__.'/temp/default.tpl');

		}

		public function getSettings($name = '', Array $permitions) {}
	}
