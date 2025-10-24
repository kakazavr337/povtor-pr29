<?php

	namespace Back\Users;

	class UsersModel {

		public function create($form = [], $static = false) {

			$modules = [];
			if ($static)
				foreach (\Back\Layout\LayoutModel::getModules() as $key => $value) {
					$modules[$value['name']] = isset($value['disabled']) ? [ 'disabled' => $value['disabled'] ] : [];
				}
			else
				foreach (\Back\Layout\LayoutModel::getModules() as $key => $value) {
					$modules[$value['name']] = !isset($form->modules[$key]) ? [ 'disabled' => true ] : [];
				}

			$data = [
				'login' => $form->login,
				'modules' => $modules,
				'password' => $form->pass_1,
				'phone' => $form->phone,
				'email' => $form->email,
			];
			$user = new \Core\User($data);
			$user->save(_PL);

		}

		public function update($form = [], $static = false) {

			$this->delete($form->login);
			$this->create($form, $static);

		}

		public function delete($user = '') {

			\Core\Users::exists($user) ? unlink(_PL.'/'.$user.'.php') : '';

		}

	}
