  
<div class="content-wrapper"> 
  <div class="container-fluid">   
    <div class="row">  
      <div class="col-lg-12"> 
        <div class="card"> 
          <div class="card-header">  
            <div class="row pt-2 pb-2"> 
                  <div class="col-sm-9"> 
                    <h4 class="page-title">Submitted Forms</h4>  
                  </div> 
                  <div class="col-sm-3"> </div> 
                </div> 
          </div> 
          <div class="card-body"> 
             <div class="col-lg-12 col-md-12 col-sm-12">
              <div class="row"> 
                <?php  
                  $this->db->select("
                                    forms.Title,
                                    forms_fields_data.Id,
                                    forms_fields_data.Value as Teacher_Name,
                                    submitted_forms.Date_Added,
                                    submitted_forms.Id,
                                    submitted_forms.Form_Id
                                   ");
                  $this->db->where(
                              array(
                                      "submitted_forms.Submitted_By_Id" => $this->student_id,
                                      "submitted_forms.Submitted_By" => "Student"
                                   )
                                  );
                  $this->db->from("submitted_forms");
                  $this->db->join("forms","forms.Id = submitted_forms.Form_Id","left");
                  $this->db->join("form_fields","form_fields.Form_Id = submitted_forms.Form_Id AND form_fields.Label = 'Name' ","left");
                  $this->db->join("forms_fields_data","forms_fields_data.Form_Id = submitted_forms.Form_Id AND forms_fields_data.Field = form_fields.Id AND forms_fields_data.Submitted_Id = submitted_forms.Id","left"); 
                  $this->db->group_by("submitted_forms.Id");
                  $forms = $this->db->get();


                  if($forms->num_rows() > 0){

                    foreach ($forms->result() as $key => $value) {
                      echo '<div class="col-lg-12 col-md-12 col-sm-12 list-group-item"> 
                              <div class="row">
                                <div class="col-md-8 col-sm-8 col-xs-12"><h5>'.$value->Title.'</h5></div>
                                <div class="col-md-4 col-sm-4 col-xs-12"><span class="pull-right">'.date("l F d, Y",strtotime($value->Date_Added)).'</span></div>
                                <div class="col-md-8 col-sm-8 col-xs-12">
                                  <i class="fa fa-user"></i>&nbsp;&nbsp;<span>'.$value->Teacher_Name.'</span>
                                </div>
                                <div class="col-md-4 col-sm-4 col-xs-12"><span class="pull-right">
                                    <a target="_blank" href="'.base_url("student/generate_pdf?")."id=".$value->Id."&&form=".$value->Form_Id.'">
                                      <i class="fa fa-print"></i> Print</span> 
                                    </a>
                                </div>
                              </div>
                            </div>'; 
                    } 
                  }
                  else{
                    echo no_record_found();
                  } 
                ?>  
              </div>
            </div> 
          </div> 
        </div> 
      </div> 
    </div> 
  </div> 
</div>




