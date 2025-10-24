<?php

	namespace Front\Feedback;

	use \Core\Response;
	use \Core\Router;
	use \Front\Layout\Layout;
	use \Core\Misc\Notify;
	use \Back\Feedback\Answer;
	use \Back\Feedback\Feed;
	use \Back\Feedback\Feed_Quest;
	use \Core\Misc\Sms;
	use \Core\Misc\Cyr2Lat;
	use \Core\Misc\StringF;
	use \ReCaptcha\ReCaptcha;
	use \Back\Calculator\Models\TypeSection;
	use \Back\Calculator\Models\Price;


	class Feedback extends Response{
		const SECRET_KEY = '6Lc05g8TAAAAAIDg5f-v84RTG285h4joHhVGhb88';
		const SITE_KEY   = '6Lc05g8TAAAAAD3PnGuaxtNV5LgZVqYUda_bQY30';
		const TO_EMAIL   = 'info@project29.ru';
		const TO_PHONE   = '79212405810';


		public function __construct(){

			Router::init()
				->mount('/feedback', $this->getRoutes());
		
		}

		public function getRoutes(){

			$router = Router::group();

			$router->addAjax('/send-message', [$this, 'verifyCaptchaAj'])
				->via('POST');

			$router->addAjax('/send-message', [$this, 'sendMessageAj'])
				->via('POST');

			$router->addPost('/send-message', [$this, 'verifyCaptcha']);

			$router->addPost('/send-message', [$this, 'sendMessage']);

			$router->addGet('/', [$this, 'getContent']);

			return $router;

		}

		public function verifyCaptchaAj($req, $res, $next){

			$ip = isset($_SERVER['HTTP_X_FORWARDED_FOR'])
				? $_SERVER['HTTP_X_FORWARDED_FOR']
				: $_SERVER['REMOTE_ADDR'];

			$recaptcha = new ReCaptcha(self::SECRET_KEY);
			$resp = $recaptcha->verify( $_POST['g-recaptcha-response'], $ip);

			if (!$resp->isSuccess()){

				Notify::push('Вы не прошли рекапчу.', 'err');
				die();

			}

			$next();

		}

		public function sendMessageAj(){

			$section = TypeSection::find(['id' => $_POST['section']])->get();
			$type    = Price::find(['id' => $_POST['type']])->get();
			$prices  = $section->getPrice();

			$s = $_POST['length'] * $_POST['width'];
			$activePrice = [];
			$cost = 0;
			foreach($prices as $price) {
				if($price->type == $type->type)
					$activePrice[] = $price;
			}

			usort($activePrice, function($a, $b){
				if($a->size == $b->size){ return 0 ; }
				return ($a->size < $b->size) ? -1 : 1;
			});

			$score = 0;
			foreach($activePrice as $price) {
				if(($s > $score && $s <= $price->size) || ($s > $score && $s >= $price->size)) {
					$cost = $price->price;
				}
				else {
					$score = $price->size;
				}
			}

			$s_price = $cost * $s;


			$ar = new Question;
			$ar->bind($_POST['user']);
			$ar->id = md5(uniqid());

			if($ar->save()){
				$feed = new Feed('create');
				$feed->id       = md5(uniqid());
				$feed->name     = $section->name;
				$feed->type     = $price->type;
				$feed->size     = $_POST['length'] . 'x' . $_POST['width'];
				$feed->count    = $_POST['count'];
				$feed->height   = $_POST['height'];
				$feed->basement = $_POST['nalichie'];
				$feed->price    = $s_price;
				$feed->save();

				$map = new Feed_Quest('create');
				$map->id       = md5(uniqid());
				$map->feed_id  = $feed->id;
				$map->quest_id = $ar->id;
				$map->save();
				Notify::push('Сообщение успешно отправлено.', 'ok');
			}
			else {

				Notify::push('Ошибка отправки сообщения.', 'err');

				foreach($ar->getErrors() as $error)
					Notify::pushArray($error);

			}

			
			$to = '<'.self::TO_EMAIL.'>';
			
			$subject = 'Новый вопрос с сайта '.$_SERVER['HTTP_HOST'];

			$message  = 'Сообщение: '.$ar->message."\n";
			$message .= 'От пользователя: '.$ar->name."\n";

			$headers  = '';
			$headers .= 'MIME-version: 1.0'."\r\n";
			$headers .= 'Content-type: text/html; charset:iso-8859-1'."\r\n";
			$headers .= 'From: '.$ar->name.'<'.$ar->user_email.'>';

			mail($to, $subject, $message, $headers);
			
			$phone = self::TO_PHONE;
			$message = $ar->message;

			StringF::cut($message);

			$message = 'Новый вопрос: '.$message."\n".'От пользователя: '.$ar->name."\n";

			Sms::send($phone, Cyr2Lat::conv($message));
			die();
			//$this->back();

		}

		public function verifyCaptcha($req, $res, $next){

			$ip = isset($_SERVER['HTTP_X_FORWARDED_FOR'])
				? $_SERVER['HTTP_X_FORWARDED_FOR']
				: $_SERVER['REMOTE_ADDR'];

			$recaptcha = new ReCaptcha(self::SECRET_KEY);
			$resp = $recaptcha->verify( $_POST['g-recaptcha-response'], $ip);

			if (!$resp->isSuccess()){

				Notify::push('Вы не прошли рекапчу.', 'err');
				$this->back();

			}

			$next();

		}

		public function sendMessage(){

			$ar = new Question;
			$ar->bind($_POST['question']);
			$ar->id = md5(uniqid());

			if($ar->save()){
				Notify::push('Сообщение успешно отправлено.', 'ok');
			}
			else {

				Notify::push('Ошибка отправки сообщения.', 'err');

				foreach($ar->getErrors() as $error)
					Notify::pushArray($error);

			}
			
			$to = 'Администратор<'.TO_EMAIL.'>';
			
			$subject = 'Новый вопрос с сайта '.$_SERVER['HOST_NAME'];

			$message = 'Сообщение: '.$ar->message."\n";
			$message.= 'От пользователя: '.$ar->name."\n";

			$headers.= 'MIME-version: 1.0'."\r\n";
			$headers.= 'Content-type: text/html; charset:iso-8859-1'."\r\n";
			$headers.= 'From: '.$ar->name.'<'.$ar->user_email.'>';

			mail($to, $subject, $message, $headers);
			
			$phone = TO_PHONE;
			$message = $ar->message;

			StringF::cut($message);

			$message = 'Новый вопрос: '.$message."\n".'От пользователя: '.$ar->name."\n";

			Sms::send($phone, Cyr2Lat::conv($message));

			$this->back();

		}
		

		public function getContent(){

			$this->css = [
				'/css/feedback.css',
			];

			$data = [
				'questions' => Question::find(['allowed' => '1'])
				->order(['date DESC'])
				->genAll(),
			];

			Layout::$content = $this->render(__DIR__.'/temp/default.tpl', $data);

		}

	}
	function sort_obj($a, $b) {
		if($a->size == $b->size){ return 0 ; }
		return ($a->size < $b->size) ? -1 : 1;
	}
