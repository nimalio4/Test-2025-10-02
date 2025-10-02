<?php
require('make_secure.php');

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
	$product_details         = $objBasicProduct->getProductDetails($_GET['basic_product_id']);
	$manufacturer_details    = $objBasicProduct->getManufacturerDetailsByProductID($product_details[0]['id']);
	$nutritional_information = $objBasicProduct->getNutritionalInformation($product_details[0]['id']);	
	$auth_user = $objUser->authAccessEdit($manufacturer_details[0]['member_id'], $_SESSION['member_token']);
	
	if(empty($nutritional_information)){
		header('location: http://'.$_SERVER["SERVER_NAME"].'/specification_database.php');
	}
	else
	{
			$input_product_id = "<input id=\"basic_product_id\"  name=\"basic_product_id\" type=\"hidden\" value=\"".$_GET['basic_product_id']."\" />";

		if($_GET['basic_product_id']){
			$basic_product_id = $_GET['basic_product_id'];
		}

		else
		if($_SESSION['basic_product_id']){
			$basic_product_id = $_SESSION['basic_product_id'];
		}

		$title     = "IFS - Edit Product - ".($product_details[0]['gfs_number'] != '' ? $product_details[0]['gfs_number']." - " : '').$product_details[0]['product_name'];

		include("include/header.php");
		?>

		<script type="text/javascript">
			$(document).ready(function()
				{
					var validator = $("#edit_nutritional_information").validate(
						{
							rules:
							{
								kcals:
								{
									required: true
									//number: true
								},

								kjoules:
								{
									required: true
									//number: true
								},

								protein:
								{
									required: true
									//number: true
								},

								carbohydrate:
								{
									required: true
									//number: true
								},

								sugars:
								{
									required: true
									//number: true
								},

								fat:
								{
									required: true
									//number: true
								},

								saturates:
								{
									required: true
									//number: true
								},

								diatery_fibre:
								{
									required: true
									//number: true
								},

								sodium:
								{
									required: true
									//number: true
								},
								
								total_salt: {
								required: true
								//number: true
								},
								added_salt: {
									required: true
									//number: true
								}								
							},

							messages:
							{
							},
							errorPlacement: function(error, element)
							{
								if ( element.is(":radio") )
								error.appendTo( element.parent().next().next() );
								else if ( element.is(":checkbox") )
								error.appendTo ( element.next() );
								else
								error.appendTo( element.next().next().next() );
							},



							submitHandler: function()
							{
								dataString = $("#edit_nutritional_information").serialize();
								$("#msg").html('');
								$("#msg").html('<span class="label label-success" id="spn">Saving. Please Wait...</span>');
								$("#ajax_load").html('<img src="/images/ajax-loader.gif">Saving. Please Wait.');
								$.ajax(
									{
										type: "POST",
										url: "basic_edit_step",
										data: dataString,
										dataType: "html",
										success: function(response)
										{
											if (response == 'nutritional_information_done')
											{
												$("#msg").html('<span class="label label-success" id="spn">Saved Successfully. Please Wait...</span>');
												setTimeout(function()
													{
														window.location = 'http://<?php echo $_SERVER["SERVER_NAME"] ?>/basic_view_nutritional_information?basic_product_id=<?php echo $basic_product_id ?>';
													}, 3000);
											}

											else
											{
												$("#msg").html('<span class="label label-danger" id="spn">Failed saving data. Please try again.</span>');
											}
										}
									});
							}
						});

				});
	
		</script>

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

				if(($_SESSION['user_type'] == 'readonly' || $auth_user)){
					?>

					<div style="text-align:center; color:red;">
						You don't have permission to access this page.
					</div>

					<div class="AA-form">
						<br>
						<center>
							<a class="next-btn" href="#" onclick="history.go(-1);">
								Back
							</a>
						</center>
					</div>
					<?php
				}
				else
				{
					if($_SESSION['user_type'] == 'admin' || $_SESSION['user_type'] == 'superadmin'){
							include("include/basic/basic_edit-navigation.php");
					}
										
				?>

	<div class="row">
		<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6">	
					<h3>
						<a class="back-nav" href="/basic_view_completed_specification?basic_product_id=<?=$_GET['basic_product_id'] ?>" title="Go Back to Product">
							<?php
							if($product_details[0]['gfs_number'] != '')
							{
								echo $product_details[0]['gfs_number']." - ";
							}echo $product_details[0]['brand_name']." - ".$product_details[0]['product_name']; ?>
						</a>
					</h3>
		</div>
	</div>
					
		<div class="AA-form">
		<a class="pull-right next-btn" id="bck_end" href="/basic_view_completed_specification?basic_product_id=<?=$basic_product_id ?>" >
			Back to Summary
		</a>
	</div>

					<div>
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
										<form id="edit_nutritional_information" autocomplete="off" method="get" action="" class="AA-form">
										<div class="log-msg" id="msg"></div>
											<input class="pull-right submit" href="#" type="submit" value="Next" id="submit" />
											<?php echo $input_product_id; ?>
											<input id="edit_product_step"  name="edit_product_step" type="hidden" value="nutritional_information" />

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
														<label>
															Kcals
															<span>
																*
															</span>
														</label>

														<input id="kcals" name="kcals" type="text" value="<?php echo $nutritional_information[0]['kcals'] ?>" maxlength="100" class="form-control">
														<span class="er">
														</span>
														<span></span>
													</div>
												</div>
													
												<div class="group-pack">
													<div class="form-group">
														<label>
															Kjoules (kJ)
															<span>
																*
															</span>
														</label>

														<input id="kjoules" name="kjoules" type="text" value="<?php echo $nutritional_information[0]['kjoules'] ?>" maxlength="100" class="form-control">
														<span class="er">
														</span>
														<span></span>
													</div>
												</div>

												<div class="group-pack">
													<div class="form-group">
														<label>
															Protein (g)
															<span>
																*
															</span>
														</label>

														<input id="protein" name="protein" type="text" value="<?php echo $nutritional_information[0]['protein'] ?>" maxlength="100" class="form-control">
														<span class="er">
														</span>
													</div>
												</div>

												<div class="group-pack">
													<div class="form-group">
														<label>
															Available Carbohydrate (g)
															<span>
																*
															</span>
														</label>
														<input id="carbohydrate" name="carbohydrate" type="text" value="<?php echo $nutritional_information[0]['carbohydrate'] ?>" maxlength="100" class="form-control">
														<span class="er">
														</span>
													</div>

													<div class="form-group">
														<label>
															Of Which Sugars (g)
															<span>
																*
															</span>
														</label>

														<input id="sugars" name="sugars" type="text" value="<?php echo $nutritional_information[0]['sugars'] ?>" maxlength="100" class="form-control">
														<span class="er">
														</span>
													</div>
												</div>

												<div class="group-pack">
													<div class="form-group">
														<label>
															Fat (g)
															<span>
																*
															</span>
														</label>

														<input id="fat" name="fat" type="text" value="<?php echo $nutritional_information[0]['fat'] ?>" maxlength="100" class="form-control">
														<span class="er">
														</span>

													</div>

													<div class="form-group">
														<label>
															Of Which Saturates (g)
															<span>
																*
															</span>
														</label>

														<input id="saturates" name="saturates" type="text" value="<?php echo $nutritional_information[0]['saturates'] ?>" maxlength="100" class="form-control">
														<span class="er">
														</span>

													</div>

												</div>

												<div class="group-pack">
													<div class="form-group">
														<label>
															Total Salt (g)
															<span>
																*
															</span>
														</label>

														<input id="total_salt" name="total_salt" type="text" value="<?php echo $nutritional_information[0]['total_salt'] ?>" maxlength="100" class="form-control">
														<span class="er">
														</span>
														<span></span>
													</div>
												</div>

												<div class="group-pack">
													<div class="form-group">
														<label>
															Added Salt (g)
															<span>
																*
															</span>
														</label>

														<input id="added_salt" name="added_salt" type="text" value="<?php echo $nutritional_information[0]['added_salt'] ?>" maxlength="100" class="form-control">
														<span class="er">
														</span>
													</div>
												</div>	

												<div class="group-pack">
													<div class="form-group">
														<label>
															Dietary Fibre (g)
															<span>
																*
															</span>
														</label>

														<input id="diatery_fibre" name="diatery_fibre" type="text" value="<?php echo $nutritional_information[0]['diatery_fibre'] ?>" maxlength="100" class="form-control">
														<span class="er">
														</span>

													</div>
												</div>

												<div class="group-pack">
													<div class="form-group">
														<label>
															Sodium (mg)
															<span>
																*
															</span>
														</label>

														<input id="sodium" name="sodium" type="text" value="<?php echo $nutritional_information[0]['sodium'] ?>" maxlength="100" class="form-control">
														<span class="er">
														</span>
													</div>
												</div>
											</div>

											<div class="sub-form-box">
												<div class="form-group">
													<label>
														Nitrogen Factor Used
													</label>

													<input id="nitrogen" name="nitrogen" type="text" value="<?php echo $nutritional_information[0]['nitrogen'] ?>" maxlength="100" class="form-control">
												</div>
											</div>

											<div class="well sub-form-box">
												<div class="form-group">
													<label>
														Total Carbohydrate (g)
													</label>
													<input id="total_cabohi" name="total_cabohi" type="text" value="<?php echo $nutritional_information[0]['total_cabohi']?>" maxlength="100" class="form-control">							
												</div>
												
												<div class="form-group">
													<label>
														Of Which Starch (g)
													</label>

													<input id="starch" name="starch" type="text" value="<?php echo $nutritional_information[0]['starch']?>" maxlength="100" class="form-control">											
												</div>

												<div class="form-group">
													<label>
														Added Sugar (g)
													</label>
													<input id="added_sugar" name="added_sugar" type="text" value="<?php echo $nutritional_information[0]['added_sugar'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Oligosaccharide (g)
													</label>
													<input id="oligosaccharide" name="oligosaccharide" type="text" value="<?php echo $nutritional_information[0]['oligosaccharide'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														NSP (g)
													</label>
													<input id="nsp" name="nsp" type="text" value="<?php echo $nutritional_information[0]['nsp'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Glucose (g)
													</label>
													<input id="glucose" name="glucose" type="text" value="<?php echo $nutritional_information[0]['glucose'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Galactose (g)
													</label>
													<input id="galactose" name="galactose" type="text" value="<?php echo $nutritional_information[0]['galactose'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Fructose (g)
													</label>
													<input id="fructose" name="fructose" type="text" value="<?php echo $nutritional_information[0]['fructose'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Sucrose (g)
													</label>
													<input id="sucrose" name="sucrose" type="text" value="<?php echo $nutritional_information[0]['sucrose'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Lactose (g)
													</label>
													<input id="lactose" name="lactose" type="text" value="<?php echo $nutritional_information[0]['lactose'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Maltose (g)
													</label>
													<input id="maltose" name="maltose" type="text" value="<?php echo $nutritional_information[0]['maltose'] ?>" maxlength="100" class="form-control">
												</div>

											</div>

											<div class="well sub-form-box">
												<h4>
													Fat
												</h4>

												<div class="form-group">
													<label>
														Of Which Monounsaturates (g)
													</label>

													<input id="monounsaturates" name="monounsaturates" type="text" value="<?php echo $nutritional_information[0]['monounsaturates'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">
													<label>
														Of Which Polyunsaturates (g)
													</label>

													<input id="polyunsaturates" name="polyunsaturates" type="text" value="<?php echo $nutritional_information[0]['polyunsaturates'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">
													<label>
														Of Which Trans Fatty Acids (g)
													</label>

													<input id="trans_fatty_acids" name="trans_fatty_acids" type="text" value="<?php echo $nutritional_information[0]['trans_fatty_acids'] ?>" maxlength="100" class="form-control">
												</div>
											</div>

											<div class="sub-form-box">
												<div class="form-group">
													<label>
														Ash (g)
													</label>

													<input id="ash" name="ash" type="text" value="<?php echo $nutritional_information[0]['ash'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">
													<label>
														Water (g)
													</label>

													<input id="moisture" name="moisture" type="text" value="<?php echo $nutritional_information[0]['moisture'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">
													<label>
														Alcohol (g)
													</label>
													<input id="alcohol" name="alcohol" type="text" value="<?php echo $nutritional_information[0]['alcohol'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														cis-Mono (g)
													</label>
													<input id="cis_mono" name="cis_mono" type="text" value="<?php echo $nutritional_information[0]['cis_mono'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Omega3 (n-3) (g)
													</label>
													<input id="omega3" name="omega3" type="text" value="<?php echo $nutritional_information[0]['omega3'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Omega6 (n-6) (g)
													</label>
													<input id="omega6" name="omega6" type="text" value="<?php echo $nutritional_information[0]['omega6'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														cis-Poly (g)
													</label>
													<input id="cis_poly" name="cis_poly" type="text" value="<?php echo $nutritional_information[0]['cis_poly'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Cholesterol (g)
													</label>
													<input id="cholesterol" name="cholesterol" type="text" value="<?php echo $nutritional_information[0]['cholesterol'] ?>" maxlength="100" class="form-control">
												</div>
											</div>

											<div class="well sub-form-box">
												<h4>
													Minerals
												</h4>
												<div class="form-group">
													<label>
														Calcium (mg)
													</label>

													<input id="calcium" name="calcium" type="text" value="<?php echo $nutritional_information[0]['calcium'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">
													<label>
														Phosphorus (mg)
													</label>

													<input id="phosphorus" name="phosphorus" type="text" value="<?php echo $nutritional_information[0]['phosphorus'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">
													<label>
														Zinc (mg)
													</label>

													<input id="zinc" name="zinc" type="text" value="<?php echo $nutritional_information[0]['zinc'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">
													<label>
														Potassium (mg)
													</label>

													<input id="potassium" name="potassium" type="text" value="<?php echo $nutritional_information[0]['potassium'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">

													<label>
														Magnesium (mg)
													</label>

													<input id="magnesium" name="magnesium" type="text" value="<?php echo $nutritional_information[0]['magnesium'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">
													<label>
														Iron (mg)
													</label>

													<input id="iron" name="iron" type="text" value="<?php echo $nutritional_information[0]['iron'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">
													<label>
														Iodine (ug)
													</label>
													<input id="iodine" name="iodine" type="text" value="<?php echo $nutritional_information[0]['iodine'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Chloride (mg)
													</label>
													<input id="chloride" name="chloride" type="text" value="<?php echo $nutritional_information[0]['chloride'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Copper (mg)
													</label>
													<input id="copper" name="copper" type="text" value="<?php echo $nutritional_information[0]['copper'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Manganese (mg)
													</label>
													<input id="manganese" name="manganese" type="text" value="<?php echo $nutritional_information[0]['manganese'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Selenium (mg)
													</label>
													<input id="selenium" name="selenium" type="text" value="<?php echo $nutritional_information[0]['selenium'] ?>" maxlength="100" class="form-control">
												</div>
											</div>

											<div class="well sub-form-box">
												<h4>
													Vitamins
												</h4>

												<div class="form-group">
													<label>
														Vitamin A (mg)
													</label>
													<input id="vitamin_a" name="vitamin_a" type="text" value="<?php echo $nutritional_information[0]['vitamin_a'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">

													<label>
														Riboflavin (mg)
													</label>

													<input id="riboflavin" name="riboflavin" type="text" value="<?php echo $nutritional_information[0]['riboflavin'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">
													<label>
														Folic Acid (mg)
													</label>

													<input id="folic_acid" name="folic_acid" type="text" value="<?php echo $nutritional_information[0]['folic_acid'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">

													<label>
														Vitamin C (mg)
													</label>

													<input id="vitamin_c" name="vitamin_c" type="text" value="<?php echo $nutritional_information[0]['vitamin_c'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">

													<label>
														Thiamine(B1) (ug)
													</label>

													<input id="thiamine" name="thiamine" type="text" value="<?php echo $nutritional_information[0]['thiamine'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">
													<label>
														Vitamin B12 (ug)
													</label>
													<input id="vitamin_b12" name="vitamin_b12" type="text" value="<?php echo $nutritional_information[0]['vitamin_b12'] ?>" maxlength="100" class="form-control">
												</div>

												<div class="form-group">
													<label>
														Vitamin D (ug)
													</label>
													<input id="vitamin_d" name="vitamin_d" type="text" value="<?php echo $nutritional_information[0]['vitamin_d'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Vitamin A (ret eq) (ug)
													</label>
													<input id="vitamin_a_ret_eq" name="vitamin_a_ret_eq" type="text" value="<?php echo $nutritional_information[0]['vitamin_a_ret_eq'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Retinol (ug)
													</label>
													<input id="retinol" name="retinol" type="text" value="<?php echo $nutritional_information[0]['retinol'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Carotene (ug)
													</label>
													<input id="carotene" name="carotene" type="text" value="<?php echo $nutritional_information[0]['carotene'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Vitamin E (ug)
													</label>
													<input id="vitamin_e" name="vitamin_e" type="text" value="<?php echo $nutritional_information[0]['vitamin_e'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Vitamin K (ug)
													</label>
													<input id="vitamin_k" name="vitamin_k" type="text" value="<?php echo $nutritional_information[0]['vitamin_k'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Niacin (ug)
													</label>
													<input id="niacin" name="niacin" type="text" value="<?php echo $nutritional_information[0]['niacin'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Niacin total (ug)
													</label>
													<input id="niacin_total" name="niacin_total" type="text" value="<?php echo $nutritional_information[0]['niacin_total'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Tryptophan (ug)
													</label>
													<input id="tryptophan" name="tryptophan" type="text" value="<?php echo $nutritional_information[0]['tryptophan'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Pantothenic Acid (B5) (ug)
													</label>
													<input id="pantothenic_acid_b5" name="pantothenic_acid_b5" type="text" value="<?php echo $nutritional_information[0]['pantothenic_acid_b5'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Vitamin B6 (ug)
													</label>
													<input id="vitamin_b6" name="vitamin_b6" type="text" value="<?php echo $nutritional_information[0]['vitamin_b6'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Folates (B9) (ug)
													</label>
													<input id="folates_b9" name="folates_b9" type="text" value="<?php echo $nutritional_information[0]['folates_b9'] ?>" maxlength="100" class="form-control">
												</div>
												
												<div class="form-group">
													<label>
														Biotin (B7) (ug)
													</label>
													<input id="biotin_b7" name="biotin_b7" type="text" value="<?php echo $nutritional_information[0]['biotin_b7'] ?>" maxlength="100" class="form-control">
												</div>												
											</div>
											
											<div class="well sub-form-box">
												<h4>
													Other
												</h4>
												
												<div class="form-group">
													<label>							
														GI (estimated) (mg)
													</label>
													<input id="gi_estimated" name="gi_estimated" type="text" value="<?php echo $nutritional_information[0]['gi_estimated'] ?>" maxlength="100" class="form-control">
												</div>	
												
												<div class="form-group">
													<label>							
														GL (mg)
													</label>
													<input id="gl" name="gl" type="text" value="<?php echo $nutritional_information[0]['gl'] ?>" maxlength="100" class="form-control">
												</div>	
												
												<div class="form-group">
													<label>							
														Caffeine (mg)
													</label>
													<input id="caffeine" name="caffeine" type="text" value="<?php echo $nutritional_information[0]['caffeine'] ?>" maxlength="100" class="form-control">
												</div>	
											</div>
											
										</form>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php
				} ?>

			</section><!-- /.Left col -->

			<!-- right col (We are only adding the ID to make the widgets sortable)-->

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