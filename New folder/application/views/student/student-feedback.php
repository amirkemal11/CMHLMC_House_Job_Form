<?php 
 
  if(isset($faculty)){
    if(is_numeric($faculty)){
      $faculty = $this->db->get_where("faculty",array("Id"=>$faculty,"Deleted"=>0));
      if($faculty->num_rows() > 0){
        $faculty_data = (array) $faculty->row();
      }
    }
  }
  else{
    $data['view'] = "select-faculty";
    $this->load->view('student/template',$data);
  }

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
            <form class="feedback-form" id="record_form" method="post" action="<?= base_url("student/save-feedback"); ?>" enctype="multipart/form-data"> 
                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde"  value="<?php if(isset($job_data['Id'])){ echo $job_data['Id']; } ?>"> 
                    <div class="row">  
                
                          <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <h5>FEEDBACK TO <?= $faculty_data['Name']; ?></h5>
                            <hr>
                          </div>
                          <?php  
                              $this->db->order_by("Sort_Order","ASC");
                              $questions = $this->db->get_where("questions",array("Status"=>1,"Deleted"=>0));
                              if($questions->num_rows() > 0){
                                foreach ($questions->result() as $key => $value) {
                             
                            ?>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                      <div class="form-group" >
                                          <label for="input-5" ><strong><?= $key+1; ?></strong>: &nbsp; &nbsp; &nbsp; 
                                            <span class="question-statement"><?= $value->Question ?> </span>
                                          </label>
                                          <div class="form-group" style="padding-left: 25px;">
                                            <label class="question-option"><input type="radio" checked="checked" value="<?= $value->Id ?>-1" name="question_answer[]">&nbsp; 1</label>
                                            <label class="question-option"><input type="radio" value="<?= $value->Id ?>-2" name="question_answer[]">&nbsp; 2</label>
                                            <label class="question-option"><input type="radio" value="<?= $value->Id ?>-3" name="question_answer[]">&nbsp; 3</label>
                                            <label class="question-option"><input type="radio" value="<?= $value->Id ?>-4" name="question_answer[]">&nbsp; 4</label>
                                            <label class="question-option"><input type="radio" value="<?= $value->Id ?>-5" name="question_answer[]">&nbsp; 5</label>
                                          </div> 
                                      </div>
                                    </div>
                              </div>
                            <?php }} ?>
                        <div class="col-lg-12 col-xs-12 col-md-12 col-sm-12" ><hr></div> 
                         
                        <div class="col-lg-12 col-xs-12 col-md-12 col-sm-12" > 
                          <div class="row"> 
                              <div class="col-lg-12 col-xs-12 col-md-12 col-sm-12" style="text-align: center;">   
                                <button type="submit" class="btn btn-success m-1" > 
                                  <i class="fa fa-check"></i><span> Save Feedback </span> 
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