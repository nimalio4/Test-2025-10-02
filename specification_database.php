<?php
require('subscription_basic.php');
require('make_secure.php');

require_once './classes/Product.class.php';
require_once './classes/BasicProduct.class.php';
require_once './classes/Functions.class.php';

if(!is_object($objProduct)){
	$objProduct = new  Product();
}
if(!is_object($objBasicProduct)){
	$objBasicProduct = new  BasicProduct();
}
if(!is_object($objFunctions)){
	$objFunctions = new  Functions();
}

$completed_specifications		= $objProduct->getCompletedSpecifications($_SESSION['member_token']);

$incomplete_specifications= $objProduct->getIncompleteSpecifications($_SESSION['member_token'], $_SESSION['user_token']);
$imported_specifications  = $objProduct->getImportedSpecifications($_SESSION['member_id']);
$archived_specifications  = $objProduct->getArchivedSpecifications($_SESSION['member_token']);
$completed_duplicated_specifications = $objProduct->getCompletedDuplicatedSpecifications($_SESSION['member_token']);
$all_child_specs = $objProduct->getCompletedAllduplicateSpecifications($_SESSION['member_token']);
$specifications_comments = $objProduct->getCustomerComments($_SESSION['member_id']);

$uploaded_specifications = $objProduct->getUploadSpec($_SESSION['member_id'],'0');
$archive_uploaded_specifications = $objProduct->getUploadSpec($_SESSION['member_id'],'1');

//-------Basic Specs -----------------
$completed_specifications_basic = $objBasicProduct->getCompletedBasicSpecifications($_SESSION['member_token']);
$incomplete_specifications_basic= $objBasicProduct->getIncompleteBasicSpecifications($_SESSION['member_token'], $_SESSION['user_token']);
$archived_specifications_basic  = $objBasicProduct->getArchivedSpecifications($_SESSION['member_token']);

$spec_comment_to_be_submited=0;
for($i=0;$i<count($specifications_comments) ;$i++ ){
	if($specifications_comments[$i]['supplier_check_status']!='1'){
		$spec_comment_to_be_submited++;
	}	
}
$title                    = "IFS | Specification Database";
include("include/header.php");
?>

<style type="text/css">
	
	.ui-autocomplete
	{
		background: #ffffff;
		position: absolute;
		top: 0px;
		left: 0px;
		margin: 6px 0 0 6px; 
		_height: 350px;
		_margin: 0;
		padding-left: 0;
	}
	.ui-autocomplete .ui-state-focus
	{
		font-weight: bold;
		margin: 5px 0 4px 5px;
		padding-left: 22px;
		/*background: url('/images/plus.png') no-repeat;*/
	}
	
	.ui-autocomplete ul
	{
		padding: 2px 5px 0 6px;
		white-space: nowrap;
		overflow: hidden;
	}
	
	.ui-autocomplete  .ui-menu-item
	{
		margin: 5px 0 4px 5px;
		padding-left: 25px;
		/*background: url('/images/plus.png') no-repeat;*/
		background-position: 0 3px;
	}

</style>


