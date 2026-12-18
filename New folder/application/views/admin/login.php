<!DOCTYPE html>
<html lang="en">
 
<head>
  <meta charset="utf-8"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <meta name="description" content=""/>
  <meta name="author" content=""/>
  <title>CMH Medical College Feedback System</title>
  <!--favicon-->
  <link rel="icon" href="<?= ADMIN_ASSETS ?>images/favicon.ico" type="image/x-icon">
  <!-- Bootstrap core CSS-->
  <link href="<?= ADMIN_ASSETS ?>css/bootstrap.min.css" rel="stylesheet"/>
  <!-- animate CSS-->
  <link href="<?= ADMIN_ASSETS ?>css/animate.css" rel="stylesheet" type="text/css"/>
  <!-- Icons CSS-->
  <link href="<?= ADMIN_ASSETS ?>css/icons.css" rel="stylesheet" type="text/css"/>
  <!-- Custom Style-->
  <link href="<?= ADMIN_ASSETS ?>css/app-style.css" rel="stylesheet"/>
  
</head>

<body class="authentication-bg">
 <!-- Start wrapper-->
 <div id="wrapper">
	<div class="card card-authentication1 mx-auto my-5 animated zoomIn">
		<div class="card-body">
		 <div class="card-content p-2">
		  <div class="text-center">
		 		<img src="<?= ADMIN_ASSETS ?>/images/logo-icon.png"/>
		 	</div>
		  <div class="card-title text-uppercase text-center py-2">Sign In</div>
		    <form>
		      <div class="form-group">
		      	<div class="alert alert-success" id="success" style="display: none;background-color: #70c74c; color: #fff;">
				  You are validated successfully...
				</div>
				<div class="alert alert-error" id="error" style="display: none; background-color: #c74c4c; color: #fff;">
				  Sorry! Invalid Username and Password.
				</div>
		      </div>
			  <div class="form-group">
			   <div class="position-relative has-icon-left">
				  <label for="exampleInputUsername" class="sr-only">Username</label>
				  <input type="text" id="Username" name="Username" class="form-control" placeholder="Email / Username">
				  <div class="form-control-position">
					  <i class="icon-user"></i>
				  </div>
			   </div>
			  </div>
			  <div class="form-group">
			   <div class="position-relative has-icon-left">
				  <label for="exampleInputPassword" class="sr-only">Password</label>
				  <input type="password" id="Password" name="Password" class="form-control" placeholder="Password">
				  <div class="form-control-position">
					  <i class="icon-lock"></i>
				  </div>
			   </div>
			  </div>
			 
			
			 <div class="form-group">
			   <button type="button" onclick="validation();" class="btn btn-danger shadow-danger btn-block waves-effect waves-light">Sign In</button>
			 </div>
			  
			 
			 </form>
		   </div>
		  </div>
	     </div>
    
     <!--Start Back To Top Button-->
    <a href="javaScript:void();" class="back-to-top"><i class="fa fa-angle-double-up"></i> </a>
    <!--End Back To Top Button-->
	</div><!--wrapper-->
	
  <!-- Bootstrap core JavaScript-->
  <script src="<?= ADMIN_ASSETS ?>/js/jquery.min.js"></script>
  <script src="<?= ADMIN_ASSETS ?>/js/popper.min.js"></script>
  <script src="<?= ADMIN_ASSETS ?>/js/bootstrap.min.js"></script>
  <!-- waves effect js -->
  <script src="<?= ADMIN_ASSETS ?>/js/waves.js"></script>
  <!-- Custom scripts -->
  <script src="<?= ADMIN_ASSETS ?>/js/app-script.js"></script>
	
</body>
 
</html>


<script type="text/javascript">

	

	function validation()
	{

		$("#success").css("display","none");
		$("#error").css("display","none");
		$username = $("#Username").val();
		$password = $("#Password").val();
		if($username !== "" && $password !== "")
		{
			
			$.post("<?php echo base_url("Admin_login/login") ?>",{'username':$username,'password':$password}, 
			function(response){  console.log(response);
				if(response){
					
					$("#success").css("display","block");
					$("#error").css("display","none");
					window.top.location = "<?php echo base_url("admin"); ?>";
					return true;
				}
				else
				{
					$("#success").css("display","none");
					$("#error").css("display","block");
					return false;
				}
			});

		}
		else
		{   
			$("#success").css("display","none");
			$("#error").css("display","block");
			return false;
		}
		
	}
</script>