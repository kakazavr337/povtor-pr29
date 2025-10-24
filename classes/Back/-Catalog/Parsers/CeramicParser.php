<?php

	namespace Back\Catalog\Parsers;

	use \Core\Db\Qb;
	use \Core\Db\ActiveRecord;
	use \Core\Misc\NewChpu;
	use \Back\Catalog\Models\CatalogCats;
	use \Back\Catalog\Models\CatalogProducts;

	class CeramicParser {

		const SHEET_NAME = 'керамика';
		const SUB = '8ec5f2a17e9f7201c3d0c477953de19d';
		const STARTROW = 6;
		const CCOLUMN = 1;
		const ARTICLECOLUMN = 2;
		const OPTPRICECOLUMN = 3;
		const PRICECOLUMN = 4;

		public static function parse($file = null){

			if(!file_exists($file) || !is_file($file))
				throw new \Exception('File not found.');

			$objPHPExcel = \PHPExcel_IOFactory::load($file);
			$aSheet = $objPHPExcel->getSheetByName(self::SHEET_NAME);

			if(!$aSheet)
				throw new \Exception('Sheet "'.self::SHEET_NAME.'" not found.');

			$lastRow = $aSheet->getHighestRow();

			$CATS = [];
			$PRODUCTS = [];
			$DATA = [];

			self::getAll(self::SUB, $CATS, new CatalogProducts);

			$in = array_values($CATS);
			$in[] = self::SUB;

			$gen = catalogProducts::query()
				->select()
				->where(['cid' => $in])
				->genAll();

			foreach($gen as $data){
				$PRODUCTS[$data['hash']] = $data['id'];
			}


			$DATA = [];

			$lastRowData = [
				'cat' => '',
				'art' => '',
			];

			for($rowIndex = self::STARTROW; $rowIndex <= $lastRow; $rowIndex++){

				$price = $aSheet->getCellByColumnAndRow(self::PRICECOLUMN, $rowIndex)->getCalculatedValue(); 
				$price = (double)trim($price);
				if(!preg_match('/^\d+$/', $price) || !$price) continue;

				$priceOpt = $aSheet->getCellByColumnAndRow(self::OPTPRICECOLUMN, $rowIndex)->getCalculatedValue(); 
				$priceOpt = (double)trim($priceOpt);
				if(!preg_match('/^\d+$/', $priceOpt)) continue;

				$cat = trim($aSheet->getCellByColumnAndRow(self::CCOLUMN, $rowIndex)->getValue()); 
				$cat = $cat ? $cat : $lastRowData['cat'];

				$catHash = md5($cat);
				$art = trim($aSheet->getCellByColumnAndRow(self::ARTICLECOLUMN, $rowIndex)->getValue()); 
				$art = $art ? $art : $lastRowData['art'];

				$title = ($cat.' '.$art);
				/* $title = htmlspecialchars($cat.' '.$art); */

				$productHash = md5($title);

				$lastRowData['cat'] = $cat;
				$lastRowData['art'] = $art;

				$DATA[$productHash] = [
					'id' => md5(uniqid()),
					'cid' => self::SUB,
					'title' => $title,
					'price' => $price,
					'priceOpt' => $priceOpt,
				];

			}

			foreach($DATA as $productHash => &$productData){

				if(isset($PRODUCTS[$productHash])){

					$temp = [
						'cid' => $productData['cid'],
						'title' => $productData['title'],
						'hash' => $productHash,
						'price' => $productData['price'],
						'priceOpt' => $productData['priceOpt'],
					];

					$product = CatalogProducts::find(['id' => $PRODUCTS[$productHash]])->get();
					$product->scenario('update');
					$product->bind($temp);
					NewChpu::inject($product);

					$product->save();

					unset($PRODUCTS[$productHash]);

				}
				else{

					$temp = [
						'id' => $productData['id'],
						'cid' => $productData['cid'],
						'title' => $productData['title'],
						'hash' => $productHash,
						'price' => $productData['price'],
						'priceOpt' => $productData['priceOpt'],
					];

					$product = new CatalogProducts('create');
					$product->bind($temp);
					NewChpu::inject($product, ['cid' => 'category']);

					$product->save();

				}

			}

			catalogProducts::query()
				->delete()
				->where([ 'id' => array_values($PRODUCTS) ])
				->execute();

		}

		protected static function getAll($cid, &$data, ActiveRecord $ar){

			$result = $ar::query()
				->select()
				->where(['cid' => $cid])
				->genAll();

			foreach($result as $f){
				$data[$f['hash']] = $f['id'];
				self::getAll($f['id'], $data, $ar);
			}

		}

	}
