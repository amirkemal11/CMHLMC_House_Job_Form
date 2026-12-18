<?php 



if(isset($form_id)){

  if($form_id > 0){

    $form = $this->db->get_where("forms",array("Id"=>$form_id));

    if($form->num_rows() > 0){

      $formData = $form->row(); 

      // $check_if_submitted = $this->db->get_where("submitted_forms",array("Submitted_By"=>"Student","Submitted_By_Id"=>$this->student_id,"Form_Id"=>$formData->Id));

      // if($check_if_submitted->num_rows() < 1 ) {



?>

<div class="content-wrapper">

  <div class="container-fluid"> 

 

    <div class="row">

      <div class="col-lg-12">

        <div class="card">

          <div class="card-header"> 

            <div class="row pt-2 pb-2">

              <div class="col-sm-9">

                <h4 class="page-title"><?= $formData->Title; ?></h4> 

              </div>

              <div class="col-sm-3">

                

              </div>

            </div>

          </div>

          <div class="card-body">

            <div class="col-md-12 col-sm-12 col-lg-12 col-xs-12">

              <div class="row">

                <form method="post" action="<?= base_url("student/save_form") ?>" enctype="multipart/form-data">

                  <input type="hidden" name="Form_Id" value="<?= $formData->Id; ?>">

                  <div class="col-sm-4 emp_pic">
                   
                  </div>

                  <div class="col-md-12 col-sm-12 col-lg-12 col-xs-12">

                    <div class="row">

                      <p><?= $formData->Description; ?></p>



                    </div>

                  </div>

                  <div class="col-md-12 col-sm-12 col-lg-12 col-xs-12">

                    <div class="row">

                      <?php 



                        $form_fields = $this->db->get_where("form_fields",array("Form_Id"=>$formData->Id));

                        if($form_fields->num_rows() > 0){

                          foreach ($form_fields->result() as $key => $question) {

                            if($question->Type != ""){

                              switch($question->Type){

                                case 'text': {

                                    echo '<div class="col-md-3 col-sm-3 col-xs-12">

                                            <div class="form-group">

                                              <label>'.$question->Label.'</label>

                                              <input required="required" type="text" name="form_field_'.$question->Id.'" value="" class="form-control text"> 

                                            </div>

                                          </div>';

                                  break;

                                } 

                                case 'number': {

                                    echo '<div class="col-md-3 col-sm-3 col-xs-12">

                                            <div class="form-group">

                                              <label>'.$question->Label.'</label>

                                              <input required="required" min="1" type="number" name="form_field_'.$question->Id.'" value="" class="form-control number"> 

                                            </div>

                                          </div>';

                                  break;

                                }

                                case 'date': {

                                    echo '<div class="col-md-3 col-sm-3 col-xs-12">

                                            <div class="form-group">

                                              <label>'.$question->Label.'</label>

                                              <input required="required" type="date" name="form_field_'.$question->Id.'" value="" class="form-control number"> 

                                            </div>

                                          </div>';

                                  break;

                                }

                                case 'textarea': {

                                    echo '<div class="col-md-12 col-sm-12 col-xs-12">

                                            <div class="form-group">

                                              <label>'.$question->Label.'</label>

                                              <textarea required="required"  rows="3"  name="form_field_'.$question->Id.'" class="form-control textarea"></textarea> 

                                            </div>

                                          </div>';

                                    break;

                                }

                                case 'radio': {

                                    echo '<div class="col-md-12 col-sm-12 col-xs-12">

                                            <div class="row">

                                            <div class="col-md-12 col-sm-12 col-xs-12"><p>'.$question->Label.'</p></div>';

                                              $this->db->order_by("Value","ASC");
                                              $question_options = $this->db->get_where("form_field_options",array("Field_Id" => $question->Id));

                                               if($question_options->num_rows() > 0){

                                                  foreach ($question_options->result() as $opt_key => $option) {

                                                    $checked = "";

                                                    if($opt_key == 0){ $checked = "checked='checked'"; }

                                                  echo '<div class="col-md-2 col-sm-2 col-xs-2">

                                                            <div class="form-group">

                                                              <label>'.$option->Value.'

                                                              <input '.$checked.' type="radio" name="form_field_'.$question->Id.'" value="'.$option->Value.'" class="form-control radio"></label>

                                                            </div>

                                                          </div>';

                                                        }

                                                      }

                                        echo "</div></div>";

                                    break;

                                }

                                case 'checkbox': {

                                    echo '<div class="col-md-12 col-sm-12 col-xs-12">

                                            <div class="row">

                                            <div class="col-md-12 col-sm-12 col-xs-12"><p>'.$question->Label.'</p></div>';

                                             $question_options = $this->db->get_where("form_field_options",array("Field_Id" => $question->Id));

                                             if($question_options->num_rows() > 0){

                                                foreach ($question_options->result() as $opt_key => $option) {

                                                echo '<div class="col-md-2 col-sm-2 col-xs-2">

                                                          <div class="form-group">

                                                            <label>'.$option->Value.'

                                                            <input type="checkbox" name="form_field_'.$question->Id.'" value="'.$option->Value.'" class="form-control checkbox"></label>

                                                          </div>

                                                        </div>';

                                                      }

                                                    }

                                        echo "</div></div>";

                                    break;

                                }

                                case 'dropdown': { 

                                    if($form_id == 3 ){
                                      if($question->Label == "Department")
                                        echo fetch_departments($question->Id,$question->Label);
                                      if($question->Label == "Program")
                                        echo fetch_programs($question->Id,$question->Label);
                                      if($question->Label == "Teacher")
                                        echo fetch_teacher($question->Id,$question->Label);
                                    }
                                    else if($form_id == 4 ){
                                      if($question->Label == "Department")
                                        echo fetch_departments($question->Id,$question->Label);
                                      if($question->Label == "Program")
                                        echo fetch_programs($question->Id,$question->Label);
                                      if($question->Label == "Teacher")
                                        echo fetch_teacher($question->Id,$question->Label);
                                    }
                                    else if($form_id == 10 || $form_id == 11 || $form_id == 12 || $form_id == 9){
                                      if($question->Label == "Department")
                                        echo fetch_departments($question->Id,$question->Label);
                                      if($question->Label == "Program")
                                        echo fetch_programs($question->Id,$question->Label);
                                      if($question->Label == "Teacher")
                                        echo fetch_teacher($question->Id,$question->Label);
                                      if($question->Label == "Name of Teacher")
                                        echo fetch_teacher($question->Id,$question->Label);
                                      if($question->Label == "Institution")
                                        echo fetch_institutes($question->Id,$question->Label);
                                      if($question->Label == "Subject")
                                        echo fetch_subjects($question->Id,$question->Label);
                                      if($question->Label == "Session")
                                        echo fetch_sessions($question->Id,$question->Label);
                                      if($question->Label == "Batch/Session")
                                        echo fetch_sessions($question->Id,$question->Label);
                                    }
                                    else if($form_id == 2 ){
                                      
                                      if($question->Label == "Program")
                                        echo fetch_programs($question->Id,$question->Label); 
                                    }
                                    else{ 
                                        echo '<div class="col-md-3 col-sm-3 col-xs-12"> 
                                                <div class="form-group"> 
                                                  <label>'.$question->Label.'</label> 
                                                  <select required="required" class="form-control select2 dropdown" name="form_field_'.$question->Id.'"> ';

                                                  $question_options = $this->db->get_where("form_field_options",array("Field_Id" => $question->Id)); 
                                                  if($question_options->num_rows() > 0){  
                                                    foreach ($question_options->result() as $opt_key => $option) { 
                                                           echo '<option value="'.$option->Value.'">'.$option->Value.'</option>'; 
                                                    }     
                                                  } 

                                        echo '  </select></div></div>';
                                    }
                                    break;

                                }

                              }

                            }

                          }

                        }  





                        $questions = $this->db->get_where("questions",array("Form_Id"=>$formData->Id,"Category_Id"=>0,"Deleted"=>0,"Status"=>1));

                        if($questions->num_rows() > 0){ 

                          foreach ($questions->result() as $index => $question) {

                            switch($question->Type){

                              case 'text': {

                                  echo '<div class="col-md-3 col-sm-3 col-xs-12">

                                          <div class="form-group">

                                            <label>'.$question->Question.'</label>

                                            <input required="required" type="text" name="question_'.$question->Id.'" value="" class="form-control text"> 

                                          </div>

                                        </div>';

                                break;

                              } 

                              case 'number': {

                                  echo '<div class="col-md-3 col-sm-3 col-xs-12">

                                          <div class="form-group">

                                            <label>'.$question->Question.'</label>

                                            <input required="required" type="number" name="question_'.$question->Id.'" value="" class="form-control number"> 

                                          </div>

                                        </div>';

                                break;

                              }

                              case 'date': {

                                    echo '<div class="col-md-3 col-sm-3 col-xs-12">

                                            <div class="form-group">

                                              <label>'.$question->Label.'</label>

                                              <input required="required" type="date" name="form_field_'.$question->Id.'" value="" class="form-control number"> 

                                            </div>

                                          </div>';

                                  break;

                              }

                              case 'textarea': {

                                  echo '<div class="col-md-12 col-sm-12 col-xs-12">

                                          <div class="form-group">

                                            <label>'.$question->Question.'</label>

                                            <textarea required="required"  rows="3"  name="question_'.$question->Id.'" class="form-control textarea"></textarea> 

                                          </div>

                                        </div>';

                                  break;

                              }

                              case 'radio': {

                                  echo '<div class="col-md-12 col-sm-12 col-xs-12">

                                          <div class="row">

                                          <div class="col-md-12 col-sm-12 col-xs-12"><p>'.$question->Question.'</p></div>';

                                            $this->db->order_by("Opt","ASC");
                                            $question_options = $this->db->get_where("question_options",array("Question_Id" => $question->Id));

                                             if($question_options->num_rows() > 0){

                                                foreach ($question_options->result() as $opt_key => $option) {

                                                    $checked = "";

                                                    if($opt_key == 0){ $checked = "checked='checked'"; }

                                                    echo '<div class="col-md-2 col-sm-2 col-xs-2">

                                                              <div class="form-group">

                                                                <label>'.$option->Opt.'

                                                                <input '.$checked.' type="radio" name="question_'.$question->Id.'" value="'.$option->Opt.'" class="form-control radio"></label>

                                                              </div>

                                                            </div>';

                                                  }

                                                }

                                      echo "</div></div>";

                                  break;

                              }

                              case 'checkbox': {

                                  echo '<div class="col-md-12 col-sm-12 col-xs-12">

                                          <div class="row">

                                          <div class="col-md-12 col-sm-12 col-xs-12"><p>'.$question->Question.'</p></div>';

                                           $question_options = $this->db->get_where("question_options",array("Question_Id" => $question->Id));

                                           if($question_options->num_rows() > 0){

                                              foreach ($question_options->result() as $opt_key => $option) {

                                              echo '<div class="col-md-2 col-sm-2 col-xs-2">

                                                        <div class="form-group">

                                                          <label>'.$option->Opt.'

                                                          <input type="checkbox" name="question_'.$question->Id.'" value="'.$option->Opt.'" class="form-control checkbox"></label>

                                                        </div>

                                                      </div>';

                                                    }

                                                  }

                                      echo "</div></div>";

                                  break;

                              }

                              case 'dropdown': {

                                  echo '<div class="col-md-3 col-sm-3 col-xs-12"> 
                                            <div class="form-group"> 
                                              <label>'.$question->Question.'</label> 
                                              <select required="required" class="form-control select2 dropdown" name="question_'.$question->Id.'"> ';

                                              $question_options = $this->db->get_where("question_options",array("Question_Id" => $question->Id)); 
                                              if($question_options->num_rows() > 0){  
                                                foreach ($question_options->result() as $opt_key => $option) { 
                                                       echo '<option value="'.$option->Opt.'">'.$option->Opt.'</option>'; 
                                                }     
                                              } 

                                    echo '  </select></div></div>';

                                    break; 

                              }

                            }

                          }

                        } 





                        $form_categories = $this->db->get_where("form_categories",array("Form_Id"=>$formData->Id,"Parent_Category" => 0));

                        if($form_categories->num_rows() > 0){

                          foreach ($form_categories->result() as $key => $value) {

                            echo '<div class="col-md-12 col-sm-12 col-lg-12 col-xs-12"><h5>'.$value->Name.'</h5></div>';

                            $cat_q = $this->db->get_where("questions",array("Form_Id"=>$formData->Id,"Category_Id"=>$value->Id,"Deleted"=>0,"Status"=>1));

                            if($cat_q->num_rows() > 0){ 

                              foreach ($cat_q->result() as $index => $question) {

                                switch($question->Type){

                                  case 'text': {

                                      echo '<div class="col-md-3 col-sm-3 col-xs-12">

                                              <div class="form-group">

                                                <label>'.$question->Question.'</label>

                                                <input required="required" type="text" name="question_'.$question->Id.'" value="" class="form-control text"> 

                                              </div>

                                            </div>';

                                    break;

                                  } 

                                  case 'number': {

                                      echo '<div class="col-md-3 col-sm-3 col-xs-12">

                                              <div class="form-group">

                                                <label>'.$question->Question.'</label>

                                                <input required="required" type="number" name="question_'.$question->Id.'" value="" class="form-control number"> 

                                              </div>

                                            </div>';

                                    break;

                                  }

                                  case 'date': {

                                    echo '<div class="col-md-3 col-sm-3 col-xs-12">

                                            <div class="form-group">

                                              <label>'.$question->Label.'</label>

                                              <input required="required" type="date" name="form_field_'.$question->Id.'" value="" class="form-control number"> 

                                            </div>

                                          </div>';

                                    break;

                                  }

                                  case 'textarea': {

                                      echo '<div class="col-md-12 col-sm-12 col-xs-12">

                                              <div class="form-group">

                                                <label>'.$question->Question.'</label>

                                                <textarea required="required"  rows="3"  name="question_'.$question->Id.'" class="form-control textarea"></textarea> 

                                              </div>

                                            </div>';

                                      break;

                                  }

                                  case 'radio': {

                                      echo '<div class="col-md-12 col-sm-12 col-xs-12">

                                              <div class="row">

                                              <div class="col-md-12 col-sm-12 col-xs-12"><p>'.$question->Question.'</p></div>';

                                                $this->db->order_by("Opt","ASC");
                                                $question_options = $this->db->get_where("question_options",array("Question_Id" => $question->Id));

                                                 if($question_options->num_rows() > 0){

                                                    foreach ($question_options->result() as $opt_key => $option) {

                                                        $checked = "";

                                                        if($opt_key == 0){ $checked = "checked='checked'"; }

                                                        echo '<div class="col-md-2 col-sm-2 col-xs-2">

                                                                  <div class="form-group">

                                                                    <label>'.$option->Opt.'

                                                                    <input '.$checked.' type="radio" name="question_'.$question->Id.'" value="'.$option->Opt.'" class="form-control radio"></label>

                                                                  </div>

                                                                </div>';

                                                      }

                                                    }

                                          echo "</div></div>";

                                      break;

                                  }

                                  case 'checkbox': {

                                      echo '<div class="col-md-12 col-sm-12 col-xs-12">

                                              <div class="row">

                                              <div class="col-md-12 col-sm-12 col-xs-12"><p>'.$question->Question.'</p></div>';

                                               $question_options = $this->db->get_where("question_options",array("Question_Id" => $question->Id));

                                               if($question_options->num_rows() > 0){

                                                  foreach ($question_options->result() as $opt_key => $option) {

                                                  echo '<div class="col-md-2 col-sm-2 col-xs-2">

                                                            <div class="form-group">

                                                              <label>'.$option->Opt.'

                                                              <input type="checkbox" name="question_'.$question->Id.'" value="'.$option->Opt.'" class="form-control checkbox"></label>

                                                            </div>

                                                          </div>';

                                                        }

                                                      }

                                          echo "</div></div>";

                                      break;

                                  }

                                  case 'dropdown': {

                                      echo '<div class="col-md-3 col-sm-3 col-xs-12"> 
                                            <div class="form-group"> 
                                              <label>'.$question->Question.'</label> 
                                              <select required="required" class="form-control select2 dropdown" name="question_'.$question->Id.'"> ';

                                              $question_options = $this->db->get_where("question_options",array("Question_Id" => $question->Id)); 
                                              if($question_options->num_rows() > 0){  
                                                foreach ($question_options->result() as $opt_key => $option) { 
                                                       echo '<option value="'.$option->Opt.'">'.$option->Opt.'</option>'; 
                                                }     
                                              } 

                                      echo '  </select></div></div>';

                                      break; 

                                  }

                                }

                              }

                            } 



                            $cat_subCat = $this->db->get_where("form_categories",array("Form_Id"=>$formData->Id,"Parent_Category"=>$value->Id,"Deleted"=>0,"Status"=>1));

                            if($cat_subCat->num_rows() > 0){

                              echo '<hr>';

                              foreach ($cat_subCat->result() as $subcatIndex => $subCat) {

                                echo '<div class="col-md-12 col-sm-12 col-lg-12 col-xs-12"><h6>'.$subCat->Name.'</h6></div>';

                                $cat_q = $this->db->get_where("questions",array("Form_Id"=>$formData->Id,"Category_Id"=>$subCat->Id,"Deleted"=>0,"Status"=>1));

                                if($cat_q->num_rows() > 0){ 

                                  foreach ($cat_q->result() as $index => $question) {

                                    switch($question->Type){

                                      case 'text': {

                                          echo '<div class="col-md-3 col-sm-3 col-xs-12">

                                                  <div class="form-group">

                                                    <label>'.$question->Question.'</label>

                                                    <input required="required" type="text" name="question_'.$question->Id.'" value="" class="form-control"> 

                                                  </div>

                                                </div>';

                                        break;

                                      } 

                                      case 'number': {

                                          echo '<div class="col-md-3 col-sm-3 col-xs-12">

                                                  <div class="form-group">

                                                    <label>'.$question->Question.'</label>

                                                    <input required="required" type="number" name="question_'.$question->Id.'" value="" class="form-control"> 

                                                  </div>

                                                </div>';

                                        break;

                                      }

                                      case 'date': {

                                          echo '<div class="col-md-3 col-sm-3 col-xs-12">

                                                  <div class="form-group">

                                                    <label>'.$question->Label.'</label>

                                                    <input required="required" type="date" name="form_field_'.$question->Id.'" value="" class="form-control number"> 

                                                  </div>

                                                </div>';

                                        break;

                                      }

                                      case 'textarea': {

                                          echo '<div class="col-md-12 col-sm-12 col-xs-12">

                                                  <div class="form-group">

                                                    <label>'.$question->Question.'</label>

                                                    <textarea required="required"  rows="3"  name="question_'.$question->Id.'" class="form-control"></textarea> 

                                                  </div>

                                                </div>';

                                          break;

                                      }

                                      case 'radio': {

                                          echo '<div class="col-md-12 col-sm-12 col-xs-12">

                                                  <div class="row">

                                                  <div class="col-md-12 col-sm-12 col-xs-12"><p>'.$question->Question.'</p></div>';

                                                    $this->db->order_by("Opt","ASC");
                                                    $question_options = $this->db->get_where("question_options",array("Question_Id" => $question->Id));

                                                     if($question_options->num_rows() > 0){

                                                        foreach ($question_options->result() as $opt_key => $option) {

                                                            $checked = "";

                                                            if($opt_key == 0){ $checked = "checked='checked'"; }

                                                            echo '<div class="col-md-2 col-sm-2 col-xs-2">

                                                                      <div class="form-group">

                                                                        <label>'.$option->Opt.'

                                                                        <input '.$checked.' type="radio" name="question_'.$question->Id.'" value="'.$option->Opt.'" class="form-control"></label>

                                                                      </div>

                                                                    </div>';

                                                          }

                                                        }

                                              echo "</div></div>";

                                          break;

                                      }

                                      case 'checkbox': {

                                          echo '<div class="col-md-12 col-sm-12 col-xs-12">

                                                  <div class="row">

                                                  <div class="col-md-12 col-sm-12 col-xs-12"><p>'.$question->Question.'</p></div>';

                                                   $question_options = $this->db->get_where("question_options",array("Question_Id" => $question->Id));

                                                   if($question_options->num_rows() > 0){

                                                      foreach ($question_options->result() as $opt_key => $option) {

                                                      echo '<div class="col-md-2 col-sm-2 col-xs-2">

                                                                <div class="form-group">

                                                                  <label>'.$option->Opt.'

                                                                  <input type="checkbox" name="question_'.$question->Id.'" value="'.$option->Value.'" class="form-control"></label>

                                                                </div>

                                                              </div>';

                                                            }

                                                          }

                                              echo "</div></div>";

                                          break;

                                      }

                                      case 'dropdown': {

                                         echo '<div class="col-md-3 col-sm-3 col-xs-12"> 
                                            <div class="form-group"> 
                                              <label>'.$question->Question.'</label> 
                                              <select required="required" class="form-control select2 dropdown" name="question_'.$question->Id.'"> ';

                                              $question_options = $this->db->get_where("question_options",array("Question_Id" => $question->Id)); 
                                              if($question_options->num_rows() > 0){  
                                                foreach ($question_options->result() as $opt_key => $option) { 
                                                       echo '<option value="'.$option->Opt.'">'.$option->Opt.'</option>'; 
                                                }     
                                              } 

                                          echo '  </select></div></div>';

                                          break; 

                                      }

                                    }

                                  }

                                }

                              }

                            }





                          }



                        }

                      ?>

                      <div class="col-md-12 col-sm-12 col-lg-12 col-xs-12"><hr></div>

                      <div class="col-md-12 col-sm-12 col-lg-12 col-xs-12">

                        <button type="submit" class="btn btn-large btn-success pull-right"><i class="fa fa-check"></i> Submit Form </button>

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

  </div>

</div>

 <script type="text/javascript">
    $(document).ready(function(){
 
       $('#faculty_id').change(function(){

        $base_url ="http://feedback.jcmhlmc.pk/student";

         var emp_name = $(this).val();
         $.ajax({
              type: "POST",
              url: $base_url+"/get_emp_pic",
              data: {emp_name:emp_name},
              success: function(response){

               $('.emp_pic').html(response);



              }

            });
             
              
          });

       });

  </script>

 <?php 
//}else{ redirect($_SERVER['HTTP_REFERER']); }

}}} ?>


