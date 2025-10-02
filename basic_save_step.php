<?php 
require('make_secure.php');

require('print_raw_material_basic.php');
require('print_raw_material_incomplete.php');
require('./print_company_information.php');
require_once './classes/BasicProduct.class.php';
require_once './classes/Functions.class.php';
require_once './classes/Payment.class.php';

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
if(!is_object($objPayment)){
	$objPayment = new  Payment();
}
if(!is_object($objManufactureDetails))
{	$objManufactureDetails = new  Manufacturedetails();
}

if($_POST['basic_product_id']){
	$basic_product_id = $_POST['basic_product_id'];
}
else
if($_SESSION['basic_product_id']){
	$basic_product_id = $_SESSION['basic_product_id'];
}

switch($_POST['add_product_step']){

	case 'product_details':
	{
		$basic_product_id = $objBasicProduct->addProductDetails($_SESSION['member_id'], $_SESSION['basic_manufacturer_id'], $_POST['product_image_path'],$_POST['brand_name'], $_POST['product_name'], $_POST['product_code'], $_POST['pack_size'], $_POST['legal_ingredient_declaration']);

		$_SESSION['basic_product_id'] = $basic_product_id['url_key']; //url_key is saved to the session

		if($basic_product_id){
			$objFunctions->addToTempBasic($_SESSION['member_token'], $_SESSION['user_token'], $basic_product_id['product_id'], 'product_details');			
			//print pdf for incomplete specs 
			//$path_incomplete = $objMaterialIncomplete->printPDFIncomplete($basic_product_id['product_id']);
			//$objBasicProduct->saveIncompletePdfPath($path_incomplete,$basic_product_id['product_id']);
				
			echo "product_details_done";
		}
		else
		{
			echo "product_details_failed";
		}
	}break;

	case 'suitability_data':
	{
		$suitability_data = $_POST['suitability_data'];

		$data             = "";

		for($i = 0; $i < count($suitability_data); $i++){
			if($i != count($suitability_data) - 1){
				$data .= $suitability_data[$i]."||";
			}
			else
			{
				$data .= $suitability_data[$i];
			}
		}

		$product_details = $objBasicProduct->getProductDetails($basic_product_id);
		$result          = $objBasicProduct->addSuitabilityData($product_details[0]['id'], $data, $_POST['diabetics_reason'], $_POST['kosher_diet_reason'], $_POST['halal_diet_reason']);

		if($result){
			$objFunctions->addToTempBasic($_SESSION['member_token'], $_SESSION['user_token'], $product_details[0]['id'], 'suitability_data');
			//print pdf for incomplete specs 
			//$path_incomplete = $objMaterialIncomplete->printPDFIncomplete($product_details[0]['id']);
			//$objBasicProduct->saveIncompletePdfPath($path_incomplete,$product_details[0]['id']);

			$all_steps_done = $objFunctions->checkAllStepsDoneBasic($product_details[0]['id']);

			if($all_steps_done){
				echo "suitability_data_done_all";
			}
			else
			{
				echo "suitability_data_done";
			}
		}
		else
		{
			echo "suitability_data_failed";
		}

	}break;


	case 'nutritional_information':
	{
		$product_details = $objBasicProduct->getProductDetails($basic_product_id);

		$result          = $objBasicProduct->addNutritionalInformation($product_details[0]['id'], $_POST['gfs_onecalc'], $_POST['lnformation_expressed'], $_POST['kcals'], $_POST['kjoules'], $_POST['protein'], $_POST['nitrogen'], $_POST['carbohydrate'], $_POST['sugars'], $_POST['starch'], $_POST['added_sugar'], $_POST['oligosaccharide'], $_POST['nsp'], $_POST['glucose'], $_POST['galactose'], $_POST['fructose'], $_POST['sucrose'], $_POST['lactose'], $_POST['maltose'], $_POST['fat'], $_POST['saturates'], $_POST['monounsaturates'], $_POST['polyunsaturates'], $_POST['trans_fatty_acids'], $_POST['total_salt'], $_POST['added_salt'],$_POST['added_salt_analytical'], $_POST['ash'], $_POST['diatery_fibre'], $_POST['moisture'], $_POST['alcohol'], $_POST['cis_mono'], $_POST['omega3'], $_POST['omega6'], $_POST['cis_poly'], $_POST['cholesterol'], $_POST['sodium'],$_POST['calcium'], $_POST['phosphorus'], $_POST['zinc'], $_POST['potassium'], $_POST['magnesium'],$_POST['iron'], $_POST['iodine'], $_POST['chloride'], $_POST['copper'], $_POST['manganese'], $_POST['selenium'], $_POST['vitamin_a'], $_POST['riboflavin'], $_POST['folic_acid'],$_POST['vitamin_c'], $_POST['thiamine'], $_POST['vitamin_b12'],  $_POST['vitamin_d'],  $_POST['vitamin_a_ret_eq'],  $_POST['retinol'],  $_POST['carotene'],  $_POST['vitamin_e'],  $_POST['vitamin_k'],  $_POST['niacin'],  $_POST['niacin_total'],  $_POST['tryptophan'],  $_POST['pantothenic_acid_b5'],  $_POST['vitamin_b6'],  $_POST['folates_b9'],  $_POST['biotin_b7'], $_POST['total_cabohi'], $_POST['gi_estimated'], $_POST['gl'], $_POST['caffeine']);
		
		if($result){
			$objFunctions->addToTempBasic($_SESSION['member_token'], $_SESSION['user_token'], $product_details[0]['id'], 'nutritional_information');
			
			//print pdf for incomplete specs 
			//$path_incomplete = $objMaterialIncomplete->printPDFIncomplete($product_details[0]['id']);
			//$objBasicProduct->saveIncompletePdfPath($path_incomplete,$product_details[0]['id']);

			$all_steps_done = $objFunctions->checkAllStepsDoneBasic($product_details[0]['id']);

			if($all_steps_done){
				echo "nutritional_information_done_all";
			}
			else
			{
				echo "nutritional_information_done";
			}
		}
		else
		{
			echo "nutritional_information_failed";
		}

	}break;

	case 'allergen_and_intolerance_data':
	{
		$product_details = $objBasicProduct->getProductDetails($basic_product_id);
		
		//through compositional step, within products updating. So it should be deleted. If not two rows will be added.
		$del_allergen = $objBasicProduct->deleteAllergenAndIntoleranceData($product_details[0]['id']);

		$result          = $objBasicProduct->addAllergenAndIntoleranceData($product_details[0]['id'], $_POST['aid_1_1_wp'], $_POST['aid_1_1_wme'],$_POST['aid_1_1_hse'],$_POST['aid_1_1_mcsl'], $_POST['aid_1_2_wp'], $_POST['aid_1_2_wme'],$_POST['aid_1_2_hse'], $_POST['aid_1_2_mcsl'], $_POST['aid_1_3_wp'], $_POST['aid_1_3_wme'],$_POST['aid_1_3_hse'], $_POST['aid_1_3_mcsl'], $_POST['aid_1_4_wp'], $_POST['aid_1_4_wme'],$_POST['aid_1_4_hse'], $_POST['aid_1_4_mcsl'], $_POST['aid_1_5_wp'], $_POST['aid_1_5_wme'],$_POST['aid_1_5_hse'], $_POST['aid_1_5_mcsl'], $_POST['aid_1_6_wp'], $_POST['aid_1_6_wme'],$_POST['aid_1_6_hse'], $_POST['aid_1_6_mcsl'], $_POST['aid_1_7_wp'], $_POST['aid_1_7_wme'],$_POST['aid_1_7_hse'],$_POST['aid_1_7_mcsl'], $_POST['aid_1_8_wp'], $_POST['aid_1_8_wme'],$_POST['aid_1_8_hse'], $_POST['aid_1_8_mcsl'], $_POST['aid_1_9_wp'], $_POST['aid_1_9_wme'],$_POST['aid_1_9_hse'], $_POST['aid_1_9_mcsl'], $_POST['aid_1_10_wp'], $_POST['aid_1_10_wme'],$_POST['aid_1_10_hse'], $_POST['aid_1_10_mcsl'], $_POST['aid_1_11_wp'], $_POST['aid_1_11_wme'],$_POST['aid_1_11_hse'], $_POST['aid_1_11_mcsl'], $_POST['aid_1_12_wp'], $_POST['aid_1_12_wme'],$_POST['aid_1_12_hse'], $_POST['aid_1_12_mcsl'], $_POST['aid_1_13_wp'], $_POST['aid_1_13_wme'],$_POST['aid_1_13_hse'], $_POST['aid_1_13_mcsl'], $_POST['aid_1_14_wp'], $_POST['aid_1_14_wme'],$_POST['aid_1_14_hse'], $_POST['aid_1_14_mcsl']);

		if($result){
			$objFunctions->addToTempBasic($_SESSION['member_token'], $_SESSION['user_token'], $product_details[0]['id'], 'allergen_and_intolerance_data');
			
			//print pdf for incomplete specs 
			//$path_incomplete = $objMaterialIncomplete->printPDFIncomplete($product_details[0]['id']);
			//$objBasicProduct->saveIncompletePdfPath($path_incomplete,$product_details[0]['id']);

			$all_steps_done = $objFunctions->checkAllStepsDoneBasic($product_details[0]['id']);

			if($all_steps_done){
				echo "allergen_and_intolerance_data_done_all";
			}
			else
			{
				echo "allergen_and_intolerance_data_done";
			}

		}
		else
		{
			echo "allergen_and_intolerance_data_failed";
		}
	}break;

	case 'storage_conditions':
	{
		$product_details = $objBasicProduct->getProductDetails($basic_product_id);

		$result          = $objBasicProduct->addStorageConditions($product_details[0]['id'], $_POST['distribution'], $_POST['distribution_other'], $_POST['delivery'], $_POST['delivery_other'], $_POST['opened'], $_POST['opened_other'], $_POST['freezing'], $_POST['storage_instructions_after_defrosting']);

		if($result){
			$objFunctions->addToTempBasic($_SESSION['member_token'], $_SESSION['user_token'], $product_details[0]['id'], 'storage_conditions');
			
			//print pdf for incomplete specs 
			//$path_incomplete = $objMaterialIncomplete->printPDFIncomplete($product_details[0]['id']);
			//$objBasicProduct->saveIncompletePdfPath($path_incomplete,$product_details[0]['id']);

			$all_steps_done = $objFunctions->checkAllStepsDoneBasic($product_details[0]['id']);

			if($all_steps_done){
				echo "storage_conditions_done_all";
			}
			else
			{
				echo "storage_conditions_done";
			}
		}
		else
		{
			echo "storage_conditions_failed";
		}

	}break;

	case 'document_version':
	{
		$date             = date_create_from_format('m/j/Y', $_POST['date_of_creation']);
		$date_of_creation = $date->format('Y-m-d');

		$product_details  = $objBasicProduct->getProductDetails($basic_product_id);

		$result           = $objBasicProduct->addFirstVersion($product_details[0]['id'], $date_of_creation, $_POST['u_id']);

		echo $result;

		if($result){
			$objFunctions->addToTempBasic($_SESSION['member_token'], $_SESSION['user_token'], $product_details[0]['id'], 'document_control_and_additional_info');
			
			//print pdf for incomplete specs 
			//$path_incomplete = $objMaterialIncomplete->printPDFIncomplete($product_details[0]['id']);
			//$objBasicProduct->saveIncompletePdfPath($path_incomplete,$product_details[0]['id']);

			$all_steps_done = $objFunctions->checkAllStepsDoneBasic($product_details[0]['id']);

			if($all_steps_done){
				echo "create_new_version_done";
			}
			else
			{
				echo "create_new_version_done";
			}
		}
		else
		{
			echo "create_new_version_failed";
		}

	}break;

	case 'document_control':
	{
		$date             = date_create_from_format('j/m/Y', $_POST['date_of_creation']);
		$date_of_creation = $date->format('Y-m-d');

		if($objPayment->doesUserHaveEnoughCredits($_SESSION['member_token'])){
			$product_details = $objBasicProduct->getProductDetails($basic_product_id);

			$result          = $objBasicProduct->addFirstVersion($product_details[0]['id'], $date_of_creation, $_POST['u_id']);

			if($_POST['additional_info'] != '' || $_POST['document1_path'] != '' || $_POST['document2_path'] != '' || $_POST['document3_path'] != '' || $_POST['document4_path'] != '' || $_POST['document5_path'] != '' || $_POST['document6_path'] != '' || $_POST['document7_path'] != '' || $_POST['document8_path'] != '' || $_POST['document9_path'] != '' || $_POST['document10_path'] != ''){				
			$a=	$objBasicProduct->addAdditionalInfo($product_details[0]['id'], $_POST['additional_info'], $_POST['document1_path'], $_POST['document2_path'], $_POST['document3_path'], $_POST['document4_path'], $_POST['document5_path'], $_POST['document6_path'], $_POST['document7_path'], $_POST['document8_path'], $_POST['document9_path'], $_POST['document10_path'], $_POST['document1_name'], $_POST['document2_name'], $_POST['document3_name'], $_POST['document4_name'], $_POST['document5_name'], $_POST['document6_name'], $_POST['document7_name'], $_POST['document8_name'], $_POST['document9_name'], $_POST['document10_name']);
			}

			if($result){
				$objFunctions->addToTempBasic($_SESSION['member_token'], $_SESSION['user_token'], $product_details[0]['id'], 'document_control_and_additional_info');
				
				//print pdf for incomplete specs 
				//$path_incomplete = $objMaterialIncomplete->printPDFIncomplete($product_details[0]['id']);
				//$objBasicProduct->saveIncompletePdfPath($path_incomplete,$product_details[0]['id']);

				$all_steps_done = $objFunctions->checkAllStepsDoneBasic($product_details[0]['id']);

				if($all_steps_done){
					$path = $objMaterialBasic->printPDF($product_details[0]['id']);
					$objBasicProduct->savePdfPath($path,$product_details[0]['id'], 1);
					
					$objFunctions->updateAllStepsDoneBasic($product_details[0]['id']);
					$objBasicProduct->saveGFSNumber($_SESSION['member_id'], $product_details[0]['id']);
					
					echo "create_new_version_done";
				}
				else
				{
					echo "not_completed";
				}
			}
			else
			{
				echo "create_new_version_failed";
			}
		}
		else
		{
			echo "no_credits";
		}

	} break;
	
}
?>