<?php

	namespace Back\Files;

	class Config{

		const DATA_PATH = _SHARED_DATA;

		const PREFIX_PATH = '/data';

		const RESOLUTIONS = [
			'50x50', '150x150', '250x250', '1000x1000'
		];

		const ARCHIVE = [
			'application/zip',
			'application/x-rar',
		];

		const IMAGE = [
			'image/png',
			'image/jpeg',
			'image/pjpeg',
			'image/bmp',
			'image/gif',
		];

		const DOC = [
			'text/plain',
			'application/pdf',
			'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
			'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'application/msword',
			'application/vnd.ms-excel',
			'application/vnd.ms-office',
			'application/vnd.ms-powerpoint',
			'application/vnd.openxmlformats-officedocument.presentationml.presentation',
			'application/vnd.oasis.opendocument.spreadsheet',
			'application/vnd.oasis.opendocument.text',
			'application/vnd.oasis.opendocument.presentation',
		];

		const EXTENSIONS = [
			'txt',
			'pdf',
			'zip',
			'rar',
			'docx',
			'xlsx',
			'doc',
			'xls',
			'ppt',
			'pptx',
			'ods',
			'odt',
			'odp',
			'png',
			'jpg',
			'jpeg',
			'bmp',
			'gif',
		];

		const PICTURE_NAME = ':id-:resolution.:ext';

		public static function getMimeTypes(){

			return array_merge(self::ARCHIVE, self::IMAGE, self::DOC);

		}

	}
