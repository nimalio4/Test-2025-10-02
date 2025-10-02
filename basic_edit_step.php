<?php require('make_secure.php');

require('print_raw_material_basic.php');
require('print_raw_material_incomplete.php');
require_once './classes/BasicProduct.class.php';
require_once './classes/Functions.class.php';

require_once './classes/Product.class.php';

if(!is_object($objProduct)){
	$objProduct = new  Product();
}
if(!is_object($objBasicProduct)){
	$objBasicProduct = new  BasicProduct();
}

if(!is_object($objFunctions)){	
	$objFunctions = new  Functions();
}

if(!is_object($objMaterialBasic)){
	$objMaterialBasic = new  MaterialBasic();
}

if(!is_object($objMaterialIncomplete)){
	$objMaterialIncomplete = new  MaterialIncomplete();
}
switch($_POST['edit_product_step'])
{
	case 'manufacturer_details':
	{
		$product_details = $objBasicProduct->getProductDetails($_POST['basic_product_id']);
		if($_POST['manufacturer_id'] != '' && ($product_details[0]['manufacturer_id'] != $_POST['manufacturer_id']))
		{
			$result     = $objBasicProduct->updateManufacturerInProduct($_POST['manufacturer_id'], $product_details[0]['id']);

			if (!(empty($product_details[0]['gfs_number'])))
			{
				$path 		= $objMaterialBasic->printPDF($product_details[0]['id']);
				$version    = $objBasicProduct->getLatestVersion($product_details[0]['id']);
				$objBasicProduct->savePdfPath($path, $product_details[0]['id'], $version);
			}
			/*if(empty($product_details[0]['gfs_number'])){
				//print pdf for incomplete specs 
				$path_incomplete = $objMaterialIncomplete->printPDFIncomplete($product_details[0]['id']);
				$objBasicProduct->saveIncompletePdfPath($path_incomplete,$product_details[0]['id']);
			}*/

			//$objBasicProduct->updateProductStatusToZero($product_details[0]['id']);//added 2017 / 25 / 04
		
			if($result)
			echo "update_manufacturer_done";
			else
			echo "update_manufacturer_failed";
		}
		else
		{
			echo "no_changes";
		}

	}break;

	case 'product_details':
	{				
		$result          = $objBasicProduct->editProductDetails($_POST['basic_product_id'], $_POST['product_image_path'],  $_POST['brand_name'], $_POST['product_name'], $_POST['product_code'], $_POST['pack_size'], $_POST['legal_ingredient_declaration']);

		$product_details = $objBasicProduct->getProductDetails($_POST['basic_product_id']);

		//pdf file also should be updated
		if (!(empty($product_details[0]['gfs_number'])))
		{
			$path = $objMaterialBasic->printPDF($product_details[0]['id']);
			$version         = $objBasicProduct->getLatestVersion($product_details[0]['id']);
			$objBasicProduct->savePdfPath($path, $product_details[0]['id'], $version);
		}
		/*if(empty($product_details[0]['gfs_number'])){
			//print pdf for incomplete specs 
			$path_incomplete = $objMaterialIncomplete->printPDFIncomplete($product_details[0]['id']);
			$objProduct->saveIncompletePdfPath($path_incomplete,$product_details[0]['id']);
		}*/

		//$objProduct->updateProductStatusToZero($product_details[0]['id']);//added 2017 / 25 / 04
		
		if($result)
		{
			echo "edit_product_details_done";
		}
		else
		{
			echo "edit_product_details_failed";
		}
	}break;

	case 'suitability_data':
	{
		$suitability_data = $_POST['suitability_data'];

		$data             = "";

		for($i = 0; $i < count($suitability_data); $i++)
		{
			if($i != count($suitability_data) - 1)
			{
				$data .= $suitability_data[$i]."||";
			}
			else
			{
				$data .= $suitability_data[$i];
			}
		}

		$product_details       = $objBasicProduct->getProductDetails($_POST['basic_product_id']);
		$result                = $objBasicProduct->editSuitabilityData($product_details[0]['id'], $data, $_POST['diabetics_reason'], $_POST['kosher_diet_reason'], $_POST['halal_diet_reason']);
		//$objProduct->updateProductStatusToZero($product_details[0]['id']);//added 2017 / 25 / 04
		
			if (!(empty($product_details[0]['gfs_number'])))
			{
				$path = $objMaterialBasic->printPDF($product_details[0]['id']);
				$version         = $objBasicProduct->getLatestVersion($product_details[0]['id']);
				$objBasicProduct->savePdfPath($path, $product_details[0]['id'], $version);
			}
			
			/*if(empty($product_details[0]['gfs_number'])){
				//print pdf for incomplete specs 
				$path_incomplete = $objMaterialIncomplete->printPDFIncomplete($product_details[0]['id']);
				$objProduct->saveIncompletePdfPath($path_incomplete,$product_details[0]['id']);
			}*/	
		if($result)
		{
			echo "edit_suitability_data_done";
		}
		else
		{
			echo "edit_suitability_data_failed";
		}

	}break;


	case 'nutritional_information':
	{
		$product_details       = $objBasicProduct->getProductDetails($_POST['basic_product_id']);

		$result                = $objBasicProduct->editNutritionalInformation($product_details[0]['id'], $_POST['gfs_onecalc'], $_POST['lnformation_expressed'], $_POST['kcals'], $_POST['kjoules'], $_POST['protein'], $_POST['nitrogen'], $_POST['carbohydrate'], $_POST['sugars'], $_POST['starch'], $_POST['added_sugar'], $_POST['oligosaccharide'], $_POST['nsp'], $_POST['glucose'], $_POST['galactose'], $_POST['fructose'], $_POST['sucrose'], $_POST['lactose'], $_POST['maltose'], $_POST['fat'], $_POST['saturates'], $_POST['monounsaturates'], $_POST['polyunsaturates'], $_POST['trans_fatty_acids'], $_POST['total_salt'], $_POST['added_salt'],$_POST['added_salt_analytical'], $_POST['ash'], $_POST['diatery_fibre'], $_POST['moisture'], $_POST['alcohol'], $_POST['cis_mono'], $_POST['omega3'], $_POST['omega6'], $_POST['cis_poly'], $_POST['cholesterol'], $_POST['sodium'],$_POST['calcium'], $_POST['phosphorus'], $_POST['zinc'], $_POST['potassium'], $_POST['magnesium'],$_POST['iron'], $_POST['iodine'], $_POST['chloride'], $_POST['copper'], $_POST['manganese'], $_POST['selenium'], $_POST['vitamin_a'], $_POST['riboflavin'], $_POST['folic_acid'],$_POST['vitamin_c'], $_POST['thiamine'], $_POST['vitamin_b12'],  $_POST['vitamin_d'],  $_POST['vitamin_a_ret_eq'],  $_POST['retinol'],  $_POST['carotene'],  $_POST['vitamin_e'],  $_POST['vitamin_k'],  $_POST['niacin'],  $_POST['niacin_total'],  $_POST['tryptophan'],  $_POST['pantothenic_acid_b5'],  $_POST['vitamin_b6'],  $_POST['folates_b9'],  $_POST['biotin_b7'], $_POST['total_cabohi'], $_POST['gi_estimated'], $_POST['gl'], $_POST['caffeine']);
		
		//$objProduct->updateProductStatusToZero($product_details[0]['id']);//added 2017 / 25 / 04
		
			if (!(empty($product_details[0]['gfs_number'])))
			{
				$path = $objMaterialBasic->printPDF($product_details[0]['id']);
				$version         = $objBasicProduct->getLatestVersion($product_details[0]['id']);
				$objBasicProduct->savePdfPath($path, $product_details[0]['id'], $version);
			}
			
			/*if(empty($product_details[0]['gfs_number'])){
				//print pdf for incomplete specs 
				$path_incomplete = $objMaterialIncomplete->printPDFIncomplete($product_details[0]['id']);
				$objProduct->saveIncompletePdfPath($path_incomplete,$product_details[0]['id']);
			}*/
		
		if($result)
		{
			echo "nutritional_information_done";
		}
		else
		{
			echo "nutritional_information_failed";
		}
	}break;

	case 'allergen_and_intolerance_data':
	{
		$product_details       = $objBasicProduct->getProductDetails($_POST['basic_product_id']);

		$result                = $objBasicProduct->editAllergenAndIntoleranceData($product_details[0]['id'], $_POST['aid_1_1_wp'], $_POST['aid_1_1_wme'], $_POST['aid_1_1_hse'], $_POST['aid_1_1_mcsl'], $_POST['aid_1_2_wp'], $_POST['aid_1_2_wme'], $_POST['aid_1_2_hse'], $_POST['aid_1_2_mcsl'], $_POST['aid_1_3_wp'], $_POST['aid_1_3_wme'], $_POST['aid_1_3_hse'], $_POST['aid_1_3_mcsl'], $_POST['aid_1_4_wp'], $_POST['aid_1_4_wme'], $_POST['aid_1_4_hse'], $_POST['aid_1_4_mcsl'], $_POST['aid_1_5_wp'], $_POST['aid_1_5_wme'], $_POST['aid_1_5_hse'], $_POST['aid_1_5_mcsl'], $_POST['aid_1_6_wp'], $_POST['aid_1_6_wme'], $_POST['aid_1_6_hse'], $_POST['aid_1_6_mcsl'], $_POST['aid_1_7_wp'], $_POST['aid_1_7_wme'], $_POST['aid_1_7_hse'], $_POST['aid_1_7_mcsl'], $_POST['aid_1_8_wp'], $_POST['aid_1_8_wme'], $_POST['aid_1_8_hse'], $_POST['aid_1_8_mcsl'], $_POST['aid_1_9_wp'], $_POST['aid_1_9_wme'], $_POST['aid_1_9_hse'], $_POST['aid_1_9_mcsl'], $_POST['aid_1_10_wp'], $_POST['aid_1_10_wme'], $_POST['aid_1_10_hse'], $_POST['aid_1_10_mcsl'], $_POST['aid_1_11_wp'], $_POST['aid_1_11_wme'], $_POST['aid_1_11_hse'], $_POST['aid_1_11_mcsl'], $_POST['aid_1_12_wp'], $_POST['aid_1_12_wme'], $_POST['aid_1_12_hse'], $_POST['aid_1_12_mcsl'], $_POST['aid_1_13_wp'], $_POST['aid_1_13_wme'], $_POST['aid_1_13_hse'], $_POST['aid_1_13_mcsl'], $_POST['aid_1_14_wp'], $_POST['aid_1_14_wme'], $_POST['aid_1_14_hse'], $_POST['aid_1_14_mcsl'], $_POST['aid_2_1'], $_POST['aid_2_2'], $_POST['aid_2_3'], $_POST['aid_2_4'], $_POST['aid_2_5'], $_POST['aid_2_6'], $_POST['aid_2_7'], $_POST['aid_2_8'], $_POST['aid_2_9'],$_POST['aid_2_10'], $_POST['aid_3_1'], $_POST['aid_3_2'], $_POST['aid_3_3'], $_POST['aid_3_4'], $_POST['aid_3_5'], $_POST['aid_3_6'], $_POST['aid_3_7'], $_POST['aid_4_1'], $_POST['aid_4_2'], $_POST['aid_4_3'], $_POST['aid_4_4'], $_POST['aid_4_5'], $_POST['aid_4_6'], $_POST['aid_4_7'], $_POST['aid_4_8'], $_POST['aid_4_9'], $_POST['aid_4_10'], $_POST['aid_4_11'], $_POST['aid_4_12'], $_POST['aid_4_13'], $_POST['aid_5_1'], $_POST['aid_5_2'], $_POST['aid_5_3'], $_POST['aid_5_4'], $_POST['aid_5_5'], $_POST['aid_5_6'], $_POST['aid_5_7'], $_POST['aid_5_8'], $_POST['aid_5_9'], $_POST['aid_5_10'], $_POST['aid_5_11'], $_POST['aid_5_12'], $_POST['aid_5_13'], $_POST['aid_5_14'], $_POST['aid_5_15'], $_POST['aid_5_16'], $_POST['aid_5_17'], $_POST['aid_5_18'], $_POST['aid_5_19'], $_POST['aid_5_20'], $_POST['aid_5_21'], $_POST['aid_5_22'], $_POST['aid_5_23'], $_POST['aid_5_24'], $_POST['aid_6_1'], $_POST['aid_6_2'], $_POST['aid_6_3'], $_POST['aid_6_4'], $_POST['aid_7_1'], $_POST['aid_7_2'], $_POST['aid_7_3'], $_POST['aid_7_4'], $_POST['aid_7_5'], $_POST['aid_7_6'], $_POST['aid_7_7'], $_POST['aid_7_8'], $_POST['aid_7_9'], $_POST['aid_7_10'], $_POST['aid_7_11'], $_POST['aid_8_1'], $_POST['aid_8_2'], $_POST['aid_8_3'], $_POST['aid_8_4'], $_POST['aid_8_5'], $_POST['aid_8_6'], $_POST['aid_8_7'], $_POST['aid_8_8'], $_POST['aid_9_1'], $_POST['aid_9_2'], $_POST['aid_9_3'], $_POST['aid_9_4'], $_POST['aid_9_5'], $_POST['allergen_intolence_comment']);
		
		//$objProduct->updateProductStatusToZero($product_details[0]['id']);//added 2017 / 25 / 04
		
		if (!(empty($product_details[0]['gfs_number'])))
			{
				$path = $objMaterialBasic->printPDF($product_details[0]['id']);
				$version         = $objBasicProduct->getLatestVersion($product_details[0]['id']);
				$objBasicProduct->savePdfPath($path, $product_details[0]['id'], $version);
			}
			
			/*if(empty($product_details[0]['gfs_number'])){
				//print pdf for incomplete specs 
				$path_incomplete = $objMaterialIncomplete->printPDFIncomplete($product_details[0]['id']);
				$objProduct->saveIncompletePdfPath($path_incomplete,$product_details[0]['id']);
			}*/
	
		if($result)
		{
			echo "edit_allergen_and_intolerance_data_done";
		}
		else
		{
			echo "edit_allergen_and_intolerance_data_failed";
		}

	}break;

	case 'storage_conditions':
	{
		$product_details       = $objBasicProduct->getProductDetails($_POST['basic_product_id']);

		$result                = $objBasicProduct->editStorageConditions($product_details[0]['id'], $_POST['distribution'], $_POST['distribution_other'], $_POST['delivery'], $_POST['delivery_other'], $_POST['opened'], $_POST['opened_other'], $_POST['freezing'], $_POST['storage_instructions_after_defrosting']);
		
		//$objProduct->updateProductStatusToZero($product_details[0]['id']);//added 2017 / 25 / 04
		
		if (!(empty($product_details[0]['gfs_number'])))
			{
				$path = $objMaterialBasic->printPDF($product_details[0]['id']);
				$version         = $objBasicProduct->getLatestVersion($product_details[0]['id']);
				$objBasicProduct->savePdfPath($path, $product_details[0]['id'], $version);
			}
			
			/*if(empty($product_details[0]['gfs_number'])){
				//print pdf for incomplete specs 
				$path_incomplete = $objMaterialIncomplete->printPDFIncomplete($product_details[0]['id']);
				$objProduct->saveIncompletePdfPath($path_incomplete,$product_details[0]['id']);
			}*/
			
	if($result)
		{
			echo "edit_storage_conditions_done";
		}
		else
		{
			echo "edit_storage_conditions_failed";
		}

	}break;
	
	case 'document_version':
	{
		//if adding new version - So editable id should be null
		if(empty($_POST['id'])){
		$product_details = $objBasicProduct->getProductDetails($_POST['basic_product_id']);
		$version         = $objBasicProduct->getLatestVersion($product_details[0]['id']);
		$version += 1;

		$date             = date_create_from_format('j/m/Y', $_POST['date_of_creation']);
		$date_of_creation = $date->format('Y-m-d');

		$result           = $objBasicProduct->addNewVersion($product_details[0]['id'], $version, $date_of_creation, $_POST['u_id'], $_POST['amendment_made'], $_POST['reason_for_change']);

		if($result){			
			$path = $objMaterialBasic->printPDF($product_details[0]['id']);
			$objBasicProduct->savePdfPath($path, $product_details[0]['id'], $version);
			
			//$objBasicProduct->updateProductStatus($product_details[0]['id']);
						
			echo 'version_done';
		}
		else
		{
			echo 'version_failed';
		}
	}
	//if amendment editing , editable id should be set
	if(!empty($_POST['id'])){		
		$result           = $objBasicProduct->updateAmendmentAndReason($_POST['id'], $_POST['amendment_made'], $_POST['reason_for_change']);
		
		if($result){
			echo 'ammendment_update_done';
			}
	}
	
	}break;

	case 'document_review':
	{
		$version_list_value = $_POST['version_list'];

		$product_details    = $objBasicProduct->getProductDetails($_POST['basic_product_id']);
		$version            = $objBasicProduct->getLatestVersion($product_details[0]['id']);

		$date               = date_create_from_format('m/j/Y', $_POST['review_date']);
		$date_of_creation   = $date->format('Y-m-d');

		$result             = $objBasicProduct->addDocumentReview($product_details[0]['id'], $version_list_value, $date_of_creation, $_POST['review_date'], $_POST['u_id']);
		if($result){
			echo $version;
		}
		else
		{
			echo 0;
		}
	}break;

//in document_control_and_additional_info step
	case 'additional_data':
	{
		$product_details = $objBasicProduct->getProductDetails($_POST['basic_product_id']);
		$getReview       = $objBasicProduct->retrieveAdditionalInfo($product_details[0]['id']);
		if($getReview != '')
		{
			$result = $objBasicProduct->updateAdditionalInfo($product_details[0]['id'], $_POST['additional_info'], $_POST['document1_path'], $_POST['document2_path'], $_POST['document3_path'], $_POST['document4_path'], $_POST['document5_path'], $_POST['document6_path'], $_POST['document7_path'], $_POST['document8_path'], $_POST['document9_path'], $_POST['document10_path'], $_POST['document1_name'], $_POST['document2_name'], $_POST['document3_name'], $_POST['document4_name'], $_POST['document5_name'], $_POST['document6_name'], $_POST['document7_name'], $_POST['document8_name'], $_POST['document9_name'], $_POST['document10_name']);
		}
		else
		{
			$result = $objBasicProduct->addAdditionalInfo($product_details[0]['id'], $_POST['additional_info'], $_POST['document1_path'], $_POST['document2_path'], $_POST['document3_path'], $_POST['document4_path'], $_POST['document5_path'], $_POST['document6_path'], $_POST['document7_path'], $_POST['document8_path'], $_POST['document9_path'], $_POST['document10_path'], $_POST['document1_name'], $_POST['document2_name'], $_POST['document3_name'], $_POST['document4_name'], $_POST['document5_name'], $_POST['document6_name'], $_POST['document7_name'], $_POST['document8_name'], $_POST['document9_name'], $_POST['document10_name']);
		}

		if($result)
		{
			echo 1;
		}
		else
		{
			echo 0;
		}
	}break;


}
?>