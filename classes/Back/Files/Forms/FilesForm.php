<?php

	namespace Back\Files\Forms;

	use \Core\Misc as Misc;

	class FilesForm extends Misc\Form {

		public $title = '';

		public function getRules(){
			return [
				['title', 'striplace', 'on' => 'createFolder'],
				['title', 'required', 'on' => 'createFolder'],
				['title', 'striplace', 'on' => 'createFile'],
				['title', 'required', 'on' => 'createFile'],
				['title', 'striplace', 'on' => 'updateTitleFolder'],
				['title', 'required', 'on' => 'updateTitleFolder'],
				['title', 'striplace', 'on' => 'updateTitleFile'],
				['title', 'required', 'on' => 'updateTitleFile'],

				['title', 'length', 'on' => 'createFolder', 'min' => 2,
				 'message' => 'Для созания папки, название должно быть более 2х символов'],
				['title', 'length', 'on' => 'updateTitleFolder', 'min' => 2,
				 'message' => 'Для изменения папки, название должно быть более 2х символов'],

				['title', 'length', 'on' => 'createFile', 'min' => 2,
				 'message' => 'Для добавления файла, название должно быть более 2х символов'],
				['title', 'length', 'on' => 'updateTitleFile', 'min' => 2,
				 'message' => 'Для изменения названия файла, название должно быть более 2х символов'],
			];
		}

	}
