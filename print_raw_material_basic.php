<?php
class MaterialBasic
{
	private $objBasicProduct;
	private $objProduct;
	private $objUser;

	function __construct()
	{
		require_once('./classes/Product.class.php');
		require_once('./classes/BasicProduct.class.php');
		require_once('./classes/User.class.php');

		if(!is_object($this->objBasicProduct)){
			$this->objBasicProduct = new  BasicProduct();
		}
		
		if(!is_object($this->objProduct)){
			$this->objProduct = new  Product();
		}

		if(!is_object($this->objUser)){
			$this->objUser = new  User();
		}
	}

	public function printPDF($product_id,$isLockTask)
	{
		$gfs_number 				= $this->objBasicProduct->generateGFSNumber($_SESSION['member_id'], $product_id);
		
		$pro_details                = $this->objBasicProduct->getProductByID($product_id);
		
		$manufacturer_details       = $this->objProduct->getCompanyDetails($pro_details[0]['manufacturer_id']);
		$site_allergen_data         = $this->objProduct->getAllergensHandledOnSite($pro_details[0]['manufacturer_id']);  
		
		$suitability                = $this->objBasicProduct->getSuitabilityDataByProductID($product_id);
		$suitable                   = $suitability[0]['data'];
		$suitability_data           = explode('||', $suitable);

		$nutritional_information    = $this->objBasicProduct->getNutritionalInformation($product_id);

		$allergen_data              = $this->objBasicProduct->getAllergenAndIntoleranceData($product_id);
		
		//Storage Conditions
		$storage_conditions         = $this->objBasicProduct->getStorageConditions($product_id);
		
		//Document Control
		$document_control_version_table	= $this->objBasicProduct->retrieveVersionHistory($product_id); 
		
		$t    = 0;
		$text = '';
		$reason;
		for($i = 0; $i < count($suitability_data); $i++){
			if($suitability_data[$i]=='Diabetics'){$reason=' - <b>[Reason - '.$suitability[0]['diabetics_reason'].']</b>';}
			else if($suitability_data[$i]=='Kosher Diet'){$reason=' - <b>[Reason - '.$suitability[0]['kosher_diet_reason'].']</b>';}
			else if($suitability_data[$i]=='Halal Diet'){$reason=' - <b>[Reason - '.$suitability[0]['halal_diet_reason'].']</b>';}
			else{$reason='';}
												
			if($i == $t)
			{
				$text .= '<tr>
				<td style="padding-left: 10px;">'.$suitability_data[$i].$reason.'</td>
				</tr>';
				$t += 2;
			}
			else
			{
				$text .= '<tr bgcolor="#ebebeb">
				<td style="padding-left: 10px;">'.$suitability_data[$i].$reason.'</td>
				</tr>';
			}
		}

		//getting unsuitability list
		$unsutable = array();
		in_array("Vegetarians", $suitability_data) ? '_' : array_push($unsutable,'Vegetarians');
		in_array("Ovo-Lacto Vegetarians", $suitability_data) ? '_' : array_push($unsutable,'Ovo-Lacto Vegetarians');
		in_array("Lacto Vegetarians", $suitability_data) ? '_' : array_push($unsutable,'Lacto Vegetarians');
		in_array("Pescatarian", $suitability_data) ? '_' : array_push($unsutable,'Pescatarian');
		in_array("Vegans", $suitability_data) ? '_' : array_push($unsutable,'Vegans');
		in_array("Diabetics", $suitability_data) ? '_' : array_push($unsutable,'Diabetics');
		in_array("Kosher Diet", $suitability_data) ? '_' : array_push($unsutable,'Kosher Diet');
		in_array("Halal Diet", $suitability_data) ? '_' : array_push($unsutable,'Halal Diet');
		in_array("Coeliacs", $suitability_data) ? '_' : array_push($unsutable,'Coeliacs');
		in_array("People with Egg Allergies", $suitability_data) ? '_' : array_push($unsutable,'People with Egg Allergies');
		in_array("People with Milk Allergies", $suitability_data) ? '_' : array_push($unsutable,'People with Milk Allergies');
		in_array("People with Soya Allergies", $suitability_data) ? '_' : array_push($unsutable,'People with Soya Allergies');
		in_array("People with Peanut Allergies", $suitability_data) ? '_' : array_push($unsutable,'People with Peanut Allergies');
		in_array("People with Nut Allergies", $suitability_data) ? '_' : array_push($unsutable,'People with Nut Allergies');
		in_array("People with Sesame Allergies", $suitability_data) ? '_' : array_push($unsutable,'People with Sesame Allergies');
		in_array("People with Wheat Allergies", $suitability_data) ? '_' : array_push($unsutable,'People with Wheat Allergies');
		in_array("People with Fish Allergies", $suitability_data) ? '_' : array_push($unsutable,'People with Fish Allergies');
		in_array("People with Lupin Allergies", $suitability_data) ? '_' : array_push($unsutable,'People with Lupin Allergies');
		in_array("People with Mollusc Allergies", $suitability_data) ? '_' : array_push($unsutable,'People with Mollusc Allergies');
		in_array("People with Crustacean Allergies", $suitability_data) ? '_' : array_push($unsutable,'People with Crustacean Allergies');
		in_array("People with Celery Allergies", $suitability_data) ? '_' : array_push($unsutable,'People with Celery Allergies');
		in_array("People with Mustard Allergies", $suitability_data) ? '_' : array_push($unsutable,'People with Mustard Allergies');
		in_array("People with Sulphur Dioxide Allergies", $suitability_data) ? '_' : array_push($unsutable,'People with Sulphur Dioxide Allergies');

		$t2    = 0;
		$text2 = '';
		for($i = 0; $i < count($unsutable); $i++){
			if($i == $t2)
			{
				$text2 .= '<tr>
				<td style="padding-left: 10px;">'.$unsutable[$i].'</td>
				</tr>';
				$t2 += 2;
			}
			else
			{
				$text2 .= '<tr bgcolor="#ebebeb">
				<td style="padding-left: 10px;">'.$unsutable[$i].'</td>
				</tr>';
			}
		}

		
		$version          = $this->objBasicProduct->getLatestVersion($product_id);

		$review_date      = $this->objBasicProduct->getLastReviewDate($product_id);

		$date_of_creation = $this->objBasicProduct->getDateOfFirstVersion($product_id);
		$create_date      = date( 'm/d/Y', strtotime($date_of_creation));

		$pro_user         = $this->objBasicProduct->getUserOfProduct($product_id);
		$user             = $this->objUser->getUserByMemberUserIDs($pro_user['member_id'], $pro_user['user_id']);

		require_once'./pdf/mpdf.php';
		$mpdf             = new mPDF();
		$mpdf->showImageErrors = true;
		$stylesheet = file_get_contents('./pdf/mpdf.css');
		$mpdf->WriteHTML($stylesheet);
		$mpdf->setFooter('{PAGENO}');

		$html_content       = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
		<html xmlns="http://www.w3.org/1999/xhtml">
		<head>
			<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
			<title>Untitled Document</title>
		</head>
			<body>';
		$html_content .='<div style="width:90%; float:left;font-size:20px;height:auto;margin-bottom: 50px;">
		<br><h2 style="font-family:Arial;font-weight: normal;">Content</h2>
		<table width="560" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;">
		<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Product Details</strong></td>
		</tr>		
		<tr>
			<td style="padding-left: 10px;"><strong>Suitability Data</strong></td>
		</tr>
		<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Nutritional Information</strong></td>
		</tr>		
		<tr>
			<td style="padding-left: 10px;"><strong>Allergen and Intolerance Data</strong></td>
		</tr>	
		<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Storage Conditions</strong></td>
		</tr>
		</table></div>';
		
		$mpdf->WriteHTML($html_content);
		$mpdf->WriteHTML($stylesheet);
		$mpdf->setFooter('|Brought to you by InFoodSpec.com|'.'{PAGENO}');
		$mpdf->AddPage();

		$html = '<div style="width:100%;height:200px;float:left; margin-left:77px; top:0;">';
		
		if(!empty($manufacturer_details[0]['company_logo']) OR !empty($pro_details[0]['product_image'])){
		
			//this is for check image existence
			$imgurl = 'https://'. $_SERVER["SERVER_NAME"].'/'.$manufacturer_details[0]['company_logo'];
			$testImage_company_logo  = @file_get_contents($imgurl);
			
			//this is for check image existence
			$imgurl_product_image = 'https://'. $_SERVER["SERVER_NAME"].'/'.$pro_details[0]['product_image'];
			$testImage_product_image = @file_get_contents($imgurl_product_image);
			
		$html .= '<div style="width:80%; text-align:center;">';	
		$html .= '<table width="560" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;"><tr>';
		
		if ($testImage_company_logo != NULL) {
			$html .= '<td><img src="'.$manufacturer_details[0]['company_logo'].'" width="30%" height="auto"/></td>';
			}
		
		if ($testImage_product_image != NULL) {
			$html .= '<td><img src="'.$pro_details[0]['product_image'].'" width="30%" height="auto"/></td>';
			}		
		$html .= '</tr></table></div>';}

		$html .= '<div style="width:90%; float:left;font-size:20px;height:auto;margin-bottom: 50px;">
		<br><h2 style="font-family:Arial;font-weight: normal;">Product Details</h2>
		<table width="560" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;">
		
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Brand Name</strong></td>
		<td style="padding-left: 10px;">'.$pro_details[0]['brand_name'].'</td>
		</tr>
		
		<tr>
		<td style="padding-left: 10px;"><strong>Product Name</strong></td>
		<td style="padding-left: 10px;">'.$pro_details[0]['product_name'].'</td>
		</tr>		
		
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Product Code</strong></td>
		<td style="padding-left: 10px;">'.$pro_details[0]['product_code'].'</td>
		</tr>
		
		<tr>
		<td style="padding-left: 10px;"><strong>Legal Ingredient declaration</strong></td>
		<td style="padding-left: 10px;">'.$pro_details[0]['legal_ingredient_declaration'].'</td>
		</tr>';			
		$html .= '</table></div>';

		$mpdf->WriteHTML($html);
		$mpdf->WriteHTML($stylesheet);
		$mpdf->setFooter('|Brought to you by InFoodSpec.com|'.'{PAGENO}');
		$mpdf->AddPage();

		//=========Manufacturer Information==================
		$company_data1 = '<div style="width:90%; float:left;font-size:20px;padding-left:50px; height:auto;margin-bottom: 84px;">
		<h2 style="font-family:Arial;font-weight: normal;">Manufacturer Information</h2>
		<table width="560" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;">
		<tr>
		<td style="padding-left: 10px;"><strong>Company Name</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['company_name'].'</td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Address</strong></td>
		<td style="padding-left: 10px;">'.str_replace("\n", ", ", $manufacturer_details[0]['address']).'</td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Processing Site Address</strong></td>
		<td style="padding-left: 10px;">'.str_replace("\n", ", ", $manufacturer_details[0]['processing_site_address']).'</td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Packing Site Address</strong></td>
		<td style="padding-left: 10px;">'.str_replace("\n", ", ", $manufacturer_details[0]['packing_site_address']).'</td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Storage & Distribution Site Address</strong></td>
		<td style="padding-left: 10px;">'.str_replace("\n", ", ", $manufacturer_details[0]['storage_n_distribution_site_address']).'</td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Email</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['email'].'</td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Telephone</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['telephone'].'</td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Fax</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['fax'].'</td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Website</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['website'].'</td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Health Mark Number</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['health_mark_number'].'</td>
		</tr>
		</table>
		<h3 style="font-family:Arial;font-weight: normal;">Manufacturer Contacts</h3>
		<div style="width:250px; float:left;margin-right:5px;">
		<h5 style="font-family:Arial;font-weight: normal;"><u>Main GFS Contact</u></h5>
		<table width="200" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;float:left;">
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Name</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['gfs_contact_name'].'</td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Telephone</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['gfs_contact_telephone'].'</td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Email</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['gfs_contact_email'].'</td>
		</tr>
		</table></div>
		<div style="width:250px; float:right">
		<h5 style="font-family:Verdana;font-weight: normal;"><u>Technical Contact</u></h5>
		<table width="200" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;">
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Name</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['technical_contact_name'].'</td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Telephone</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['technical_contact_telephone'].'</td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Email</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['technical_contact_email'].'</td>
		</tr>
		</table>
		</div>
		<div style="width:250px; float:left;margin-right:5px;">
		<h5 style="font-family:Verdana;font-weight: normal;"><u>Quality Contact</u></h5>
		<table width="200" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;float:left;">
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Name</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['quality_contact_name'].'</td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Telephone</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['quality_contact_telephone'].'</td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Email</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['quality_contact_email'].'</td>
		</tr>
		</table>
		</div>
		<div style="width:250px; float:right">
		<h5 style="font-family:Verdana;font-weight: normal;"><u>Sales Contact</u></h5>
		<table width="200" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;">
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Name</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['sales_contact_name'].'</td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Telephone</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['sales_contact_telephone'].'</td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Email</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['sales_contact_email'].'</td>
		</tr>
		</table>
		</div></div>';
		
		//Commented on 2019/06/26   //Asked hide manufacturer details from the pdf 
		/*$mpdf->WriteHTML($company_data1);
		$mpdf->WriteHTML($stylesheet);
		$mpdf->setFooter('|Brought to you by InFoodSpec.com|'.'{PAGENO}');
		$mpdf->AddPage();*/
		
		
		$company_data2 = '<div style="width:90%; float:left;font-size:20px;padding-left:50px; height:auto;margin-bottom: 84px;">
		<div style="width:250px; float:left;margin-right:5px;">
		<h5 style="font-family:Verdana;font-weight: normal;"><u>Commercial Contact</u></h5>
		<table width="200" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;float:left;">
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Name</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['commercial_contact_name'].'</td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Telephone</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['commercial_contact_telephone'].'</td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Email</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['commercial_contact_email'].'</td>
		</tr>
		</table>
		</div>
		<div style="width:250px; float:right">
		<h5 style="font-family:Verdana;font-weight: normal;"><u>Transport & Logistics Contact</u></h5>
		<table width="200" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;">
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Name</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['transport_n_logistics_contact_name'].'</td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Telephone</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['transport_n_logistics_contact_telephone'].'</td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Email</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['transport_n_logistics_contact_email'].'</td>
		</tr>
		</table>
		</div>
		<div style="width:250px; float:left;margin-right:5px;">
		<h5 style="font-family:Arial;font-weight: normal;"><u>24 Hour Emergency Contact</u></h5>
		<table width="200" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;float:left;">
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Name</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['emergency_contact_name'].'</td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Telephone</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['emergency_contact_telephone'].'</td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Email</strong></td>
		<td style="padding-left: 10px;">'.$manufacturer_details[0]['emergency_contact_email'].'</td>
		</tr>
		</table>
		</div>

		<br/><br/> <br/><br/> <br/><br/>
		<h3 style="font-family:Arial;font-weight: normal;">Site Allergen Data</h3>
		<h5 style="font-family:Verdana;font-weight: normal;"><u>Allergens Handled within the Facility</u></h5>

		<table width="400" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;margin-right:15px;">
		<tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Cereals containing gluten and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($site_allergen_data[0]['aid_1_1'] == 'Y' ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Shellfish or Crustaceans and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($site_allergen_data[0]['aid_1_2'] == 'Y' ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Egg and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($site_allergen_data[0]['aid_1_3'] == 'Y' ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Fish / Seafood and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($site_allergen_data[0]['aid_1_4'] == 'Y' ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr  bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Peanuts and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($site_allergen_data[0]['aid_1_5'] == 'Y' ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Soybeans and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($site_allergen_data[0]['aid_1_6'] == 'Y' ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Milk and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($site_allergen_data[0]['aid_1_7'] == 'Y' ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Nuts and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($site_allergen_data[0]['aid_1_8'] == 'Y' ? "&#10003;" : "&#10007;").'</center></td>

		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Celery and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($site_allergen_data[0]['aid_1_9'] == 'Y' ? "&#10003;" : "&#10007;").'</center></td>

		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Mustard and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($site_allergen_data[0]['aid_1_10'] == 'Y' ? "&#10003;" : "&#10007;").'</center></td>

		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Sesame and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($site_allergen_data[0]['aid_1_11'] == 'Y' ? "&#10003;" : "&#10007;").'</center></td>

		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Sulphur Dioxide & Sulphites</strong></td>
		<td style="padding-left: 10px;"><center>'.($site_allergen_data[0]['aid_1_12'] == 'Y' ? "&#10003;" : "&#10007;").'</center></td>

		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Lupin and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($site_allergen_data[0]['aid_1_13'] == 'Y' ? "&#10003;" : "&#10007;").'</center></td>

		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Molluscs and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($site_allergen_data[0]['aid_1_14'] == 'Y' ? "&#10003;" : "&#10007;").'</center></td>

		</tr>
		</table>
		</div>';
		
		//Commented on 2019/06/26   //Asked hide manufacturer details from the pdf 
		/*$mpdf->WriteHTML($company_data2);
		$mpdf->WriteHTML($stylesheet);
		$mpdf->setFooter('|Brought to you by InFoodSpec.com|'.'{PAGENO}');
		$mpdf->AddPage();*/

		
		//=====================Suitability Data===========================

		$suitb = '<div style="width:90%; float:left;font-size:20px;padding-left:50px; height:auto;margin-bottom: 84px;">
		<h2 style="font-family:Arial;font-weight: normal;">Suitability Data</h2>
		<h3 style="font-family:Arial;font-weight: normal;">Unsuitable  for</h3>
		<table width="580" border="0" style="border-collapse: collapse;border-spacing: 0.5rem;font-family:\'MS Serif\', \'New York\', serif;font-weight: normal;font-size:12px;line-height:25px;">'.$text.'</table>
		<h3 style="font-family:Arial;font-weight: normal;">Suitable  for</h3>
		<table width="580" border="0" style="border-collapse: collapse;border-spacing: 0.5rem;font-family:\'MS Serif\', \'New York\', serif;font-weight: normal;font-size:12px;line-height:25px;">'.$text2.'</table>
		</div>';

		$mpdf->WriteHTML($suitb);
		$mpdf->WriteHTML($stylesheet);
		$mpdf->setFooter('|Brought to you by InFoodSpec.com|'.'{PAGENO}');
		$mpdf->AddPage();


		//======================Nutritioanl Information=====================

		$nutritional = '<div style="width:90%; float:left;font-size:20px;padding-left:50px; height:auto;">
		<h2 style="font-family:Arial;font-weight: normal;">Nutritional Information</h2>
		
		<h3 style="font-family:Arial;font-weight: normal;">Mandatory Nutrients</h3>

		<table width="580" border="0" style="border-collapse: collapse;border-spacing: 0.5rem;border:none; font-size:12px;line-height:23px;margin-right:15px;">
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;" colspan="2"><strong>Energy</strong></td>
		</tr>
		<tr bgcolor="#F6F6F6">
		<td style="padding-left: 30px;" width="250px"> Kcals</td>
		<td style="padding-left: 10px;">'.$nutritional_information[0]['kcals'].'</td>
		</tr>
		<tr>
		<td colspan="2" style="height:1px;"></td>
		</tr>
		<tr>
		<td style="padding-left: 30px;"> Kjoules</td>
		<td style="padding-left: 10px;">'.$nutritional_information[0]['kjoules'].' kJ</td>
		</tr>
		<tr>
		<td colspan="2" style="height:1px;"></td>
		</tr>
		<tr bgcolor="#F6F6F6">
		<td style="padding-left: 30px;"> Protein</td>
		<td style="padding-left: 10px;">'.$nutritional_information[0]['protein'].' g</td>
		</tr>
		<tr>
		<td colspan="2" style="height:1px;"></td>
		</tr>
		<tr>
		<td style="padding-left: 30px;">Available Carbohydrate</td>
		<td style="padding-left: 10px;">'.$nutritional_information[0]['carbohydrate'].' g</td>
		</tr>
		<tr>
		<td colspan="2" style="height:1px;"></td>
		</tr>
		<tr bgcolor="#F6F6F6">
		<td style="padding-left: 30px;">Of Which Sugars</td>
		<td style="padding-left: 10px;">'.$nutritional_information[0]['sugars'].' g</td>
		</tr>
		<tr>
		<td colspan="2" style="height:1px;"></td>
		</tr>
		<tr>
		<td style="padding-left: 30px;">Fat</td>
		<td style="padding-left: 10px;">'.$nutritional_information[0]['fat'].' g</td>
		</tr>
		<tr>
		<td colspan="2" style="height:1px;"></td>
		</tr>
		<tr bgcolor="#F6F6F6">
		<td style="padding-left: 30px;">Of Which Saturates</td>
		<td style="padding-left: 10px;">'.$nutritional_information[0]['saturates'].' g</td>
		</tr>
		<tr>
		<td colspan="2" style="height:1px;"></td>
		</tr>
		<tr>
		<td style="padding-left: 30px;">Total Salt</td>
		<td style="padding-left: 10px;">'.$nutritional_information[0]['total_salt'].' g</td>
		</tr>
		<tr>
		<td colspan="2" style="height:1px;"></td>
		</tr>
		<tr bgcolor="#F6F6F6">
		<td style="padding-left: 30px;">Added Salt</td>
		<td style="padding-left: 10px;">'.$nutritional_information[0]['added_salt'].' g</td>
		</tr>
		<tr>
		<td colspan="2" style="height:1px;"></td>
		</tr>
		<tr>
		<td style="padding-left: 30px;">Dietary Fibre</td>
		<td style="padding-left: 10px;">'.$nutritional_information[0]['diatery_fibre'].' g</td>
		</tr>
		<tr>
		<td colspan="2" style="height:1px;"></td>
		</tr>
		<tr bgcolor="#F6F6F6">
		<td style="padding-left: 30px;">Sodium</td>
		<td style="padding-left: 10px;">'.$nutritional_information[0]['sodium'].' mg</td>
		</tr>
		</table>';

		$tt          = '<table width="580" border="0" style="border-collapse: collapse;border-spacing: 0.5rem;border:none; font-size:12px;line-height:23px;margin-right:15px;">';
		
			$tt .= '<tr>
			<td style="padding-left: 10px;" width="150px"> </td>
			<td style="padding-left: 10px;"> </td>
			</tr>
			<tr>
			<td colspan="2" style="height:1px;"></td>
			</tr>';
		
		
		if($nutritional_information[0]['nitrogen'] != ''){
			$tt .= '<tr>
			<td style="padding-left: 10px;" width="150px"><strong>Nitrogen Factor Used</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['nitrogen'].'</td>
			</tr>
			<tr>
			<td colspan="2" style="height:1px;"></td>
			</tr>';
		}
		
		if($nutritional_information[0]['total_cabohi'] != ''){
			$tt .= '<tr  bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Total Carbohydrate</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['total_cabohi'].' g</td>
			</tr>
			<tr>
			<td colspan="2" style="height:1px;"></td>
			</tr>';
		}
		
		if($nutritional_information[0]['starch'] != ''){
			$tt .= '<tr>
			<td style="padding-left: 10px;" width="150px"><strong>Of Which Starch</strong></td>
			<td style="padding-left: 10px;" >'.$nutritional_information[0]['starch'].' g</td>
			</tr>
			<tr>
			<td colspan="2" style="height:1px;"></td>
			</tr>';
		}
		
		if($nutritional_information[0]['added_sugar'] != ''){
			$tt .= '<tr  bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Added Sugar</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['added_sugar'].' g</td>
			</tr>
			<tr>
			<td colspan="2" style="height:1px;"></td>
			</tr>';
		}	
		
		if($nutritional_information[0]['oligosaccharide'] != ''){
			$tt .= '<tr>
			<td style="padding-left: 10px;"><strong>Oligosaccharide</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['oligosaccharide'].' g</td>
			</tr>
			<tr>
			<td colspan="2" style="height:1px;"></td>
			</tr>';
		}	
		
		if($nutritional_information[0]['nsp'] != ''){
			$tt .= '<tr  bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>NSP</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['nsp'].' g</td>
			</tr>
			<tr>
			<td colspan="2" style="height:1px;"></td>
			</tr>';
		}	
		
		if($nutritional_information[0]['glucose'] != ''){
			$tt .= '<tr>
			<td style="padding-left: 10px;"><strong>Glucose</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['glucose'].' g</td>
			</tr>
			<tr>
			<td colspan="2" style="height:1px;"></td>
			</tr>';
		}	
		
		if($nutritional_information[0]['galactose'] != ''){
			$tt .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Galactose</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['galactose'].' g</td>
			</tr>
			<tr>
			<td colspan="2" style="height:1px;"></td>
			</tr>';
		}	
		
		if($nutritional_information[0]['fructose'] != ''){
			$tt .= '<tr>
			<td style="padding-left: 10px;"><strong>Fructose</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['fructose'].' g</td>
			</tr>
			<tr>
			<td colspan="2" style="height:1px;"></td>
			</tr>';
		}	
		
		if($nutritional_information[0]['sucrose'] != ''){
			$tt .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Sucrose</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['sucrose'].' g</td>
			</tr>
			<tr>
			<td colspan="2" style="height:1px;"></td>
			</tr>';
		}	
		
		if($nutritional_information[0]['lactose'] != ''){
			$tt .= '<tr>
			<td style="padding-left: 10px;"><strong>Lactose</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['lactose'].' g</td>
			</tr>
			<tr>
			<td colspan="2" style="height:1px;"></td>
			</tr>';
		}	
		
		if($nutritional_information[0]['maltose'] != ''){
			$tt .= '<tr  bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Maltose</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['maltose'].' g</td>
			</tr>
			<tr>
			<td colspan="2" style="height:1px;"></td>
			</tr>';
		}	

		$tt .= '</table></div>';

		$nutritional = $nutritional.$tt;

		$mpdf->WriteHTML($nutritional);
		$mpdf->WriteHTML($stylesheet);
		$mpdf->setFooter('|Brought to you by InFoodSpec.com|'.'{PAGENO}');
		$mpdf->AddPage();

		$hasnutri = FALSE;
		$nutri       = '<div style="width:90%; float:left;font-size:20px;padding-left:50px; height:auto;margin-bottom: 30px;">';
		
		$nutri .= '<table width="580" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;margin-right:15px;">';
		
		$nutri .= '</table></div>
		<div style="width:90%; float:left;font-size:20px;padding-left:50px; height:auto;margin-bottom: 30px;">';
		if($nutritional_information[0]['monounsaturates'] != '' || $nutritional_information[0]['polyunsaturates'] != '' || $nutritional_information[0]['trans_fatty_acids'] != '' ){$nutri .= '<h3 style="font-family:Arial;font-weight: normal;">Fat</h3>';}

		$nutri .= '<table width="580" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;margin-right:15px;">';

		if($nutritional_information[0]['monounsaturates'] != ''){
			$nutri .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;" width="250px"><strong>Of Which Monounsaturates</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['monounsaturates'].' g</td>
			</tr>';
			$hasnutri = TRUE;

		}
		
		if($nutritional_information[0]['polyunsaturates'] != ''){
			$nutri .= '<tr>
			<td style="padding-left: 10px;"><strong>Of Which Polyunsaturates</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['polyunsaturates'].' g</td>
			</tr>';
			$hasnutri = TRUE;

		}
	
		if($nutritional_information[0]['trans_fatty_acids'] != ''){
			$nutri .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Of Which Trans Fatty Acids</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['trans_fatty_acids'].' g</td>
			</tr>';
			$hasnutri = TRUE;
		}
		
			if($nutritional_information[0]['ash'] != ''){
			$nutri .= '<tr>
			<td style="padding-left: 10px;"><strong>Ash</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['ash'].' g</td>
			</tr>';
			$hasnutri = TRUE;
		}		
	
		if($nutritional_information[0]['moisture'] != ''){
			$nutri .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Water</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['moisture'].' g</td>
			</tr>';
			$hasnutri = TRUE;
		}		

		if($nutritional_information[0]['alcohol'] != ''){
			$nutri .= '<tr>
			<td style="padding-left: 10px;"><strong>Alcohol</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['alcohol'].' g</td>
			</tr>';
			$hasnutri = TRUE;
		}
		
		if($nutritional_information[0]['cis_mono'] != ''){
			$nutri .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>cis-Mono</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['cis_mono'].' g</td>
			</tr>';
			$hasnutri = TRUE;
		}
		
		if($nutritional_information[0]['omega3'] != ''){
			$nutri .= '<tr>
			<td style="padding-left: 10px;"><strong>Omega3 (n-3)</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['omega3'].' g</td>
			</tr>';
			$hasnutri = TRUE;
		}
		
		if($nutritional_information[0]['omega6'] != ''){
			$nutri .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Omega6 (n-6)</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['omega6'].' g</td>
			</tr>';
			$hasnutri = TRUE;
		}
		
		if($nutritional_information[0]['cis_poly'] != ''){
			$nutri .= '<tr>
			<td style="padding-left: 10px;"><strong>cis-Poly</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['cis_poly'].' g</td>
			</tr>';
			$hasnutri = TRUE;
		}
		
		if($nutritional_information[0]['cholesterol'] != ''){
			$nutri .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Cholesterol</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['cholesterol'].' g</td>
			</tr>';
			$hasnutri = TRUE;
		}
		
		$nutri .= '</table></div>
		<div style="width:90%; float:left;font-size:20px;padding-left:50px; height:auto;margin-bottom: 30px;">';
		if($nutritional_information[0]['calcium'] != '' || $nutritional_information[0]['phosphorus'] != '' || $nutritional_information[0]['zinc'] != '' || $nutritional_information[0]['potassium'] != '' || $nutritional_information[0]['magnesium'] != '' || $nutritional_information[0]['iron'] != '' || $nutritional_information[0]['iodine'] != ''){$nutri .= '<h3 style="font-family:Arial;font-weight: normal;">Minerals</h3>';}

		$nutri .= '<table width="580" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;margin-right:15px;">';

		if($nutritional_information[0]['calcium'] != ''){
			$nutri .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;" width="150px"><strong>Calcium</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['calcium'].' mg</td>
			</tr>';
			$hasnutri = TRUE;

		}
	
		if($nutritional_information[0]['phosphorus'] != ''){
			$nutri .= '<tr>
			<td style="padding-left: 10px;"><strong>Phosphorus</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['phosphorus'].' mg</td>
			</tr>';
			$hasnutri = TRUE;
		}	

		if($nutritional_information[0]['zinc'] != ''){
			$nutri .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Zinc</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['zinc'].' mg</td>
			</tr>';
			$hasnutri = TRUE;

		}
		
		if($nutritional_information[0]['potassium'] != ''){
			$nutri .= '<tr>
			<td style="padding-left: 10px;"><strong>Potassium</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['potassium'].' mg</td>
			</tr>';
			$hasnutri = TRUE;
		}
		
		if($nutritional_information[0]['magnesium'] != ''){
			$nutri .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Magnesium</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['magnesium'].' mg</td>
			</tr>';
			$hasnutri = TRUE;
		}

		if($nutritional_information[0]['iron'] != ''){
			$nutri .= '<tr>
			<td style="padding-left: 10px;"><strong>Iron</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['iron'].' mg</td>
			</tr>';
			$hasnutri = TRUE;

		}
		
		if($nutritional_information[0]['iodine'] != ''){
			$nutri .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Iodine</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['iodine'].' ug</td>
			</tr>';
			$hasnutri = TRUE;
		}
		
		if($nutritional_information[0]['chloride'] != ''){
			$nutri .= '<tr>
			<td style="padding-left: 10px;"><strong>Chloride</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['chloride'].' mg</td>
			</tr>';
			$hasnutri = TRUE;
		}
		
		if($nutritional_information[0]['copper'] != ''){
			$nutri .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Copper</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['copper'].' mg</td>
			</tr>';
			$hasnutri = TRUE;
		}
		
		if($nutritional_information[0]['manganese'] != ''){
			$nutri .= '<tr>
			<td style="padding-left: 10px;"><strong>Manganese</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['manganese'].' mg</td>
			</tr>';
			$hasnutri = TRUE;
		}
		
		if($nutritional_information[0]['selenium'] != ''){
			$nutri .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;"><strong>Selenium</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['selenium'].' mg</td>
			</tr>';
			$hasnutri = TRUE;
		}			
		$nutri .= '</table></div>';	
		
	  if ($hasnutri) {
        $mpdf->WriteHTML($nutri);
        $mpdf->WriteHTML($stylesheet);
        $mpdf->setFooter('|Brought to you by InFoodSpec.com|'.'{PAGENO}');
        $mpdf->AddPage();
        }
		
		$hasnutri2 = FALSE;
		$nutri2 .= '
		<div style="width:90%; float:left;font-size:20px;padding-left:50px; height:auto;">';
		if($nutritional_information[0]['vitamin_a'] != '' || $nutritional_information[0]['riboflavin'] != '' || $nutritional_information[0]['folic_acid'] != '' || $nutritional_information[0]['vitamin_c'] != '' || $nutritional_information[0]['thiamine'] != '' || $nutritional_information[0]['vitamin_b12'] != '' || $nutritional_information[0]['vitamin_d'] != ''){$nutri2 .='<h3 style="font-family:Arial;font-weight: normal;">Vitamins</h3>';}

		$nutri2 .='<table width="580" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;margin-right:15px;">';

		if($nutritional_information[0]['vitamin_a'] != ''){
			$nutri2 .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;" width="150px"><strong>Vitamin A</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['vitamin_a'].' mg</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['riboflavin'] != ''){
			$nutri2 .= '<tr>
			<td style="padding-left: 10px;" width="150px"><strong>Riboflavin</strong></td>
			<td style="padding-left: 10px;" >'.$nutritional_information[0]['riboflavin'].' mg</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['folic_acid'] != ''){
			$nutri2 .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;" width="150px"><strong>Folic Acid</strong></td>
			<td style="padding-left: 10px;" >'.$nutritional_information[0]['folic_acid'].' mg</td>
			</tr>';
			$hasnutri2 = TRUE;
		}

		if($nutritional_information[0]['vitamin_c'] != ''){
			$nutri2 .= '<tr>
			<td style="padding-left: 10px;" width="150px"><strong>Vitamin C</strong></td>
			<td style="padding-left: 10px;" >'.$nutritional_information[0]['vitamin_c'].' mg</td>
			</tr>';
			$hasnutri2 = TRUE;
		}

		if($nutritional_information[0]['thiamine'] != ''){
			$nutri2 .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;" width="150px"><strong>Thiamine(B1)</strong></td>
			<td style="padding-left: 10px;" >'.$nutritional_information[0]['thiamine'].' ug</td>
			</tr>';
			$hasnutri2 = TRUE;
		}

		if($nutritional_information[0]['vitamin_b12'] != ''){
			$nutri2 .= '<tr>
			<td style="padding-left: 10px;" width="150px"><strong>Vitamin B12</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['vitamin_b12'].' ug</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['vitamin_d'] != ''){
			$nutri .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;" width="150px"><strong>Vitamin D</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['vitamin_d'].' ug</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['vitamin_a_ret_eq'] != ''){
			$nutri2 .= '<tr>
			<td style="padding-left: 10px;" width="150px"><strong>Vitamin A (ret eq)</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['vitamin_a_ret_eq'].' ug</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['retinol'] != ''){
			$nutri2 .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;" width="150px"><strong>Retinol</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['retinol'].' ug</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['carotene'] != ''){
			$nutri2 .= '<tr>
			<td style="padding-left: 10px;" width="150px"><strong>Carotene</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['carotene'].' ug</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['vitamin_e'] != ''){
			$nutri2 .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;" width="150px"><strong>Vitamin E</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['vitamin_e'].' ug</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['vitamin_k'] != ''){
			$nutri2 .= '<tr>
			<td style="padding-left: 10px;" width="150px"><strong>Vitamin K</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['vitamin_k'].' ug</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['niacin'] != ''){
			$nutri2 .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;" width="150px"><strong>Niacin</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['niacin'].' ug</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['niacin_total'] != ''){
			$nutri2 .= '<tr>
			<td style="padding-left: 10px;" width="150px"><strong>Niacin Total</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['niacin_total'].' ug</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['tryptophan'] != ''){
			$nutri2 .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;" width="150px"><strong>Tryptophan</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['tryptophan'].' ug</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['pantothenic_acid_b5'] != ''){
			$nutri2 .= '<tr>
			<td style="padding-left: 10px;" width="150px"><strong>Pantothenic Acid (B5)</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['pantothenic_acid_b5'].' ug</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['vitamin_b6'] != ''){
			$nutri2 .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;" width="150px"><strong>Vitamin B6</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['vitamin_b6'].' ug</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['folates_b9'] != ''){
			$nutri2 .= '<tr>
			<td style="padding-left: 10px;" width="150px"><strong>Folates (B9)</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['folates_b9'].' ug</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['biotin_b7'] != ''){
			$nutri2 .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;" width="150px"><strong>Biotin (B7)</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['biotin_b7'].' ug</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		$nutri2 .= '</table></div>';
		
		$nutri2 .= '</table></div>
		<div style="width:90%; float:left;font-size:20px;padding-left:50px; height:auto;">';
		if($nutritional_information[0]['gi_estimated'] != '' || $nutritional_information[0]['gl'] != '' || $nutritional_information[0]['caffeine'] != ''){$nutri2 .='<h3 style="font-family:Arial;font-weight: normal;">Other</h3>';}

		$nutri2 .='<table width="580" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;margin-right:15px;">';

		if($nutritional_information[0]['gi_estimated'] != ''){
			$nutri2 .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;" width="150px"><strong>GI (estimated)</strong></td>
			<td style="padding-left: 10px;">'.$nutritional_information[0]['gi_estimated'].' mg</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['gl'] != ''){
			$nutri2 .= '<tr>
			<td style="padding-left: 10px;" width="150px"><strong>GL</strong></td>
			<td style="padding-left: 10px;" >'.$nutritional_information[0]['gl'].' mg</td>
			</tr>';
			$hasnutri2 = TRUE;
		}
		
		if($nutritional_information[0]['caffeine'] != ''){
			$nutri2 .= '<tr bgcolor="#ebebeb">
			<td style="padding-left: 10px;" width="150px"><strong>Caffeine</strong></td>
			<td style="padding-left: 10px;" >'.$nutritional_information[0]['caffeine'].' mg</td>
			</tr>';
			$hasnutri2 = TRUE;
		}		
		$nutri2 .= '</table></div>';

        if ($hasnutri2) {
            $mpdf->WriteHTML($nutri2);
            $mpdf->WriteHTML($stylesheet);
            $mpdf->setFooter('|Brought to you by InFoodSpec.com|'.'{PAGENO}');
            $mpdf->AddPage();
        }
		

		$allerg1 = '<div style="width:95%; float:left;font-size:20px;padding-left:50px; height:auto;margin-bottom: 0px;">
		<h2 style="font-family:Arial;font-weight: normal;">Allergen and Intolerance Data</h2>
		<h4 style="font-family:Arial;font-weight: normal;">Allergen Data</h4>

		<table width="700" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:20px;margin-right:5px;">
		<tr>
		<th style="padding-left: 5px;" width="300px"></th>
		<th style="padding-left: 5px;">Within Product</th>
		<th style="padding-left: 5px;">Within Manufacturing Environment</th>
		<th style="padding-left: 5px;">Handled on same line or equipment</th>
		<th style="padding-left: 5px;">May Contain Statement on label</th>
		</tr>
		<tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Cereals containing gluten and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_1_wp'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_1_wme'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_1_hse'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_1_mcsl'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Shellfish or Crustaceans and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_2_wp'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_2_wme'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_2_hse'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_2_mcsl'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Egg and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_3_wp'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_3_wme'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_3_hse'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_3_mcsl'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Fish / Seafood and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_4_wp'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_4_wme'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_4_hse'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_4_mcsl'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr  bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Peanuts and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_5_wp'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_5_wme'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_5_hse'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_5_mcsl'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Soybeans and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_6_wp'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_6_wme'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_6_hse'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_6_mcsl'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Milk and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_7_wp'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_7_wme'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_7_hse'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_7_mcsl'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Nuts and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_8_wp'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_8_wme'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_8_hse'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_8_mcsl'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Celery and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_9_wp'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_9_wme'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_9_hse'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_9_mcsl'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Mustard and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_10_wp'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_10_wme'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_10_hse'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_10_mcsl'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Sesame and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_11_wp'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_11_wme'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_11_hse'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_11_mcsl'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Sulphur Dioxide & Sulphites</strong></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_12_wp'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_12_wme'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_12_hse'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_12_mcsl'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Lupin and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_13_wp'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_13_wme'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_13_hse'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_13_mcsl'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Molluscs and products thereof</strong></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_14_wp'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_14_wme'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_14_hse'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		<td style="padding-left: 10px;"><center>'.($allergen_data[0]['aid_1_14_mcsl'] == "Y" ? "&#10003;" : "&#10007;").'</center></td>
		</tr>
		</table>
		</div>';

		$mpdf->WriteHTML($allerg1);
		$mpdf->WriteHTML($stylesheet);
		$mpdf->setFooter('|Brought to you by InFoodSpec.com|'.'{PAGENO}');
		//$mpdf->AddPage();

		// =========== Storage Conditions ========================

		$html1 .= '<div style="width:90%; float:left;font-size:20px;padding-left:50px; height:auto;margin-bottom: 30px;">
		<h2 style="font-family:Arial;font-weight: normal;">Storage Conditions</h2>
		<table width="580" border="0" style="border-collapse: collapse;border-spacing: 0.5rem; font-size:12px;line-height:25px;margin-right:15px;">
		<tr>
		<td style="padding-left: 10px;"><strong>Storage Temperature during Distribution</strong></td>';

		if($storage_conditions[0]['distribution'] != "other")
		{	$distribution = '-';
			if($storage_conditions[0]['distribution'] == 'ambient'){$distribution = 'Ambient';}
			elseif($storage_conditions[0]['distribution'] == 'chill'){$distribution = 'Chill(0 to 5&deg;C)';}
			elseif($storage_conditions[0]['distribution'] == 'chill_7'){$distribution = 'Chilled(0 to 7&deg;C)';}
			elseif($storage_conditions[0]['distribution'] == 'chill_8'){$distribution = 'Chilled(0 to 8&deg;C)';}
			elseif($storage_conditions[0]['distribution'] == 'deep chill'){$distribution = 'Deep Chill(-5 to 0&deg;C)';}
			elseif($storage_conditions[0]['distribution'] == 'frozen'){$distribution = 'Frozen(Less than -18&deg;C)';}
			$html1 .= '<td style="padding-left: 10px;">'.$distribution.'</td>';
		}
		else
		{
			$html1 .= '<td style="padding-left: 10px;">'.$storage_conditions[0]['distribution_other'].'</td>';
		}

		$html1 .= ' </tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Storage Temperature on Delivery</strong></td>';

		if($storage_conditions[0]['delivery'] != "other")
		{	
			$delivery = '-';
			if($storage_conditions[0]['delivery'] == 'ambient'){$delivery= 'Ambient';}
		    elseif($storage_conditions[0]['delivery'] == 'chill'){$delivery= 'Chill(0 to 5&deg;C)';}
		    elseif($storage_conditions[0]['delivery'] == 'chill_7'){$delivery= 'Chilled(0 to 7&deg;C)';}
		    elseif($storage_conditions[0]['delivery'] == 'chill_8'){$delivery= 'Chilled(0 to 8&deg;C)';}
			elseif($storage_conditions[0]['delivery'] == 'deep chill'){$delivery= 'Deep Chill(-5 to 0&deg;C)';}
			elseif($storage_conditions[0]['delivery'] == 'frozen'){$delivery= 'Frozen(Less than -18&deg;C)';}
			$html1 .= '<td style="padding-left: 10px;">'.$delivery.'</td>';
		}
		else
		{
			$html1 .= '<td style="padding-left: 10px;">'.$storage_conditions[0]['delivery_other'].'</td>';
		}


		$html1 .= '</tr>
		<tr>
		<td style="padding-left: 10px;"><strong>Storage Temperature when Opened</strong></td>';

		if($storage_conditions[0]['opened'] != "other")
		{	
			$opend = '-';
			if($storage_conditions[0]['opened']	    == 'ambient'){$opend='Ambient';}
			elseif($storage_conditions[0]['opened'] == 'chill'){$opend='Chill(0 to 5&deg;C)';}
			elseif($storage_conditions[0]['opened'] == 'chill_7'){$opend='Chilled(0 to 7&deg;C)';}
			elseif($storage_conditions[0]['opened'] == 'chill_8'){$opend='Chilled(0 to 8&deg;C)';}
			elseif($storage_conditions[0]['opened'] == 'deep chill'){$opend='Deep Chill(-5 to 0&deg;C)';}
			elseif($storage_conditions[0]['opened'] == 'frozen'){$opend='Frozen(Less than -18&deg;C)';}
			$html1 .= '<td style="padding-left: 10px;">'.$opend.'</td>';
		}
		else
		{
			$html1 .= '<td style="padding-left: 10px;">'.$storage_conditions[0]['opened_other'].'</td>';
		}

		$html1 .= '    </tr>
		<tr bgcolor="#ebebeb">
		<td style="padding-left: 10px;"><strong>Suitable for Freezing?</strong></td>
		<td style="padding-left: 10px;">'.$storage_conditions[0]['freezing'].'</td>
		</tr>';

		if($storage_conditions[0]['storage_instructions_after_defrosting'] != "")
		{
			$html1 .= '<tr>
			<td style="padding-left: 10px;"><strong>Storage Instructions after Defrosting </strong></td>
			<td style="padding-left: 10px;">'.$storage_conditions[0]['storage_instructions_after_defrosting'].'</td>
			</tr>';
		}

		$html1 .= '</table></div>';

		$mpdf->WriteHTML($html1);
		$mpdf->WriteHTML($stylesheet);
		$mpdf->setFooter('|Brought to you by InFoodSpec.com|'.'{PAGENO}');
		$mpdf->AddPage();

// ======================= Document Control ====================================

	if (!empty(array_filter($document_control_version_table))) {
		$document_control = '<div style="width:90%; float:left;font-size:20px;padding-left:50px; height:auto;margin-bottom: 84px;"><h2 style="font-family:Arial;font-weight: normal;">Document Control</h2>
	<div style="float:left;">';
	
	if (!empty(array_filter($document_control_version_table))) {
			$document_control .= '<table style="border-collapse: collapse;border-spacing: 2rem; font-size:12px;line-height:25px;" id="comp">
			<tr bgcolor="#CCCCCC">
			<th>Version</th>
			<th>Date of Creation</th>
			<th>Authorised By</th>
			<th>Amendment Made</th>
			<th>Reason for Change</th>
			<th>Review Date</th>
			<th>Reviewed By</th>
			</tr> ';

			for($i = 0; $i < count($document_control_version_table); $i++)
			{
				if($document_control_version_table[$i]['review_date'] == '')
					$date_of_creation = date('d/m/Y', strtotime($document_control_version_table[$i]['date_of_creation']));
				else
					$date_of_creation = "-";
					
			
				$document_control .= "
				<tr>
				<td>".$document_control_version_table[$i]['version']."</td>
				<td>".$date_of_creation."</td>
				<td>".($document_control_version_table[$i]['auth_user'] != '' ? $document_control_version_table[$i]['auth_user'] : '-')."</td>
				<td>".($document_control_version_table[$i]['amend_made'] != '' ? $document_control_version_table[$i]['amend_made'] : '-')."</td>
				<td>".($document_control_version_table[$i]['reason_for_change'] != '' ? $document_control_version_table[$i]['reason_for_change'] : '-')."</td>
				<td>".($document_control_version_table[$i]['review_date'] != '' ? $document_control_version_table[$i]['review_date'] : '-')."</td>
				<td>".($document_control_version_table[$i]['review_user'] != '' ? $document_control_version_table[$i]['review_user'] : '-')."</td>
				</tr>";
			}

			$document_control .= "</table>";
		}
	}
	
		$mpdf->WriteHTML($document_control);
		$mpdf->WriteHTML($stylesheet);
		$mpdf->setFooter('|Brought to you by InFoodSpec.com|'.'{PAGENO}');

		//===========++++++++++++++++++++++++++++++++++++++
		

		//$file_name = $pro_details[0]['gfs_number'].'-v'.$version.'.pdf';
		$file_name = $gfs_number.'-v'.$version.'.pdf';
		
		if($isLockTask == 'locktask'){
			$path      = 'locked_documents_basic/'.$file_name;
		}else{
			$path      = 'documents_basic/'.$file_name;
		}
		
		//echo $path;

		//$mpdf->WriteHTML($stylesheet);
		//$mpdf->WriteHTML($html4);
		$mpdf->Output($path, 'F');
		//$mpdf->Output();
		//exit;

		return $path;

	}

}

?>