<?php

	namespace Back\Catalog\Parsers;

	use \Core\Db\Qb;
	use \Core\Db\ActiveRecord;
	use \Core\Misc\NewChpu;
	use \Back\Catalog\Models\CatalogCats;
	use \Back\Catalog\Models\CatalogProducts;

	class TreeParser{

		const SHEET_NAME = 'дерево';
		const SUB = '62bc3ea1629a5d2933c4c2fe8b88a350';
		const START_ROW = 6;
		const CCOLUMN = 1;
		const ARTICLE_COLUMN = 2;
		const SIZES_COLUMN = 3;
		const OPT_PRICE_COLUMN = 4;
		const PRICE_COLUMN = 5;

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

		public static function parse($file) {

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
			];


			for($rowIndex = self::START_ROW; $rowIndex <= $lastRow; $rowIndex++){

				$price = $aSheet->getCellByColumnAndRow(self::PRICE_COLUMN, $rowIndex)->getCalculatedValue(); 
				$price = (double)trim($price);
				if(!preg_match('/^\d+$/', $price) || !$price) continue;

				$priceOpt = $aSheet->getCellByColumnAndRow(self::OPT_PRICE_COLUMN, $rowIndex)->getCalculatedValue(); 
				$priceOpt = (double)trim($priceOpt);
				if(!preg_match('/^\d+$/', $priceOpt)) continue;

				$cat = trim($aSheet->getCellByColumnAndRow(self::CCOLUMN, $rowIndex)->getValue()); 
				$cat = $cat ? $cat : $lastRowData['cat'];

				$catHash = md5($cat);
				$art = trim($aSheet->getCellByColumnAndRow(self::ARTICLE_COLUMN, $rowIndex)->getValue()); 
				$art = $art ? $art : $lastRowData['art'];
				$sizes = trim($aSheet->getCellByColumnAndRow(self::SIZES_COLUMN, $rowIndex)->getValue());
				$sizes = explode(',', $sizes);

				if(isset($sizes[1]))
					$title = $cat.' '.$art.' '.trim(implode(',',(array_slice($sizes, 1))));
				elseif($sizes && !preg_match('/\d/', $sizes[0])){
					$title = $cat.' '.$art.' '.trim($sizes[0]);
					unset($sizes[0]);
				}
				else $title = $cat.' '.$art;

				/* $title = htmlspecialchars($title); */

				$sizes = array_slice($sizes, 0, 1);
				$prices = array_fill(0, count($sizes), ['wholesale' => $priceOpt, 'retail' => $price]);
				$sizes = serialize(array_combine($sizes, $prices));

				$productHash = md5($title);

				$lastRowData['cat'] = $cat;
				$lastRowData['art'] = $art;

				if(!isset($DATA[$catHash])){

					$DATA[$catHash] = [
						'id' => isset($CATS[$catHash]) ? $CATS[$catHash] : md5(uniqid()),
						'cid' => self::SUB,
						'title' => $cat,
						'sub' => [],
					];

				}

				$DATA[$catHash]['sub'][$productHash] = [
					'id' => md5(uniqid()),
					'title' => $title,
					'price' => $price,
					'sizes' => $sizes,
				];

			}

			/* print_r($DATA); */

			foreach($DATA as $hash => &$catData){

				if(count($catData['sub'])>3){

					if(isset($CATS[$hash])) unset($CATS[$hash]);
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
				else{ $catData['id'] = self::SUB; }


				foreach($catData['sub'] as $productHash => &$productData){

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

						/* echo $product->chpu."<br>"; */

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

						echo $product->chpu."<br>";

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
	
	}

