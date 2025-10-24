<?php
	namespace Core\Misc;
	class Mail {
		public static function send ($to='', $message='',$subject='') {
			$subject = !$subject ? 'Новая заявка с сайта '.$_SERVER['HTTP_HOST'] : $subject;
			$struct=array(
				'login'=>'delivery-no-reply@mail.ru',
				'password'=>'o9Zrb5JpNGnVdvP64egw',
				'title'=>$_SERVER['HTTP_HOST'],
				'host'=>'smtp.mail.ru',
				'port'=>25
			);
			$mail = new \Core\Misc\SMail($to, $subject, $message, $struct);
			return $mail->send();
		}
	}
?>
