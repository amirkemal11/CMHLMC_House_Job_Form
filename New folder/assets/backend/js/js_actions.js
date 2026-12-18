  
	function add_loader()
	{
		$("#loader").css("display","block");
	}

	function remove_loader()
	{
		$("#loader").css("display","none");
	}

	function change_status($table,$id)
	{ 
		add_loader(); 
		$.post("change_status",{table:$table,id:$id},function(response){
			if(response)
			{
				swal(
				      'Successful!',
				       "Status is changed successfully",
				      'success'
					);
			}
			else
			{
				swal(
				      'Error!',
				       "Sorry! status is not changed.",
				      'error'
					);
				
			}  
		})
		.done(function() { remove_loader(); })
		.fail(function(jqxhr, settings, ex) { console.log('failed, ' + ex);  remove_loader(); }); 
	} 

	function edit_form($target_function,$id)
	{
		add_loader(); 
		$("#record_form").html('');
		$.post($target_function,{id:$id},function(response){
			if(response)
			{
				$("#record_form").html(response);
				$(".form_modal").modal("show");
			}
			else
			{
				swal(
				      'Error!',
				       "Sorry! status is not changed.",
				      'error'
					);
				
			}  
		})
		.done(function() { remove_loader(); })
		.fail(function(jqxhr, settings, ex) { console.log('failed, ' + ex);  remove_loader(); }); 
	}

	function view_record($target_function,$id)
	{
		add_loader(); 
		$("#view_record").html('');
		$.post($target_function,{id:$id},function(response){
			if(response)
			{
				$("#view_record").html(response);
				$("#view_record").modal("show");
			}
			else
			{
				swal(
				      'Error!',
				       "Sorry! We didn't find any record.",
				      'error'
					);
				
			}  
		})
		.done(function() { remove_loader(); })
		.fail(function(jqxhr, settings, ex) { console.log('failed, ' + ex);  remove_loader(); }); 
	}

	function delete_record($table,$id)
	{
		swal({
		    title: 'Are you sure?',
		    text: "You won't be able to revert this!",
		    type: 'warning',
		    showCancelButton: true,
		    confirmButtonColor: '#3085d6',
		    cancelButtonColor: '#d33',
		    confirmButtonText: 'Confirm!'
		}).then(function($action){
				 
				$action = $.makeArray($action);
				if($action[0].dismiss && $action[0].dismiss == "cancel")
				{ 
			    	swal("Cancelled", "The action is aborted successfully :)", "error");
				}

				if($action[0].value)
				{ 
					add_loader();  
					$.post("delete_record",{table:$table,id:$id},function(response){
						if(response)
						{
							$("#row_"+$id).hide(); 
						}
						else
						{
							swal(
							      'Error!',
							       "Sorry! Record can't be deleted.",
							      'error'
								);
							
						}  
					})
					.done(function() { remove_loader(); })
					.fail(function(jqxhr, settings, ex) { console.log('failed, ' + ex);  remove_loader(); }); 
				}
				
		});
		
	}
 	
 	function get_subcategories($this,$target)
 	{
 		add_loader(); 
 		$id = $($this).val();
		$("#"+$target).html('');
		$.post('get_subcategories',{id:$id},function(response){
			if(response)
			{
				$("#"+$target).html(response); 
			}
			else
			{
				swal(
				      'Error!',
				       "Sorry! We didn't find any record.",
				      'error'
					);
				
			}  
		})
		.done(function() { remove_loader(); })
		.fail(function(jqxhr, settings, ex) { console.log('failed, ' + ex);  remove_loader(); }); 
 	}

 	function get_page_sections($this,$target)
 	{
 		add_loader(); 
 		$id = $($this).val();
		$("#"+$target).html('');
		$.post('get_page_sections',{id:$id},function(response){
			if(response)
			{
				$("#"+$target).html(response); 
			}
			else
			{
				swal(
				      'Error!',
				       "Sorry! We didn't find any record.",
				      'error'
					);
				
			}  
		})
		.done(function() { remove_loader(); })
		.fail(function(jqxhr, settings, ex) { console.log('failed, ' + ex);  remove_loader(); }); 
 	}


