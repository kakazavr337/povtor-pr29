<?php

    namespace Back\Auth;

    use Core\User;

    class AuthModel{

        private $link;
        private $memcach;

        public static function isLocked() {

            $count = ForBan::find(['ip' => self::getIp()])
                ->andWhere(['trys' => 0])
                ->andWhere('`banTimeEnd` >= :date',
                    [':date' => (int)date('U')])
                ->limit(1)
                ->count();

            return $count ?: false;

        }

        public static function decrTry() {

            $result = ForBan::find(['ip' => self::getIp()])
                ->andWhere('`trys` > 0')
                ->limit(1)
                ->get();

            if ($result->isNew()) {

                $result->ip = self::getIp();
                $result->trys = 2;
                $result->save();
            }
            else {

                $result->trys--;
                $result->save();

            }

        }

        public static function deAuth(){

            !isset($_SESSION) && session_start();
            unset($_SESSION['CoreUser']);

        }

        public static function setBan() {

            $result = ForBan::find(['ip' => self::getIp(), 'trys' => 0])
                ->limit(1)
                ->get();

            if ($result->isNew()) return false;

            $diff = (int)$result->banTimeEnd - (int)$result->banTimeStart;
            $diff = $diff ? $diff + rand(60,300) : 150;
            $banTimeStart = date('U');
            $banTimeEnd = date('U') + $diff * 2;

            $result->banTimeStart = $banTimeStart;
            $result->banTimeEnd = $banTimeEnd;
            $result->save();

        }

        public static function rmBan() {

            return ForBan::query()
                ->delete()
                ->where(['ip' => self::getIp()])
                ->execute();

        }

        public static function setCurentSession(User $user){

            $memcach = new \Memcached();
            $memcach->addServer('localhost', 0);
            $memcach->set($_SERVER['HTTP_HOST'].':'.$user->login, session_id(), 86400); //24 hous
            $memcach->quit();

        }

        public static function isCurrentSession(User $user){

            $memcach = new \Memcached();
            $memcach->addServer('localhost', 0);
            $sesion = $memcach->get($_SERVER['HTTP_HOST'].':'.$user->login);
            $memcach->quit();
            return $sesion == session_id();

        }

        public static function getIp() {

            $remoteAddr = isset($_SERVER['HTTP_X_FORWARDED_FOR'])
                ? $_SERVER['HTTP_X_FORWARDED_FOR']
                : $_SERVER['REMOTE_ADDR'];

            return $remoteAddr;

        }

        public static function getPass() {

            $password = &$_POST['password'];
            return $password;

        }

        public static function set(User $user){

            !isset($_SESSION) && session_start();
            return $_SESSION['CoreUser'] = (Array)$user;

        }

        public static function &get(){

            !isset($_SESSION) && session_start();
            return $_SESSION['CoreUser'];

        }

        public static function isAuth(){

            !isset($_SESSION) && session_start();
            return isset($_SESSION['CoreUser']);

        }
    }