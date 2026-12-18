<!DOCTYPE html>

<html lang="en">

 

<head>

  <meta charset="utf-8"/>

  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>

  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>

  <meta name="description" content=""/>

  <meta name="author" content=""/>


    <link rel="apple-touch-icon" sizes="57x57" href="<?= ADMIN_ASSETS ?>images/favicon/apple-icon-57x57.png">
	<link rel="apple-touch-icon" sizes="60x60" href="<?= ADMIN_ASSETS ?>images/favicon/apple-icon-60x60.png">
	<link rel="apple-touch-icon" sizes="72x72" href="<?= ADMIN_ASSETS ?>images/favicon/apple-icon-72x72.png">
	<link rel="apple-touch-icon" sizes="76x76" href="<?= ADMIN_ASSETS ?>images/favicon/apple-icon-76x76.png">
	<link rel="apple-touch-icon" sizes="114x114" href="<?= ADMIN_ASSETS ?>images/favicon/apple-icon-114x114.png">
	<link rel="apple-touch-icon" sizes="120x120" href="<?= ADMIN_ASSETS ?>images/favicon/apple-icon-120x120.png">
	<link rel="apple-touch-icon" sizes="144x144" href="<?= ADMIN_ASSETS ?>images/favicon/apple-icon-144x144.png">
	<link rel="apple-touch-icon" sizes="152x152" href="<?= ADMIN_ASSETS ?>images/favicon/apple-icon-152x152.png">
	<link rel="apple-touch-icon" sizes="180x180" href="<?= ADMIN_ASSETS ?>images/favicon/apple-icon-180x180.png">
	<link rel="icon" type="image/png" sizes="192x192"  href="<?= ADMIN_ASSETS ?>images/favicon/android-icon-192x192.png">
	<link rel="icon" type="image/png" sizes="32x32" href="<?= ADMIN_ASSETS ?>images/favicon/favicon-32x32.png">
	<link rel="icon" type="image/png" sizes="96x96" href="<?= ADMIN_ASSETS ?>images/favicon/favicon-96x96.png">
	<link rel="icon" type="image/png" sizes="16x16" href="<?= ADMIN_ASSETS ?>images/favicon/favicon-16x16.png">
	 
	<link rel="manifest" href="<?= ADMIN_ASSETS ?>images/favicon//manifest.json">
	<meta name="msapplication-TileColor" content="#ffffff">
	<meta name="msapplication-TileImage" content="<?= ADMIN_ASSETS ?>images/favicon//ms-icon-144x144.png">
	<meta name="theme-color" content="#ffffff">


  <title>CMH Medical College Feedback System</title>
 	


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

		  <div class="text-center logo">

		 		<img src="<?= ADMIN_ASSETS ?>/images/logo-icon.png"/>

		 	</div>

		  <div class="card-title text-uppercase text-center py-2">Student Sign In</div>

		    <form>

		      <div class="form-group">

		      	<div class="alert alert-success" id="success" style="display: none;background-color: #70c74c; color: #fff;">

				  You are validated successfully...

				</div>

				<div class="alert alert-error" id="error" style="display: none; background-color: #c74c4c; color: #fff;">

				  Sorry! Invalid ID.

				</div>

		      </div>

			  <div class="form-group">

			   <div class="position-relative has-icon-left">

				  <label for="exampleInputUsername" class="sr-only">Student ID</label>

				  <input type="text" id="CNIC" name="CNIC" class="form-control" placeholder="Student ID: 3650125452103">

				  <div class="form-control-position">

					  <i class="icon-user"></i>

				  </div>

			   </div>

			  </div>

			  <div class="form-group">

			   <div class="position-relative has-icon-left">

				  <label for="exampleInputPassword" class="sr-only">Password</label>

				  <input type="text" id="Password" name="Password" class="form-control" placeholder="Password">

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

		$Password = $("#Password").val();

		$CNIC = $("#CNIC").val();

		if($Password !== "" && $CNIC !== "")

		{

			

			$.post("<?php echo base_url("Student_login/login") ?>",{'Password':$Password,'CNIC':$CNIC}, 

			function(response){  console.log(response);

				if(response){

					

					$("#success").css("display","block");

					$("#error").css("display","none");

					window.top.location = "<?php echo base_url("student"); ?>";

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