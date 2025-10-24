<?php

	namespace Back\Catalog\Parsers;

	use \Core\Db\Qb;
	use \Core\Db\ActiveRecord;
	use \Core\Misc\NewChpu;
	use \Back\Catalog\Models\CatalogCats;
	use \Back\Catalog\Models\CatalogProducts;

	class KnitwearParser{

		const SHEET_NAME = 'трикотаж';
		const SUB = 'f26231942ce6cd800bc591e1f763b50e';
		const START_ROW = 6;
		const CCOLUMN = 1;
		const ARTICLE_COLUMN = 2;
		const SIZES_COLUMN = 3;
		const OPT_PRICE_COLUMN = 4;
		const PRICE_COLUMN = 5;
		const KNITTING_COLUMN = 6;

		public static function parse($file){

			if(!file_exists($file) || !is_file($file))
				throw new \Exception('File not found.');

			$CATS = [];
			$PRODUCTS = [];

			$objPHPExcel = \PHPExcel_IOFactory::load($file);
			$aSheet = $objPHPExcel->getSheetByName(self::SHEET_NAME);

			if(!$aSheet)
				throw new \Exception('Sheet "'.self::SHEET_NAME.'" not found.');

			$lastRow = $aSheet->getHighestRow();

			self::getAll(self::SUB, $CATS, new CatalogCats);
			$in = array_values($CATS);
			$in[] = self::SUB;

			$gen = CatalogProducts::query()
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
				'knitting' => '',
			];

			for($rowIndex = self::START_ROW; $rowIndex <= $lastRow; $rowIndex++){

				$price = $aSheet->getCellByColumnAndRow(self::PRICE_COLUMN, $rowIndex)->getCalculatedValue(); 
				$price = (double)trim($price);

				if(!preg_match('/^\d+$/', $price) || !$price) continue;

				$cat = trim($aSheet->getCellByColumnAndRow(self::CCOLUMN, $rowIndex)->getValue()); 
				$cat = $cat ? $cat : $lastRowData['cat'];

				$knitting = trim($aSheet->getCellByColumnAndRow(self::KNITTING_COLUMN, $rowIndex)->getValue()); 

				$catHash = md5($cat);
				$art = trim($aSheet->getCellByColumnAndRow(self::ARTICLE_COLUMN, $rowIndex)->getValue()); 
				$art = $art ? $art : $lastRowData['art'];
				$size = trim($aSheet->getCellByColumnAndRow(self::SIZES_COLUMN, $rowIndex)->getValue());

				$title = ($cat.' '.$art);

				$productHash = md5($title);

				$lastRowData['cat'] = $cat;
				$lastRowData['knitting'] = $knitting;
				$lastRowData['art'] = $art;

				!isset($DATA[$catHash]) && $DATA[$catHash] = [
					'id' => isset($CATS[$catHash]) ? $CATS[$catHash] : md5(uniqid()),
					'cid' => self::SUB,
					'title' => ($cat),
					'sub' => [],
				];

				$productData = [
					'id' => md5(uniqid()),
					'title' => $title,
					'price' => $price,
					'sizes' => $size ? [$size => ['retail' => $price]] : [],
					'knitting' => $knitting,
				];

				if(isset($DATA[$catHash]['sub'][$productHash])){
					$DATA[$catHash]['sub'][$productHash]['sizes'] = array_merge($DATA[$catHash]['sub'][$productHash]['sizes'], $productData['sizes']);
				}
				else $DATA[$catHash]['sub'][$productHash] = $productData;

			}

			foreach($DATA as $hash => &$catData){

				if(count($catData['sub'])>3){

					if(isset($CATS[$hash]))unset($CATS[$hash]);
					else{

						$bind = [
							'id' => $catData['id'],
							'cid' => $catData['cid'],
							'title' => $catData['title'],
							'hash' => $hash,
						];

						$cat = new CatalogCats('create');
						$cat->bind($bind);
						NewChpu::inject($cat);

						$cat->save();

					}

				}
				else $catData['id'] = self::SUB;

				foreach($catData['sub'] as $productHash => &$productData){

					$productData['sizes'] = serialize($productData['sizes']);

					if(isset($PRODUCTS[$productHash])){

						$bind = [
							'cid' => $catData['id'],
							'title' => $productData['title'],
							'hash' => $productHash,
							'price' => $productData['price'],
							'sizes' => $productData['sizes'],
						];

						$product = CatalogProducts::find(['id' => $PRODUCTS[$productHash]])->get();
						$product->scenario('update');

						$product->bind($bind);
						NewChpu::inject($product, ['cid' => 'category']);

						$product->save();

						unset($PRODUCTS[$productHash]);

					}
					else{

						$bind = [
							'id' => $productData['id'],
							'cid' => $catData['id'],
							'title' => $productData['title'],
							'hash' => $productHash,
							'price' => $productData['price'],
							'sizes' => $productData['sizes'],
						];

						$product = new CatalogProducts('create');
						$product->bind($bind);
						NewChpu::inject($product, ['cid' => 'category']);

						$product->save();

					}

				}

			}

			CatalogCats::query()
				->delete()
				->where([ 'id' => array_values($CATS) ])
				->execute();

			CatalogProducts::query()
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

