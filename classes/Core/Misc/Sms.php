<?php

	namespace Core\Misc;

	class Sms{
		public static function send($phone='', $message='', $noFlash = false){
			$phone && $message && exec(($noFlash ? 'sendsms_noflash' : 'sendsms').' '.$phone.' "'.preg_replace('/[\'\"]/','',$message).'"');
		}
	}
?>
