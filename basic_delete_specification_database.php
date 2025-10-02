<?php 
require('make_secure.php');
require_once './classes/User.class.php';

if(!is_object($objUser))
{
	$objUser = new  User();	
}

$title = "IFS - Delete Specification";
include("include/header.php");
?>

<script type="text/javascript">
$(document).ready(function() {
		
	var validator = $("#basic_delete_specification").validate({
		rules: {
			specification_name: "required"
		},
		messages: {
			specification_name: "Specification name can't be empty"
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
			dataString = $("#basic_delete_specification").serialize();
			$("#ajax_load_error").html('');
			$("#msg").html('<span class="label label-warning" id="spn">Deleting Specification. Please Wait...</span>');
			$.ajax({
				type: "POST",  
				url: "basic_delete_specification_database.ajax",  
				data: dataString,  
				dataType: "html",
				success: function(response){
					//alert(response);
					if (response == 'delete_done')
					{
						$("#msg").html('<span class="label label-success" id="spn">Specification Deleted Successfully. Please Wait...</span>');
						setTimeout(function() {
							window.location = 'http://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#3-2';
						}, 3000);	
					}
					else if(response == 'delete_done_incomplete'){
						$("#msg").html('<span class="label label-success" id="spn">Specification Deleted Successfully. Please Wait…….</span>');
						setTimeout(function() {
							window.location = 'http://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#3-2';
						}, 3000);	
					}
					else
					{
						$("#msg").html('');
						$("#msg").html('<span class="label label-danger" id="spn">'+response+'</span>');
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
	
	<section class="content">		
	<div class="invite-dv">
		<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
		  <div class="panel panel-default">
			<div class="panel-heading" role="tab" id="headingOne">
			  <h4 class="panel-title">
				<a role="button" data-toggle="collapse" data-parent="#accordion" href="#1-1" aria-expanded="true" aria-controls="1-1">
				  Delete Basic Product Specification from Database<div class="collaps-arrow"></div>
				</a>
			  </h4>
			</div>
			<div id="1-1" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
			  <div class="panel-body">
				<div class="AA-form">
					<a class="pull-right next-btn" href="#" onclick="history.go(-1);">Back</a>
					<form class="sub-form" action="" id="basic_delete_specification" >
					<input id="basic_product_id" name="basic_product_id" type="hidden" value="<?php echo $_GET['basic_product_id']; ?>" />
					<input id="spec_type" name="spec_type" type="hidden" value="<?php echo $_GET['spec_type']; ?>" />
						<div class="form-group">
						  <div class="log-msg" id="msg"></div>
						  <span class="require-line"></span>
						</div>
						<div class="form-group">
						<?php if($_GET['spec_type']=='complete'){?>
						  <p>You are about to permanently delete a product specification from the IFS system. </p><br/>
<p>The specification will not be recoverable.</p><br/>
<p>Are you sure you want to do this?</p>
						<?php }else{?>
						  <p>You are about to permanently delete a product specification from the IFS system and will not be recoverable.</p><br/>

<p>Are you sure you want to do this?</p>
						<?php } ?>

						</div>
						<div class="form-group">
						<label></label>
						  <input id="submit" name="submit" type="submit" maxlength="50" value="Delete" class="btn">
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