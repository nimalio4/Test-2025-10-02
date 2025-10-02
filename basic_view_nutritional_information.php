<?php require('make_secure.php');

require_once './classes/BasicProduct.class.php';
require_once './classes/Functions.class.php';
require_once './classes/User.class.php';

if (!is_object($objBasicProduct)) {
	$objBasicProduct = new  BasicProduct();
}

if(!is_object($objFunctions)){
	$objFunctions = new  Functions();
}

if(!is_object($objUser)){
	$objUser = new  User();
}

if($_GET['basic_product_id']){
	$raw_id		= $_GET['raw_id'];
	$basic_product_id	= $_GET['basic_product_id'];
	
	$product_details         = $objBasicProduct->getProductDetails($_GET['basic_product_id']);
	$manufacturer_details    = $objBasicProduct->getManufacturerDetailsByProductID($product_details[0]['id']);
	$nutritional_information = $objBasicProduct->getNutritionalInformation($product_details[0]['id']);
	
	$steps                   = $objFunctions->getTempDataByProductIDBasic($product_details[0]['id']);

	$auth_user = $objUser->authAccessView_raw_material($manufacturer_details[0]['member_id'], $_SESSION['member_token'], $product_details[0]['id']);
	$auth_edit = $objUser->authAccessEdit($manufacturer_details[0]['member_id'], $_SESSION['member_token']);
	
	if(empty($nutritional_information)){
		header('location: http://'.$_SERVER["SERVER_NAME"].'/specification_database.php');
	}
	else
	{
		$title     = "IFS - View Product - ".($product_details[0]['gfs_number'] != '' ? $product_details[0]['gfs_number']." - " : '').$product_details[0]['product_name'];

		include("include/header.php");
		?>

		<!-- Content Wrapper. Contains page content -->
		<div class="content-wrapper">
			<!-- Content Header (Page header) -->
			<section class="content-header">
				<ol class="breadcrumb">
					<!--<li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
					<li class="active">Dashboard</li>-->
				</ol>
			</section>

			<!-- Main content -->
			<section class="content">
				<?php

				if($auth_user){
					?>
				<div style="text-align:center; color:red;">
					You don't have permission to access this page.
				</div>
				<?php
				}
				else
				{
				include("include/basic/basic_view-navigation.php");
				?>
				<h3>
					<?php
					if($product_details[0]['gfs_number'] != '')
					{
						echo $product_details[0]['gfs_number']." - ";
					}echo $product_details[0]['brand_name']." - ".$product_details[0]['product_name']; ?>
				</h3>
				<div class="AA-form">
					<a class="pull-right next-btn" id="bck_sum" href="/basic_view_completed_specification?basic_product_id=<?=$_GET['basic_product_id'] ?>&raw_id=<?=$raw_id;?>" >
						Back to Summary
					</a>
					<br/><br/>

					<?php
					if($steps[0]['allergen_and_intolerance_data'] == 'N' && $_SESSION['user_type'] != 'readonly')
					{
						if(!$auth_edit)
						{
							?>

							<a class="pull-right next-btn" href="/basic_add_allergen_and_intolerance_data?basic_product_id=<?=$_GET['basic_product_id'] ?>&raw_id=<?=$raw_id;?>" >
								Next
								<span class="glyphicon glyphicon-arrow-right">
								</span>
							</a>

							<?php
						}
					}
					else
					{
						?>

						<a class="pull-right next-btn" href="/basic_view_allergen_and_intolerance_data?basic_product_id=<?=$_GET['basic_product_id'] ?>&raw_id=<?=$raw_id;?>" >
							Next
							<span class="glyphicon glyphicon-arrow-right">
							</span>
						</a>
						<?php
					} ?>


					<?php
					if($_SESSION['user_type'] != 'readonly')
					{
						if(!$auth_edit)
						{
							?>
							<a class="pull-right next-btn" href="basic_edit_nutritional_information?basic_product_id=<?php echo $_GET['basic_product_id'] ?>&raw_id=<?=$raw_id;?>">
								Edit
							</a>
							<?php
						}
					} ?>

					<?php
					if($steps[0]['suitability_data'] == 'N' && $_SESSION['user_type'] != 'readonly')
					{
						if(!$auth_edit)
						{
							?>
							<a class="pull-right next-btn" href="/basic_add_suitability_data?basic_product_id=<?=$_GET['basic_product_id'] ?>&raw_id=<?=$raw_id;?>" >
								<span class="glyphicon glyphicon-arrow-left">
								</span>Back
							</a>

							<?php
						}
					}
					else
					{
						?>

						<a class="pull-right next-btn" href="/basic_view_suitability_data?basic_product_id=<?=$_GET['basic_product_id'] ?>&raw_id=<?=$raw_id;?>" >
							<span class="glyphicon glyphicon-arrow-left">
							</span>Back
						</a>

						<?php
					} ?>

				</div>
				<div class="sub-form-box">
					<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
						<div class="panel panel-default">
							<div class="panel-heading" role="tab" id="headingOne">
								<h4 class="panel-title">
									<a role="button" data-toggle="collapse" data-parent="#accordion" href="#1-1" aria-expanded="true" aria-controls="1-1">
										Nutritional Information
										<div class="collaps-arrow">
										</div>
									</a>
								</h4>
							</div>
							<div id="1-1" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
								<div class="panel-body">
									<div class="AA-form">
										<div class="well sub-form-box">
											<h4>
												MANDATORY NUTRIENTS REQUIRED
											</h4>
											<p>
												<b>
													Energy
												</b>
											</p>
											<div class="group-pack">
												<div class="form-group">
													<div class="table-responsive form-tbl">
														<table class="table">
															<tr class="tbl-info dark-bg">
																<td width="35%">
																	<strong>
																		Kcals
																	</strong>
																</td>
																<td width="30%">
																	<?php echo $nutritional_information[0]['kcals'] ?>
																</td>
															</tr>
															<tr class="tbl-info light-bg">
																<td>
																	<strong>
																		Kjoules (kJ)
																	</strong>
																</td>
																<td>
																	<?php echo $nutritional_information[0]['kjoules'] ?>
																</td>
															</tr>
														</table>
													</div>
												</div>
											</div>
											<div class="group-pack">
												<div class="form-group">
													<div class="table-responsive form-tbl">
														<table class="table">
															<tr class="tbl-info dark-bg">
																<td width="35%">
																	<strong>
																		Protein (g)
																	</strong>
																</td>
																<td width="30%">
																	<?php echo $nutritional_information[0]['protein'] ?>
																</td>												
															</tr>
														</table>
													</div>
												</div>
											</div>
											<div class="group-pack">
												<div class="form-group">
													<div class="table-responsive form-tbl">
														<table class="table">
															<tr class="tbl-info dark-bg">
																<td width="35%">
																	<strong>
																		Available Carbohydrate (g)
																	</strong>
																</td>
																<td width="30%">
																	<?php echo $nutritional_information[0]['carbohydrate'] ?>
																</td>
															</tr>
															<tr class="tbl-info light-bg">
																<td>
																	<strong>
																		Of Which Sugars (g)
																	</strong>
																</td>
																<td>
																	<?php echo $nutritional_information[0]['sugars'] ?>
																</td>
															</tr>
														</table>
													</div>
												</div>
												<div class="form-group">
													<div class="table-responsive form-tbl">
														<table class="table">
															<tr class="tbl-info dark-bg">
																<td width="35%">
																	<strong>
																		Fat (g)
																	</strong>
																</td>
																<td width="30%">
																	<?php echo $nutritional_information[0]['fat'] ?>
																</td>
															</tr>
															<tr class="tbl-info light-bg">
																<td>
																	<strong>
																		Of Which Saturates (g)
																	</strong>
																</td>
																<td>
																	<?php echo $nutritional_information[0]['saturates'] ?>
																</td>
															</tr>
														</table>
													</div>
												</div>
											</div>
											<div class="group-pack">
												<div class="form-group">
													<div class="table-responsive form-tbl">
														<table class="table">
															<tr class="tbl-info dark-bg">
																<td width="35%">
																	<strong>
																		Total Salt (g)
																	</strong>
																</td>
																<td width="30%">
																	<?php echo $nutritional_information[0]['total_salt'] ?>
																</td>
															</tr>
															<tr class="tbl-info light-bg">
																<td>
																	<strong>
																		Added Salt (g)
																	</strong>
																</td>
																<td>
																	<?php echo $nutritional_information[0]['added_salt'] ?>
																</td>
															</tr>
															<tr class="tbl-info dark-bg">
																<td>
																	<strong>
																		Dietary Fibre (g)
																	</strong>
																</td>
																<td>
																	<?php echo $nutritional_information[0]['diatery_fibre'] ?>
																</td>
															</tr>
														</table>
													</div>
												</div>
												<div class="form-group">
													<div class="table-responsive form-tbl">
														<table class="table">
															<tr class="tbl-info dark-bg">
																<td width="35%">
																	<strong>
																		Sodium (mg)
																	</strong>
																</td>
																<td width="30%">
																	<?php echo $nutritional_information[0]['sodium'] ?>
																</td>
															</tr>
														</table>
													</div>
												</div>
											</div>
										</div>
										<div class="sub-form-box">
											<div class="form-group">
												<div class="table-responsive form-tbl">
													<table class="table">
														<tr class="tbl-info dark-bg">
															<td width="35%">
																<strong>
																	Nitrogen Factor Used
																</strong>
															</td>
															<td width="30%">
																<?php echo ($nutritional_information[0]['nitrogen'] != '' ? $nutritional_information[0]['nitrogen'] : '-') ?>
															</td>
														</tr>
													</table>
												</div>
											</div>
										</div>
										<div class="well sub-form-box">
											
											<div class="form-group">
												<div class="table-responsive form-tbl">
													<table class="table">
														<tr class="tbl-info light-bg">
															<td width="35%">
																<strong>
																	Total Carbohydrate (g)
																</strong>
															</td>
															<td  width="30%">
																<?php echo ($nutritional_information[0]['total_cabohi'] != '' ? $nutritional_information[0]['total_cabohi'] : '-' )?>
															</td>
														</tr>
														
														<tr class="tbl-info dark-bg">
															<td>
																<strong>
																	Of Which Starch (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['starch'] != '' ? $nutritional_information[0]['starch'] : '-') ?>
															</td>
														</tr>
														<tr class="tbl-info light-bg">
															<td>
																<strong>
																	Added Sugar (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['added_sugar'] != '' ? $nutritional_information[0]['added_sugar'] : '-' )?>
															</td>
														</tr>
														
														<tr class="tbl-info light-bg">
															<td>
																<strong>
																	Oligosaccharide (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['oligosaccharide'] != '' ? $nutritional_information[0]['oligosaccharide'] : '-' )?>
															</td>
														</tr>
														
														<tr class="tbl-info light-bg">
															<td>
																<strong>
																	NSP (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['nsp'] != '' ? $nutritional_information[0]['nsp'] : '-' )?>
															</td>
														</tr>
														
														<tr class="tbl-info light-bg">
															<td>
																<strong>
																	Glucose (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['glucose'] != '' ? $nutritional_information[0]['glucose'] : '-' )?>
															</td>
														</tr>
														
														<tr class="tbl-info light-bg">
															<td>
																<strong>
																	Galactose (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['galactose'] != '' ? $nutritional_information[0]['galactose'] : '-' )?>
															</td>
														</tr>
														
														<tr class="tbl-info light-bg">
															<td>
																<strong>
																	Fructose (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['fructose'] != '' ? $nutritional_information[0]['fructose'] : '-' )?>
															</td>
														</tr>
														
														<tr class="tbl-info light-bg">
															<td>
																<strong>
																	Sucrose (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['sucrose'] != '' ? $nutritional_information[0]['sucrose'] : '-' )?>
															</td>
														</tr>
														
														<tr class="tbl-info light-bg">
															<td>
																<strong>
																	Lactose (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['lactose'] != '' ? $nutritional_information[0]['lactose'] : '-' )?>
															</td>
														</tr>
														
														<tr class="tbl-info light-bg">
															<td>
																<strong>
																	Maltose (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['maltose'] != '' ? $nutritional_information[0]['maltose'] : '-' )?>
															</td>
														</tr>
														
													</table>
												</div>
											</div>
										</div>
										<div class="well sub-form-box">
											<h4>
												Fat
											</h4>
											<div class="form-group">
												<div class="table-responsive form-tbl">
													<table class="table">
														<tr class="tbl-info dark-bg">
															<td width="35%">
																<strong>
																	Of Which Monounsaturates (g)
																</strong>
															</td>
															<td width="30%">
																<?php echo ($nutritional_information[0]['monounsaturates'] != '' ? $nutritional_information[0]['monounsaturates'] : '-') ?>
															</td>
														</tr>
														<tr class="tbl-info light-bg">
															<td>
																<strong>
																	Of Which Polyunsaturates (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['polyunsaturates'] != '' ? $nutritional_information[0]['polyunsaturates'] : '-') ?>
															</td>
														</tr>
														<tr class="tbl-info dark-bg">
															<td>
																<strong>
																	Of Which Trans Fatty Acids (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['trans_fatty_acids'] != '' ? $nutritional_information[0]['trans_fatty_acids'] : '-' )?>
															</td>
														</tr>
													</table>
												</div>
											</div>
										</div>
										<div class="sub-form-box">
											<div class="form-group">
												<div class="table-responsive form-tbl">
													<table class="table">
														<tr class="tbl-info dark-bg">
															<td width="35%">
																<strong>
																	Ash (g)
																</strong>
															</td>
															<td width="30%">
																<?php echo ($nutritional_information[0]['ash'] != '' ? $nutritional_information[0]['ash'] : '-') ?>
															</td>
														</tr>
														<tr class="tbl-info light-bg">
															<td>
																<strong>
																	Water (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['moisture'] != '' ? $nutritional_information[0]['moisture'] : '-') ?>
															</td>
														</tr>
														<tr class="tbl-info dark-bg">
															<td>
																<strong>
																	Alcohol (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['alcohol'] != '' ? $nutritional_information[0]['alcohol'] : '-') ?>
															</td>
														</tr>
														<tr class="tbl-info dark-bg">
															<td>
																<strong>
																	cis-Mono (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['cis_mono'] != '' ? $nutritional_information[0]['cis_mono'] : '-') ?>
															</td>
														</tr>
														
														<tr class="tbl-info dark-bg">
															<td>
																<strong>
																	Omega3 (n-3) (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['omega3'] != '' ? $nutritional_information[0]['omega3'] : '-') ?>
															</td>
														</tr>
														
														<tr class="tbl-info dark-bg">
															<td>
																<strong>
																	Omega6 (n-6) (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['omega6'] != '' ? $nutritional_information[0]['omega6'] : '-') ?>
															</td>
														</tr>
														
														<tr class="tbl-info dark-bg">
															<td>
																<strong>
																	cis-Poly (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['cis_poly'] != '' ? $nutritional_information[0]['cis_poly'] : '-') ?>
															</td>
														</tr>
														
														<tr class="tbl-info dark-bg">
															<td>
																<strong>
																	Cholesterol (g)
																</strong>
															</td>
															<td>
																<?php echo ($nutritional_information[0]['cholesterol'] != '' ? $nutritional_information[0]['cholesterol'] : '-') ?>
															</td>
														</tr>
														
													</table>
												</div>
											</div>
										</div>
										<div class="well sub-form-box">
											<h4>
												Minerals
											</h4>
											<div class="table-responsive form-tbl">
												<table class="table">
													<tr class="tbl-info dark-bg">
														<td width="35%">
															<strong>
																Calcium (mg)
															</strong>
														</td>
														<td width="30%">
															<?php echo ($nutritional_information[0]['calcium'] != '' ? $nutritional_information[0]['calcium'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info light-bg">
														<td>
															<strong>
																Phosphorus (mg)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['phosphorus'] != '' ? $nutritional_information[0]['phosphorus'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Zinc (mg)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['zinc'] != '' ? $nutritional_information[0]['zinc'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info light-bg">
														<td>
															<strong>
																Potassium (mg)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['potassium'] != '' ? $nutritional_information[0]['potassium'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Magnesium (mg)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['magnesium'] != '' ? $nutritional_information[0]['magnesium'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info light-bg">
														<td>
															<strong>
																Iron (mg)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['iron'] != '' ? $nutritional_information[0]['iron'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Iodine (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['iodine'] != '' ? $nutritional_information[0]['iodine'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Chloride (mg)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['chloride'] != '' ? $nutritional_information[0]['chloride'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Copper (mg)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['copper'] != '' ? $nutritional_information[0]['copper'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Manganese (mg)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['manganese'] != '' ? $nutritional_information[0]['manganese'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Selenium (mg)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['selenium'] != '' ? $nutritional_information[0]['selenium'] : '-') ?>
														</td>
													</tr>
													
												</table>
											</div>
										</div>

										<div class="well sub-form-box">
											<h4>
												Vitamins
											</h4>
											<div class="table-responsive form-tbl">
												<table class="table">
													<tr class="tbl-info dark-bg">
														<td width="35%">
															<strong>
																Vitamin A (mg)
															</strong>
														</td>
														<td width="30%">
															<?php echo ($nutritional_information[0]['vitamin_a'] != '' ? $nutritional_information[0]['vitamin_a'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info light-bg">
														<td>
															<strong>
																Riboflavin (mg)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['riboflavin'] != '' ? $nutritional_information[0]['riboflavin'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Folic Acid (mg)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['folic_acid'] != '' ? $nutritional_information[0]['folic_acid'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info light-bg">
														<td>
															<strong>
																Vitamin C (mg)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['vitamin_c'] != '' ? $nutritional_information[0]['vitamin_c'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Thiamine(B1) (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['thiamine'] != '' ? $nutritional_information[0]['thiamine']  : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info light-bg">
														<td>
															<strong>
																Vitamin B12 (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['vitamin_b12'] != '' ? $nutritional_information[0]['vitamin_b12'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Vitamin D (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['vitamin_d'] != '' ? $nutritional_information[0]['vitamin_d'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Vitamin A (ret eq) (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['vitamin_a_ret_eq'] != '' ? $nutritional_information[0]['vitamin_a_ret_eq'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Retinol (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['retinol'] != '' ? $nutritional_information[0]['retinol'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Carotene (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['carotene'] != '' ? $nutritional_information[0]['carotene'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Vitamin E (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['vitamin_e'] != '' ? $nutritional_information[0]['vitamin_e'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Vitamin K (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['vitamin_k'] != '' ? $nutritional_information[0]['vitamin_k'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Niacin (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['niacin'] != '' ? $nutritional_information[0]['niacin'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Niacin total (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['niacin_total'] != '' ? $nutritional_information[0]['niacin_total'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Tryptophan (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['tryptophan'] != '' ? $nutritional_information[0]['tryptophan'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Pantothenic Acid (B5) (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['pantothenic_acid_b5'] != '' ? $nutritional_information[0]['pantothenic_acid_b5'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Vitamin B6 (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['vitamin_b6'] != '' ? $nutritional_information[0]['vitamin_b6'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Folates (B9) (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['folates_b9'] != '' ? $nutritional_information[0]['folates_b9'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td>
															<strong>
																Biotin (B7) (ug)
															</strong>
														</td>
														<td>
															<?php echo ($nutritional_information[0]['biotin_b7'] != '' ? $nutritional_information[0]['biotin_b7'] : '-') ?>
														</td>
													</tr>
												</table>
											</div>
										</div>
										
										<div class="well sub-form-box">
											<h4>
												Other
											</h4>
											<div class="table-responsive form-tbl">
												<table class="table">
													<tr class="tbl-info dark-bg">
														<td width="35%">
															<strong>
																GI (estimated) (mg)
															</strong>
														</td>
														<td width="30%">
															<?php echo ($nutritional_information[0]['gi_estimated'] != '' ? $nutritional_information[0]['gi_estimated'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td width="35%">
															<strong>
																GL (mg)
															</strong>
														</td>
														<td width="30%">
															<?php echo ($nutritional_information[0]['gl'] != '' ? $nutritional_information[0]['gl'] : '-') ?>
														</td>
													</tr>
													<tr class="tbl-info dark-bg">
														<td width="35%">
															<strong>
																Caffeine (mg)
															</strong>
														</td>
														<td width="30%">
															<?php echo ($nutritional_information[0]['caffeine'] != '' ? $nutritional_information[0]['caffeine'] : '-') ?>
														</td>
													</tr>
												</table>
											</div>
										</div>
										
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section><!-- /.Left col -->
			<!-- right col (We are only adding the ID to make the widgets sortable)-->
			<?php } ?>
		</div><!-- /.row (main row) -->

		</section><!-- /.content -->
		</div><!-- /.content-wrapper -->

		<?php
		include("include/footer.php");
	}
}
else
{
	header('location: http://'.$_SERVER["SERVER_NAME"].'/specification_database.php');
}
?>