<script src='bootstrap/js/jquery.tablesorter.js' type='text/javascript'>
</script>
<script src='bootstrap/js/jquery.tablesorter.pager.js' type='text/javascript'>
</script>
<script type='text/javascript'>
$(document).ready(function()
	{	
		//---------Advance-------------------			
		$('#div_completed_spec_table').on('change', "input[id^='toggleStatus_marketplace_']", function () {
		    const id = this.id.split('_').pop();
		    const isChecked = this.checked ? 1 : 0;
		    
		    const cell = $('#statusCell_marketplace_' + id);
		    cell.css('background-color', isChecked ? '#008000' : '#FF0000');
			
			// AJAX request to update DB
		    $.ajax({
		      url: 'marketplace_specs_status.ajax.php',
		      type: 'POST',
		      data: {
		        product_id: id,
		        status: isChecked,
		        type:'advance'
		      },
		      success: function (response) {
		        console.log('Update success:', response);
		      },
		      error: function (xhr, status, error) {
		        console.error('Update failed:', error);
		      }
		    });		 
		  });
		  
		  	//---------Basic-------------------			
		$('#div_basic_completed_spec_table').on('change', "input[id^='toggleStatus_marketplace_']", function () {
		    const id = this.id.split('_').pop();
		    const isChecked = this.checked ? 1 : 0;
		    
		    const cell = $('#statusCell_marketplace_' + id);
		    cell.css('background-color', isChecked ? '#008000' : '#FF0000');
			
			// AJAX request to update DB
		    $.ajax({
		      url: 'marketplace_specs_status.ajax.php',
		      type: 'POST',
		      data: {
		        product_id: id,
		        status: isChecked,
		        type:'basic'
		      },
		      success: function (response) {
		        console.log('Update success:', response);
		      },
		      error: function (xhr, status, error) {
		        console.error('Update failed:', error);
		      }
		    });		 
		  });
		  
		  	//---------Upload-------------------			
		$('#div_uploaded_spec_table').on('change', "input[id^='toggleStatus_marketplace_']", function () {
		    const id = this.id.split('_').pop();
		    const isChecked = this.checked ? 1 : 0;
		    
		    const cell = $('#statusCell_marketplace_' + id);
		    cell.css('background-color', isChecked ? '#008000' : '#FF0000');
			
			// AJAX request to update DB
		    $.ajax({
		      url: 'marketplace_specs_status.ajax.php',
		      type: 'POST',
		      data: {
		        product_id: id,
		        status: isChecked,
		        type:'upload'
		      },
		      success: function (response) {
		        console.log('Update success:', response);
		      },
		      error: function (xhr, status, error) {
		        console.error('Update failed:', error);
		      }
		    });		 
		  });
	
		//------------------------------------------------			
		$("#srch-spec").autocomplete(
			{
				source: "spec_list",
				minLength: 2,
				response: function(event, ui)
				{
					if (!ui.content.length)
					{
						var noResult =
						{
							value:"noRes",label:""
						};
						ui.content.push(noResult);
					}						
				},	
				select: function(event, ui)
				{
					 $("#srch-spec").val(ui.item.value);
					document.getElementById("srch-spec-btn").click();
					
					//addin search parameter to the csv link
					var new_url = '<a href="csv_finish_product.php?cvsfile=completed_specs_csv&srch_key='+$("input[name=srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
					$("div#completed_specs_csv_div").html("");
					$("div#completed_specs_csv_div").html(new_url);
				},			
			});
					
		//----------------------------------------			
		$("#duplicate-srch-spec").autocomplete(
		{
			source: "spec_list_duplicate",
			minLength: 2,
			response: function(event, ui)
			{
				if (!ui.content.length)
				{
					var noResult =
					{
						value:"noRes",label:""
					};
					ui.content.push(noResult);
				}						
			},				
			
			select: function(event, ui)
			{
				 $("#duplicate-srch-spec").val(ui.item.value);
				document.getElementById("duplicate-srch-spec-btn").click();	
				
				//addin search parameter to the csv link
				var new_url = '<a href="csv_finish_product.php?cvsfile=completed_duplicated_specs_csv&srch_key='+$("input[name=duplicate-srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
				$("div#completed_duplicated_specs_csv_div").html("");
				$("div#completed_duplicated_specs_csv_div").html(new_url);						},			
		});	
				
		//--------------------------------------------
		$("#dup_child_specs").autocomplete(
		{
			source: "spec_list_dup_child",
			minLength: 2,
			response: function(event, ui)
			{
				if (!ui.content.length)
				{
					var noResult =
					{
						value:"noRes",label:""
					};
					ui.content.push(noResult);
				}						
			},				
			
			select: function(event, ui)
			{
				 $("#dup_child_specs").val(ui.item.value);
				document.getElementById("dup_child_specs_btn").click();	
				
				//addin search parameter to the csv link
								
				var new_url = '<a href="csv_finish_product.php?cvsfile=completed_duplicated_child_specs_csv&srch_key='+$("input[name=dup_child_specs]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
				$("div#dup_child_specs_div").html("");
				$("div#dup_child_specs_div").html(new_url);						},			
		});						
		
		//------------------------------------------
		$("#incomplete-srch-spec").autocomplete(
		{
			source: "spec_list_incomplete",
			minLength: 2,
			response: function(event, ui)
			{
				if (!ui.content.length)
				{
					var noResult =
					{
						value:"noRes",label:""
					};
					ui.content.push(noResult);
				}						
			},				
			
			select: function(event, ui)
			{
				 $("#incomplete-srch-spec").val(ui.item.value);
				document.getElementById("incomplete-srch-spec-btn").click();						
				//addin search parameter to the csv link
				var new_url = '<a  href="csv_finish_product.php?cvsfile=incomplete_specs_csv&srch_key='+$("input[name=incomplete-srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
				$("div#incomplete_specs_csv_div").html("");
				$("div#incomplete_specs_csv_div").html(new_url);
			},			
		});		
				
		//------------------------------------------	
		$("#imported-srch-spec").autocomplete(
		{
			source: "spec_list_imported",
			minLength: 2,
			response: function(event, ui)
			{
				if (!ui.content.length)
				{
					var noResult =
					{
						value:"noRes",label:""
					};
					ui.content.push(noResult);
				}						
			},				
			
			select: function(event, ui)
			{
				 $("#imported-srch-spec").val(ui.item.value);
				document.getElementById("imported-srch-spec-btn").click();	
				
				//addin search parameter to the csv link
				var new_url = '<a href="csv_finish_product.php?cvsfile=imported_specs_csv&srch_key='+$("input[name=imported-srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
				$("div#imported_specs_csv_div").html("");
				$("div#imported_specs_csv_div").html(new_url);			
			},			
		});	
				
		//------------------------------------------	
		$("#archived-srch-spec").autocomplete(
		{
			source: "spec_list_archived",
			minLength: 2,
			response: function(event, ui)
			{
				if (!ui.content.length)
				{
					var noResult =
					{
						value:"noRes",label:""
					};
					ui.content.push(noResult);
				}						
			},				
			
			select: function(event, ui)
			{
				 $("#archived-srch-spec").val(ui.item.value);
				document.getElementById("archived-srch-spec-btn").click();	
				
				//addin search parameter to the csv link
				var new_url = '<a  href="csv_finish_product.php?cvsfile=archived_specs_csv&srch_key='+$("input[name=archived-srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
				$("div#archived_specs_csv_div").html("");
				$("div#archived_specs_csv_div").html(new_url);		
			},			
		});		
			
		//------------------------------------------			
		$("#basic-srch-spec").autocomplete(
			{
				source: "basic_spec_list",
				minLength: 2,
				response: function(event, ui)
				{
					if (!ui.content.length)
					{
						var noResult =
						{
							value:"noRes",label:""
						};
						ui.content.push(noResult);
					}						
				},	
				select: function(event, ui)
				{
					 $("#basic-srch-spec").val(ui.item.value);
					document.getElementById("basic-srch-spec-btn").click();
					
					//addin search parameter to the csv link
					var new_url = '<a href="csv_finish_product_basic.php?cvsfile=completed_basic_specs_csv&srch_key='+$("input[name=basic-srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
					$("div#completed_basic_specs_csv_div").html("");
					$("div#completed_basic_specs_csv_div").html(new_url);
				},			
			});
			
			//------------------------------------------			
		$("#basic-incomplete-srch-spec").autocomplete(
			{
				source: "basic_spec_list_incomplete",
				minLength: 2,
				response: function(event, ui)
				{
					if (!ui.content.length)
					{
						var noResult =
						{
							value:"noRes",label:""
						};
						ui.content.push(noResult);
					}						
				},	
				select: function(event, ui)
				{
					 $("#basic-incomplete-srch-spec").val(ui.item.value);
					document.getElementById("basic-incomplete-srch-spec-btn").click();
					
					//addin search parameter to the csv link
					var new_url = '<a href="csv_finish_product_basic.php?cvsfile=incomplete_basic_specs_csv&srch_key='+$("input[name=basic-incomplete-srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
					$("div#basic_incomplete_specs_csv_div").html("");
					$("div#basic_incomplete_specs_csv_div").html(new_url);
				},			
			});		
			
			//------------------------------------------			
		$("#basic-archived-srch-spec").autocomplete(
			{
				source: "basic_spec_list_archived",
				minLength: 2,
				response: function(event, ui)
				{
					if (!ui.content.length)
					{
						var noResult =
						{
							value:"noRes",label:""
						};
						ui.content.push(noResult);
					}						
				},	
				select: function(event, ui)
				{
					 $("#basic-archived-srch-spec").val(ui.item.value);
					document.getElementById("basic-archived-srch-spec-btn").click();
					
					//addin search parameter to the csv link
					var new_url = '<a href="csv_finish_product_basic.php?cvsfile=basic_archived_specs_csv&srch_key='+$("input[name=basic-archived-srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
					$("div#basic_archived_specs_csv_div").html("");
					$("div#basic_archived_specs_csv_div").html(new_url);
				},			
			});	
			
		  	//------------------------------------------
		  	var validator = $("#completed_spec_search_form").validate(
			{
				rules:
				{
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
					error.appendTo( element.next() );
				},

				submitHandler: function()
				{
					dataString = $("#completed_spec_search_form").serialize();
					$.ajax(
						{
							type: "POST",
							url: "spec_table_completed.ajax",
							data: dataString,
							dataType: "html",
							success: function(response)
							{
								//addin search parameter to the csv link
								var new_url = '<a href="csv_finish_product.php?cvsfile=completed_specs_csv&srch_key='+$("input[name=srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
								$("div#completed_specs_csv_div").html("");
								$("div#completed_specs_csv_div").html(new_url);
								//----------------------
								$('#div_completed_spec_table').html('');
								$("#div_completed_spec_table").append(response);										
								$("#completed_spec_search_form")[0].reset();
								
								 var $table = $("#spec_table_approved");
						            if ($table.hasClass('tablesorter')){$table.trigger("destroy");}
						            $table.tablesorter({headers: {
						            	7: { sorter: false },
						                8: { sorter: false },
						                9: { sorter: false },
						                10: { sorter: false },
						                11: { sorter: false },
						                12: { sorter: false }
						              }}).tablesorterPager({container: $("#spec_table_approved_pager"),positionFixed: false});
								
							}
						});
				}

			});	
					
			//------------------------------------------	
			var validator = $("#duplicate_spec_search_form").validate(
			{
				rules:
				{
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
					error.appendTo( element.next() );
				},

				submitHandler: function()
				{
					dataString = $("#duplicate_spec_search_form").serialize();
					$.ajax(
						{
							type: "POST",
							url: "spec_table_duplicated.ajax",
							data: dataString,
							dataType: "html",
							success: function(response)
							{
								//addin search parameter to the csv link
								var new_url = '<a href="csv_finish_product.php?cvsfile=completed_duplicated_specs_csv&srch_key='+$("input[name=duplicate-srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
								$("div#completed_duplicated_specs_csv_div").html("");
								$("div#completed_duplicated_specs_csv_div").html(new_url);
								//---------------
								$('#div_duplicated_spec_table').html('');
								$("#div_duplicated_spec_table").append(response);
								
								$("#duplicate_spec_search_form")[0].reset();
							}
						});
				}
			});		
								
			//------------------------------------------	
			var validator = $("#dup_child_specs_search_form").validate(
			{
				rules:
				{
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
					error.appendTo( element.next() );
				},

				submitHandler: function()
				{
					dataString = $("#dup_child_specs_search_form").serialize();
					$.ajax(
						{
							type: "POST",
							url: "spec_table_duplicated_child.ajax",
							data: dataString,
							dataType: "html",
							success: function(response)
							{
								//adding search parameter to the csv link
								var new_url = '<a href="csv_finish_product.php?cvsfile=completed_duplicated_child_specs_csv&srch_key='+$("input[name=dup_child_specs]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
							$("div#dup_child_specs_div").html("");
							$("div#dup_child_specs_div").html(new_url);
							//-----------------
							$('#div_duplicated_child_spec_table').html('');
							$("#div_duplicated_child_spec_table").append(response);
							$("#dup_child_specs_search_form")[0].reset();
							}
						});
				}

			});
				
		//------------------------------------------
		var validator = $("#incomplete_spec_search_form").validate(
		{
			rules:
			{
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
				error.appendTo( element.next() );
			},

			submitHandler: function()
			{
				dataString = $("#incomplete_spec_search_form").serialize();
				$.ajax(
					{
						type: "POST",
						url: "spec_table_incomplete.ajax",
						data: dataString,
						dataType: "html",
						success: function(response)
						{
							//addin search parameter to the csv link
							var new_url = '<a  href="csv_finish_product.php?cvsfile=incomplete_specs_csv&srch_key='+$("input[name=incomplete-srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
							$("div#incomplete_specs_csv_div").html("");
							$("div#incomplete_specs_csv_div").html(new_url);
							//---------------------
							$('#div_incomplete_spec_table').html('');
							$("#div_incomplete_spec_table").append(response);										
							$("#incomplete_spec_search_form")[0].reset();
						}
					});
			}

		});	
				
		//------------------------------------------		
		var validator = $("#imported_spec_search_form").validate(
		{
			rules:
			{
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
				error.appendTo( element.next() );
			},

			submitHandler: function()
			{
				dataString = $("#imported_spec_search_form").serialize();
				$.ajax(
					{
						type: "POST",
						url: "spec_table_imported.ajax",
						data: dataString,
						dataType: "html",
						success: function(response)
						{
							//addin search parameter to the csv link
							var new_url = '<a href="csv_finish_product.php?cvsfile=imported_specs_csv&srch_key='+$("input[name=imported-srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
							$("div#imported_specs_csv_div").html("");
							$("div#imported_specs_csv_div").html(new_url);											
							//---------------------
							$('#div_imported_spec_table').html('');
							$("#div_imported_spec_table").append(response);										
							$("#imported_spec_search_form")[0].reset();
						}
					});
			}

		});	
		
		//------------------------------------------		
		var validator = $("#archived_spec_search_form").validate(
		{
			rules:
			{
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
				error.appendTo( element.next() );
			},

			submitHandler: function()
			{
				dataString = $("#archived_spec_search_form").serialize();
				$.ajax(
					{
						type: "POST",
						url: "spec_table_archived.ajax",
						data: dataString,
						dataType: "html",
						success: function(response)
						{										
						//addin search parameter to the csv link
						var new_url = '<a  href="csv_finish_product.php?cvsfile=archived_specs_csv&srch_key='+$("input[name=archived-srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
						$("div#archived_specs_csv_div").html("");
						$("div#archived_specs_csv_div").html(new_url);
						
						//------------------
							$('#div_archived_spec_table').html('');
							$("#div_archived_spec_table").append(response);										
							$("#archived_spec_search_form")[0].reset();
						}
					});
			}

		});
		
		//------------------------------------------
		  	var validator = $("#basic_completed_spec_search_form").validate(
			{
				rules:
				{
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
					error.appendTo( element.next() );
				},

				submitHandler: function()
				{
					dataString = $("#basic_completed_spec_search_form").serialize();
					$.ajax(
						{
							type: "POST",
							url: "basic_spec_table_completed.ajax",
							data: dataString,
							dataType: "html",
							success: function(response)
							{
								//addin search parameter to the csv link
								var new_url = '<a href="csv_finish_product_basic.php?cvsfile=completed_basic_specs_csv&srch_key='+$("input[name=basic-srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
								$("div#completed_basic_specs_csv_div").html("");
								$("div#completed_basic_specs_csv_div").html(new_url);
								//----------------------
								$('#div_basic_completed_spec_table').html('');
								$("#div_basic_completed_spec_table").append(response);										
								$("#basic_completed_spec_search_form")[0].reset();
								
								 var $table = $("#basic_spec_table");
						            if ($table.hasClass('tablesorter')){$table.trigger("destroy");}
						            $table.tablesorter({headers: {
						            	5: { sorter: false }
						              }}).tablesorterPager({container: $("#basic_spec_table_pager"),positionFixed: false});
								
							}
						});
				}

			});	
			//------------------------------------------
		var validator = $("#basic_incomplete_spec_search_form").validate(
		{
			rules:
			{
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
				error.appendTo( element.next() );
			},

			submitHandler: function()
			{
				dataString = $("#basic_incomplete_spec_search_form").serialize();
				$.ajax(
					{
						type: "POST",
						url: "basic_spec_table_incomplete.ajax",
						data: dataString,
						dataType: "html",
						success: function(response)
						{
							//addin search parameter to the csv link
							var new_url = '<a  href="csv_finish_product_basic.php?cvsfile=incomplete_basic_specs_csv&srch_key='+$("input[name=basic-incomplete-srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
							$("div#basic_incomplete_specs_csv_div").html("");
							$("div#basic_incomplete_specs_csv_div").html(new_url);
							//---------------------
							$('#div_basic_incomplete_spec_table').html('');
							$("#div_basic_incomplete_spec_table").append(response);										
							$("#basic_incomplete_spec_search_form")[0].reset();
							
							var $table = $("#basic_spec_table_pending");
				            if ($table.hasClass('tablesorter')){$table.trigger("destroy");}
				            $table.tablesorter({headers: {
				            	5: { sorter: false },
				                6: { sorter: false }
				              }}).tablesorterPager({container: $("#basic_spec_table_pending_pager"),positionFixed: false});
						}
					});
			}

		});	
		
		//----------------------------------------------
		var validator = $("#basic_archived_spec_search_form").validate(
		{
			rules:
			{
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
				error.appendTo( element.next() );
			},

			submitHandler: function()
			{
				dataString = $("#basic_archived_spec_search_form").serialize();
				$.ajax(
					{
						type: "POST",
						url: "basic_spec_table_archive.ajax",
						data: dataString,
						dataType: "html",
						success: function(response)
						{
							//addin search parameter to the csv link
							var new_url = '<a href="csv_finish_product_basic.php?cvsfile=basic_archived_specs_csv&srch_key='+$("input[name=basic-archived-srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
							$("div#basic_archived_specs_csv_div").html("");
							$("div#basic_archived_specs_csv_div").html(new_url);
							//----------------------
							$('#div_archived_spec_table_basic').html('');
							$("#div_archived_spec_table_basic").append(response);										
							$("#basic_archived_spec_search_form")[0].reset();
							
							 var $table = $("#spec_table_archived_basic");
					            if ($table.hasClass('tablesorter')){$table.trigger("destroy");}
					            $table.tablesorter({headers: {
					            	5: { sorter: false },
					                6: { sorter: false }
					              }}).tablesorterPager({container: $("#basic_spec_table_archived_pager"),positionFixed: false});
							
						}
					});
			}

		});	
			
		//------------------------------------------
        $("#searchclear").click(function(){
                document.getElementById("srch-spec-btn").click();
                
                //addin search parameter to the csv link
				var new_url = '<a href="csv_finish_product.php?cvsfile=completed_specs_csv&srch_key=" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
				$("div#completed_specs_csv_div").html("");
				$("div#completed_specs_csv_div").html(new_url);
            });
		
		//------------------------------------------
        $("#searchcleardup").click(function(){
                document.getElementById("duplicate-srch-spec-btn").click();
                
                //addin search parameter to the csv link
				var new_url = '<a href="csv_finish_product.php?cvsfile=completed_duplicated_specs_csv&srch_key='+$("input[name=duplicate-srch-spec]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List<span class="glyphicon glyphicon-download-alt"></span> Download List/a>';
				$("div#completed_duplicated_specs_csv_div").html("");
				$("div#completed_duplicated_specs_csv_div").html(new_url);
            });
        
        //------------------------------------------
         $("#searchclearincomplete").click(function(){
                document.getElementById("incomplete-srch-spec-btn").click();
                //addin search parameter to the csv link
				var new_url = '<a  href="csv_finish_product.php?cvsfile=incomplete_specs_csv&srch_key=" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
				$("div#incomplete_specs_csv_div").html("");
				$("div#incomplete_specs_csv_div").html(new_url);
            }); 
        
        //------------------------------------------
        $("#searchclearimported").click(function(){
                document.getElementById("imported-srch-spec-btn").click();
                
                //addin search parameter to the csv link
				var new_url = '<a href="csv_finish_product.php?cvsfile=imported_specs_csv&srch_key=" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
				$("div#imported_specs_csv_div").html("");
				$("div#imported_specs_csv_div").html(new_url);
            }); 
        
        //------------------------------------------
        $("#searchcleararchived").click(function(){
                document.getElementById("archived-srch-spec-btn").click();
                
                //addin search parameter to the csv link
				var new_url = '<a  href="csv_finish_product.php?cvsfile=archived_specs_csv&srch_key=" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
				$("div#archived_specs_csv_div").html("");
				$("div#archived_specs_csv_div").html(new_url);
            });
        
        //------------------------------------------
		$("#searchcleardupchildspecs").click(function(){
		  document.getElementById("dup_child_specs_btn").click();		
		  //adding search parameter to the csv link
				var new_url = '<a href="csv_finish_product.php?cvsfile=completed_duplicated_child_specs_csv&srch_key='+$("input[name=dup_child_specs]").val()+'" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
				$("div#dup_child_specs_div").html("");
				$("div#dup_child_specs_div").html(new_url); 
		});
		
		//------------------------------------------
        $("#searchclearbasic").click(function(){
                document.getElementById("basic-srch-spec-btn").click();
                
                //addin search parameter to the csv link
				var new_url = '<a href="csv_finish_product_basic.php?cvsfile=completed_basic_specs_csv&srch_key=" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
				$("div#completed_basic_specs_csv_div").html("");
				$("div#completed_basic_specs_csv_div").html(new_url);
            });
        
        //------------------------------------------
        $("#searchclearincompletebasic").click(function(){
                document.getElementById("basic-incomplete-srch-spec-btn").click();
                
                //addin search parameter to the csv link
				var new_url = '<a href="csv_finish_product_basic.php?cvsfile=incomplete_basic_specs_csv&srch_key=" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
				$("div#basic_incomplete_specs_csv_div").html("");
				$("div#basic_incomplete_specs_csv_div").html(new_url);
            });
		
		//------------------------------------------
        $("#basicsearchcleararchived").click(function(){
                document.getElementById("basic-archived-srch-spec-btn").click();
                
                //addin search parameter to the csv link
                var new_url = '<a href="csv_finish_product_basic.php?cvsfile=basic_archived_specs_csv&srch_key=" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>';
					$("div#basic_archived_specs_csv_div").html("");
					$("div#basic_archived_specs_csv_div").html(new_url);
            });
		
        //------------------------------------------
		var hash = $.trim( window.location.hash);
		var url  = hash.replace('#','');
		if(url == "1-1" || url == "1-2" || url == "1-3" || url == "1-4" || url == "1-5" || url == "1-6" || url == "1-7")
		{
			$('#specification li').removeClass('active');
			$('#specification').find("li."+url).addClass('active');
			$('#spec-con div').removeClass('active');
			$('#spec-con').find('div#'+url).addClass('active');

		}
		
		//------------------------------------------	
		if(url == "2-1" || url == "2-2")
		{
			$('#upload_specification li').removeClass('active');
			$('#upload_specification').find("li."+url).addClass('active');
			$('#upload_spec-con div').removeClass('active');
			$('#upload_spec-con').find('div#'+url).addClass('active');

		}
		
		//------------------------------------------
		$("#spec_table_approved").tablesorter(
		{ headers:
			{					
				7:{sorter: false},
				8:{sorter: false},
				9:{sorter: false},
				10:{sorter: false},
				11:{sorter: false},
				12:{sorter: false}
			}
		}).tablesorterPager({ container: $("#spec_table_approved_pager")});
		
		//------------------------------------------
		$("#spec_table_pending").tablesorter(
		{ headers:
			{
				5:{sorter: false},
				6:{sorter: false},
				7:{sorter: false},
				8:{sorter: false}
			}
		}).tablesorterPager({ container: $("#spec_table_pending_pager")});
		
		//------------------------------------------
		$("#spec_table_imported").tablesorter(
		{
			headers:
			{
				5:{sorter: false},
				6:{sorter: false}
			}
		}).tablesorterPager({ container: $("#spec_table_imported_pager")});
	
		//------------------------------------------
		$("#spec_table_child").tablesorter(
		{
			headers:
			{
				5:{sorter: false},
				6:{sorter: false},
				7:{sorter: false},
				8:{sorter: false}
			}
		}).tablesorterPager({ container: $("#spec_table_child_pager")});
		
		//------------------------------------------		
		$("#spec_table_master").tablesorter(
		{
			headers:
			{
				6:{sorter: false},
				7:{sorter: false},
				8:{sorter: false}
			}
		}).tablesorterPager({ container: $("#spec_table_master_pager")});
		
		//------------------------------------------	
		$("#spec_table_archived").tablesorter(
		{
			headers:
			{
				6:{sorter: false},
				7:{sorter: false},
				8:{sorter: false},
				9:{sorter: false}
			}
		}).tablesorterPager({ container: $("#spec_table_archived_pager")});
		
		//------------------------------------------	
		$("#spec_table_uploaded").tablesorter(
		{ headers:
			{					
				7:{sorter: false},
				8:{sorter: false},
				9:{sorter: false},
				10:{sorter: false},
				11:{sorter: false},
				12:{sorter: false}
			}
		}).tablesorterPager({ container: $("#spec_table_uploaded_pager")});
		
		//------------------------------------------
		$("#basic_spec_table").tablesorter(
		{ headers:
			{					
				5:{sorter: false}
			}
		}).tablesorterPager({ container: $("#basic_spec_table_pager")});

		
				/*$("#complete_spec").click(function()
					{
							if (confirm("Are you sure you want to do delete this?") == true)
							{
								$.ajax({
										
									});
						}
					});*/
	});

//-----------------------------------------END -----------------------------------------------------------------
	function delete_specification(product_id,supplier_id, status)
	{
		if (confirm("Are you sure you want to do delete this?") == true)
		{
			$.ajax(
				{
					type: "POST",
					url: "delete_specification.ajax",
					data: "product_id=" + product_id + "&status=" + status+"&supplier_id="+supplier_id,
					dataType: "html",
					success: function(response)
					{
						
						if (response == 'imported_row_material_deleted')
						{
							alert('Imported Specification has been successfully Deteted')
							window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#1-3';
						}
						else
						{
							$("#msg").html('');
							$("#msg").html('<span class="label label-danger" id="spn">Failed deleting data. Please try again..</span>');
						}
					}
				});
		}
	}

	function archive_specification(product_id, action)
	{
		if (confirm("You are about to archive a product specification. Any customers with whom who you have shared this will no longer have access to the document in live format. A pdf version will be available in their Raw Material History.Are you sure you want to do this?") == true)
		{
			$.ajax(
				{
					type: "POST",
					url: "archive_specification.ajax",
					data: "product_id=" + product_id + "&action_type=" +action,
					dataType: "html",
					success: function(response)
					{	
						if (response == 'Specification_has_been_archived')
						{
							alert('Specification has been successfully archived')
							window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#1-4';
						}
						else
						{
							$("#msg").html('');
							$("#msg").html('<span class="label label-danger" id="spn">Failed archiving data. Please try again..</span>');
						}
					}
				});
		}
	}
	
	function archive_specification_basic(product_id_basic, action)
	{
		if (confirm("You are about to archive a product specification. Are you sure you want to do this?") == true)
		{
			$.ajax(
				{
					type: "POST",
					url: "basic_archive_specification.ajax",
					data: "product_id_basic=" + product_id_basic + "&action_type=" +action,
					dataType: "html",
					success: function(response)
					{	
						if (response == 'Specification_has_been_archived')
						{
							alert('Specification has been successfully archived')
							window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#3-1';
						}
						else
						{
							$("#msg").html('');
							$("#msg").html('<span class="label label-danger" id="spn">Failed archiving data. Please try again..</span>');
						}
					}
				});
		}
	}


	function restore_specification(product_id, action)
	{
		if (confirm("Are you sure you want to restore this specification?") == true)
		{
			$.ajax(
				{
					type: "POST",
					url: "archive_specification.ajax",
					data: "product_id=" + product_id + "&action_type=" +action,
					dataType: "html",
					success: function(response)
					{
						
						if (response == 'Specification_has_been_restored')
						{
							alert('Specification has been successfully restored')
							window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#1-4';
						}
						else
						{
							$("#msg").html('');
							$("#msg").html('<span class="label label-danger" id="spn">Failed restore data. Please try again..</span>');
						}
					}
				});
		}
	}
	
	function restore_specification_basic(product_id_basic, action)
	{
		if (confirm("Are you sure you want to restore this specification?") == true)
		{
			$.ajax(
				{
					type: "POST",
					url: "basic_archive_specification.ajax",
					data: "product_id_basic=" + product_id_basic + "&action_type=" +action,
					dataType: "html",
					success: function(response)
					{
						
						if (response == 'Specification_has_been_restored')
						{
							alert('Specification has been successfully restored')
							window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#3-1';
						}
						else
						{
							$("#msg").html('');
							$("#msg").html('<span class="label label-danger" id="spn">Failed restore data. Please try again..</span>');
						}
					}
				});
		}
	}
	
	function copy_specification(product_id, action) 
	{
		if (confirm("You are about to copy a specification.  This will be available in the Incomplete Specifications section.") == true)
		{  
      window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/copy_specification.php?product_id='+product_id;
  	  
		}
	}
	
	function copy_specification_basic(product_id, action) 
	{
		if (confirm("You are about to copy a basic specification.  This will be available in the Incomplete Specifications section.") == true)
		{  
      window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/copy_specification_basic.php?product_id='+product_id;
  	  
		}
	}
	
	function update_completed(id, status, customers_suppliers_raw_materials_id) 
	{
		if (confirm("Update Completed?") == true)
		{
			$.ajax(
				{
					type: "POST",
					url: "comment_update_completed.ajax",
					data: "id=" + id + "&status=" +status,
					dataType: "html",
					success: function(response)
					{
						if (response == 'supplier_comment_update_completed')
						{
							$("#"+id).html('');							
							$("#"+id).html('<span class="badge badge-pill badge-success">Submited to Customer</span>');
							$("#"+'update_button_'+id).html("<center><button onclick='resend_alert_comment("+id+","+customers_suppliers_raw_materials_id+");' type='button' class='btn btn-secondary'>Resend Alert</button></center>");
								
						}
					}
				});
		}
		
	}
	
	function resend_alert_comment(id, raw_id) 
	{
		if (confirm("Do you want resend alert?") == true)
		{
			$.ajax(
				{
					type: "POST",
					url: "resend_alert_comment.ajax",
					data: "id=" + id + "&raw_id=" +raw_id,
					dataType: "html",
					success: function(response)
					{
						if (response == 'resend_alert_comment_success')
						{
							alert('Alert sent successfully ');
								
						}else{
							alert('Alert sent fail ');
						}
					}
				});
		}
		
	}
	
	function complete_spec(id) 
	{
		if (confirm("Do you want complete this spec?") == true)
		{
			$.ajax(
				{
					type: "POST",
					url: "complete_spec.ajax",
					data: "id=" + id,
					dataType: "html",
					success: function(response)
					{
						if (response == 'complete_spec_success')
						{
							alert('Complete specification successfully ');
							
							window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#1-1';
								
						}else{
							alert('Alert sent fail ');
						}
					}
				});
		}
		
	}
	
/*	function complete_spec_basic(id) 
	{
		if (confirm("Do you want complete this basic spec?") == true)
		{
			$.ajax(
				{
					type: "POST",
					url: "complete_spec_basic.ajax",
					data: "id=" + id,
					dataType: "html",
					success: function(response)
					{
						if (response == 'complete_spec_success')
						{
							alert('Complete specification successfully ');
							
							window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#1-1';
								
						}else{
							alert('Alert sent fail ');
						}
					}
				});
		}
		
	}*/
	
	function despand_spec(product_id, action) 
	{
		if (confirm("You’re a about to despand all specifications linked to this Master Specification.  They will be sent to the Finished Product Specificatons tab.  This process is irreversible.  Are you sure you want to do this? ") == true)
		{
			$.ajax(
				{
					type: "POST",
					url: "despand_spec.ajax",
					data: "product_id=" + product_id + "&action_type=" +action,
					dataType: "html",
					success: function(response)
					{
						if (response == 'despand_spec_success')
						{
							alert('specification Despand successfully ');
							
							window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#1-1';
								
						}else{
							alert('Alert sent fail ');
						}
					}
				});
		}
		
	}
	
	function customer_access(product_id, type) 
	{
		if (confirm("Do you want to give access to customer to edit this spec?") == true)
		{
			window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/select_customer?product_id='+product_id+'&type='+type;			
		}
		
	}
	
	function customer_share(product_id) 
	{
		if (confirm("Do you want to share this spec?") == true)
		{
			window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/select_customer_to_share?product_id='+product_id;			
		}
		
	}
	
	function customer_share_upload_spec(upload_spec_id) 
	{
		if (confirm("Do you want to share this spec?") == true)
		{
			window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/select_customer_to_share_upload_spec?upload_spec_id='+upload_spec_id;			
		}
		
	}
	
	function remove_permission(product_id,page_type) 
	{
		if (confirm("Do you want to remove permision?") == true)
		{
			$.ajax(
				{
					type: "POST",
					url: "remove_permision.ajax",
					data: "product_id=" + product_id,
					dataType: "html",
					success: function(response)
					{
						if (response == 'remove_spec_permision')
						{
							alert('Permision Removed successfully ');
							
							if(page_type == 'incomplete'){
							window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#1-2';}
							if(page_type == 'complete'){
							window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#1-1';}
								
						}else{
							alert('Permision Removed fail ');
						}
					}
				});		
		}
		
	}
	
function delete_uploaded_spec(id, element)
	{
		if (confirm("Are you sure you want to do this?") == true)
		{
			$.ajax({
					type: "POST",  
					url: "add_uploaded_spec.ajax?type=delete",  
					data: "id=" + id ,  
					dataType: "html",
					success: function(response){
						if (response == 'uploaded_spec_deleted')
						{
							var dd = $(element);
							var tbl = $("div#2-1 #spec_table_uploaded tr").length;
						
							if(tbl < 3){
								$("div#2-1").html("");
								$("div#2-1").html("<p class='no-result'>Sorry, there are no results to display.</p>");
							}else
							{
								dd.parent().parent().hide();
							}
						
						}
						else 
						{
							alert('Failed. Please try again.');
						}
					}  
				});
		}
	}
	
function archive_uploaded_spec(id, element)
	{
		if (confirm("Are you sure you want to do this?") == true)
		{
			$.ajax({
					type: "POST",  
					url: "add_uploaded_spec.ajax?type=archive",  
					data: "id=" + id ,  
					dataType: "html",
					success: function(response){
						if (response == 'uploaded_spec_archived')
						{
							window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#2-2';
						
						}
						else 
						{
							alert('Failed. Please try again.');
						}
					}  
				});
		}
	}
	
	
function restore_uploaded_spec(id, element)
	{
		if (confirm("Are you sure you want to do this?") == true)
		{
			$.ajax({
					type: "POST",  
					url: "add_uploaded_spec.ajax?type=restore",  
					data: "id=" + id ,  
					dataType: "html",
					success: function(response){
						if (response == 'uploaded_spec_restored')
						{
							window.location = 'https://<?php echo $_SERVER["SERVER_NAME"] ?>/specification_database.php#2-1';
						
						}
						else 
						{
							alert('Failed. Please try again.');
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
		<div class="sub-content">
			<div class="row">
				<div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6" >
					<h1 class="under-line">
						Finished Product Specification Database
					</h1>				
				</div>
				<div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6">    
					<a href="video" class="video_button pull-right">Watch Videos 
					<span class="glyphicon glyphicon-play-circle"></span>
					</a>
				</div>    
			</div>
		</div>
	
	<!-----------------------------Advance Specs----------------------------->
	<div class="sub-content sub-content-blue">
	<div class="row">	
		<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12" >
			<h2 class="white">
				Advanced Specifications
			</h2>		
		</div>
		
		<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6" >
			<div class="dropdowndiv">
				<button class="dropbtn">Reports&nbsp;&nbsp; <span class="glyphicon glyphicon-chevron-down flt-right"></span></button>
				<div class="dropdowndiv-content">
					<a class="" href="csv_finish_product.php?cvsfile=package_data_download_csv"><span class="glyphicon glyphicon-download-alt"></span>&nbsp;&nbsp;Package Data Download</a>
					<a class="" href="csv_finish_product.php?cvsfile=product_data_download_csv"><span class="glyphicon glyphicon-download-alt"></span>&nbsp;&nbsp;Product Data Download</a>
					<a class="" href="archived_spec_log" target="_blank"><span class="glyphicon glyphicon-download-alt"></span>&nbsp;&nbsp;Archived Spec Log</a>
				</div>
			</div>			
		</div>
		
		
		<?php if($_SESSION['user_type'] != 'readonly'){ ?>
			<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6" >
				<a class="btn-light btn-light-shadow pull-right" href="create-spec">
					<span class="glyphicon glyphicon-plus"></span>&nbsp;&nbsp; Create a Spec
				</a>
			</div>
		<?php } ?>
	</div>
		
	<div class="log-msg" id="msg"></div>
			
			<div class="box-tbl">
				<!-- Nav tabs -->
				<ul class="nav nav-tabs nav-white" role="tablist" id="specification">
					<li role="presentation" class="1-1 active">
						<a href="#1-1" aria-controls="1-1" role="tab" data-toggle="tab">
							Completed Specifications
						</a>
					</li>
					<li role="presentation" class="1-5">
						<a href="#1-5" aria-controls="1-5" role="tab" data-toggle="tab">
							Master Specifications 
						</a>
					</li>
					<li role="presentation" class="1-7">
						<a href="#1-7" aria-controls="1-7" role="tab" data-toggle="tab">
							Duplicated Specifications 
						</a>
					</li>
					<?php
					if($_SESSION['user_type'] != 'readonly')
					{
						?>
						<li role="presentation" class="1-2">
							<a href="#1-2" aria-controls="1-2" role="tab" data-toggle="tab">
								Incomplete Specifications <?php
								if(count($incomplete_specifications) != 0)
								{
									echo "<span class='badge'>".count($incomplete_specifications)."</span>";
								}?>
							</a>
						</li>
						<?php
					} ?>

					<li role="presentation" class="1-3">
						<a href="#1-3" aria-controls="1-3" role="tab" data-toggle="tab">
							Imported Specifications
						</a>
					</li>
					<li role="presentation" class="1-4">
						<a href="#1-4" aria-controls="1-4" role="tab" data-toggle="tab">
							Archived Specifications
						</a>
					</li>
					<li role="presentation" class="1-6">
						<a href="#1-6" aria-controls="1-6" role="tab" data-toggle="tab">
							Customer Feedback<?php
								if($spec_comment_to_be_submited != 0)
								{
									echo "<span class='badge'>".$spec_comment_to_be_submited."</span>";
								}?>
						</a>
					</li>
				</ul>

				<!-- Tab panes -->
				<div class="tab-content" id="spec-con">					
					<div role="tabpanel" class="tab-pane active" id="1-1">
				
						<!--search completed spec-->
						<form id="completed_spec_search_form" name="completed_spec_search_form" class="navbar-form search_spec" method="post" role="search">
							  <div class="pull-left input-group add-on">
							  	<input class="form-control search_spec_border" placeholder="Search Spec" name="srch-spec" id="srch-spec" value="<?=$_POST['srch-spec'] ?>" type="search">
							  	
							  	  <span id="searchclear"  class="glyphicon glyphicon-remove-circle"></span>
							  <div class="input-group-btn">
							  	<button id="srch-spec-btn" class="btn btn-default search_spec_border" type="submit"><i class="glyphicon glyphicon-search"></i></button>
							  	</div>
							  </div>
		  				</form>	
		  				<br/><br/>		  				
						<!--search completed spec-->
						
						<?php
						if(!empty($completed_specifications)){
							?>
							<div class="table-responsive specification_database">
							<div id="div_completed_spec_table">
								<table class="table tablesorter" id="spec_table_approved">
									<thead>
										<tr class="tbl-title">
											<th class="header">
												IFS ID
											</th>
											<th class="header">
												Internal Product Code
											</th>
											<th class="header">
												Brand
											</th>
											<th class="header">
												Product Name
											</th>
											<th class="header">
												Product Code
											</th>
											<th class="header">
												Pack Size
											</th>
											<th class="header">
												Manufacturer
											</th>
											<th class="header" style="background-image:none;">
												Marketplace
											</th>
											<th class="header" style="background-image:none;">
												Actions
											</th>
										</tr>
									</thead>
									<tbody>
										<?php
										foreach($completed_specifications as $app){
											$customer_name_permission= $objProduct->getCustomerNamePermission($app['id']);											
											if($_SESSION['user_type'] != "readonly")
											{
												$val1 = "<a href='duplicate_specification?product_id=".$app['url_key']."'><span class='glyphicon glyphicon-duplicate' aria-hidden='true' title='Duplicate'></span>&nbsp;&nbsp;Duplicate</a>";
												$val2 = "<a onclick=\"copy_specification('".$app['url_key']."','copy_spec');\" href='#');\"><span class='glyphicon glyphicon-duplicate' aria-hidden='true' title='Copy'></span>&nbsp;&nbsp;Copy</a>";
												$val5 = "<a onclick=\"customer_share(". $app['id'].")\"><span class=\"glyphicon glyphicon-plus\" aria-hidden=\"true\" title=\"View\"></span>&nbsp;&nbsp;Share With Customer</a>";							
												$val3 = "<a onclick=\"archive_specification('".$app['url_key']."','archive_spec');\" href='#');\"><span class='fa fa-archive' aria-hidden='true' title='Archive'></span>&nbsp;&nbsp;Archive</a>";
												if(empty($customer_name_permission[0]['customer_name'])){
													$val6 = "<a onclick=\"customer_access('".$app['id']."','complete')\"><span class=\"glyphicon glyphicon-unchecked\" aria-hidden=\"true\" title=\"View\"></span>&nbsp;&nbsp;Customer Access</a>";
											 	}else{
											 		$val6 = "<a onclick=\"remove_permission( '".$app['id']."','complete')\"><span class='glyphicon glyphicon-remove-circle' aria-hidden='true' title='Remove'></span>&nbsp;&nbsp;".$customer_name_permission[0]['customer_name']."</a>";
												}
																			
												//$val3 = "<a onclick=\"archive_specification('".$app['url_key']."','archive_spec');\" href='#');\"><span class='fa fa-archive' aria-hidden='true' title='Archive'></span></a>";								
												$val4 = "<a href='internal_product_code?product_id=".$app['url_key']."'><span class='glyphicon glyphicon-pencil' aria-hidden='true' title='Edit Internal Product Code'></span></a>";					
																
											}
											?>
																							
											<tr class="tbl-info">
												<td>
													<?php echo $app['gfs_number']; ?>
												</td>
												<td align="center">
													<?php echo $app['internal_product_code']; ?>
													<?php echo $val4; ?>
												</td>
												<td>
													<?php echo $app['brand_name']; ?>
												</td>
												<td>
													<?php echo $app['product_name'];?>
												</td>
												<td>
													<?php echo $app['product_code'];?>
												</td>
												<td>
													<?php echo $app['pack_size']; ?>
												</td>
												<td>
													<?php echo $app['company_name']; ?>
												</td>
												<td class="marketplace_td" id="statusCell_marketplace_<?= $app['id'] ?>" <?= ($app['marketplace'] == 1) ? 'style="background-color: #008000;"' : 'style="background-color: #FF0000;"' ?>>
											      <label class="switch_marketplace">
											        <input type="checkbox" id="toggleStatus_marketplace_<?= $app['id'] ?>" <?= ($app['marketplace'] == 1) ? 'checked' : '' ?>>

											        <span class="slider_marketplace"></span>
											      </label>
												</td>
																			
												<td align='center'>
												<div class="actiondiv">
													<button class="actionbtn">...</button>
													<div class="actiondiv-content">
														<a href="view_completed_specification?product_id=<?php echo $app['url_key']; ?>"><span class="glyphicon glyphicon-eye-open" aria-hidden="true" title="View"></span>&nbsp;&nbsp;View</a>
														<?= $val1;?>
														<?= $val2;?>
														<?= $val5;?>								
														<?= $val3;?>								
														<?= $val6;?>								
													</div>
												</div>
												</td>											
											</tr>
											<?php
										}
										?>
									</tbody>
								</table>
							</div>
							</div>
							<div id="spec_table_approved_pager" class="pager">
								<ul class="pager">
									<!--<li>
										<span class="first">
											First
										</span>
									</li>-->
									<li>
										<span class="prev">
											Prev
										</span>
									</li>
									<li>
										<select class="pagesize">
											<option selected="selected"  value="10">
												10
											</option>
											<option value="20">
												20
											</option>
											<option value="30">
												30
											</option>
											<option  value="40">
												40
											</option>
										</select>
									</li>
									<li>
										<span class="next">
											Next
										</span>
									</li>
									<!--<li>
										<span class="last">
											Last
										</span>
									</li>-->
									<div id="completed_specs_csv_div">
										<a href="csv_finish_product.php?cvsfile=completed_specs_csv&srch_key=" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>
									</div>
								</ul>
							</div>

							<?php
						}
						else
						{
							echo '<p class="no-result">Sorry, there are no results to display</p>';
						}
						?>
					</div>




					<?php
					if($_SESSION['user_type'] != 'readonly')
					{
						?>
					
					
						<div role="tabpanel" class="tab-pane" id="1-2">
						
							<!--search completed spec-->
							<form id="incomplete_spec_search_form" name="incomplete_spec_search_form" class="navbar-form search_spec" method="post" role="search">
								<div class="pull-left input-group add-on">
									<input class="form-control search_spec_border" placeholder="Search Spec" name="incomplete-srch-spec" id="incomplete-srch-spec" value="<?=$_POST['incomplete-srch-spec'] ?>" type="search">
							  	
									<span id="searchclearincomplete"  class="glyphicon glyphicon-remove-circle"></span>
									<div class="input-group-btn">
										<button  id="incomplete-srch-spec-btn" class="btn btn-default search_spec_border" type="submit"><i class="glyphicon glyphicon-search"></i></button>
									</div>
								</div>
							</form>	
							<br/><br/><br/>		  				
							<!--search completed spec-->
							<?php
							if(!empty($incomplete_specifications)){
								?>
								<div class="table-responsive specification_database">
									<div id="div_incomplete_spec_table">
									<table class="table tablesorter" id="spec_table_pending">
										<thead>
											<tr class="tbl-title">
												<th class="header">
													Brand
												</th>
												<th class="header">
													Product Name
												</th>
												<th class="header">
													Product Code
												</th>
												<th class="header">
													Pack Size
												</th>
												<th class="header">
													Manufacturer
												</th>
												<th class="header" style="background-image:none;">
													Complete this Spec
												</th>
												<th class="header" style="background-image:none;">
													Customer Access
												</th>
												<?php
												if($_SESSION['user_type'] != 'readonly')
												{
													?>
													<th class="header" style="background-image:none;">
														Action
													</th>
													<?php
												} ?>
											</tr>
										</thead>
										<tbody>
											<?php
									foreach($incomplete_specifications as $pen){
										$all_steps_done = $objFunctions->checkAllStepsDone($pen['id']);
										$customer_name_permission= $objProduct->getCustomerNamePermission($pen['id']);
												if($_SESSION['user_type'] != 'readonly')
												{
													$val = "<a href='delete_specification_database?product_id=".$pen['url_key']."&spec_type=incomplete')><span class='glyphicon glyphicon-trash' aria-hidden='true' title='Delete'></span>&nbsp;&nbsp;Delete</a>";
												}
												?>
												<tr class="tbl-info">
													<td>
														<?php echo $pen['brand_name']; ?>
													</td>
													<td>
														<?php echo $pen['product_name']; ?>
													</td>
													<td>
														<?php echo $pen['product_code']; ?>
													</td>
													<td>
														<?php echo $pen['pack_size']; ?>
													</td>
													<td>
														<?php echo $pen['company_name']; ?>
													</td>
													<td align="center">
														<?php if($all_steps_done){?>
															<a onclick="complete_spec(<?php echo $pen['id']; ?>)"><span class="glyphicon glyphicon-unchecked" aria-hidden="true" title="View"></span></a>
														<?php }else{?>
															<input disabled="" type="checkbox" id="complete_spec" name="complete_spec" value="" >
														<?php } ?>
													</td>
													<td align="center">				
														<?php if(empty($customer_name_permission[0]['customer_name'])){ ?>
															<a onclick="customer_access(<?php echo $pen['id']; ?>,'incomplete')"><span class="glyphicon glyphicon-unchecked" aria-hidden="true" title="View"></span></a>
														<?php }else{?>	
															<?=$customer_name_permission[0]['customer_name'];?>
															<a onclick="remove_permission(<?php echo $pen['id']; ?>,'incomplete')"><span class='glyphicon glyphicon-remove-circle' aria-hidden='true' title='Remove'></span></a>
														<?php }?>									
													</td>
													<?php if($_SESSION['user_type'] != 'readonly') { ?>
														<td align="center">
															<div class="actiondiv">
																<button class="actionbtn">...</button>
																<div class="actiondiv-content">
																	<a href="view_incomplete_specification?product_id=<?php echo $pen['url_key']; ?>"><span class="glyphicon glyphicon-eye-open" aria-hidden="true" title="View"></span>&nbsp;&nbsp;View</a>
																	<?=$val;?>
																</div>
															</div>
														</td>
														<?php
													} ?>
												</tr>
												<?php
											}
											?>
										</tbody>
									</table>
									</div>
								</div>
								<div id="spec_table_pending_pager" class="pager">
									<ul class="pager">
									<!--	<li>
											<span class="first">
												First
											</span>
										</li>-->
										<li>
											<span class="prev">
												Prev
											</span>
										</li>
										<li>
											<select class="pagesize">
												<option selected="selected"  value="10">
													10
												</option>
												<option value="20">
													20
												</option>
												<option value="30">
													30
												</option>
												<option  value="40">
													40
												</option>
											</select>
										</li>
										<li>
											<span class="next">
												Next
											</span>
										</li>
										<!--<li>
											<span class="last">
												Last
											</span>
										</li>-->
										<div id="incomplete_specs_csv_div">
											<a  href="csv_finish_product.php?cvsfile=incomplete_specs_csv&srch_key=" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>
										</div>
									</ul>
								</div>

								<?php
							}
							else
							{
								echo '<p class="no-result">Sorry, there are no results to display</p>';
							}
							?>
						</div>
						<?php
					} ?>

					<div role="tabpanel" class="tab-pane" id="1-3">
					
						<!--search completed spec-->
						<form id="imported_spec_search_form" name="imported_spec_search_form" class="navbar-form search_spec" method="post" role="search">
							<div class="pull-left input-group add-on">
								<input class="form-control search_spec_border" placeholder="Search Spec" name="imported-srch-spec" id="imported-srch-spec" value="<?=$_POST['imported-srch-spec'] ?>" type="search">
							  	
								<span id="searchclearimported"  class="glyphicon glyphicon-remove-circle"></span>
								<div class="input-group-btn">
									<button  id="imported-srch-spec-btn" class="btn btn-default search_spec_border" type="submit"><i class="glyphicon glyphicon-search"></i></button>
								</div>
							</div>
						</form>	
						<br/><br/><br/>		  				
						<!--search completed spec-->
						<?php
						if(!empty($imported_specifications)){
							?>
							<div class="table-responsive specification_database">
								<div id="div_imported_spec_table">
								<table class="table tablesorter" id="spec_table_imported">
									<thead>
										<tr class="tbl-title">
											<th class="header">
												IFS ID
											</th>
											<th class="header">
												Brand
											</th>
											<th class="header">
												Product Name
											</th>
											<th class="header">
												Product Code
											</th>
											<th class="header">
												Pack Size
											</th>
											<th class="header">
												Supplier
											</th>
											<th class="header">
												Manufacturer
											</th>								
											<th class="header">
												Action
											</th>
										</tr>
									</thead>
									<tbody>
										<?php
										foreach($imported_specifications as $imp){
											if($_SESSION['user_type'] != 'readonly')
											{
												$val3 = "<a onclick=\"delete_specification('".$imp['url_key']."','".$imp['supplier_id']."' ,'I');\" href='#'><span class='glyphicon glyphicon-trash' aria-hidden='true' title='Delete'></span>&nbsp;&nbsp;Delete</a>";
											}
											if($_SESSION['user_type'] != 'readonly')
											{
												$val4 = "<a href='duplicate_specification_imported?product_id=".$imp['url_key']."'><span class='glyphicon glyphicon-duplicate' aria-hidden='true' title='Duplicate'></span>&nbsp;&nbsp;Copy</a>";
												
											}
											?>
											<tr class="tbl-info">
												<td>
													<?php echo $imp['gfs_number']; ?>
												</td>
												<td>
													<?php echo $imp['brand_name']; ?>
												</td>
												<td>
													<?php echo $imp['product_name']; ?>
												</td>
												<td>
													<?php echo $imp['product_code']; ?>
												</td>
												<td>
													<?php echo $imp['pack_size']; ?>
												</td>
												<td>
													<?php echo $imp['supplier_name']; ?>
												</td>
												<td>
													<?php echo $imp['company_name']; ?>
												</td>
												<td align="center">
													<div class="actiondiv">
													<button class="actionbtn">...</button>
														<div class="actiondiv-content">	
															<a href="view_raw_material?product_id=<?php echo $imp['url_key']; ?>&imported_specs"><span class="glyphicon glyphicon-eye-open" aria-hidden="true" title="View"></span>&nbsp;&nbsp;View</a>
															<?=$val4;?>
															<?=$val3;?>
														</div>
													</div>	
												</td>
											</tr>
											<?php
										}
										?>
									</tbody>
								</table>
							</div>
							</div>
							<div id="spec_table_imported_pager" class="pager">
								<ul class="pager">
									<!--<li>
										<span class="first">
											First
										</span>
									</li>-->
									<li>
										<span class="prev">
											Prev
										</span>
									</li>
									<li>
										<select class="pagesize">
											<option selected="selected"  value="10">
												10
											</option>
											<option value="20">
												20
											</option>
											<option value="30">
												30
											</option>
											<option  value="40">
												40
											</option>
										</select>
									</li>
									<li>
										<span class="next">
											Next
										</span>
									</li>
									<!--<li>
										<span class="last">
											Last
										</span>
									</li>-->
									<div id="imported_specs_csv_div">
										<a href="csv_finish_product.php?cvsfile=imported_specs_csv&srch_key=" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>
									</div>
								</ul>
							</div>

							<?php
						}
						else
						{
							echo '<p class="no-result">Sorry, there are no results to display</p>';
						}
						?>
					</div>


					<div role="tabpanel" class="tab-pane" id="1-4">
						
							<!--search completed spec-->
							<form id="archived_spec_search_form" name="archived_spec_search_form" class="navbar-form search_spec" method="post" role="search">
								<div class="pull-left input-group add-on">
									<input class="form-control search_spec_border" placeholder="Search Spec" name="archived-srch-spec" id="archived-srch-spec" value="<?=$_POST['archived-srch-spec'] ?>" type="search">
							  	
									<span id="searchcleararchived"  class="glyphicon glyphicon-remove-circle"></span>
									<div class="input-group-btn">
										<button  id="archived-srch-spec-btn" class="btn btn-default search_spec_border" type="submit"><i class="glyphicon glyphicon-search"></i></button>
									</div>
								</div>
							</form>	
							<br/><br/><br/>	  				
							<!--search completed spec-->
							<?php
							if(!empty($archived_specifications)){
								?>
								<div class="table-responsive specification_database">
								<div id="div_archived_spec_table">
									<table class="table tablesorter" id="spec_table_archived">
										<thead>
											<tr class="tbl-title">
												<th class="header">
													IFS ID
												</th>
												<th class="header">
													Brand
												</th>
												<th class="header">
													Product Name
												</th>
												<th class="header">
													Product Code
												</th>
												<th class="header">
													Pack Size
												</th>
												<th class="header">
													Manufacturer
												</th>
												<?php
												if($_SESSION['user_type'] != 'readonly')
												{
													?>
													<th class="header" style="background-image:none;">
														Restore
													</th>
													<th class="header" style="background-image:none;">
														Action
													</th>
													<?php
												} ?>
											</tr>
										</thead>

										<tbody>
											<?php
											foreach($archived_specifications as $app){
												if($_SESSION['user_type'] != "readonly")
												{
							
													$val1 = "<a onclick=\"restore_specification('".$app['url_key']."','restore_spec');\" href='#'><span class='fa fa-undo' aria-hidden='true' title='Restore'></span></a>";
													$val2 = "<a href='delete_specification_database?product_id=".$app['url_key']."&spec_type=complete');\"><span class='glyphicon glyphicon-trash' aria-hidden='true' title='Delete'></span>&nbsp;&nbsp;Delete</a>";
												}
												?>
												<tr class="tbl-info">
													<td>
														<?php echo $app['gfs_number']; ?>
													</td>
													<td>
														<?php echo $app['brand_name']; ?>
													</td>
													<td>
														<?php echo $app['product_name'];?>
													</td>
													<td>
														<?php echo $app['product_code'];?>
													</td>
													<td>
														<?php echo $app['pack_size']; ?>
													</td>
													<td>
														<?php echo $app['company_name']; ?>
													</td>
													<?php
													if($_SESSION['user_type'] != 'readonly')
													{
														?>
														<td align="center">
															<?php echo $val1 ?>
														</td>
														<td align="center">
															<div class="actiondiv">
																<button class="actionbtn">...</button>
																<div class="actiondiv-content">
														<a href="view_completed_specification?product_id=<?php echo $app['url_key']; ?>"><span class="glyphicon glyphicon-eye-open" aria-hidden="true" title="View"></span>&nbsp;&nbsp;View</a>																	
													<?php if($app['original_or_duplicate']=='o'){?>
														<a href="view_duplicate_archived_specification.php?product_id=<?php echo $app['url_key']; ?>"><span class="glyphicon glyphicon-eye-open" aria-hidden="true" title="View"></span>&nbsp;&nbsp;View Archived Child Specs</a>
													<?php } ?>
														<?=$val2;?>
																</div>
															</div>
														</td>
														<?php
													} ?>
												</tr>
												<?php
											}
											?>
										</tbody>
									</table>
								</div>
								</div>
								<div id="spec_table_archived_pager" class="pager">
									<ul class="pager">
										<!--<li>
											<span class="first">
												First
											</span>
										</li>-->
										<li>
											<span class="prev">
												Prev
											</span>
										</li>
										<li>
											<select class="pagesize">
												<option selected="selected"  value="10">
													10
												</option>
												<option value="20">
													20
												</option>
												<option value="30">
													30
												</option>
												<option  value="40">
													40
												</option>
											</select>
										</li>
										<li>
											<span class="next">
												Next
											</span>
										</li>
										<!--<li>
											<span class="last">
												Last
											</span>
										</li>-->
										<div id="archived_specs_csv_div">
											<a  href="csv_finish_product.php?cvsfile=archived_specs_csv&srch_key=" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>
										</div>
									</ul>
								</div>

								<?php
							}
							else
							{
								echo '<p class="no-result">Sorry, there are no results to display</p>';
							}
							?>
						</div>
						
				<!-- Start Master specification-->
				<div role="tabpanel" class="tab-pane" id="1-5">
				<div class="col-md-12"><h3>Master Specifications</h3></div>
				
						
						<!--search completed spec-->
						<form id="duplicate_spec_search_form" name="duplicate_spec_search_form" class="navbar-form search_spec" method="post" role="search">
							  <div class="pull-left input-group add-on">
							  	<input class="form-control search_spec_border" placeholder="Search Spec" name="duplicate-srch-spec" id="duplicate-srch-spec" value="<?=$_POST['duplicate-srch-spec'] ?>" type="search">
							  	
							  	  <span id="searchcleardup"  class="glyphicon glyphicon-remove-circle"></span>
							  <div class="input-group-btn">
							  	<button  id="duplicate-srch-spec-btn" class="btn btn-default search_spec_border" type="submit"><i class="glyphicon glyphicon-search"></i></button>
							  	</div>
							  </div>
		  				</form>	
		  				<br/><br/><br/><br/><br/><br/>				
						<!--search completed spec-->
								
						<?php
						if(!empty($completed_duplicated_specifications)){
							?>
							<div class="table-responsive specification_database">
							<div id="div_duplicated_spec_table">
								<table class="table tablesorter" id="spec_table_master">
									<thead>
										<tr class="tbl-title">
											<th class="header">
												IFS ID
											</th>
											<th class="header">
												Internal Product Code
											</th>
											<th class="header">
												Brand
											</th>
											<th class="header">
												Product Name
											</th>
											<th class="header">
												Product Code
											</th>
											<th class="header">
												Pack Size
											</th>
											<th class="header">
												Manufacturer
											</th>
											<?php
											if($_SESSION['user_type'] != 'readonly')
											{
												?>
												<th class="header" style="background-image:none;">
													Disband
												</th>											
												<th class="header" style="background-image:none;">
													Archive
												</th>
												<th class="header" style="background-image:none;">
													Action
												</th>
												<?php
											} ?>
										</tr>
									</thead>
									<tbody>
										<?php
										foreach($completed_duplicated_specifications as $app){
											if($_SESSION['user_type'] != "readonly")
											{
												//$val1 = "<a href='copy_specification?product_id=".$app['url_key']."'><span class='glyphicon glyphicon-duplicate' aria-hidden='true' title='Duplicate'></span></a>";
												$val1 = "<a onclick=\"copy_specification('".$app['url_key']."','copy_spec');\" href='#');\"><span class='glyphicon glyphicon-duplicate' aria-hidden='true' title='Copy'></span>&nbsp;&nbsp;Copy</a>";
												
												$val3 = "<a onclick=\"archive_specification('".$app['url_key']."','archive_spec');\" href='#');\"><span class='fa fa-archive' aria-hidden='true' title='Archive'></span></a>";
												$val4 = "<a onclick=\"despand_spec('".$app['url_key']."','despand_spec');\" href='#');\"><span class='fa fa-circle-o-notch' aria-hidden='true' title='Archive'></span></a>";
												$val5= "<a href='internal_product_code?product_id=".$app['url_key']."'><span class='glyphicon glyphicon-pencil' aria-hidden='true' title='Edit Internal Product Code'></span></a>";

											}
											?>
											<tr class="tbl-info">
												<td>
													<?php echo $app['gfs_number']; ?>
												</td>
												<td>
													<?php echo $app['internal_product_code']; ?>
													<?php echo $val5; ?>
												</td>

												<td>
													<?php echo $app['brand_name']; ?>
												</td>

												<td>
													<?php echo $app['product_name'];?>
												</td>
												
												<td>
													<?php echo $app['product_code'];?>
												</td>

												<td>
													<?php echo $app['pack_size']; ?>
												</td>

												<td>
													<?php echo $app['company_name']; ?>
												</td>											
												<?php
												if($_SESSION['user_type'] != 'readonly')
												{
													?>
													<td align="center">
														<?php echo $val4 ?>
													</td>
													<td align="center">
														<?php echo " ".$val3; ?>
													</td>
													<td align="center">
														<div class="actiondiv">
														<button class="actionbtn">...</button>
															<div class="actiondiv-content">
																<a href="view_completed_specification?product_id=<?php echo $app['url_key']; ?>"><span class="glyphicon glyphicon-eye-open" aria-hidden="true" title="View"></span>&nbsp;&nbsp;View Master Spec</a>
																<a href="view_duplicate_specification?product_id=<?php echo $app['url_key']; ?>"><span class="glyphicon glyphicon-eye-open" aria-hidden="true" title="View"></span>&nbsp;&nbsp;View Duplicated Specs</a>
																<?=$val1;?>
															</div>
														</div>
													</td>
													<?php
												} ?>
											</tr>
											<?php
										}
										?>
									</tbody>
								</table>
							</div>
							</div>
							<div id="spec_table_master_pager" class="pager">
								<ul class="pager">
									<!--<li>
										<span class="first">
											First
										</span>
									</li>-->
									<li>
										<span class="prev">
											Prev
										</span>
									</li>
									<li>
										<select class="pagesize">
											<option selected="selected"  value="10">
												10
											</option>
											<option value="20">
												20
											</option>
											<option value="30">
												30
											</option>
											<option  value="40">
												40
											</option>
										</select>
									</li>
									<li>
										<span class="next">
											Next
										</span>
									</li>
									<!--<li>
										<span class="last">
											Last
										</span>
									</li>-->
									<div id="completed_duplicated_specs_csv_div">
										<a  href="csv_finish_product.php?cvsfile=completed_duplicated_specs_csv&srch_key=" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>
									</div>
								</ul>
							</div>

							<?php
						}
						else
						{
							echo '<p class="no-result">Sorry, there are no results to display</p>';
						}
						?>
					
						</div>
					<!-- End Master specification-->
					
					
					<!-- Start Costomer Feedback-->
				<div role="tabpanel" class="tab-pane" id="1-6">
											
						<?php
						if(!empty($specifications_comments)){
							?>
							<div class="table-responsive specification_database">
							<div id="div_duplicated_spec_table">
								<table class="table tablesorter" id="spec_table_duplicated">
									<thead>
										<tr class="tbl-title">
											<th class="header">
												IFS ID
											</th>
											<th class="header">
												Customer
											</th>
											<th class="header">
												Product Name
											</th>
											<th class="header">
												Product Code
											</th>
											<th class="header">
												Product Description
											</th>											
											<th class="header" style="background-image:none;">
												Customer Comment
											</th>
											<?php if($_SESSION['user_type'] != 'readonly'){ ?>
											<th class="header" style="background-image:none;">
												Returning Comments
											</th>
											<th colspan="2" class="header" style="background-image:none;">
												Status
											</th>
											<?php } ?>											
										</tr>
									</thead>


									<tbody>
										<?php
										foreach($specifications_comments as $app){
											
											?>
											<tr class="tbl-info">
												<td>
													<a href="view_completed_specification?product_id=<?= $app['url_key']; ?>"><?php echo $app['gfs_number']; ?></a>
												</td>

												<td>
													<a href="view_completed_specification?product_id=<?= $app['url_key']; ?>"><?php echo $app['company_name']; ?> </a>
												</td>

												<td>
													<?php echo $app['product_name'];?>
												</td>
												
												<td>
													<?php echo $app['product_code'];?>
												</td>

												<td>
													<?php echo $app['product_description']; ?>
												</td>

												<td align="center">
													<center><a href="view_pdf?path=<?=base64_encode($app['comment_pdf'])?>"  target='_blank'><img  src='/bootstrap/images/pdf.png' alt='View PDF' width='10' height='25'></a></center>
												</td>
											<?php if($_SESSION['user_type'] != 'readonly'){ ?>
												<td><?php 
													echo('<a class="btn btn-primary" href="supplier_comment.php?raw_id='.base64_encode($app['customers_suppliers_raw_materials_id']).'&customer_id='.base64_encode($app['customer_id']).'&product_id='.base64_encode($app['product_id']).'">Update Comments</a>');
													?></td>
												<td><center>
												<?=(($app['supplier_check_status']==1)?'<div id="'.$app['id'].'" ><span class="badge badge-pill badge-success">Awaiting '.$app['company_name'].' Action</span></div>':'<div  id="'.$app['id'].'" ><span class="badge badge-pill badge-danger">To Be Actioned</span></div>')?>													
												</center></td>
												<td>
												<div id="update_button_<?=$app['id']?>">
												<center>
												<?=(($app['supplier_check_status']==1)?'<button onclick="resend_alert_comment('.$app['id'].','.$app['customers_suppliers_raw_materials_id'].');" type="button" class="btn btn-secondary">Resend Alert</button>':'<button onclick="update_completed('.$app['id'].',1,'.$app['customers_suppliers_raw_materials_id'].');" type="button" class="btn btn-secondary">Update Completed</button>')?>												
												</center>
												</div>
												</td>
											<?php } ?>	
												
											</tr>
											<?php
										}
										?>
									</tbody>
								</table>
							</div>
							</div>
							<div id="spec_app" class="pager">
								<ul class="pager">
									<!--<li>
										<span class="first">
											First
										</span>
									</li>-->
									<li>
										<span class="prev">
											Prev
										</span>
									</li>
									<li>
										<select class="pagesize">
											<option selected="selected"  value="10">
												10
											</option>
											<option value="20">
												20
											</option>
											<option value="30">
												30
											</option>
											<option  value="40">
												40
											</option>
										</select>
									</li>
									<li>
										<span class="next">
											Next
										</span>
									</li>
									<!--<li>
										<span class="last">
											Last
										</span>
									</li>-->
									<!--<a style="margin-left: 70px;" href="csv_finish_product.php?cvsfile=completed_duplicated_specs_csv" class="csv-btn" role="button">
										<img  src="images/CSV.png"/> Download List
									</a>-->
								</ul>
							</div>

							<?php
						}
						else
						{
							echo '<p class="no-result">Sorry, there are no results to display</p>';
						}
						?>
					
						</div>
					<!-- End Costomer Feedback-->
					
					
					<!-- Start dublicated specification-->
				<div role="tabpanel" class="tab-pane" id="1-7">
				
						<!--search Child Specs spec-->
						<form id="dup_child_specs_search_form" name="dup_child_specs_search_form" class="navbar-form search_spec" method="post" role="search">
							  <div class="pull-left input-group add-on">
							  	<input class="form-control search_spec_border" placeholder="Search Spec" name="dup_child_specs" id="dup_child_specs" value="<?=$_POST['dup_child_specs'] ?>" type="search">							  	
							  	  <span id="searchcleardupchildspecs"  class="glyphicon glyphicon-remove-circle"></span>
							  <div class="input-group-btn">
							  	<button  id="dup_child_specs_btn" class="btn btn-default search_spec_border" type="submit"><i class="glyphicon glyphicon-search"></i></button>
							  	</div>
							  </div>
		  				</form>	
		  				<br/><br/><br/>	  				
						<!--search Child Specs spec-->
					    									
						<?php
						if(!empty($all_child_specs)){
							?>
							<div class="table-responsive specification_database">
							<div id="div_duplicated_child_spec_table">
								<table class="table tablesorter" id="spec_table_child">
									<thead>
										<tr class="tbl-title">
											<th class="header">
												IFS ID
											</th>
											<th class="header">
												Internal Product Code
											</th>
											<th class="header">
												Brand
											</th>
											<th class="header">
												Product Name
											</th>
											<th class="header">
												Pack Size
											</th>
											<th class="header">
												Manufacturer
											</th>
											<th class="header">
												Master Spec ID
											</th>
											<th class="header">
												Master Spec Product Name
											</th>
											<?php
											if($_SESSION['user_type'] != 'readonly')
											{
												?>										
												<th class="header" style="background-image:none;">
													Archive
												</th>
												<th class="header" style="background-image:none;">
													Action
												</th>
												<?php
											} ?>
										</tr>


									</thead>


									<tbody>
										<?php
										foreach($all_child_specs as $app){
											$master_spec = $objProduct->getProductDetails($app['original_or_duplicate']);											
											if($_SESSION['user_type'] != "readonly")
											{
												//$val1 = "<a href='copy_specification?product_id=".$app['url_key']."'><span class='glyphicon glyphicon-duplicate' aria-hidden='true' title='Duplicate'></span></a>";
												$val1 = "<a onclick=\"copy_specification('".$app['url_key']."','copy_spec');\" href='#');\"><span class='glyphicon glyphicon-duplicate' aria-hidden='true' title='Copy'></span>&nbsp;&nbsp;Copy</a>";
												$val2 = "<a href='duplicate_specification?product_id=".$app['url_key']."'><span class='glyphicon glyphicon-duplicate' aria-hidden='true' title='Duplicate'></span>&nbsp;&nbsp;Duplicate</a>";												
												$val3 = "<a onclick=\"archive_specification('".$app['url_key']."','archive_spec');\" href='#');\"><span class='fa fa-archive' aria-hidden='true' title='Archive'></span></a>";
												$val4 = "<a href='internal_product_code?product_id=".$app['url_key']."'><span class='glyphicon glyphicon-pencil' aria-hidden='true' title='Edit Internal Product Code'></span></a>";
												
											}
											?>
											<tr class="tbl-info">
												<td>
													<?php echo $app['gfs_number']; ?>
												</td>
												<td>
													<?php echo $app['internal_product_code']; ?>
													<?php echo $val4; ?>
												</td>

												<td>
													<?php echo $app['brand_name']; ?>
												</td>

												<td>
													<?php echo $app['product_name'];?>
												</td>
												
												<td>
													<?php echo $app['pack_size']; ?>
												</td>

												<td>
													<?php echo $app['company_name']; ?>
												</td>
												<td><a href="view_completed_specification?product_id=<?= $master_spec[0]['url_key']; ?>"><?=$master_spec[0]['gfs_number'];?></a></td>
												<td><a href="view_completed_specification?product_id=<?= $master_spec[0]['url_key']; ?>"><?=$master_spec[0]['product_name'];?></a></td>
												<?php
												if($_SESSION['user_type'] != 'readonly')
												{
													?>
													<td align="center">
														<?php echo " ".$val3; ?>
													</td>
													<td align="center">
														<div class="actiondiv">
															<button class="actionbtn">...</button>
															<div class="actiondiv-content">
																<a href="view_completed_specification?product_id=<?php echo $app['url_key']; ?>"><span class="glyphicon glyphicon-eye-open" aria-hidden="true" title="View"></span>&nbsp;&nbsp;View</a>
																<?= $val1; ?>
																<?= $val2; ?>
															</div>
														</div>
													</td>
													<?php
												} ?>
												
											</tr>
											<?php
										}
										?>
									</tbody>
								</table>
							</div>
							</div>
							<div id="spec_table_child_pager" class="pager">
								<ul class="pager">
									<!--<li>
										<span class="first">
											First
										</span>
									</li>-->
									<li>
										<span class="prev">
											Prev
										</span>
									</li>
									<li>
										<select class="pagesize">
											<option selected="selected"  value="10">
												10
											</option>
											<option value="20">
												20
											</option>
											<option value="30">
												30
											</option>
											<option  value="40">
												40
											</option>
										</select>
									</li>
									<li>
										<span class="next">
											Next
										</span>
									</li>
									<!--<li>
										<span class="last">
											Last
										</span>
									</li>-->
									<div id="dup_child_specs_div">
										<a href="csv_finish_product.php?cvsfile=completed_duplicated_child_specs_csv" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>
									</div>
								</ul>
							</div>

							<?php
						}
						else
						{
							echo '<p class="no-result">Sorry, there are no results to display</p>';
						}
						?>
					
						</div>
					<!-- End dublicated specification-->

				</div>
			</div>
		</div>
	
	<!-----------------------------Basic Specs----------------------------->
	<div class="sub-content sub-content-blue">
	<div class="row">	
		<div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12" >
			<h2 class="white">
				Basic Specifications
			</h2>		
		</div>
		
		<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6" >
		</div>
		
		
		<?php if($_SESSION['user_type'] != 'readonly'){ ?>
			<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6" >
				<a class="btn-light btn-light-shadow pull-right" href="create-spec">
					<span class="glyphicon glyphicon-plus"></span>&nbsp;&nbsp; Create a Spec
				</a>
			</div>
		<?php } ?>
	</div>
		
	<div class="log-msg" id="msg"></div>
			
			<div class="box-tbl">
				<!-- Nav tabs -->
				<ul class="nav nav-tabs nav-white" role="tablist" id="specification">
					<li role="presentation" class="3-1 active">
						<a href="#3-1" aria-controls="3-1" role="tab" data-toggle="tab">
							Completed Basic Specifications
						</a>
					</li>
					<?php
					if($_SESSION['user_type'] != 'readonly')
					{
						?>
						<li role="presentation" class="3-2">
							<a href="#3-2" aria-controls="3-2" role="tab" data-toggle="tab">
								Incomplete Basic Specifications <?php
								if(count($incomplete_specifications_basic) != 0)
								{
									echo "<span class='badge'>".count($incomplete_specifications_basic)."</span>";
								}?>
							</a>
						</li>
						<?php
					} ?>
					<li role="presentation" class="3-3">
						<a href="#3-3" aria-controls="3-3" role="tab" data-toggle="tab">
							Archived Basic Specifications
						</a>
					</li>
				</ul>

			<!-- Tab panes -->
			<div class="tab-content" id="spec-con">					
				<!--Basic Completed specs-->
				<div role="tabpanel" class="tab-pane active" id="3-1">
				
						<!--search completed spec-->
						<form id="basic_completed_spec_search_form" name="basic_completed_spec_search_form" class="navbar-form search_spec" method="post" role="search">
							  <div class="pull-left input-group add-on">
							  	<input class="form-control search_spec_border" placeholder="Search Spec" name="basic-srch-spec" id="basic-srch-spec" value="<?=$_POST['basic-srch-spec'] ?>" type="search">
							  	
							  	  <span id="searchclearbasic"  class="glyphicon glyphicon-remove-circle"></span>
							  <div class="input-group-btn">
							  	<button id="basic-srch-spec-btn" class="btn btn-default search_spec_border" type="submit"><i class="glyphicon glyphicon-search"></i></button>
							  	</div>
							  </div>
		  				</form>	
		  				<br/><br/>		  				
						<!--search completed spec-->
						
						<?php
						if(!empty($completed_specifications_basic)){
							?>
							<div class="table-responsive specification_database">
							<div id="div_basic_completed_spec_table">
								<table class="table tablesorter" id="basic_spec_table">
									<thead>
										<tr class="tbl-title">
											<th class="header">
												IFS ID
											</th>
											<th class="header">
												Brand
											</th>
											<th class="header">
												Product Name
											</th>
											<th class="header">
												Product Code
											</th>
											<th class="header">
												Manufacturer
											</th>
											<th class="header" style="background-image:none;">
												Marketplace
											</th>
											<th class="header" style="background-image:none;">
												Actions
											</th>
										</tr>
									</thead>
									<tbody>
										<?php
										foreach($completed_specifications_basic as $app){										
											if($_SESSION['user_type'] != "readonly")
											{	
												$val2 = "<a onclick=\"copy_specification_basic('".$app['url_key']."','copy_spec');\" href='#');\"><span class='glyphicon glyphicon-duplicate' aria-hidden='true' title='Copy'></span>&nbsp;&nbsp;Copy</a>";																		
												$val3 = "<a onclick=\"archive_specification_basic('".$app['url_key']."','archive_spec');\" href='#');\"><span class='fa fa-archive' aria-hidden='true' title='Archive'></span>&nbsp;&nbsp;Archive</a>";
											}
											?>																	
											<tr class="tbl-info">
												<td>
													<?php echo $app['gfs_number']; ?>
												</td>
												<td>
													<?php echo $app['brand_name']; ?>
												</td>
												<td>
													<?php echo $app['product_name'];?>
												</td>
												<td>
													<?php echo $app['product_code'];?>
												</td>
												<td>
													<?php echo $app['company_name']; ?>
												</td>
												<td class="marketplace_td" id="statusCell_marketplace_<?= $app['id'] ?>" <?= ($app['marketplace'] == 1) ? 'style="background-color: #008000;"' : 'style="background-color: #FF0000;"' ?>>
											      <label class="switch_marketplace">
											        <input type="checkbox" id="toggleStatus_marketplace_<?= $app['id'] ?>" <?= ($app['marketplace'] == 1) ? 'checked' : '' ?>>
											        <span class="slider_marketplace"></span>
											      </label>												
												</td>																
												<td align='center'>
												<div class="actiondiv">
													<button class="actionbtn">...</button>
													<div class="actiondiv-content">
														<a href="basic_view_completed_specification?basic_product_id=<?php echo $app['url_key']; ?>"><span class="glyphicon glyphicon-eye-open" aria-hidden="true" title="View"></span>&nbsp;&nbsp;View</a>	
														<?= $val2;?>						
														<?= $val3;?>
														<a href="basic_upgrade_to_advanced_spec?basic_product_id=<?php echo $app['url_key']; ?>"><span class="fa fa-cogs" aria-hidden="true" title="View"></span>&nbsp;&nbsp;Upgrade to Advanced</a>							
													</div>
												</div>
												</td>											
											</tr>
											<?php
										}
										?>
									</tbody>
								</table>
							</div>
							</div>
							<div id="basic_spec_table_pager" class="pager">
								<ul class="pager">
									<li>
										<span class="prev">
											Prev
										</span>
									</li>
									<li>
										<select class="pagesize">
											<option selected="selected"  value="10">
												10
											</option>
											<option value="20">
												20
											</option>
											<option value="30">
												30
											</option>
											<option  value="40">
												40
											</option>
										</select>
									</li>
									<li>
										<span class="next">
											Next
										</span>
									</li>
									<div id="completed_basic_specs_csv_div">
										<a href="csv_finish_product_basic.php?cvsfile=completed_basic_specs_csv&srch_key=" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>
									</div>
								</ul>
							</div>

							<?php
						}
						else
						{
							echo '<p class="no-result">Sorry, there are no results to display</p>';
						}
						?>
					</div>

				<!--Basic Incomplete specs-->
				<?php
				if($_SESSION['user_type'] != 'readonly')
				{
				?>				
				<div role="tabpanel" class="tab-pane" id="3-2">
						
							<!--search completed spec-->
							<form id="basic_incomplete_spec_search_form" name="basic_incomplete_spec_search_form" class="navbar-form search_spec" method="post" role="search">
								<div class="pull-left input-group add-on">
									<input class="form-control search_spec_border" placeholder="Search Spec" name="basic-incomplete-srch-spec" id="basic-incomplete-srch-spec" value="<?=$_POST['basic-incomplete-srch-spec'] ?>" type="search">
							  	
									<span id="searchclearincompletebasic"  class="glyphicon glyphicon-remove-circle"></span>
									<div class="input-group-btn">
										<button  id="basic-incomplete-srch-spec-btn" class="btn btn-default search_spec_border" type="submit"><i class="glyphicon glyphicon-search"></i></button>
									</div>
								</div>
							</form>	
							<br/><br/><br/>		  				
							<!--search completed spec-->
							<?php
							if(!empty($incomplete_specifications_basic)){
								?>
								<div class="table-responsive specification_database">
									<div id="div_basic_incomplete_spec_table">
									<table class="table tablesorter" id="basic_spec_table_pending">
										<thead>
											<tr class="tbl-title">
												<th class="header">
													Brand
												</th>
												<th class="header">
													Product Name
												</th>
												<th class="header">
													Product Code
												</th>
												<th class="header">
													Manufacturer
												</th>
												<!--<th class="header" style="background-image:none;">
													Complete this Spec
												</th>-->
												<?php
												if($_SESSION['user_type'] != 'readonly')
												{
													?>
													<th class="header" style="background-image:none;">
														Action
													</th>
													<?php
												} ?>
											</tr>
										</thead>
										<tbody>
											<?php
									foreach($incomplete_specifications_basic as $pen){
										$all_steps_done = $objFunctions->checkAllStepsDoneBasic($pen['id']);
												if($_SESSION['user_type'] != 'readonly')
												{
													$val = "<a href='basic_delete_specification_database?basic_product_id=".$pen['url_key']."&spec_type=incomplete')><span class='glyphicon glyphicon-trash' aria-hidden='true' title='Delete'></span>&nbsp;&nbsp;Delete</a>";
												}
												?>
												<tr class="tbl-info">
													<td>
														<?php echo $pen['brand_name']; ?>
													</td>
													<td>
														<?php echo $pen['product_name']; ?>
													</td>
													<td>
														<?php echo $pen['product_code']; ?>
													</td>
													<td>
														<?php echo $pen['company_name']; ?>
													</td>
													<!--<td align="center">
														<?php if($all_steps_done){?>
															<a onclick="complete_spec_basic(<?php echo $pen['id']; ?>)"><span class="glyphicon glyphicon-unchecked" aria-hidden="true" title="Complete Basic Spec"></span></a>
														<?php }else{?>
															<input disabled="" type="checkbox" id="complete_spec" name="complete_spec" value="" >
														<?php } ?>
													</td>-->
													<?php if($_SESSION['user_type'] != 'readonly') { ?>
														<td align="center">
															<div class="actiondiv">
																<button class="actionbtn">...</button>
																<div class="actiondiv-content">
																	<a href="basic_view_incomplete_specification?basic_product_id=<?php echo $pen['url_key']; ?>"><span class="glyphicon glyphicon-eye-open" aria-hidden="true" title="View"></span>&nbsp;&nbsp;View</a>
																	<?=$val;?>
																</div>
															</div>
														</td>
														<?php
													} ?>
												</tr>
												<?php
											}
											?>
										</tbody>
									</table>
									</div>
								</div>
								<div id="basic_spec_table_pending_pager" class="pager">
									<ul class="pager">
										<li>
											<span class="prev">
												Prev
											</span>
										</li>
										<li>
											<select class="pagesize">
												<option selected="selected"  value="10">
													10
												</option>
												<option value="20">
													20
												</option>
												<option value="30">
													30
												</option>
												<option  value="40">
													40
												</option>
											</select>
										</li>
										<li>
											<span class="next">
												Next
											</span>
										</li>
										<div id="basic_incomplete_specs_csv_div">
											<a  href="csv_finish_product_basic.php?cvsfile=incomplete_basic_specs_csv&srch_key=" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>
										</div>
									</ul>
								</div>

								<?php
							}
							else
							{
								echo '<p class="no-result">Sorry, there are no results to display</p>';
							}
							?>
						</div>
				<?php
				} 
				?>
				
				<!--Basic Archived Specifications-->
				<div role="tabpanel" class="tab-pane" id="3-3">
						
					<!--search completed spec-->
					<form id="basic_archived_spec_search_form" name="basic_archived_spec_search_form" class="navbar-form search_spec" method="post" role="search">
						<div class="pull-left input-group add-on">
							<input class="form-control search_spec_border" placeholder="Search Spec" name="basic-archived-srch-spec" id="basic-archived-srch-spec" value="<?=$_POST['basic-archived-srch-spec'] ?>" type="search">
					  	
							<span id="basicsearchcleararchived"  class="glyphicon glyphicon-remove-circle"></span>
							<div class="input-group-btn">
								<button  id="basic-archived-srch-spec-btn" class="btn btn-default search_spec_border" type="submit"><i class="glyphicon glyphicon-search"></i></button>
							</div>
						</div>
					</form>	
					<br/><br/><br/>	  				
					<!--search completed spec-->
					<?php
					if(!empty($archived_specifications_basic)){
						?>
						<div class="table-responsive specification_database">
						<div id="div_archived_spec_table_basic">
							<table class="table tablesorter" id="spec_table_archived_basic">
								<thead>
									<tr class="tbl-title">
										<th class="header">
											IFS ID
										</th>
										<th class="header">
											Brand
										</th>
										<th class="header">
											Product Name
										</th>
										<th class="header">
											Product Code
										</th>
										<th class="header">
											Manufacturer
										</th>
										<?php
										if($_SESSION['user_type'] != 'readonly')
										{
											?>
											<th class="header" style="background-image:none;">
												Restore
											</th>
											<th class="header" style="background-image:none;">
												Action
											</th>
											<?php
										} ?>
									</tr>
								</thead>

								<tbody>
									<?php
									foreach($archived_specifications_basic as $app){
										if($_SESSION['user_type'] != "readonly")
										{
					
											$val1 = "<a onclick=\"restore_specification_basic('".$app['url_key']."','restore_spec');\" href='#'><span class='fa fa-undo' aria-hidden='true' title='Restore'></span></a>";
											$val2 = "<a href='basic_delete_specification_database?basic_product_id=".$app['url_key']."&spec_type=complete');\"><span class='glyphicon glyphicon-trash' aria-hidden='true' title='Delete'></span>&nbsp;&nbsp;Delete</a>";
										}
										?>
										<tr class="tbl-info">
											<td>
												<?php echo $app['gfs_number']; ?>
											</td>
											<td>
												<?php echo $app['brand_name']; ?>
											</td>
											<td>
												<?php echo $app['product_name'];?>
											</td>
											<td>
												<?php echo $app['product_code'];?>
											</td>
											<td>
												<?php echo $app['company_name']; ?>
											</td>
											<?php
											if($_SESSION['user_type'] != 'readonly')
											{
												?>
												<td align="center">
													<?php echo $val1 ?>
												</td>
												<td align="center">
													<div class="actiondiv">
														<button class="actionbtn">...</button>
														<div class="actiondiv-content">
												<a href="basic_view_completed_specification?basic_product_id=<?php echo $app['url_key']; ?>"><span class="glyphicon glyphicon-eye-open" aria-hidden="true" title="View"></span>&nbsp;&nbsp;View</a>																	
												<?=$val2;?>
														</div>
													</div>
												</td>
												<?php
											} ?>
										</tr>
										<?php
									}
									?>
								</tbody>
							</table>
						</div>
						</div>
						<div id="basic_spec_table_archived_pager" class="pager">
							<ul class="pager">
								<li>
									<span class="prev">
										Prev
									</span>
								</li>
								<li>
									<select class="pagesize">
										<option selected="selected"  value="10">
											10
										</option>
										<option value="20">
											20
										</option>
										<option value="30">
											30
										</option>
										<option  value="40">
											40
										</option>
									</select>
								</li>
								<li>
									<span class="next">
										Next
									</span>
								</li>
								<div id="basic_archived_specs_csv_div">
									<a  href="csv_finish_product_basic.php?cvsfile=basic_archived_specs_csv&srch_key=" class="csv-btn" role="button"><span class="glyphicon glyphicon-download-alt"></span> Download List</a>
								</div>
							</ul>
						</div>

						<?php
					}
					else
					{
						echo '<p class="no-result">Sorry, there are no results to display</p>';
					}
					?>
				</div>

			</div>
		</div>
	</div>
		
	<!--Upload Spec Section Start-->
	<?php if($_SESSION['member_id'] == '48' || $_SESSION['member_id'] == '49' || $_SESSION['member_id'] == '52'){ ?>
	 <div class="sub-content sub-content-white">
		
	<div class="row">
		<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6" >
			<h2>
				Uploaded Specifications <img src="<?php echo 'https://'.$_SERVER["SERVER_NAME"].'/images_basic/cloud-upload.png';?>" width="15%" height="auto"/>				
			</h2>				
		</div>
		<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6" >
		<?php if($_SESSION['user_type'] != 'readonly'){ ?>
			<div class="content-link">
				<a class="pull-right next-btn btn-dark btn-dark-shadow" href="add_uploaded_spec">
					<span class="glyphicon glyphicon-plus"></span>&nbsp;&nbsp;Upload a Spec
				</a>
			</div>
		<?php } ?>
		</div>
	</div>
				
	<div class="log-msg" id="msg"></div>
			
	<div class="box-tbl">
		<!-- Nav tabs -->
		<!-- Uploaded Specifications -->
		<ul class="nav nav-tabs nav-blue" role="tablist" id="upload_specification">
			<li role="presentation" class="2-1 active">
				<a href="#2-1" aria-controls="2-1" role="tab" data-toggle="tab">
					Uploaded Specifications
				</a>
			</li>					
		
		<!-- Archive Uploaded Specifications -->
		
			<li role="presentation" class="2-2 ">
				<a href="#2-2" aria-controls="2-2" role="tab" data-toggle="tab">
					Archive Uploaded Specifications
				</a>
			</li>					
		</ul>

		<!--Uploaded Specifications Tab panes -->
		<div class="tab-content" id="upload_spec-con">									
			<div role="tabpanel" class="tab-pane active" id="2-1">
		
				<!--search uploaded spec-->
				<!--<form id="completed_spec_search_form" name="completed_spec_search_form" class="navbar-form search_spec" method="post" role="search">
					  <div class="pull-left input-group add-on">
					  	<input class="form-control search_spec_border" placeholder="Search Spec" name="srch-spec" id="srch-spec" value="<?=$_POST['srch-spec'] ?>" type="search">
					  	
					  	  <span id="searchclear"  class="glyphicon glyphicon-remove-circle"></span>
					  <div class="input-group-btn">
					  	<button id="srch-spec-btn" class="btn btn-default search_spec_border" type="submit"><i class="glyphicon glyphicon-search"></i></button>
					  	</div>
					  </div>
  				</form>	-->
  				<br/><br/>		  				
				<!--search uploaded spec-->
				
				<?php
				if(!empty($uploaded_specifications)){
					?>
					<div class="table-responsive specification_database">
					<div id="div_uploaded_spec_table">
						<table class="table tablesorter" id="spec_table_uploaded">
							<thead>
								<tr class="tbl-title">
									<th class="header">
										IFS ID 
									</th>
									<th class="header">
										Manufacturer 
									</th>
									<th class="header">
										Internal Product code
									</th>
									<th class="header">
										Brand
									</th>
									<th class="header">
										Product Name
									</th>
									<th class="header">
										Product Code
									</th>
									<th class="header">
										Pack Size
									</th>
									<th style="background-image:none;">
										Marketplace
									</th>
									<th style="background-image:none;">
										Actions
									</th>
								</tr>
							</thead>

							<tbody>
								<?php
								foreach($uploaded_specifications as $app){
									if($_SESSION['user_type'] != "readonly")
										{																		
											$val1 = "<a href='edit_uploaded_spec?id=".base64_encode($app['id'])."');\"><span class='fa fa-edit' aria-hidden='true' title='Edit'></span>&nbsp;&nbsp;Edit</a>";
										
											$val2 = "<a onclick=\"archive_uploaded_spec('".$app['id']."','this');\" href='#');\"><span class='fa fa-archive' aria-hidden='true' title='Archive'></span>&nbsp;&nbsp;Archive</a>";
											
											$val3 = "<a onclick=\"customer_share_upload_spec('".$app['id']."');\" href='#');\"><span class='fa fa-plus' aria-hidden='true' title='Share'></span>&nbsp;&nbsp;Share with Customer</a>";			
										}									
									?>
									<tr class="tbl-info">
										<td >
											<?php echo $app['gfs_number']; ?>
										</td>
										<td >
											<?php echo $app['company_name']; ?>
										</td>
										<td >
											<?php echo $app['internal_product_code']; ?>
										</td>

										<td>
											<?php echo $app['brand_name']; ?>
										</td>

										<td>
											<?php echo $app['product_name'];?>
										</td>
										<td>
											<?php echo $app['product_code'];?>
										</td>
										<td>
											<?php echo $app['pack_size']; ?>
										</td>
										<td class="marketplace_td" id="statusCell_marketplace_<?= $app['id'] ?>" <?= ($app['marketplace'] == 1) ? 'style="background-color: #008000;"' : 'style="background-color: #FF0000;"' ?>>
									      <label class="switch_marketplace">
									        <input type="checkbox" id="toggleStatus_marketplace_<?= $app['id'] ?>" <?= ($app['marketplace'] == 1) ? 'checked' : '' ?>>
									        <span class="slider_marketplace"></span>
									      </label>
										</td>
										<td align='center'>
											<div class="actiondiv">
												<button class="actionbtn">...</button>
												<div class="actiondiv-content">
													<?php if(!empty($app['upload_spec_path'])){ ?>
														<a target="_blank" href="<?php echo $app['upload_spec_path']; ?>"><span class="glyphicon glyphicon-eye-open" aria-hidden="true" title="View"></span>&nbsp;&nbsp;View</a>
													<?php }?>	
													<?= $val1;?>						
													<?= $val2;?>						
													<?= $val3;?>						
												</div>
											</div>
										</td>
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>
					</div>
					</div>
					<div id="spec_table_uploaded_pager" class="pager">
						<ul class="pager">
							<!--<li>
								<span class="first">
									First
								</span>
							</li>-->
							<li>
								<span class="prev">
									Prev
								</span>
							</li>
							<li>
								<select class="pagesize">
									<option selected="selected"  value="10">
										10
									</option>
									<option value="20">
										20
									</option>
									<option value="30">
										30
									</option>
									<option  value="40">
										40
									</option>
								</select>
							</li>
							<li>
								<span class="next">
									Next
								</span>
							</li>
							<!--<li>
								<span class="last">
									Last
								</span>
							</li>-->
							<!--<div id="completed_specs_csv_div">
								<a href="csv_finish_product.php?cvsfile=completed_specs_csv&srch_key=" class="csv-btn" role="button">
									<img  src="images/CSV.png"/> Download List
								</a>
							</div>-->
						</ul>
					</div>

					<?php
				}
				else
				{
					echo '<p class="no-result">Sorry, there are no results to display</p>';
				}
				?>
			</div>
		
		
		<!--Archive Uploaded Specifications Tab panes -->								
			<div role="tabpanel" class="tab-pane " id="2-2">
		
				<!--search uploaded spec-->
				<!--<form id="completed_spec_search_form" name="completed_spec_search_form" class="navbar-form search_spec" method="post" role="search">
					  <div class="pull-left input-group add-on">
					  	<input class="form-control search_spec_border" placeholder="Search Spec" name="srch-spec" id="srch-spec" value="<?=$_POST['srch-spec'] ?>" type="search">
					  	
					  	  <span id="searchclear"  class="glyphicon glyphicon-remove-circle"></span>
					  <div class="input-group-btn">
					  	<button id="srch-spec-btn" class="btn btn-default search_spec_border" type="submit"><i class="glyphicon glyphicon-search"></i></button>
					  	</div>
					  </div>
  				</form>	-->
  				<br/><br/>		  				
				<!--search uploaded spec-->
				
				<?php
				if(!empty($archive_uploaded_specifications)){
					?>
					<div class="table-responsive specification_database">
					<div id="div_uploaded_archived_spec_table">
						<table class="table tablesorter" id="spec_table_uploaded">
							<thead>
								<tr class="tbl-title">
									<th class="header">
										IFS ID 
									</th>
									<th class="header">
										Manufacturer 
									</th>
									<th class="header">
										Internal Product code
									</th>
									<th class="header">
										Brand
									</th>
									<th class="header">
										Product Name
									</th>
									<th class="header">
										Product Code
									</th>
									<th class="header">
										Pack Size
									</th>									
									<th class="header" style="background-image:none;">
										View
									</th>
									<th class="header" style="background-image:none;">
										Restore
									</th>
									<th class="header" style="background-image:none;">
										Delete
									</th>
								</tr>
							</thead>

							<tbody>
								<?php
								foreach($archive_uploaded_specifications as $app){
									
									?>
									<tr class="tbl-info">
										<td >
											<?php echo $app['gfs_number']; ?>
										</td>
										<td >
											<?php echo $app['company_name']; ?>
										</td>
										<td >
											<?php echo $app['internal_product_code']; ?>
										</td>

										<td>
											<?php echo $app['brand_name']; ?>
										</td>

										<td>
											<?php echo $app['product_name'];?>
										</td>
										<td>
											<?php echo $app['product_code'];?>
										</td>

										<td>
											<?php echo $app['pack_size']; ?>
										</td>
										<td align="center">
										<?php if(!empty($app['upload_spec_path'])){ ?>
											<a target="_blank" href="<?php echo $app['upload_spec_path']; ?>">
												<span class="glyphicon glyphicon-eye-open" aria-hidden="true" title="View">
												</span>
											</a>
										<?php }else{echo '-';} ?>
										</td>
										<td align="center">
											<a href="#" onclick="restore_uploaded_spec(<?php echo $app['id']; ?>, this)">
												<span class="fa fa-undo" title="Restore"  aria-hidden="true"></span>
											</a>
										</td>
										<td align="center">
											<a href="#" onclick="delete_uploaded_spec(<?php echo $app['id']; ?>, this)">
												<span class="glyphicon glyphicon-trash" title="Delete"  aria-hidden="true"></span>
											</a>
										</td>
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>
					</div>
					</div>
					<div id="spec_table_uploaded_pager" class="pager">
						<ul class="pager">
							<!--<li>
								<span class="first">
									First
								</span>
							</li>-->
							<li>
								<span class="prev">
									Prev
								</span>
							</li>
							<li>
								<select class="pagesize">
									<option selected="selected"  value="10">
										10
									</option>
									<option value="20">
										20
									</option>
									<option value="30">
										30
									</option>
									<option  value="40">
										40
									</option>
								</select>
							</li>
							<li>
								<span class="next">
									Next
								</span>
							</li>
							<!--<li>
								<span class="last">
									Last
								</span>
							</li>-->
							<!--<div id="completed_specs_csv_div">
								<a href="csv_finish_product.php?cvsfile=completed_specs_csv&srch_key=" class="csv-btn" role="button">
									<img  src="images/CSV.png"/> Download List
								</a>
							</div>-->
						</ul>
					</div>

					<?php
				}
				else
				{
					echo '<p class="no-result">Sorry, there are no results to display</p>';
				}
				?>
			</div>
		</div>
	
	</div>
</div>

	<?php } ?>
	<!--Upload Spec Section End-->

	</section>
</div>

</section><!-- /.content -->
</div><!-- /.content-wrapper -->

<?php
include("include/footer.php")
?>