$(document).on('submit', '.general-form', function(e) {
    e.preventDefault();
	prog 						= $('.applied-program').val();
	//year 						= $('.passing_prof_attempt').val();
	//cnic 						= $('.cnic').val();
	//phone 						= $('.phone_no').val();
	cnic_bds 					= $('.cnic_bds').val();
	phone_bds 					= $('.phone_no_bds').val();
	// specialty_total_mark 		= $('.specialty-total-mark').val();
	// specialty_obt_mark 			= $('.specialty-obt-mark').val();
	// final_pro_total_mark 		= $('.final-pro-total-mark').val();
	// final_pro_obt_mark 			= $('.final-pro-obt-mark').val();
	// third_pro_total_mark 		= $('.third-pro-total-mark').val();
	// third_pro_obt_mark 			= $('.third-pro-obt-mark').val();
	// second_pro_total_mark 		= $('.second-pro-total-mark').val();
	// second_pro_obt_mark 		= $('.second-pro-obt-mark').val();
	// first_pro_total_mark 		= $('.first-pro-total-mark').val();
	// first_pro_obt_mark 			= $('.first-pro-obt-mark').val();
	validate = true;
		// if(cnic_bds.length != 13){
		// 	alert("Please add correct CNIC!");
		// 	validate = false;
		// }
		// if(phone_bds.length != 11){
		// 	alert("Please add correct Mobile No!");
		// 	validate = false;
		// }
		// if(Number(specialty_obt_mark) > Number(specialty_total_mark)){
		// 	alert("Obtained Marks can't be greater than Total Marks!");
		// 	validate = false;
		// }
		// if(Number(final_pro_obt_mark) > Number(final_pro_total_mark) ){
		// 	alert("Obtained Marks can't be greater than Total Marks!");
		// 	validate = false;
		// }
		// if(Number(third_pro_obt_mark) > Number(third_pro_total_mark) ){
		// 	alert("Obtained Marks can't be greater than Total Marks!");
		// 	validate = false;
		// }
		// if(Number(second_pro_obt_mark) > Number(second_pro_total_mark) ){
		// 	alert("Obtained Marks can't be greater than Total Marks!");
		// 	validate = false;
		// }
		// if(Number(first_pro_obt_mark) > Number(first_pro_total_mark)){
		// 	alert("Obtained Marks can't be greater than Total Marks!");
		// 	validate = false;
		// }
	if(validate == true){
		var formData = new FormData(this);
		$form = $(this);
		$.ajax({
			type: 'POST',
			url: $(this).attr("action"),
			data: formData,
			cache: false,
			contentType: false,
			processData: false,
			beforeSend: function() {
				add_loader();
			},

			success: function(response) {
				$message = $.parseJSON(response);
				if ($message['success']) {
					swal(
						'Successful!',
						$message['message'],
						'success'
					);
					swal({
						title: 'Successful',
						text: $message['message'],
						type: 'success',
						showCancelButton: true,
						confirmButtonColor: '#3085d6',
						cancelButtonColor: '#d33',
						confirmButtonText: 'Done!'
					}).then(function($action){

							$action = $.makeArray($action);
							if($action[0].dismiss && $action[0].dismiss == "cancel")
							{ 
								if($message['c_message'])
								{
									swal(
									'Successful!',
									$message['c_message'],
									'success'
								);
								}
							}

							if($action[0].value)
							{   
									
								swal(
									'Successful!',
									$message['c_message'],
									'success'
								);
							}

					});

					$form.trigger('reset');
				} else {

					swal(
						'Unsuccessful!',
						$message['message'],
						'error'
					);

				}
			},
			error: function(msg) {
				console.log(msg);
				swal(
					'Error!',
					'Check Your internet Connection and Try Again!'
				);
			},
			complete: function() {
				remove_loader();
			}
		});
	}
});

