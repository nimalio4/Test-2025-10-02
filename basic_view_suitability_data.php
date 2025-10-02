<?php
require('make_secure.php');

require_once './classes/BasicProduct.class.php';
require_once './classes/User.class.php';
require_once './classes/Functions.class.php';

if (!is_object($objBasicProduct)) {
	$objBasicProduct = new  BasicProduct();
}

if(!is_object($objUser)){
	$objUser = new  User();
}

if(!is_object($objFunctions)){
	$objFunctions = new  Functions();
}
$raw_id		= $_GET['raw_id'];
$basic_product_id		= $_GET['basic_product_id'];

$product_details      = $objBasicProduct->getProductDetails($_GET['basic_product_id']);

$steps                = $objFunctions->getTempDataByProductIDBasic($product_details[0]['id']);

$manufacturer_details = $objBasicProduct->getManufacturerDetailsByProductID($product_details[0]['id']);
$suitability_data     = $objBasicProduct-> getSuitabilityDataByProductID($product_details[0]['id']);

$auth_user = $objUser->authAccessView_raw_material($manufacturer_details[0]['member_id'], $_SESSION['member_token'], $product_details[0]['id']);
$auth_edit = $objUser->authAccessEdit($manufacturer_details[0]['member_id'], $_SESSION['member_token']);

$data                 = explode('||',$suitability_data[0]['data']);

//adding data

