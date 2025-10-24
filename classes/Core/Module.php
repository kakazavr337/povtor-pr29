<?php

	/** Интерфейс модуля для административной части сайта.*/

	namespace Core;

	interface Module{

		/**
		 * @brief Конструктор класса.
		 * @param $_link Mysqli объект.
		 * @return Void
		 *
		 * @code
		 * 	public function __construct( &$props=[]){}
		 * @endcode
		 */

		public function __construct(&$props=[]);

		/**
		 * @brief Функция инициализации модуля.
		 * Может содержать обработчики запросов.
		 * @return Void
		 *
		 * @code
		 * 	public function init(){}
		 * @endcode
		 */

		/* public function init(); */


		public function getContent();

		/**
		 * @brief Возвращает HTML вёрстку настроек модуля.
		 * @return Bool;
		 *
		 * @code
		 * 	public function getSettings($name = '', Array $permitions){}
		 * @endcode
		 */

		public function getSettings($name = '', Array $permitions);

	}
