<?php
	namespace Core\Misc;
	class SMail{
		var $login='';
		var $pass='';
		var $to=[];
		var $host='';
		var $port=25;
		var $subject='';
		var $title='New Mail';
		var $msg='';
		public function __construct($to='',$subject='',$msg='',$params=array()){
			if(count($params)==0)$params=array('login'=>'','password'=>'','title'=>'New Mail','host'=>'','port'=>25);
			if(isset($params['login']))$this->login=$params['login'];
			if(isset($params['password']))$this->pass=$params['password'];
			if(isset($params['host']))$this->host=$params['host'];
			if(isset($params['port']))$this->port=$params['port'];
			if(isset($params['title']))$this->title=$params['title'];
			if(preg_match_all('/\<?([^\,\>]*)\>?\s*\,?\s*/mui', $to, $matches)){
				foreach ($matches[1] as $key => $value) {
					if(preg_match('/^([0-9a-zA-Z\_\-\.]*@[a-z0-9]*\.[a-z]*)$/mui', $value,$match))array_push($this->to, $match[1]);
				}
			}
			$this->subject=$subject;
			$this->msg=$msg;
		}
		private function socketRecv($s){
			$msg='';
			while ($line=fgets($s, 515)){
				$msg.=$line;
				if(preg_match('/^([0-9]{3})\s/', $line,$code))break;
			}
			if(isset($code))return array($code[1],$msg);
			else return false;
		}
		private function socketSend($s,$cmd){
			fputs($s,$cmd."\r\n");
			return $this->socketRecv($s);
		}
		public function send(){
			return $this->sendText() ? true : $this->fallBack();
		}
		public function sendText(){
			if(count($this->to)==0)return false;
			$subject='=?koi8-r?B?'.@base64_encode(@iconv('UTF-8', 'KOI8-R//TRANSLIT', $this->subject)).'?=';
			$msg=@iconv("UTF-8", "KOI8-R//TRANSLIT",$this->msg);
			$title='=?koi8-r?B?'.@base64_encode(@iconv("UTF-8", "KOI8-R//TRANSLIT",$this->title)).'=?=';
			foreach ($this->to as $key => $to) {
				$data='From: '.$title.' <'.$this->login.">\r\n";
				$data.='To: <'.$to.">\r\n";
				$data.='Subject: '.$subject."\r\n";
				$data.='Content-Type: text/plain; charset="koi8-r"'."\r\n";
				$data.='Content-Transfer-Encoding: 8bit'."\r\n\r\n";
				$data.=$msg;
				if($socket = fsockopen($this->host, $this->port)){
					if(($ans=$this->socketRecv($socket)) && $ans[0]!='220')return false;
					$EHLO=$this->socketSend($socket,'EHLO SMail');
					if($EHLO[0]!='250')return false;
					if(preg_match('/STARTTLS/mui', $EHLO[1])){
						if(($ans=$this->socketSend($socket,'STARTTLS')) && $ans[0]!='220')return false;
						stream_socket_enable_crypto($socket,true,STREAM_CRYPTO_METHOD_TLS_CLIENT);
						$EHLO=$this->socketSend($socket,'EHLO SMail');
					}
					if(($ans=$this->socketSend($socket,'AUTH LOGIN')) && $ans[0]!='334')return false;
					if(($ans=$this->socketSend($socket,base64_encode($this->login))) && $ans[0]!='334')return false;
					if(($ans=$this->socketSend($socket,base64_encode($this->pass))) && $ans[0]!='235')return false;
					if(($ans=$this->socketSend($socket,'HELO SMail')) && $ans[0]!='250')return false;
					if(($ans=$this->socketSend($socket,'MAIL FROM:'.$this->login)) && $ans[0]!='250')return false;
					if(($ans=$this->socketSend($socket,'RCPT TO:'.$to)) && $ans[0]!='250')return false;
					if(($ans=$this->socketSend($socket,'DATA')) && $ans[0]!='354')return false;
					fputs($socket,$data."\r\n");
					if(($ans=$this->socketSend($socket,'.')) && $ans[0]!='250')return false;
					if(($ans=$this->socketSend($socket,'QUIT')) && $ans[0]!='221')return false;
					fclose($socket);
				}
				else return false;
			}
			return true;
		}
		public function fallBack(){
			if(count($this->to)==0)return false;
			$subject='=?koi8-r?B?'.@base64_encode(@iconv('UTF-8', 'KOI8-R//TRANSLIT', $this->subject)).'?=';
			$msg=@iconv("UTF-8", "KOI8-R//TRANSLIT",$this->msg);
			$title='=?koi8-r?B?'.@base64_encode(@iconv("UTF-8", "KOI8-R//TRANSLIT",$this->title)).'=?=';
			$headers='From: '.$title.' <'.$this->login.">\r\n";
			$headers.='Content-Type: text/plain; charset="koi8-r"'."\r\n";
			$headers.='Content-Transfer-Encoding: 8bit';
			return mail(implode(',',$this->to),$subject,$msg,$headers);
		}
	}
?>
