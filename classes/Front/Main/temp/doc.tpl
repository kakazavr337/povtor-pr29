<?php
	use \Back\Files\Config;
	$big_img  = $file->getBigPicture();
	$smal_img = $file->getSmallPicture();
?>
<div class="ramka inline-m">
	<div class="gvozd"></div>
	<div class="nitka one"></div>
	<div class="nitka two"></div>
		<div class="doc" style="<?= ($big_img ? 'background-image:url('.Config::PREFIX_PATH.'/'.$big_img.');' : ''); ?>"
			onclick="<?= ($big_img ? 'sf.zoomImg(\''.Config::PREFIX_PATH.'/'.$big_img.'\');' : ''); ?>"
		>
			<div class="background_t">
				<div class="zoom_t"></div>
			</div>
		</div>
</div>
