<?php

	namespace Components\Price;

	use \Core\Misc\Menu\Menu;
	use \Front\Pages\PagesModel;
	use \Front\Layout\Layout;
	use \Core\Response;
	use \Back\Files\File;
	use \Back\Files\Folder;
	use \Back\Files\Config;

	class Price extends Response {

		CONST id = '0527c8077101c4f4fef453aef08c0df5';

		public function getLink() {
		
			$folder = Folder::find(['id' => self::id])->get();

			if(!$folder->isNewRecord()) {

				$file = $folder->getLastFile();

				if(!$file->isNewRecord()) {

					return Config::PREFIX_PATH . '/' . $file->id . '.' . $file->ext ;

				}
				else
					return false;

			}
			else
				return false;

		}

		public function setTemplate() {
			$link = '';

			if($this->getLink())
				$link = $this->getLink();
			else
				$link = '';

			Layout::set('link', $link);
		}
	
	}

?>
