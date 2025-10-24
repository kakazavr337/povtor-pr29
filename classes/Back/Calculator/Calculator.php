<?php

	namespace Back\Calculator;

	use \Core\Module;
	use \Core\Response;
	use \Back\Layout\Layout;
	use \Core\Misc\Notify;
	use \Core\Users;
	use \Back\Calculator\Models\TypeSection;
	use \Back\Calculator\Models\Price;
	use \Back\Calculator\Models\SectionMap;
	use \Core\Router;

	include __DIR__.'/../../../vendor/autoload.php';

	class Calculator extends Response implements Module {

		public $href = 'Calculator';

		public function __construct(&$props = []) {}

		public function init($req, $res, $next) {

			$router = Router::init();

			$router->addGet('/', [$this, 'getContent']);

			$router->addPost('/', [$this, 'startParse']);

			$next();
		}

		public function startParse($req) {

			$oPhpExel = \PHPExcel_IOFactory::load($_FILES['parse']['tmp_name']);

			$oSheet     = $oPhpExel->getActiveSheet();
			$iMaxRow    = $oSheet->getHighestRow();
			$iMaxColumn = $oSheet->getHighestColumn();
			$aResult    = [];

			$aSizeMap = [];

			for($column = 'E'; $column <= $iMaxColumn; $column++) {
				$cell = $oSheet->getCell($column . '3');
				$aSizeMap[$column] = $cell->getValue();
			}

			TypeSection::trunctate(false);
			Price::trunctate(false);
			SectionMap::trunctate(false);

			for($row = 1; $row <= $iMaxRow; $row++) {

				for($column = 'A'; $column <= $iMaxColumn; $column++) {

					$cell = $oSheet->getCell($column.$row);
					if(($column == 'C' || $column == 'B') && $row > 3 && ($cell->getValue() != '' && mb_strtolower($cell->getValue()) != 'книга')) {
						$name = $cell->getValue();
						$id = md5(uniqid());

						$typeSectin = new TypeSection('create');
						$price      = new Price('create');
						$typeSectin->id = $id;

						$typeSectin->name = $name;
						$typeSectin->newRecord(true);
						$typeSectin->save();
						$aType = [];
						if(isRowRange($cell)) {
							$aRange = getRowRange($cell);
							$col    = 'D';
							$type   = $oSheet->getCell($col.$aRange[0])->getValue();

							for($c = 'E'; $c <= $iMaxColumn; $c++){

								$var = $oSheet->getCell($c.$aRange[0])->getValue();
								$aType[$type][] = [$aSizeMap[$c], $var];

								$p_id = md5(uniqid());
								$price->id    = $p_id;
								$price->type  = $type;
								$price->size  = $aSizeMap[$c];
								$price->price = $var;
								$price->newRecord(true);
								$price->save();

								$sectionMap = new SectionMap('create');
								$sectionMap->id = md5(uniqid());
								$sectionMap->section_id = $id;
								$sectionMap->price_id = $p_id;
								$sectionMap->save();

							}

							$type = $oSheet->getCell($col.$aRange[1])->getValue();
							for($c = 'E'; $c <= $iMaxColumn; $c++){
								$var = $oSheet->getCell($c.$aRange[1])->getValue();
								$aType[$type][] = [$aSizeMap[$c], $var];
								$p_id = md5(uniqid());
								$price->id    = $p_id;
								$price->type  = $type;
								$price->size  = $aSizeMap[$c];
								$price->price = $var;
								$price->newRecord(true);
								$price->save();

								$sectionMap->id = md5(uniqid());
								$sectionMap->section_id = $id;
								$sectionMap->price_id = $p_id;
								$sectionMap->newRecord(true);
								$sectionMap->save();
							}

							$aResult[$name] = $aType;
						}
						else {
							$type = $oSheet->getCell($col.$row)->getValue();

							for($c = 'E'; $c <= $iMaxColumn; $c++){
								$var = $oSheet->getCell($c.$row)->getValue();
								$aType[$type][] = [$aSizeMap[$c], $var];
								$p_id = md5(uniqid());
								$price->id    = $p_id;
								$price->type  = $type;
								$price->size  = $aSizeMap[$c];
								$price->price = $var;
								$price->newRecord(true);
								$price->save();

								$sectionMap->id = md5(uniqid());
								$sectionMap->section_id = $id;
								$sectionMap->price_id = $p_id;
								$sectionMap->newRecord(true);
								$sectionMap->save();
							}
							$aResult[$name] = $aType;
						}
					}

				}

			}
			$this->back();

		}

		public function getContent() {

			$data = [];

			return $this->render(__DIR__.'/temp/default.tpl', $data);

		}

		public function getSettings($name = '', Array $permitions){ }

	}


	function isRange($cell) {

		$data = $cell->getRangeBoundaries($cell->getMergeRange());
		$result = array_diff($data[0], $data[1]);

		return (!empty($result)) ? true : false;

	}

	function isRowRange($cell) {

		$data = $cell->getRangeBoundaries($cell->getMergeRange());
		$result = array_diff($data[0], $data[1]);

		foreach($result as $value) {
			if(is_numeric($value))
				return true;
		}
		return false;

	}

	function isColumnange($cell) {

		$data = $cell->getRangeBoundaries($cell->getMergeRange());
		$result = array_diff($data[0], $data[1]);

		foreach($result as $value) {
			if(!is_numeric($value))
				return true;
		}
		return false;

	}

	function getRowRange($cell) {

		$data = $cell->getRangeBoundaries($cell->getMergeRange());
		$result = array_diff($data[0], $data[1]);

		foreach($result as $value) {
			if(is_numeric($value))
				return [$data[0][1], $data[1][1]];
		}
		return false;

	}

	function getColumnRange($cell) {

		$data = $cell->getRangeBoundaries($cell->getMergeRange());
		$result = array_diff($data[0], $data[1]);

		foreach($result as $value) {
			if(!is_numeric($value))
				return [$data[0][0], $data[1][0]];
		}
		return false;

	}

	function nextColumn($column) {
		$colNumber = \PHPExcel_Cell::columnIndexFromString($column);
		$colNumber++;
		return \PHPExcel_Cell::stringFromColumnIndex($colNumber);
	}
