<?php 
require('make_secure.php');

$title = "IFS - Copy Basic Specification";
include("include/header.php");
?>

<script type="text/javascript" src="bootstrap/js/jquery.validate.js"></script>

<script type="text/javascript">

	$(document).ready(function() {

			var validator = $("#copy_specification_basic").validate({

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
						dataString = $("#copy_specification_basic").serialize();
						$("#ajax_load_error").html('');
						$("#msg").html('<span class="label label-warning" id="spn">Copying Specification. Please Wait...</span>');
						$.ajax({

								type: "POST",  
								url: "copy_specification_basic.ajax",  
								data: dataString,  
								dataType: "html",
								success: function(response){///alert(response);
									if (response == 'copy_specification_done')
									{
										$("#msg").html('<span class="label label-success" id="spn">Specification Copied Successfully. Please Wait...</span>');										
										setTimeout(function()
										{
											window.location = 'http://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#completed_specifications';
										}, 3000);	
									}										
									else
									{
										$("#msg").html('');

										$("#msg").html('<span class="label label-danger" id="spn">Failed Duplicating. Please try again.</span>');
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
								Copy Basic Specification<div class="collaps-arrow"></div>
							</a>
						</h4>
					</div>

					<div id="1-1" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
						<div class="panel-body">
							<div class="AA-form">
								<a class="pull-right next-btn" href="#" onclick="history.go(-1);">Back</a>
								<form class="sub-form" action="" id="copy_specification_basic" >
									<input id="url_key" name="url_key" type="hidden" value="<?php echo $_GET['product_id']; ?>" />
									<div class="form-group">
										<label></label>
										<div class="log-msg" id="msg"></div>
										<span class="require-line"></span>
									</div>

									<div class="form-group">
										<label>New Specification Name</label>
										<input id="specification_name" name="specification_name" type="text" value="" maxlength="100" class="form-control" />
										<span class="require-line"></span>
									</div>

									<div class="form-group">
										<label></label>
										<input id="submit" name="submit" type="submit" maxlength="50" value="Copy" class="btn">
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