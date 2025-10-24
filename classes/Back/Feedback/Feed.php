<?php

	namespace Back\Feedback;

	use \Core\Db\ActiveRecord;

	class Feed extends ActiveRecord{

		public static $table = 'feedback';

		protected function getRules(){
			return [
				[ 'id'      , 'required' ],
				[ 'name'    , 'required' ],
				[ 'type'    , 'required' ],
				[ 'size'    , 'required' ],
				[ 'count'   , 'required' ],
				[ 'height'  , 'required' ],
				[ 'price'   , 'required' ],
				[ 'basement', 'required' ],
			];
		}

	}
