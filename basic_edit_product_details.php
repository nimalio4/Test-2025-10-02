<?php
require('make_secure.php');

require_once './classes/BasicProduct.class.php';
require_once './classes/Functions.class.php';
require_once './classes/User.class.php';

if(!is_object($objBasicProduct)){
	$objBasicProduct = new  BasicProduct();
}

if(!is_object($objFunctions)){
	$objFunctions = new  Functions();
}

if(!is_object($objUser)){
	$objUser = new  User();
}

if(!isset($_GET['basic_product_id'])){
	header('Location: http://'.$_SERVER["SERVER_NAME"].'/specification_database.php');
}

$product_details      = $objBasicProduct->getProductDetails($_GET['basic_product_id']);
$data                 = explode('||',$product_details[0]['product_approved_by_uk']);

$steps                = $objFunctions->getTempDataByProductID($product_details[0]['id']);
$manufacturer_details = $objBasicProduct->getManufacturerDetailsByProductID($product_details[0]['id']);
$auth_user            = $objUser->authAccessEdit($manufacturer_details[0]['member_id'], $_SESSION['member_token']);

$title                = "IFS - Edit Product - ".($product_details[0]['gfs_number'] != '' ? $product_details[0]['gfs_number']." - " : '').$product_details[0]['product_name'];

