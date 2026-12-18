<?php 
  $job_data = array();
  // if(isset($job_id)){
  //   if(is_numeric($job_id)){
  //     $job = $this->db->get_where("jobs",array("Id"=>$job_id,"Deleted"=>0));
  //     if($job->num_rows() > 0){
  //       $job_data = (array) $job->row();
  //     }
  //   }
  // }

?>
 

<div class="content-wrapper student-wrapper" >
  <div class="container-fluid"> 
    <!-- Breadcrumb-->
     
    <!-- End Breadcrumb-->
    <div class="row">
      <div class="offset-md-3  offset-lg-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
        <div class="card">
          <?php if($this->session->flashdata("message") != ""){ ?>
          <div class="card-header"> 
            <div class="row pt-2 pb-2">
              <div class="col-sm-12 col-md-12 col-xs-12 col-lg-12">
                <?php  echo $this->session->flashdata("message"); ?> 
              </div> 
            </div>
          </div>
          <?php } ?>  
          <div class="card-body"> 
            <form class="faculty-form" id="record_form" method="post" action="<?= base_url("student/feedback-page"); ?>" enctype="multipart/form-data"> 
                   
                    <div class="row">  
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <h5>SELECT FACULTY</h5>
                          <hr>
                        </div>
                        <?php if(validation_errors() != ""){  ?>
                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <h4><i class="icon fa fa-ban"></i> Error!</h4>
                                 <?= validation_errors(); ?>
                            </div> 
                          </div> 
                        <?php } ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <div class="row">  
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                  <div class="form-group">
                                    <label for="input-5">Department</label>
                                    <select class="select2 form-control" id="Department" name="Department" onchange="get_childs(this,'faculty','Department_Id',1,'Faculty')">
                                      <option value="" selected="selected">Select Department</option> 
                                      <?php 
                                        $departments = $this->db->get_where("departments",array("Deleted"=> 0,"Status"=>1));
                                        if($departments->num_rows() > 0){
                                          foreach ($departments->result() as $key => $value) {   
                                            echo '<option  value="'.$value->Id.'">'.$value->Name.'</option>';
                                          }
                                        }
                                      ?>
                                    </select>
                                  </div>
                                </div> 
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                  <div class="form-group">
                                    <label for="input-5">Faculty</label>
                                    <select class="select2 form-control" id="Faculty" name="Faculty"  >
                                      <option value="" selected="selected">Select Faculty</option>
                                       
                                    </select>
                                  </div>
                                </div> 
                          </div>
                        </div>
                        <div class="col-lg-12 col-xs-12 col-md-12 col-sm-12" ><hr></div> 
                         
                        <div class="col-lg-12 col-xs-12 col-md-12 col-sm-12" > 
                          <div class="row"> 
                              <div class="col-lg-12 col-xs-12 col-md-12 col-sm-12" style="text-align: center;">   
                                <button type="submit" class="btn btn-success m-1" > 
                                  <i class="fa fa-check"></i><span> Add Feedback </span> 
                                </button>   
                              </div>
                            </div>
                          </div>
                      
                    </div>
                </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
 
<script type="text/javascript">
 
 
 
function get_childs($this,$table,$field,$selected,$target) {
  $table_id = $($this).val();
  if($table_id > 0){
    $.post("<?= base_url('admin/get_childs') ?>",{table_id:$table_id,table:$table ,field:$field},
      function(result){
        if(result){ 
          $result = $.parseJSON(result); 
          $options = '<option value="0" selected="selected">Select</option>';
          $.each($result,function(index,val){
            var cleanName = val.Name;
            cleanName.replace(/'/g,"");
            if($selected == val.Id){ $select_option = "selected='selected'"; }else{$select_option = ''; }
            $options += '<option '+$select_option+' value="'+val.Id+'">'+cleanName+'</option>'; 
          });
         
          $("#"+$target).html($options);
          $(".select2").select2();
        }
      });
  }
}
 
</script>