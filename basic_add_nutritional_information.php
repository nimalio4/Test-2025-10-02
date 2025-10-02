<?php //added via git bash
require('make_secure.php'); 
require_once './classes/BasicProduct.class.php';
require_once './classes/Functions.class.php';

if(!is_object($objBasicProduct)){
	$objBasicProduct = new  BasicProduct();	
}

if(!is_object($objFunctions)){
	$objFunctions = new  Functions();	
}

if($_GET['basic_product_id'] != $_SESSION['basic_product_id'] && !empty($_GET['basic_product_id'])){
	$input_product_id = "<input id=\"basic_product_id\"  name=\"basic_product_id\" type=\"hidden\" value=\"".$_GET['basic_product_id']."\" />"; 
}

if($_GET['basic_product_id']){
	$basic_product_id = $_GET['basic_product_id']; 
}
else if($_SESSION['basic_product_id']){
	$basic_product_id = $_SESSION['basic_product_id'];
}

if($basic_product_id){
	$product_details 	= $objBasicProduct->getProductDetails($basic_product_id);
	$steps 				= $objFunctions->getTempDataByProductIDBasic($product_details[0]['id']);
	$all_steps_done 	= $objFunctions->checkAllStepsDoneBasic($product_details[0]['id']);

	if($steps[0]['nutritional_information'] == 'Y' && !$all_steps_done){
		header('location: http://'.$_SERVER["SERVER_NAME"].'/basic_view_incomplete_specification?basic_product_id='.$basic_product_id);
	}
	else if($steps[0]['nutritional_information'] == 'Y' && $all_steps_done){
		header('location: http://'.$_SERVER["SERVER_NAME"].'/basic_view_completed_specification?basic_product_id='.$basic_product_id);
	}

	$title = "IFS - Add Nutritional Information";	
	include("include/header.php");
	?>
	<link type="text/css" href="bootstrap/css/ui.theme.css" rel="stylesheet" />
	<script src="bootstrap/js/jquery-migrate-1.2.1.min.js"></script>
	<script type="text/javascript">
		$(document).ready(function() {
				var validator = $("#add_nutritional_information").validate({
						rules: {
							kcals: {
								required: true
							},
							kjoules: {
								required: true
							},
							protein: {
								required: true
							},
							carbohydrate: {
								required: true
							},
							sugars: {
								required: true
							},
							fat: {
								required: true
							}, 
							saturates: {
								required: true
							},
							diatery_fibre: {
								required: true
							},
							sodium: {
								required: true
							}, 
							total_salt: {
								required: true
							},
							added_salt: {
								required: true
							}
						},							
		
						messages: {
						
						},

						errorPlacement: function(error, element) {
							if ( element.is(":radio") )
							error.appendTo( element.parent().next().next() );
							else if ( element.is(":checkbox") )
							error.appendTo ( element.next() );
							else
							error.appendTo( element.next().next().next() );
						},

						submitHandler: function() {
							dataString = $("#add_nutritional_information").serialize();						
							$("#msg").html('<span class="label label-success" id="spn">Saving. Please Wait..</span>');
							$.ajax({
									type: "POST",  
									url: "basic_save_step",  
									data: dataString,  
									dataType: "html",
									success: function(response){										
										if (response == 'nutritional_information_done')
										{
											$("#msg").html('<span class="label label-success" id="spn">Saved Successfully. Please Wait...</span>');
											setTimeout(function() {							
													<?php
													if ($_SESSION['basic_product_id'])
													{
														?>
							
														<?php 
														if($steps[0]['allergen_and_intolerance_data'] == 'N' ){
															?>
															window.location = 'http://<?php echo $_SERVER["SERVER_NAME"] ?>/basic_add_allergen_and_intolerance_data?basic_product_id=<?php echo $basic_product_id ?>';
								
															<?php	
														}
														else{
															?>
															window.location = 'http://<?php echo $_SERVER["SERVER_NAME"] ?>/basic_view_allergen_and_intolerance_data?basic_product_id=<?php echo $basic_product_id ?>';
								
															<?php	
														}
														?>
														<?php
													}
													else 
													{
														?>
								
														<?php 
														if($steps[0]['allergen_and_intolerance_data'] == 'N' ){
															?>
															window.location = 'http://<?php echo $_SERVER["SERVER_NAME"] ?>/basic_add_allergen_and_intolerance_data?basic_product_id=<?php echo $basic_product_id ?>';
								
															<?php	
														}
														else{
															?>
															window.location = 'http://<?php echo $_SERVER["SERVER_NAME"] ?>/basic_view_allergen_and_intolerance_data?basic_product_id=<?php echo $basic_product_id ?>';
								
															<?php	
														}
														?>
								
														<?php
													}
													?>
					
												}, 3000);	
										}
										else if (response == 'nutritional_information_done_all')
										{
											$("#msg").html('<span class="label label-success" id="spn">Saved Successfully. Please Wait...</span>');
											setTimeout(function() {
													window.location = 'http://<?php echo $_SERVER["SERVER_NAME"] ?>/basic_view_completed_specification?basic_product_id=<?php echo $basic_product_id ?>';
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
			if($_SESSION['user_type'] == 'admin' || $_SESSION['user_type'] == 'superadmin'){
				include("include/basic/basic_form-navigation.php");
			}

			if($_SESSION['user_type'] == 'readonly'){
				echo "<div style=\"text-align:center; color:red;\">You don't have permission to access this page.</div>"; 
			}
			else{
			?>	
	
			<h3>Step 4 - Add Nutritional information</h3>
			
			<div class="AA-form">
					<a class="pull-right next-btn" id="bck_end" href="/basic_view_completed_specification?basic_product_id=<?=$basic_product_id ?>" >
						Back to Summary
					</a>
			</div>
			
			<div>
				<div class="log-msg" id="msg"></div>
				<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
					<div class="panel panel-default">
						<div class="panel-heading" role="tab" id="headingOne">
							<h4 class="panel-title">
								<a role="button" data-toggle="collapse" data-parent="#accordion" href="#1-1" aria-expanded="true" aria-controls="1-1">
									Nutritional Information<div class="collaps-arrow"></div>
								</a>
							</h4>
						</div>
						<div id="1-1" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
							<div class="panel-body">
								<form id="add_nutritional_information" autocomplete="off" method="get" action="" class="AA-form">
									<input class="pull-right submit" href="#" type="submit" value="Next" id="submit" />
									
									<?php echo $input_product_id; ?>
									<input id="add_product_step"  name="add_product_step" type="hidden" value="nutritional_information" />
									<div class="well sub-form-box">
										<h4>MANDATORY NUTRIENTS REQUIRED</h4>
										<p><b>Energy</b></p>
										<div class="group-pack">
											<div class="form-group">
												<label>Kcals <span>*</span></label>
												<input id="kcals" name="kcals" type="text" value="" maxlength="100" class="form-control"> 
												<span class="er"></span>
												<span></span>
											</div>
											<div class="form-group">
												<label>Kjoules (kJ) <span>*</span></label>
												<input id="kjoules" name="kjoules" type="text" value="" maxlength="100" class="form-control"> 
												<span class="er"></span>
												<span></span>
											</div>
										</div>
										<div class="group-pack">
											<div class="form-group">
												<label>Protein (g) <span>*</span></label>
												<input id="protein" name="protein" type="text" value="" maxlength="100" class="form-control">
												<span class="er"></span>
											</div>
										</div>
										<div class="group-pack">
											<div class="form-group">
												<label>Available Carbohydrate (g) <span>*</span></label>
												<input id="carbohydrate" name="carbohydrate" type="text" value="" maxlength="100" class="form-control">
												<span class="er"></span>
											</div>
											<div class="form-group">
												<label>Of Which Sugars (g) <span>*</span></label>
												<input id="sugars" name="sugars" type="text" value="" maxlength="100" class="form-control">
												<span class="er"></span>
											</div>
										</div>	
										<div class="group-pack">
											<div class="form-group">
												<label>Fat (g) <span>*</span></label>
												<input id="fat" name="fat" type="text" value="" maxlength="100" class="form-control">
												<span class="er"></span>
											</div>
											<div class="form-group">
												<label>Of Which Saturates (g) <span>*</span></label>
												<input id="saturates" name="saturates" type="text" value="" maxlength="100" class="form-control">
												<span class="er"></span>
											</div>
										</div>
										<div class="group-pack">
											<div class="form-group">
												<label>Total Salt (g) <span>*</span></label>
												<input id="total_salt" name="total_salt" type="text" value="" maxlength="100" class="form-control"> 
												<span class="er"></span>
												<span></span>
											</div>
											<div class="form-group">
												<label>Added Salt (g) <span>*</span></label>
												<input id="added_salt" name="added_salt" type="text" value="" maxlength="100" class="form-control">
												<span class="er"></span>
											</div>
											<div class="form-group">
												<label>Dietary Fibre (g) <span>*</span></label>
												<input id="diatery_fibre" name="diatery_fibre" type="text" value="" maxlength="100" class="form-control">
												<span class="er"></span>
											</div>
										</div>
										<div class="group-pack">
											<div class="form-group">
												<label>Sodium (mg) <span>*</span></label>
												<input id="sodium" name="sodium" type="text" value="" maxlength="100" class="form-control">
												<span class="er"></span>
											</div>
										</div>
									</div>
									<div class="sub-form-box">
										<div class="form-group">
											<label>Nitrogen Factor Used</label>
											<input id="nitrogen" name="nitrogen" type="text" value="" maxlength="100" class="form-control">
										</div>
									</div>	
									<div class="well sub-form-box">
										<div class="form-group">
												<label>Total Carbohydrate (g)</label>
												<input id="total_cabohi" name="total_cabohi" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Of Which Starch (g)</label>
											<input id="starch" name="starch" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Added Sugar (g)</label>
											<input id="added_sugar" name="added_sugar" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Oligosaccharide (g)</label>
											<input id="oligosaccharide" name="oligosaccharide" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>NSP (g)</label>
											<input id="nsp" name="nsp" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Glucose (g)</label>
											<input id="glucose" name="glucose" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Galactose (g)</label>
											<input id="galactose" name="galactose" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Fructose (g)</label>
											<input id="fructose" name="fructose" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Sucrose (g)</label>
											<input id="sucrose" name="sucrose" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Lactose (g)</label>
											<input id="lactose" name="lactose" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Maltose (g)</label>
											<input id="maltose" name="maltose" type="text" value="" maxlength="100" class="form-control">
										</div>
									</div>
									<div class="well sub-form-box">
										<h4>Fat</h4>
										<div class="form-group">
											<label>Of Which Monounsaturates (g)</label>
											<input id="monounsaturates" name="monounsaturates" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Of Which Polyunsaturates (g)</label>
											<input id="polyunsaturates" name="polyunsaturates" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Of Which Trans Fatty Acids (g)</label>
											<input id="trans_fatty_acids" name="trans_fatty_acids" type="text" value="" maxlength="100" class="form-control">
										</div>
									</div>
									<div class="sub-form-box">
										<div class="form-group">
											<label>Ash (g)</label>
											<input id="ash" name="ash" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Water (g)</label>
											<input id="moisture" name="moisture" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Alcohol (g)</label>
											<input id="alcohol" name="alcohol" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>cis-Mono (g)</label>
											<input id="cis_mono" name="cis_mono" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Omega3 (n-3) (g)</label>
											<input id="omega3" name="omega3" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Omega6 (n-6) (g)</label>
											<input id="omega6" name="omega6" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>cis-Poly (g)</label>
											<input id="cis_poly" name="cis_poly" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Cholesterol (g)</label>
											<input id="cholesterol" name="cholesterol" type="text" value="" maxlength="100" class="form-control">
										</div>
									</div>
									<div class="well sub-form-box">
										<h4>Minerals</h4>
										<div class="form-group">
											<label>Calcium (mg)</label>
											<input id="calcium" name="calcium" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Phosphorus (mg)</label>
											<input id="phosphorus" name="phosphorus" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Zinc (mg)</label>
											<input id="zinc" name="zinc" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Potassium (mg)</label>
											<input id="potassium" name="potassium" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Magnesium (mg)</label>
											<input id="magnesium" name="magnesium" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Iron (mg)</label>
											<input id="iron" name="iron" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Iodine (ug)</label>
											<input id="iodine" name="iodine" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Chloride (mg)</label>
											<input id="chloride" name="chloride" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Copper (mg)</label>
											<input id="copper" name="copper" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Manganese (mg)</label>
											<input id="manganese" name="manganese" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Selenium (mg)</label>
											<input id="selenium" name="selenium" type="text" value="" maxlength="100" class="form-control">
										</div>
									</div>
					
									<div class="well sub-form-box">
										<h4>Vitamins</h4>
										<div class="form-group">
											<label>Vitamin A (mg)</label>
											<input id="vitamin_a" name="vitamin_a" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Riboflavin (mg)</label>
											<input id="riboflavin" name="riboflavin" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Folic Acid (mg)</label>
											<input id="folic_acid" name="folic_acid" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Vitamin C (mg)</label>
											<input id="vitamin_c" name="vitamin_c" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Thiamine(B1) (ug)</label>
											<input id="thiamine" name="thiamine" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Vitamin B12 (ug)</label>
											<input id="vitamin_b12" name="vitamin_b12" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Vitamin D (ug)</label>
											<input id="vitamin_d" name="vitamin_d" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Vitamin A (ret eq) (ug)</label>
											<input id="vitamin_a_ret_eq" name="vitamin_a_ret_eq" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Retinol (ug)</label>
											<input id="retinol" name="retinol" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Carotene (ug)</label>
											<input id="carotene" name="carotene" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Vitamin E (ug)</label>
											<input id="vitamin_e" name="vitamin_e" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Vitamin K (ug)</label>
											<input id="vitamin_k" name="vitamin_k" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Niacin (ug)</label>
											<input id="niacin" name="niacin" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Niacin total (ug)</label>
											<input id="niacin_total" name="niacin_total" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Tryptophan (ug)</label>
											<input id="tryptophan" name="tryptophan" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Pantothenic Acid (B5) (ug)</label>
											<input id="pantothenic_acid_b5" name="pantothenic_acid_b5" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Vitamin B6 (B5) (ug)</label>
											<input id="vitamin_b6" name="vitamin_b6" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Folates (B9) (ug)</label>
											<input id="folates_b9" name="folates_b9" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Biotin (B7) (ug)</label>
											<input id="biotin_b7" name="biotin_b7" type="text" value="" maxlength="100" class="form-control">
										</div>
									</div>
									<div class="well sub-form-box">
										<h4>Other</h4>
										<div class="form-group">
											<label>GI (estimated) (mg)</label>
											<input id="gi_estimated" name="gi_estimated" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>GL (mg)</label>
											<input id="gl" name="gl" type="text" value="" maxlength="100" class="form-control">
										</div>
										<div class="form-group">
											<label>Caffeine (mg)</label>
											<input id="caffeine" name="caffeine" type="text" value="" maxlength="100" class="form-control">
										</div>
									</div>
								</form>				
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
else{
	header('location: http://'.$_SERVER["SERVER_NAME"].'/specification_database.php');
}
?>