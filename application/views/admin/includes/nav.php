<?php

   $img_src = ""; 

   $user_img = "assets/backend/images/default-user.png";

   /*if( !is_null($this->user_data['Image']) && $this->user_data['Image'] != "")

   {

     $user_img = ADMIN_ASSETS."adminassets/users/".$this->user_data['Id']."/".$this->user_data['Image'];

     $img_src = "assets/backend/adminassets/users/".$this->user_data['Id']."/".$this->user_data['Image'];

   }*/

   

   if(!file_exists($img_src))

   {

      $user_img = ADMIN_ASSETS."/images/default-user.png";

   }

?>

<div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">

   <div class="brand-logo" style="display: inline-block;">

      <a href="<?= base_url("admin"); ?>" style="display: inline-block;">

         <img src="<?= ADMIN_ASSETS ?>/images/logo-icon.png" class="logo-icon mt-2" alt="logo icon">
         
         <!-- <h5 class="logo-text mt-4"> FCPS Applications</h5> -->

      </a>

   </div>

   <div class="user-details">

      <div class="media align-items-center user-pointer collapsed" data-toggle="collapse" data-target="#user-dropdown">

         <div class="avatar"><img class="mr-3 side-user-img" src="<?= $user_img; ?>" style="width: 35px;" alt="user avatar"></div>

         <div class="media-body">

            <h6 class="side-user-name">

               <?= $this->user_data['name'] ?>

            </h6>

         </div>

      </div>

      <div id="user-dropdown" class="collapse">

         <ul class="user-setting-menu">

            <li  onclick="view_record('view_user','<?= $this->user_data["id"]; ?>')"><a href="javaScript:void();"><i class="icon-user"></i> My Profile</a></li>

            <!--  <li><a href="javaScript:void();"><i class="icon-settings"></i> Setting</a></li> -->

            <li><a href="<?= base_url("admin/logout"); ?>"><i class="icon-power"></i> Logout</a></li>

         </ul>

      </div>

   </div>

   <ul class="sidebar-menu do-nicescrol">

      <li class="sidebar-header">MAIN NAVIGATION</li>

      <li <?php if($view == "admin_users"){ echo "class='active'"; } ?>> <a href="<?= base_url("admin/admin_users"); ?>" class="waves-effect"> <i class="fa fa-users"></i><span>Applications</span> </a> </li>
      <li <?php if($view == "applications_report"){ echo "class='active'"; } ?>> <a href="<?= base_url("admin/applications_report"); ?>" class="waves-effect"> <i class="fa fa-file-text"></i><span>Applications Report</span> </a> </li>
      <li <?php if($view == "application_settings"){ echo "class='active'"; } ?>><a href="<?= base_url('admin/application_settings'); ?>" class="waves-effect"><i class="fa fa-cog"></i><span>Application Settings</span></a></li>

      <!--  <li <?php if($view == "index"){ echo "class='active'"; } ?>> <a href="<?= base_url("admin"); ?>" class="waves-effect"> <i class="icon-home"></i><span>Dashboard</span> </a> </li>
      <li <?php if($view == "admin_users_this_year"){ echo "class='active'"; } ?>> <a href="<?= base_url("admin/admin_users_this_year"); ?>" class="waves-effect"> <i class="fa fa-users"></i><span>BDS Applicants</span> </a> </li>
      <li <?php if($view == "admin_users_mbbs"){ echo "class='active'"; } ?>> <a href="<?= base_url("admin/admin_users_mbbs"); ?>" class="waves-effect"> <i class="fa fa-users"></i><span>MBBS Applicants</span> </a> </li>     -->  

      

      

   </ul>

</div>

<!--End sidebar-wrapper--> 

<!--Start topbar header-->

<header class="topbar-nav">

   <nav class="navbar navbar-expand fixed-top gradient-ibiza">

      <ul class="navbar-nav mr-auto align-items-center">

         <li class="nav-item"> <a class="nav-link toggle-menu" href="javascript:void();"> <i class="icon-menu menu-icon"></i> </a> </li>

      </ul>

      <ul class="navbar-nav align-items-center right-nav-link">

         <li class="nav-item">

            <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" data-toggle="dropdown" href="#"> <span class="user-profile"><img src="<?= $user_img; ?>" style="width: 40px;" class="img-circle" alt="user avatar"></span> </a>

            <ul class="dropdown-menu dropdown-menu-right animated fadeIn">

               <li class="dropdown-item user-details">

                  <a href="javaScript:void();">

                     <div class="media">

                        <div class="avatar"><img class="align-self-start mr-3" src="<?= $user_img; ?>" style="width: 50px;" alt="user avatar"></div>

                        <div class="media-body">

                           <h6 class="mt-2 user-title">

                              <?= $this->user_data['name'] ?>

                           </h6>


                        </div>

                     </div>

                  </a>

               </li>

               <li class="dropdown-divider"></li>

               <li class="dropdown-divider"></li>

               <li class="dropdown-item"><a href="<?= base_url("admin/logout"); ?>"><i class="icon-power mr-2"></i> Logout</a></li>

            </ul>

         </li>

      </ul>

   </nav>

</header>

<div class="clearfix"></div>
