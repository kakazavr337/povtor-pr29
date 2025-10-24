<?php

	namespace Back\Feedback;

	use \Core\Db\ActiveRecord;

	class Feed_Quest extends ActiveRecord{

		public static $table = 'feed_quest';

		protected function getRules(){
			return [
				[ 'id', 'required' ],
				[ 'feed_id', 'required' ],
				[ 'quest_id', 'required' ],
			];
		}

	}
