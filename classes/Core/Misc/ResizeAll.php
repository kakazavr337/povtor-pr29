<?php
	namespace Core\Misc;
	class ResizeAll {
		public static function resize ($inPath = 'images', $outPath = 'images-min') {
			$inPath = __DIR__.'/../../../'.$inPath.'/';
			$outPath = __DIR__.'/../../../'.$outPath.'/';

			if (!is_dir($outPath)) mkdir($outPath);
			chmod($outPath, 0777);

			$images = array_slice(scandir($inPath), 2);
			foreach ($images as $key => $picture) {
				$info = getimagesize($inPath.$picture);
				if ($info) \Core\Misc\ImgResize::resize($inPath.$picture, $outPath.$picture, $info[0], $info[1]);
			}
		}
	}
