<?php

namespace Back\Files;

use \Core\Db\ActiveRecord;
use \Core\Config as GConfig;

class File extends ActiveRecord
{

	public $id = null;
	public $cid = null;
	public $no_del = null;
	public $title = 'Без имени';

	public static function getDb()
	{

		return GConfig::get('files');
	}

	public function isPicture()
	{

		return in_array($this->type, Config::IMAGE);
	}

	public function isDoc()
	{

		return in_array($this->type, Config::DOC);
	}

	public function isArchive()
	{

		return in_array($this->type, Config::ARCHIVE);
	}

	public function getRules()
	{
		return [
			['id', 'required'],
			['cid', 'native'],
			[['date', 'size'], 'numeric'],
			['text_date', 'match', 'exp' => '/^\d{4}\-\d{2}\-\d{2}\s\d{2}:\d{2}:\d{2}$/'],
			[['title', 'user'], 'stripTags'],
			['no_del', 'native'],
			['ext', 'isAllowedExt', 'message' => 'Недопустимое расширение файла.'],
			['type', 'isAllowedType', 'message' => 'Недопустимый тип файла.'],
		];
	}

	public function isAllowedExt($params = null, $field = 'ext')
	{
		return in_array($this->$field, Config::EXTENSIONS);
	}


	public function isAllowedType($params = null, $field = 'type')
	{
		return in_array($this->$field, Config::getMimeTypes());
	}


	public function getMinResolution()
	{

		return Config::RESOLUTIONS[0];
	}

	public function getMaxResolution()
	{

		$resolutions = Config::RESOLUTIONS;
		return end($resolutions);
	}

	public function getSmallPicture()
	{

		return $this->getPicture($this->getMinResolution());
	}

	public function getBigPicture()
	{

		return $this->getPicture($this->getMaxResolution());
	}

	public function getPictureName($suffix = '')
	{

		if (!is_string($suffix))
			throw new \Exception('Suffix is not string.');

		return $this->id . ($suffix ? '-' . $suffix : '') . '.' . $this->ext;
	}

	public function getPicture($resolution)
	{

		$file = $this->getPictureName($resolution);

		if (file_exists(Config::DATA_PATH . '/' . $file)) return $file;
		else return false;
	}

	public function getIcon()
	{

		return 'mime_' . $this->ext . '.svg';
	}

	public function delete()
	{

		$res = parent::delete();

		if ($res) {

			array_map('unlink', glob(Config::DATA_PATH . '/' . $this->id . '*'));
			return true;
		} else return false;
	}
}
