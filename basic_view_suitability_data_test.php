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
<style type="text/css">
.step-suitability {
    margin-bottom: 25px;
    padding: 15px;
    border-radius: 12px;
    border: 2px solid #e0e8ff;
    background: #e0e8ff3d;
}

.step-suitability h3 {
  font-size: 18px;
  font-weight: 700;
  margin-bottom: 15px;
  color: #007bff;
}

.icon-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
  gap: 20px;
  text-align: center;
}

.icon-item {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.icon-circle {
  width: 70px;
  height: 70px;
  border-radius: 50%;
  background: #f0f0f0; /* default grey circle */
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
}

.icon-circle img {
  width: 40px;
  height: 40px;
}

.icon-item span {
  margin-top: 8px;
  font-size: 13px;
  font-weight: 600;
  color: #555;
  text-transform: capitalize; 
}

.item-reason small {
  display: block;
  font-size: 11px;
  color: #999;
  margin-top: 10px;
}

/* Highlight when active */
.icon-circle.active {
  background: #fff;
  box-shadow: 0 0 12px rgba(0,0,0,0.2);
}


</style>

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
							<!----------------Unsuitable------------------>
							<div class="step-suitability">
							    <h3>Unsuitable for</h3>
							    <div class="icon-grid">
							        <?php
							        $unsuitableItems = [
							            "Vegetarians" => "assets/Icons-sutability/vegetarians_bw.png",
							            "Ovo-Lacto Vegetarians"=>"assets/Icons-sutability/ovo_lacto_vegetarians_bw.png",
							            "Lacto Vegetarians" => "assets/Icons-sutability/lacto_vegetarians_bw.png",
							            "Pescatarian" => "assets/Icons-sutability/pescatarian_bw.png",
							            "Vegans" => "assets/Icons-sutability/vegan_bw.png",
							            "Diabetics" => "assets/Icons-sutability/diabetics_bw.png",
							            "Kosher Diet" => "assets/Icons-sutability/kosher_diet_bw.png",
							            "Halal Diet" => "assets/Icons-sutability/halal_diet_bw.png",
							            "Coeliacs" => "assets/Icons-sutability/coeliacs_bw.png",
							            "People with Egg Allergies" => "assets/Icons-sutability/egg_allergies_bw.png",
							            "People with Milk Allergies" => "assets/Icons-sutability/milk_bw.png",
							            "People with Soya Allergies" => "assets/Icons-sutability/soya_bw.png",
							            "People with Peanut Allergies" => "assets/Icons-sutability/peanut_bw.png",
							            "People with Nut Allergies" => "assets/Icons-sutability/nut_bw.png",
							            "People with Sesame Allergies" => "assets/Icons-sutability/sesame_bw.png",
							            "People with Wheat Allergies" => "assets/Icons-sutability/wheat_bw.png",
							            "People with Fish Allergies" => "assets/Icons-sutability/fish_bw.png",
							            "People with Lupin Allergies" => "assets/Icons-sutability/lupin_bw.png",
							            "People with Mollusc Allergies" => "assets/Icons-sutability/mollusc_bw.png",
							            "People with Crustacean Allergies"=>"assets/Icons-sutability/crustacean_bw.png",
							            "People with Celery Allergies" => "assets/Icons-sutability/celery_bw.png",
							            "People with Mustard Allergies" => "assets/Icons-sutability/mustard_bw.png",
							            "People with Sulphur Dioxide Allergies" => "assets/Icons-sutability/sulphur_dioxide_bw.png" ];

							       foreach($data as $item){
									    if($item == "Diabetics"){ 
									        $diabetics_reason = "<b>Diabetics</b> - [Reason - ".$suitability_data[0]['diabetics_reason']."]"; 
									    }
									    else if($item == "Kosher Diet"){ 
									        $kosher_diet_reason = "<b>Kosher Diet</b> - [Reason - ".$suitability_data[0]['kosher_diet_reason']."]"; 
									    }
									    else if($item == "Halal Diet"){ 
									        $halal_diet_reason = "<b>Halal Diet</b> - [Reason - ".$suitability_data[0]['halal_diet_reason']."]"; 
									    }
									    if(!empty($item)){
									    	  echo '<div class="icon-item">
									            <div class="icon-circle">
									                <img src="'.$unsuitableItems[$item].'" alt="'.$item.'">
									            </div>
									            <span>'.$item.'</span>									           
									          </div>';
									    }									  
									}
							        ?>
							    </div>
							    <div class="item-reason"><?=($diabetics_reason ? '<small>'.$diabetics_reason.'</small>' : '');?></div>
							    <div class="item-reason"><?=($kosher_diet_reason ? '<small>'.$kosher_diet_reason.'</small>' : '');?></div>
							    <div class="item-reason"><?=($halal_diet_reason ? '<small>'.$halal_diet_reason.'</small>' : '');?></div>
							</div>
							
							<!----------------Suitable------------------>
							<div class="step-suitability">
							    <h3>Suitable for</h3>
							    <div class="icon-grid">
							        <?php
							        $suitableItems = [
							            "Vegetarians" => "assets/Icons-sutability/vegetarians_c.png",
							            "Ovo-Lacto Vegetarians" => "assets/Icons-sutability/ovo_lacto_vegetarians_c.png",
							            "Lacto Vegetarians" => "assets/Icons-sutability/lacto_vegetarians_c.png",
							            "Pescatarian" => "assets/Icons-sutability/pescatarian_c.png",
							            "Vegans" => "assets/Icons-sutability/vegan_c.png",
							            "Diabetics" => "assets/Icons-sutability/diabetics_c.png",
							            "Kosher Diet" => "assets/Icons-sutability/kosher_diet_c.png",
							            "Halal Diet" => "assets/Icons-sutability/halal_diet_c.png",
							            "Coeliacs" => "assets/Icons-sutability/coeliacs_c.png",
							            "People with Egg Allergies" => "assets/Icons-sutability/egg_allergies_c.png",
							            "People with Milk Allergies" => "assets/Icons-sutability/milk_c.png",
							            "People with Soya Allergies" => "assets/Icons-sutability/soya_c.png",
							            "People with Peanut Allergies" => "assets/Icons-sutability/peanut_c.png",
							            "People with Nut Allergies" => "assets/Icons-sutability/nut_c.png",
							            "People with Sesame Allergies" => "assets/Icons-sutability/sesame_c.png",
							            "People with Wheat Allergies" => "assets/Icons-sutability/wheat_c.png",
							            "People with Fish Allergies" => "assets/Icons-sutability/fish_c.png",
							            "People with Lupin Allergies" => "assets/Icons-sutability/lupin_c.png",
							            "People with Mollusc Allergies" => "assets/Icons-sutability/mollusc_c.png",
							            "People with Crustacean Allergies"=>"assets/Icons-sutability/crustacean_c.png",
							            "People with Celery Allergies" => "assets/Icons-sutability/celery_c.png",
							            "People with Mustard Allergies" => "assets/Icons-sutability/mustard_c.png",
							            "People with Sulphur Dioxide Allergies" => "assets/Icons-sutability/sulphur_dioxide_c.png"
							        ];

							       foreach($unsutable as $item){
								    echo '<div class="icon-item">
								            <div class="icon-circle">
								                <img src="'.$suitableItems[$item].'" alt="'.$item.'">
								            </div>
								            <span>'.$item.'</span>
								          </div>';
									}

							        ?>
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