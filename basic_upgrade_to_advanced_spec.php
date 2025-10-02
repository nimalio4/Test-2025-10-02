<?php 
require('make_secure.php');
require_once './classes/BasicProduct.class.php';

if(!is_object($objBasicProduct)){
	$objBasicProduct = new  BasicProduct();
}
$product_details      = $objBasicProduct->getProductDetails($_GET['basic_product_id']);

$title = "IFS - Upgrade to Advance Specification";
include("include/header.php");
?>

<script type="text/javascript" src="bootstrap/js/jquery.validate.js"></script>

<script type="text/javascript">

	$(document).ready(function() {

			var validator = $("#basic_upgrade_to_advanced_spec").validate({

					rules: {
					},

					messages: {
					},

					errorPlacement: function(error, element) {
						if ( element.is(":radio") )
						error.appendTo( element.parent().next().next() );
						else if ( element.is(":checkbox") )
						error.appendTo ( element.next() );
						else
						error.appendTo( element.next() );
					},

					submitHandler: function() {
						dataString = $("#basic_upgrade_to_advanced_spec").serialize();
						$("#ajax_load_error").html('');
						$("#msg").html('<span class="label label-warning" id="spn">Upgrading Specification. Please Wait...</span>');
						$.ajax({

								type: "POST",  
								url: "basic_upgrade_to_advanced_spec.ajax",  
								data: dataString,  
								dataType: "html",
								success: function(response){
									if (response == 'upgrade_specification_done')
									{
										$("#msg").html('<span class="label label-success" id="spn">Specification Upgraded Successfully. Please Wait...</span>');										
										setTimeout(function()
										{
											window.location = 'http://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#completed_specifications';
										}, 3000);	
									}										
									else
									{
										$("#msg").html('');

										$("#msg").html('<span class="label label-danger" id="spn">Failed Upgrading. Please try again.</span>');
									}
								}  
							});
						}
				});
		});

</script>
<style type="text/css">
	.upgrade-to-advance{
		text-align: center;
	}
	.upgrade-to-advance .btn{
		margin: 0px;
	    margin-top: 100px;
	    padding: 20px;
	    font-size: 18px;
	    margin: 100px 100px 0;
	    color: #ffffff;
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

	<section class="content">		
		<div class="invite-dv">
			<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
				<div class="panel panel-default">
					
					<div class="panel-heading" role="tab" id="headingOne">
						<h4 class="panel-title">
							<a role="button" data-toggle="collapse" data-parent="#accordion" href="#1-1" aria-expanded="true" aria-controls="1-1">
								Upgrade to Advanced Spec<div class="collaps-arrow"></div>
							</a>
						</h4>
					</div>

					<div id="1-1" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
						<div class="panel-body">
							<div class="AA-form">								
								<form class="sub-form" action="" id="basic_upgrade_to_advanced_spec" >
									<input id="url_key" name="url_key" type="hidden" value="<?php echo $_GET['basic_product_id']; ?>" />
									
									<div class="center upgrade-to-advance">
										<div class="log-msg" id="msg"></div>
										<h1><?=$product_details[0]['product_name'];?></h1>
										<h3><?=$product_details[0]['gfs_number'].'-'.$product_details[0]['brand_name'];?></h3>
										<span class="clear"></span>
										<input id="" name="submit" type="submit" maxlength="50" value="Upgrade" class="btn btn-primary btn-lg">
										<a class="btn btn-secondary btn-lg" href="#" onclick="history.go(-1);">Back</a>
									</div>
									
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>

<br><br><br>
</section><!-- /.content -->
</div><!-- /.content-wrapper -->

<?php 
include("include/footer.php");
?>