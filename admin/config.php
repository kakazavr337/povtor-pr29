<?php

    define('_PWD', '/admin');
    define('_DUMPS', __DIR__.'/dumps');
    define('_CSS', __DIR__.'/css');
    define('_ICONS', __DIR__.'/icons');
    define('_JS', __DIR__.'/js');
    define('_TEMP', __DIR__.'/tempaltes');
    define('_PL', __DIR__.'/pl');
    define('_SHARED_DATA', __DIR__.'/../data');
    define('_CORE', __DIR__.'/../classes/Core');
    define('_BACK', __DIR__.'/../classes/Back');
    define('_FRONT', __DIR__.'/../classes/Front');

    define('_CART_OPT_PRICE', 10000);

    return [
        'db' => [
            'class' => '\Core\Db\Connection',
            'dsn' => 'mysql:host=m.0.mysql.websm.io;port=3306;dbname=db_project29.ru;charset=utf8',
            'username' => 'db_project29.ru',
            'password' => 'ZEqaHqhHdiu9GxUx'
        ],
        'files' => [
            'class' => '\Back\Files\Connection',
            'dsn' => 'sqlite:'._SHARED_DATA.'/data.db',
        ],
        'memcached' => [
            'class' => '\Memcached',
        ],
    ];