include("include/header.php");
?>
<script type="text/javascript">
	$(document).ready(function()
		{
			var validator = $("#edit_product_details").validate(
				{
					rules:
					{
						brand_name: "required",
						product_name: "required",
						product_code: "required",
						pack_size: "required",
						legal_ingredient_declaration: "required",
						product_image_up: "required"
					},
					messages:
					{
						brand_name: "Brand Name cannot be empty",
						product_name: "Product Name cannot be empty",
						product_code: "Product Code cannot be empty",
						pack_size: "Pack Size cannot be empty",
						legal_ingredient_declaration: "Field cannot be empty",
						product_image_up: "Upload a hi-res image of your company logo"
					},

					errorPlacement: function(error, element)
					{
						if ( element.is(":radio") )
						error.appendTo( element.parent().next().next() );
						else if ( element.is(":checkbox") )
						error.appendTo ( element.next() );
						else
						error.appendTo( element.next() );
					},

					submitHandler: function()
					{
						dataString = $("#edit_product_details").serialize();
						$("#msg").html('<span class="label label-success" id="spn">Saving. Please Wait...</span>');
						$.ajax(
							{
								type: "POST",
								url: "basic_edit_step",
								data: dataString,
								dataType: "html",
								success: function(response)
								{//alert(response);
									if (response == 'edit_product_details_done')
									{
										$("#msg").html('');
										$("#msg").html('<span class="label label-success" id="spn">Saved Successfully. Please Wait...</span>');
										setTimeout(function()
											{
												window.location = 'http://<?php echo $_SERVER["SERVER_NAME"] ?>/basic_view_product_details?basic_product_id=<?php echo $_GET["basic_product_id"]; ?>';
											}, 3000);
									}
									else
									{
										$("#msg").html('');
										$("#msg").html('<span class="label label-danger" id="spn">Failed saving data. Please try again.</span>');
									}
								}
							});
					}

				});
			
		});
		
	function uploadFiles(element, name, typ) {
	    const file = element.files[0];
	    if (!file) return;

	    // ---------- validate ----------
	    const ext = file.name.split('.').pop().toLowerCase();
	    const allowed = ['gif', 'png', 'jpg', 'jpeg'];

	    if (typ === 'e' && $.inArray(ext, allowed) === -1) {
	        alert('Invalid file type!');
	        element.value = '';
	        return;
	    }

	    if (file.size > 2 * 1024 * 1024) { // 2MB limit
	       alert('File is too large! Maximum size allowed is 2 MB.');
	        element.value = '';
	        return;
	    }

	    // ---------- preview ----------
	    const reader = new FileReader();
	    reader.onload = function (e) {
	        const output = document.getElementById(name + '_preview');
	        const container = document.getElementById(name + '_preview_container');
	        container.style.display = "block";
	        output.src = e.target.result;
	        output.style.display = "block";
	    };
	    reader.readAsDataURL(file);

	    // ---------- upload ----------
	    const data = new FormData();
	    data.append('file', file);

	    $.ajax({
	        url: 'basic_product_img_upload',
	        type: 'POST',
	        data: data,
	        dataType: 'json',
	        cache: false,
	        processData: false,
	        contentType: false,
	        success: function (res) {
	            if (res.error) {
	                alert(res.error);
	                element.value = '';
	            } else {
	                $("input[name=" + name + "_path]").val(res.path);
	                $("#" + name + "_del").show();
	            }
	        },
	        error: function (xhr, status) {
	            $("#ajax_load_error").html(status);
	        }
	    });
	}

	
	function removeCert(name)
	{
		var container = document.getElementById('product_image_preview_container');
	
		if (confirm("Are you sure you want to remove product image?") == true)
		{
			var path = $("input[name="+name+"_path]").val();

			$.ajax(
				{
					type: "POST",
					url: "remove_certificate",
					data: "path=" + path,
					dataType: "html",
					success: function(response)
					{
						if (response == 'certificate removed')
						{
							$("input[name="+name+"_path]").val('');
							$("#"+name+"_del").hide();
							$("#"+name+"_up").val('');
							$("#"+name).val('');
							container.style.display = "none";

						}
						else
						{
							alert('product image removal failed. Please try again.');
						}
					}
				});
		}
	}

	function deleteCert(name,typ,name_date_field)
	{
		if (confirm("Are you sure you want to remove product image?") == true)
		{
			var path = $("input[name="+name+"_path]").val();

			$.ajax(
				{
					type: "POST",
					url: "remove_certificate?del=yes",
					data: "path=" + path,
					dataType: "html",
					success: function(response)							
					{//alert(response);
						if (response == 'certificate removed')
						{
							$("input[name="+name+"_path]").val('');
							$("#"+name+"_del").hide();
							$("#"+name+"_up").val('');
							$("#"+name).val('');
							$("#"+name_date_field).val('');

							$("#"+name+"_div").hide();
							var addHtml = '';								
							if(typ == 'e')
							{
								addHtml = ' <input name="'+name+'_up" type="file" size="50" id="'+name+'_up" onchange="uploadFiles(this,\''+name+'\',\'e\');" />';
							}
							$("div#"+name+"_sub").html("");
							$("div#"+name+"_sub").html(addHtml);

						}
						else
						{
							alert('product image removal failed. Please try again.');
						}
					}
				});
		}
	}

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
		
		if($_SESSION['user_type'] == 'readonly' || $auth_user){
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
			<a class="pull-right next-btn" id="bck_end" href="/basic_view_completed_specification?basic_product_id=<?=$_GET['basic_product_id'] ?>" >
				Back to Summary
			</a>
		</div>
			
		<div>
			<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
				<div class="panel panel-default">
					<div class="panel-heading" role="tab" id="headingOne">
						<h4 class="panel-title">
							<a role="button" data-toggle="collapse" data-parent="#accordion" href="#1-1" aria-expanded="true" aria-controls="1-1">
								Product Details
								<div class="collaps-arrow">
								</div>
							</a>
						</h4>
					</div>
					<div id="1-1" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
						<div class="panel-body">
							<form id="edit_product_details" autocomplete="off" class="AA-form">
								<input class="pull-right submit" href="#" type="submit" value="Save" id="submit" />
								<div class="log-msg" id="msg">
								</div>
								
								<div class="form-group">
									<label>
										Product Image
										<span>
										*
										</span><br>
										<span>
											Upload JPG, PNG and GIF only
										</span>
									</label>

									<div id="product_image_sub" >
										<?php
										if(empty($product_details[0]['product_image']))
										{
											?>
											<input name="product_image_up" type="file" size="50" id="product_image_up" onchange="uploadFiles(this,'product_image','e');" />											
											<?php
										}
										else
										{
											?>
											<input name="product_image_delete" type="button" size="50" id="product_image_delete" value="Delete" onclick="deleteCert('product_image','e');"/>
											<?php
										} ?>
									</div>

									<span class="glyphicon glyphicon-remove" id="product_image_del" style="display: none;" onclick="removeCert('product_image');">
										Remove
									</span>
									<span>
									</span>

									<div id="product_image_div" class="manu-img">
										<?php
										if(!empty($product_details[0]['product_image'])){
										?>
										<img  src="<?php echo $product_details[0]['product_image']; ?>" width="70px" height="80px;"/>
										<?php
										}
										else
										{
											echo "";
										}
										?>
									</div>
									<input type='hidden' name='product_image_path' value="<?php echo $product_details[0]['product_image']; ?>" />
								</div>
								
								<div class="clear"></div>
								<!-- Preview Image -->
								<div class="form-group">
									 <label>&nbsp</label>
								  <div id="product_image_preview_container" style="margin-top:10px; display:none;">
								    <img id="product_image_preview" src="" alt="Image Preview"
     									style="max-width:100px; border:1px solid #ccc; padding:5px;">
								  </div>
								</div>
								
								<div class="clear"></div>

								<div class="form-group">
									<label>
										Brand Name
										<span>
											*
										</span>
									</label>
									<div class="field-side">										
										<input id="brand_name" name="brand_name" type="text" value="<?php echo $product_details[0]['brand_name']; ?>" maxlength="100" class="form-control">
										<span class="character_limit">(100 maximum)</span>
										<span>
										</span>
									</div>
								</div>
								
								<div class="form-group">
									<label>
										Product Name
										<span>
											*
										</span>
									</label>
									<div class="field-side">
										<span class="black">
											This field will determine the name of your specification in your database
										</span><br>
										<input id="product_name" name="product_name" type="text" value="<?php echo $product_details[0]['product_name']; ?>" maxlength="100" class="form-control">
										<span class="character_limit">(100 maximum)</span>
										<span>
										</span>
									</div>
								</div>
														
								<div class="form-group">
									<label>
										Product Code
										<span>
											*
										</span>
									</label>
									<input id="product_code" name="product_code" type="text" value="<?php echo $product_details[0]['product_code']; ?>" maxlength="100" class="form-control">
									<span class="character_limit">(100 maximum)</span>
									<span>
									</span>
								</div>
							
								<div class="form-group">
									<label>
										Pack Size
										<span>
											*
										</span>
									</label>
									<input id="pack_size" name="pack_size" type="text" value="<?php echo $product_details[0]['pack_size']; ?>" maxlength="100" class="form-control">
									<span class="character_limit">(100 maximum)</span>
									<span>
									</span>
								</div>
							
								<div class="form-group">
									<label>
										Legal Ingredient Declaration
										<span>
											*
										</span>
									</label>
									<textarea id="legal_ingredient_declaration" name="legal_ingredient_declaration" type="text" rows="6" maxlength="1000"><?php echo $product_details[0]['legal_ingredient_declaration']; ?></textarea>
									<label style="width:20%; float: right;">Note: All allergens associated with this product, including cereals containing gluten should be highlighted in capital letters (e.g WHEAT, MUSTARD)</label>
									<span class="character_limit">(1000 maximum)</span>
									<span></span>
								</div>
								
								<div class="form-group">								
									<input id="edit_product_step"  name="edit_product_step" type="hidden" value="product_details" />
									<input id="basic_product_id"  name="basic_product_id" type="hidden" value="<?php echo $_GET['basic_product_id'];?>" />
								</div>
								
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		
	</section><!-- /.Left col -->
	<?php } ?>
</div>

</section><!-- /.content -->
</div><!-- /.content-wrapper -->

<?php
include("include/footer.php")
?>