<?php 
require('make_secure.php');
require('print_raw_material.php');
require_once './classes/BasicProduct.class.php';

if(!is_object($objBasicProduct)){
	$objBasicProduct = new  BasicProduct();
}

if(!is_object($objMaterial)){
	$objMaterial = new  Material();
}
	//--------- product details--------------
	$product_details = $objBasicProduct->getProductDetails($_POST['url_key']); 
	$new_product_image = '';
	//duplicating product photo
	if (!empty($product_details[0]['product_image'])) {		
	    $product_image = $product_details[0]['product_image'];
	    
	    $ext = pathinfo($product_image, PATHINFO_EXTENSION);
	    $new_product_image = "images_basic/product_images/" . uniqid() . "." . $ext;
	    
	    if (!copy($product_image, $new_product_image)) {
	        error_log("Failed to copy $product_image to $new_product_image");
	    }		
	}
	
	$array = $objBasicProduct->addProductDetails($_SESSION['member_id'], $product_details[0]['manufacturer_id'], $new_product_image, $product_details[0]['brand_name'], $_POST['specification_name'], $product_details[0]['product_code'],$product_details[0]['pack_size'], $product_details[0]['legal_ingredient_declaration']);  
	
	$duplicate_product_id = $array['product_id'];

	//--------Suitability Data ---------
	$suitability_data = $objBasicProduct->getSuitabilityDataByProductID($product_details[0]['id']);
	$objBasicProduct->addSuitabilityData($duplicate_product_id, $suitability_data[0]['data'], $suitability_data[0]['diabetics_reason'], $suitability_data[0]['kosher_diet_reason'], $suitability_data[0]['halal_diet_reason']);

	//--------Nutritional Information ---------
	$nutritional_information = $objBasicProduct->getNutritionalInformation($product_details[0]['id']);
	$objBasicProduct->addNutritionalInformation($duplicate_product_id, $nutritional_information[0]['gfs_onecalc'], $nutritional_information[0]['lnformation_expressed'], $nutritional_information[0]['kcals'], $nutritional_information[0]['kjoules'], $nutritional_information[0]['protein'], $nutritional_information[0]['nitrogen'], $nutritional_information[0]['carbohydrate'], $nutritional_information[0]['sugars'], $nutritional_information[0]['starch'], $nutritional_information[0]['added_sugar'], $nutritional_information[0]['oligosaccharide'], $nutritional_information[0]['nsp'], $nutritional_information[0]['glucose'], $nutritional_information[0]['galactose'], $nutritional_information[0]['fructose'], $nutritional_information[0]['sucrose'], $nutritional_information[0]['lactose'], $nutritional_information[0]['maltose'], $nutritional_information[0]['fat'], $nutritional_information[0]['saturates'], $nutritional_information[0]['monounsaturates'], $nutritional_information[0]['polyunsaturates'], $nutritional_information[0]['trans_fatty_acids'], $nutritional_information[0]['total_salt'], $nutritional_information[0]['added_salt'], $nutritional_information[0]['added_salt_analytical'], $nutritional_information[0]['ash'],  $nutritional_information[0]['diatery_fibre'], $nutritional_information[0]['moisture'], $nutritional_information[0]['alcohol'], $nutritional_information[0]['cis_mono'], $nutritional_information[0]['omega3'], $nutritional_information[0]['omega6'], $nutritional_information[0]['cis_poly'],  $nutritional_information[0]['cholesterol'], $nutritional_information[0]['sodium'], $nutritional_information[0]['calcium'], $nutritional_information[0]['phosphorus'], $nutritional_information[0]['zinc'], $nutritional_information[0]['potassium'], $nutritional_information[0]['magnesium'], $nutritional_information[0]['iron'], $nutritional_information[0]['iodine'], $nutritional_information[0]['chloride'], $nutritional_information[0]['copper'], $nutritional_information[0]['manganese'], $nutritional_information[0]['selenium'], $nutritional_information[0]['vitamin_a'],  $nutritional_information[0]['riboflavin'], $nutritional_information[0]['folic_acid'], $nutritional_information[0]['vitamin_c'], $nutritional_information[0]['thiamine'], $nutritional_information[0]['vitamin_b12'], $nutritional_information[0]['vitamin_d'], $nutritional_information[0]['vitamin_a_ret_eq'], $nutritional_information[0]['retinol'], $nutritional_information[0]['carotene'], $nutritional_information[0]['vitamin_e'], $nutritional_information[0]['vitamin_k'], $nutritional_information[0]['niacin'], $nutritional_information[0]['niacin_total'], $nutritional_information[0]['tryptophan'], $nutritional_information[0]['pantothenic_acid_b5'], $nutritional_information[0]['vitamin_b6'], $nutritional_information[0]['folates_b9'], $nutritional_information[0]['biotin_b7'], $nutritional_information[0]['total_cabohi'], $nutritional_information[0]['gi_estimated'], $nutritional_information[0]['gl'], $nutritional_information[0]['caffeine']);
	
	//----------------Allergen and Intolerance Data-----------
	$allergen_and_intolerance_data = $objBasicProduct->getAllergenAndIntoleranceData($product_details[0]['id']);
	$objBasicProduct->addAllergenAndIntoleranceData($duplicate_product_id,
						    $allergen_and_intolerance_data[0]['aid_1_1_wp'],
						    $allergen_and_intolerance_data[0]['aid_1_1_wme'],
						    $allergen_and_intolerance_data[0]['aid_1_1_hse'],
						    $allergen_and_intolerance_data[0]['aid_1_1_mcsl'],

						    $allergen_and_intolerance_data[0]['aid_1_2_wp'],
						    $allergen_and_intolerance_data[0]['aid_1_2_wme'],
						    $allergen_and_intolerance_data[0]['aid_1_2_hse'],
						    $allergen_and_intolerance_data[0]['aid_1_2_mcsl'],

						    $allergen_and_intolerance_data[0]['aid_1_3_wp'],
						    $allergen_and_intolerance_data[0]['aid_1_3_wme'],
						    $allergen_and_intolerance_data[0]['aid_1_3_hse'],
						    $allergen_and_intolerance_data[0]['aid_1_3_mcsl'],

						    $allergen_and_intolerance_data[0]['aid_1_4_wp'],
						    $allergen_and_intolerance_data[0]['aid_1_4_wme'],
						    $allergen_and_intolerance_data[0]['aid_1_4_hse'],
						    $allergen_and_intolerance_data[0]['aid_1_4_mcsl'],

						    $allergen_and_intolerance_data[0]['aid_1_5_wp'],
						    $allergen_and_intolerance_data[0]['aid_1_5_wme'],
						    $allergen_and_intolerance_data[0]['aid_1_5_hse'],
						    $allergen_and_intolerance_data[0]['aid_1_5_mcsl'],

						    $allergen_and_intolerance_data[0]['aid_1_6_wp'],
						    $allergen_and_intolerance_data[0]['aid_1_6_wme'],
						    $allergen_and_intolerance_data[0]['aid_1_6_hse'],
						    $allergen_and_intolerance_data[0]['aid_1_6_mcsl'],

						    $allergen_and_intolerance_data[0]['aid_1_7_wp'],
						    $allergen_and_intolerance_data[0]['aid_1_7_wme'],
						    $allergen_and_intolerance_data[0]['aid_1_7_hse'],
						    $allergen_and_intolerance_data[0]['aid_1_7_mcsl'],

						    $allergen_and_intolerance_data[0]['aid_1_8_wp'],
						    $allergen_and_intolerance_data[0]['aid_1_8_wme'],
						    $allergen_and_intolerance_data[0]['aid_1_8_hse'],
						    $allergen_and_intolerance_data[0]['aid_1_8_mcsl'],

						    $allergen_and_intolerance_data[0]['aid_1_9_wp'],
						    $allergen_and_intolerance_data[0]['aid_1_9_wme'],
						    $allergen_and_intolerance_data[0]['aid_1_9_hse'],
						    $allergen_and_intolerance_data[0]['aid_1_9_mcsl'],

						    $allergen_and_intolerance_data[0]['aid_1_10_wp'],
						    $allergen_and_intolerance_data[0]['aid_1_10_wme'],
						    $allergen_and_intolerance_data[0]['aid_1_10_hse'],
						    $allergen_and_intolerance_data[0]['aid_1_10_mcsl'],

						    $allergen_and_intolerance_data[0]['aid_1_11_wp'],
						    $allergen_and_intolerance_data[0]['aid_1_11_wme'],
						    $allergen_and_intolerance_data[0]['aid_1_11_hse'],
						    $allergen_and_intolerance_data[0]['aid_1_11_mcsl'],

						    $allergen_and_intolerance_data[0]['aid_1_12_wp'],
						    $allergen_and_intolerance_data[0]['aid_1_12_wme'],
						    $allergen_and_intolerance_data[0]['aid_1_12_hse'],
						    $allergen_and_intolerance_data[0]['aid_1_12_mcsl'],

						    $allergen_and_intolerance_data[0]['aid_1_13_wp'],
						    $allergen_and_intolerance_data[0]['aid_1_13_wme'],
						    $allergen_and_intolerance_data[0]['aid_1_13_hse'],
						    $allergen_and_intolerance_data[0]['aid_1_13_mcsl'],

						    $allergen_and_intolerance_data[0]['aid_1_14_wp'],
						    $allergen_and_intolerance_data[0]['aid_1_14_wme'],
						    $allergen_and_intolerance_data[0]['aid_1_14_hse'],
						    $allergen_and_intolerance_data[0]['aid_1_14_mcsl']
						);

	
	//----------------Storage Conditions----------
	$storage_conditions = $objBasicProduct->getStorageConditions($product_details[0]['id']);
	$objBasicProduct->addStorageConditions($duplicate_product_id, $storage_conditions[0]['distribution'], $storage_conditions[0]['distribution_other'], $storage_conditions[0]['delivery'], $storage_conditions[0]['delivery_other'], $storage_conditions[0]['opened'], $storage_conditions[0]['opened_other'], $storage_conditions[0]['freezing'], $storage_conditions[0]['storage_instructions_after_defrosting']);
	
	$result_temp = $objBasicProduct->addTempRecord($duplicate_product_id);
	
	if($result_temp){
		echo "copy_specification_done";	
	}
	else{
		echo "copy_specification_failed";
	}


?>