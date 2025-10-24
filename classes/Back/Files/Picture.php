<?php

	namespace Back\Files;

	class Picture {

		public static function get($id = '', $size = '150x150', $folder = '/data/') {

			$files = new FilesModel;
			$picture = $files->fileExists($id) ? $files->genResult($files->getFileById($id)) : false;
			$pic = $picture ? $files->getPicture($picture->current(), $size) : '';
			return $pic ? $folder.$pic : '';

		}

	}
