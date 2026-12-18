<?php
   $img_src = ""; 
   $user_img = "assets/backend/images/default-user.png";
   // if( !is_null($this->user_data['Image']) && $this->user_data['Image'] != "")
   // {
   //   $user_img = ADMIN_ASSETS."adminassets/users/".$this->user_data['Id']."/".$this->user_data['Image'];
   //   $img_src = "assets/backend/adminassets/users/".$this->user_data['Id']."/".$this->user_data['Image'];
   // }
   
   if(!file_exists($img_src))
   {
      $user_img = ADMIN_ASSETS."/images/default-user.png";
   }
?>
<style>
   .logo-text {
      width: 70% !important;
   }
</style>
<!-- <div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">
   <div class="brand-logo">
      <a href="<?= base_url("admin"); ?>">
         <img src="<?= ADMIN_ASSETS ?>/images/logo-icon.png" class="logo-icon" alt="logo icon">
         <h5 class="logo-text"> Feedback </h5>
      </a>
   </div>
 
   
</div> -->
<!--<div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">
   <div class="brand-logo">
      <a href="<?= base_url("student"); ?>">
         <img src="<?= ADMIN_ASSETS ?>/images/logo-icon.png" class="logo-icon" alt="logo icon">
         <h5 class="logo-text"> FCPS Trainees </h5>
      </a>
   </div>
   <div class="user-details">
      
   </div>
</div> -->
<header class="topbar-nav"><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
   <nav class="navbar navbar-expand fixed-top gradient-ibiza">
	   <h4 style="margin: 0 auto;color:white;">FCPS Part-II Application Form</h4>
      <!--<ul class="navbar-nav mr-auto align-items-center">
          <li class="nav-item"> <a class="nav-link toggle-menu" href="javascript:void();"> <i class="icon-menu menu-icon"></i> </a> </li> 
      </ul>-->
      <!-- <ul class="navbar-nav align-items-center right-nav-link">
         <li class="nav-item">
            <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" data-toggle="dropdown" href="#"> <span class="user-profile"><img src="<?= $user_img; ?>" style="width: 40px;" class="img-circle" alt="user avatar"></span> </a>
            <ul class="dropdown-menu dropdown-menu-right animated fadeIn" style="margin-right: 5px;">
               <li class="dropdown-item user-details">
                  <a href="javaScript:void();">
                     <div class="media">
                        <div class="avatar"><img class="align-self-start mr-3" src="<?= $user_img; ?>" style="width: 50px;" alt="user avatar"></div>
                        <div class="media-body">
                           <h6 class="mt-2 user-title">
                              <?= $this->user_data['Name']; ?>
                           </h6>
                           <p class="user-subtitle">
                              <?= $this->user_data['Student_ID']; ?>
                           </p>
                        </div>
                     </div>
                  </a>
               </li>
               <li class="dropdown-divider"></li>
               <li class="dropdown-divider"></li>
               <li class="dropdown-item"><a href="<?= base_url("student/logout"); ?>"><i class="icon-power mr-2"></i> Logout</a></li>
            </ul>
         </li>
      </ul> -->
   </nav>
</header>
<div class="clearfix"></div>
