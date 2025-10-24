<?php
    $_link = new mysqli('m.0.mysql.websm.io:3306', 'admin', 'fgHtz4V7wd674vLHzvRrQu52gnMYEG23XFeWPpcJ', 'db_project29.ru');
    $_link->connect_errno &&
    die('Не удалось подключиться к MySQL: (' . $_link->connect_errno . ') ' . $_link->connect_error);
    $_link->set_charset('utf8');