$unsutable            = array();
in_array("Vegetarians", $data) ? '_' : array_push($unsutable,'Vegetarians');
in_array("Ovo-Lacto Vegetarians", $data) ? '_' : array_push($unsutable,'Ovo-Lacto Vegetarians');
in_array("Lacto Vegetarians", $data) ? '_' : array_push($unsutable,'Lacto Vegetarians');
in_array("Pescatarian", $data) ? '_' : array_push($unsutable,'Pescatarian');
in_array("Vegans", $data) ? '_' : array_push($unsutable,'Vegans');
in_array("Diabetics", $data) ? '_' : array_push($unsutable,'Diabetics');
in_array("Kosher Diet", $data) ? '_' : array_push($unsutable,'Kosher Diet');
in_array("Halal Diet", $data) ? '_' : array_push($unsutable,'Halal Diet');
in_array("Coeliacs", $data) ? '_' : array_push($unsutable,'Coeliacs');
in_array("People with Egg Allergies", $data) ? '_' : array_push($unsutable,'People with Egg Allergies');
in_array("People with Milk Allergies", $data) ? '_' : array_push($unsutable,'People with Milk Allergies');
in_array("People with Soya Allergies", $data) ? '_' : array_push($unsutable,'People with Soya Allergies');
in_array("People with Peanut Allergies", $data) ? '_' : array_push($unsutable,'People with Peanut Allergies');
in_array("People with Nut Allergies", $data) ? '_' : array_push($unsutable,'People with Nut Allergies');
in_array("People with Sesame Allergies", $data) ? '_' : array_push($unsutable,'People with Sesame Allergies');
in_array("People with Wheat Allergies", $data) ? '_' : array_push($unsutable,'People with Wheat Allergies');
in_array("People with Fish Allergies", $data) ? '_' : array_push($unsutable,'People with Fish Allergies');
in_array("People with Lupin Allergies", $data) ? '_' : array_push($unsutable,'People with Lupin Allergies');
in_array("People with Mollusc Allergies", $data) ? '_' : array_push($unsutable,'People with Mollusc Allergies');
in_array("People with Crustacean Allergies", $data) ? '_' : array_push($unsutable,'People with Crustacean Allergies');
in_array("People with Celery Allergies", $data) ? '_' : array_push($unsutable,'People with Celery Allergies');
in_array("People with Mustard Allergies", $data) ? '_' : array_push($unsutable,'People with Mustard Allergies');
in_array("People with Sulphur Dioxide Allergies", $data) ? '_' : array_push($unsutable,'People with Sulphur Dioxide Allergies');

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
		if($auth_user)
		{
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
			<a class="back-nav" href="/basic_view_completed_specification?basic_product_id=<?=$_GET['basic_product_id'] ?>&raw_id=<?=$raw_id;?>" title="Go Back to Product">
				<?php
				if($product_details[0]['gfs_number'] != ''){
					echo $product_details[0]['gfs_number']." - ";
				}echo $product_details[0]['brand_name']." - ".$product_details[0]['product_name']; ?>
			</a>
		</h3>
		<div class="AA-form">
			<a class="pull-right next-btn" id="bck_sum" href="/basic_view_completed_specification?basic_product_id=<?=$_GET['basic_product_id'] ?>&raw_id=<?=$raw_id;?>" >
				Back to Summary
			</a>
			<br/><br/>


			<?php
			if($steps[0]['nutritional_information'] == 'N' && $_SESSION['user_type'] != 'readonly'){
				?>					<?php
				if(!$auth_edit){
					?>

					<a class="pull-right next-btn" href="/basic_add_nutritional_information?basic_product_id=<?=$_GET['basic_product_id'] ?>&raw_id=<?=$raw_id;?>" >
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

				<a class="pull-right next-btn" href="/basic_view_nutritional_information?basic_product_id=<?=$_GET['basic_product_id'] ?>&raw_id=<?=$raw_id;?>" >
					Next
					<span class="glyphicon glyphicon-arrow-right">
					</span>
				</a>

				<?php
			} ?>

			<?php
			if($_SESSION['user_type'] != 'readonly'){
				?>
				<?php
				if(!$auth_edit){
					?>
					<a class="pull-right next-btn" href="basic_edit_suitability_data?basic_product_id=<?php echo $_GET['basic_product_id'] ?>&raw_id=<?=$raw_id;?>">
						Edit
					</a>
					<?php
				}?>
				<?php
			}?>


			<?php
			if($steps[0]['product_details'] == 'N' && $_SESSION['user_type'] != 'readonly'){
				?>					<?php
				if(!$auth_edit){
					?>

					<a class="pull-right next-btn" href="/basic_add_product_details?basic_product_id=<?=$_GET['basic_product_id'] ?>&raw_id=<?=$raw_id;?>" >
						<span class="glyphicon glyphicon-arrow-left">
						</span>Back
					</a>

					<?php
				}
			}
			else
			{
				?>

				<a class="pull-right next-btn" href="/basic_view_product_details?basic_product_id=<?=$_GET['basic_product_id'] ?>&raw_id=<?=$raw_id;?>" >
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
								Suitability Data
								<div class="collaps-arrow">
								</div>
							</a>
						</h4>
					</div>
					<div id="1-1" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
						<div class="panel-body">
							<div class="AA-form">
								<div class="form-group step-suitability">
									<p>
										<strong>
											Unsuitable for:
										</strong>
									</p>
									<div class="table-responsive form-tbl">
										<table class="table">
											<?php
											$reason;
											for($i = 0;$i < count($data);$i++)
											{
											if($data[$i]=='Diabetics'){$reason=' - <b>[Reason - '.$suitability_data[0]['diabetics_reason'].']</b>';}
											else if($data[$i]=='Kosher Diet'){$reason=' - <b>[Reason - '.$suitability_data[0]['kosher_diet_reason'].']</b>';}
											else if($data[$i]=='Halal Diet'){$reason=' - <b>[Reason - '.$suitability_data[0]['halal_diet_reason'].']</b>';}
											else{$reason='';}
												if($i % 2 == 0)
												{													
													echo '<tr class="tbl-info dark-bg">					
													<td>'.$data[$i].$reason.'</td>
													</tr>';
												}
												else
												{
													echo '<tr class="tbl-info light-bg">
													<td>'.$data[$i].$reason.'</td>
													</tr>';
												}

											} ?>
										</table>
									</div>
								</div>

								<div class="form-group step-suitability">
									<p>
										<strong>
											Suitable for:
										</strong>
									</p>
									<div class="table-responsive form-tbl">
										<table class="table">
											<?php
											for($i = 0;$i < count($unsutable);$i++)
											{
												if($i % 2 == 0)
												{
													echo '<tr class="tbl-info dark-bg">
													<td>'.$unsutable[$i].'</td>
													</tr>';
												}
												else
												{
													echo '<tr class="tbl-info light-bg">
													<td>'.$unsutable[$i].'</td>
													</tr>';
												}

											} ?>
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
include("include/footer.php")
?>