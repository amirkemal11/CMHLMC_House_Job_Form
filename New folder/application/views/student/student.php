<?php 

if(isset($form_id)){
  if($form_id > 0){
    $form = $this->db->get_where("forms",array("Id"=>$form_id));
    if($form->num_rows() > 0){
      $formData = $form->row();
      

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
                <form method="post" action="<?= base_url("faculty/save_form") ?>" enctype="multipart/form-data">
                  <input type="hidden" name="Form_Id" value="<?= $formData->Id; ?>">
                  
                  <div class="col-md-12 col-sm-12 col-lg-12 col-xs-12">
                    <div class="row">
                      <p><?= $formData->Description; ?></p>
                    </div>
                  </div>
                  <div class="col-md-12 col-sm-12 col-lg-12 col-xs-12">
                    <div class="row">
                  <?php 
                  $cat_q = $this->db->get_where("questions",array("Form_Id"=>$formData->Id,"Category_Id"=>0,"Deleted"=>0,"Status"=>1));
                  if($cat_q->num_rows() > 0){ 
                    foreach ($cat_q->result() as $index => $question) {
                      switch($question->Type){
                        case 'text': {
                            echo '<div class="col-md-3 col-sm-3 col-xs-12">
                                    <div class="form-group">
                                      <label>'.$question->Question.'</label>
                                      <input type="text" name="question_'.$question->Id.'" value="" class="form-control"> 
                                    </div>
                                  </div>';
                          break;
                        } 
                        case 'textarea': {
                            echo '<div class="col-md-12 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                      <label>'.$question->Question.'</label>
                                      <textarea  rows="3"  name="question_'.$question->Id.'" class="form-control"></textarea> 
                                    </div>
                                  </div>';
                            break;
                        }
                        case 'radio': {
                            echo '<div class="col-md-12 col-sm-12 col-xs-12">
                                    <div class="row">
                                    <div class="col-md-12 col-sm-12 col-xs-12"><p>'.$question->Question.'</p></div>';
                            $question_options = $this->db->get_where("question_options",array("Question_Id" => $question->Id));
                             if($question_options->num_rows() > 0){
                                foreach ($question_options->result() as $opt_key => $option) {
                                echo '<div class="col-md-2 col-sm-2 col-xs-2">
                                          <div class="form-group">
                                            <p>'.$option->Opt.'
                                            <input type="radio" name="question_'.$question->Id.'" value="" class="form-control"></p>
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
                                            <input type="checkbox" name="question_'.$question->Id.'" value="" class="form-control"></label>
                                          </div>
                                        </div>';
                                      }
                                    }
                                echo "</div></div>";
                            break;
                        }
                        case 'dropdown': {
                            echo '<div class="col-md-12 col-sm-12 col-xs-12">
                                    <div class="row">
                                    <div class="col-md-12 col-sm-12 col-xs-12"><p>'.$question->Question.'</p></div>';
                            $question_options = $this->db->get_where("question_options",array("Question_Id" => $question->Id));
                             if($question_options->num_rows() > 0){
                                foreach ($question_options->result() as $opt_key => $option) {
                                echo '<div class="col-md-2 col-sm-2 col-xs-2">
                                          <div class="form-group">
                                            <label>'.$option->Opt.'
                                            <input type="radio" name="question_'.$question->Id.'" value="" class="form-control"></label>
                                          </div>
                                        </div>';
                                      }
                                    }
                                echo "</div></div>";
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
                                      <input type="text" name="question_'.$question->Id.'" value="" class="form-control"> 
                                    </div>
                                  </div>';
                          break;
                        } 
                        case 'textarea': {
                            echo '<div class="col-md-12 col-sm-12 col-xs-12">
                                    <div class="form-group">
                                      <label>'.$question->Question.'</label>
                                      <textarea  rows="3"  name="question_'.$question->Id.'" class="form-control"></textarea> 
                                    </div>
                                  </div>';
                            break;
                        }
                        case 'radio': {
                            echo '<div class="col-md-12 col-sm-12 col-xs-12">
                                    <div class="row">
                                    <div class="col-md-12 col-sm-12 col-xs-12"><p>'.$question->Question.'</p></div>';
                            $question_options = $this->db->get_where("question_options",array("Question_Id" => $question->Id));
                             if($question_options->num_rows() > 0){
                                foreach ($question_options->result() as $opt_key => $option) {
                                echo '<div class="col-md-2 col-sm-2 col-xs-2">
                                          <div class="form-group">
                                            <p>'.$option->Opt.'
                                            <input type="radio" name="question_'.$question->Id.'" value="" class="form-control"></p>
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
                                            <input type="checkbox" name="question_'.$question->Id.'" value="" class="form-control"></label>
                                          </div>
                                        </div>';
                                      }
                                    }
                                echo "</div></div>";
                            break;
                        }
                        case 'dropdown': {
                            echo '<div class="col-md-12 col-sm-12 col-xs-12">
                                    <div class="row">
                                    <div class="col-md-12 col-sm-12 col-xs-12"><p>'.$question->Question.'</p></div>';
                            $question_options = $this->db->get_where("question_options",array("Question_Id" => $question->Id));
                             if($question_options->num_rows() > 0){
                                foreach ($question_options->result() as $opt_key => $option) {
                                echo '<div class="col-md-2 col-sm-2 col-xs-2">
                                          <div class="form-group">
                                            <p>'.$option->Opt.'
                                            <input type="radio" name="question_'.$question->Id.'" value="" class="form-control"></p>
                                          </div>
                                        </div>';
                                      }
                                    }
                                echo "</div></div>";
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
                                                <input type="text" name="'.str_replace(" ", "_", $question->Question).'" value="" class="form-control"> 
                                              </div>
                                            </div>';
                                  }
                                  case 'textarea': {
                                      echo '<div class="col-md-12 col-sm-12 col-xs-12">
                                              <div class="form-group">
                                                <label>'.$question->Question.'</label>
                                                <textarea rows="3"  name="'.str_replace(" ", "_", $question->Question).'" class="form-control"></textarea> 
                                              </div>
                                            </div>';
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
 <?php }}} ?>