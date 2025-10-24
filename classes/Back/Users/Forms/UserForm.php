<?php

	namespace Back\Users\Forms;

	use \Core\Misc as Misc;

	class UserForm extends Misc\Form {

		public $login = '';
		public $pass_1 = '';
		public $pass_2 = '';
		public $phone = '';
		public $email = '';
		public $modules = [];

		public function getRules() {
			return [
				['login', 'required', 'on' => 'delete',
				'message' => 'Некорректный логин пользователя.'],

				['login', 'required', 'on' => 'user',
				'message' => 'Заполните поле для логина.'],
				['login', 'length', 'on' => 'user', 'min' => 2,
				'message' => 'Логин пользователя должен состоять из 2-х и более символов.'],
				['login', 'striplace', 'on' => 'user'],
				['pass_1', 'required', 'on' => 'user',
				'message' => 'Заполните поле для пароля.'],
				['pass_2', 'required', 'on' => 'user',
				'message' => 'Заполните поле для поле для подтверждения пароля.'],
				['pass_1', 'compare', 'cmp' => 'pass_2', 'on' => 'user',
				'message' => 'Оба пароля должны быть одинаковыми.'],
				['phone', 'required', 'on' => 'user',
				'message' => 'Заполните поле для номера телефона.'],
				['phone', 'phone', 'on' => 'user',
				'message' => 'Введите валидный телефон.'],
				['email', 'required', 'on' => 'user',
				'message' => 'Заполните поле для E-mail.'],
				['email', 'email', 'on' => 'user',
				'message' => 'Введите валидный E-mail.'],
				['modules', 'count', 'min' => 1, 'on' => 'user',
				'message' => 'Должен быть выбран хотя бы один модуль.'],

				['login', 'required', 'on' => 'user-static',
				'message' => 'Заполните поле для логина.'],
				['login', 'length', 'on' => 'user-static', 'min' => 2,
				'message' => 'Логин пользователя должен состоять из 2-х и более символов.'],
				['login', 'striplace', 'on' => 'user-static'],
				['pass_1', 'required', 'on' => 'user-static',
				'message' => 'Заполните поле для пароля.'],
				['pass_2', 'required', 'on' => 'user-static',
				'message' => 'Заполните поле для поле для подтверждения пароля.'],
				['pass_1', 'compare', 'cmp' => 'pass_2', 'on' => 'user-static',
				'message' => 'Оба пароля должны быть одинаковыми.'],
				['phone', 'required', 'on' => 'user-static',
				'message' => 'Заполните поле для номера телефона.'],
				['phone', 'phone', 'on' => 'user-static',
				'message' => 'Введите валидный телефон.'],
				['email', 'required', 'on' => 'user-static',
				'message' => 'Заполните поле для E-mail.'],
				['email', 'email', 'on' => 'user-static',
				'message' => 'Введите валидный E-mail.']
			];
		}

	}