<?php 
 function fetch_teacher($q_id,$q_statement){
  $CI =& get_instance(); 
  $data = '<option value=""> Select Faculty </option>';

  $faculty = $CI->db->get_where("faculty",array("Deleted" => 0 , "Status" => 1)); 
  if($faculty->num_rows() > 0){

    $data  = '<div class="col-md-3 col-sm-3 col-xs-12"> 
                <div class="form-group"> 
                  <label>'.$q_statement.'</label> 
                  <select required="required" id="faculty_id" class="form-control select2 dropdown" name="form_field_'.$q_id.'"> ';
 
                  foreach ($faculty->result() as $key => $value) { 
                         $data .='<option value="'.$value->Name.'">'.$value->Name.'</option>'; 
                  }     
                
    $data .= '</select></div></div>';  
  }

  return $data;

}

function fetch_programs($q_id,$q_statement){
  $CI =& get_instance(); 
  $data = '<option value=""> Select Program </option>';

  $programs = $CI->db->get_where("programs",array("Deleted" => 0 , "Status" => 1)); 
  if($programs->num_rows() > 0){

    $data  = '<div class="col-md-3 col-sm-3 col-xs-12"> 
                <div class="form-group"> 
                  <label>'.$q_statement.'</label> 
                  <select required="required" class="form-control select2 dropdown" name="form_field_'.$q_id.'"> ';
 
                  foreach ($programs->result() as $key => $value) { 
                         $data .='<option value="'.$value->Name.'">'.$value->Name.'</option>'; 
                  }     
                
    $data .= '</select></div></div>';  
  }

  return $data;

}

 
function fetch_departments($q_id,$q_statement){

  $CI =& get_instance(); 
  $data = '<option value=""> Select Department </option>';
  $departments = $CI->db->get_where("departments",array("Deleted" => 0 , "Status" => 1, "Type" => "Student")); 
  if($departments->num_rows() > 0){

    $data  = '<div class="col-md-3 col-sm-3 col-xs-12"> 
                <div class="form-group"> 
                  <label>'.$q_statement.'</label> 
                  <select required="required" class="form-control select2 dropdown" name="form_field_'.$q_id.'"> '; 
              
                  
                    foreach ($departments->result() as $key => $value) { 
                           $data .='<option value="'.$value->Name.'">'.$value->Name.'</option>'; 
                    }     
                   

    $data .= '</select></div></div>';  
  }

  return $data;

}

function fetch_institutes($q_id,$q_statement){

  $CI =& get_instance(); 
  $data = '<option value=""> Select Institute </option>';
  $institutes = $CI->db->get_where("institutes",array("deleted" => 0 , "status" => 1)); 
  if($institutes->num_rows() > 0){

    $data  = '<div class="col-md-3 col-sm-3 col-xs-12"> 
                <div class="form-group"> 
                  <label>'.$q_statement.'</label> 
                  <select required="required" class="form-control select2 dropdown" name="form_field_'.$q_id.'"> '; 
              
                  
                    foreach ($institutes->result() as $key => $value) { 
                           $data .='<option value="'.$value->name.'">'.$value->name.'</option>'; 
                    }     
                   

    $data .= '</select></div></div>';  
  }

  return $data;

}

function fetch_subjects($q_id,$q_statement){

  $CI =& get_instance(); 
  $data = '<option value=""> Select Subject </option>';
  $subjects = $CI->db->get_where("subjects",array("deleted" => 0 , "status" => 1)); 
  if($subjects->num_rows() > 0){

    $data  = '<div class="col-md-3 col-sm-3 col-xs-12"> 
                <div class="form-group"> 
                  <label>'.$q_statement.'</label> 
                  <select required="required" class="form-control select2 dropdown" name="form_field_'.$q_id.'"> '; 
              
                  
                    foreach ($subjects->result() as $key => $value) { 
                           $data .='<option value="'.$value->subject_title.'">'.$value->subject_title.'</option>'; 
                    }     
                   

    $data .= '</select></div></div>';  
  }

  return $data;

}

function fetch_sessions($q_id,$q_statement){

  $CI =& get_instance(); 
  $data = '<option value=""> Select Session </option>';
  $sessions = $CI->db->get_where("sessions",array("deleted" => 0 , "status" => 1)); 
  if($sessions->num_rows() > 0){

    $data  = '<div class="col-md-3 col-sm-3 col-xs-12"> 
                <div class="form-group"> 
                  <label>'.$q_statement.'</label> 
                  <select required="required" class="form-control select2 dropdown" name="form_field_'.$q_id.'"> '; 
              
                  
                    foreach ($sessions->result() as $key => $value) { 
                           $data .='<option value="'.$value->name.'">'.$value->name.'</option>'; 
                    }     
                   

    $data .= '</select></div></div>';  
  }

  return $data;

}








