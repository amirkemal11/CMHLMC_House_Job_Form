 
<?php
$application_edit_mode = !empty($application_edit_mode);
$existing_application = isset($existing_application) ? (array) $existing_application : array();
$this->load->library('application_settings');
$active_programs = $this->application_settings->active_programs();
$configured_existing_documents = array();
if ($application_edit_mode && !empty($existing_application['id'])) {
  $configured_existing_documents = $this->db->get_where('application_uploaded_documents', array('application_id' => (int) $existing_application['id']))->result_array();
}
$existing_document_labels = array(
  'cv' => 'CV / Resume',
  'cnic_file' => 'CNIC',
  'bds_dmc_input' => 'BDS DMC',
  'house_job_certificate' => 'House Job Certificate',
  'bds_degree' => 'BDS Degree',
  'pmc_permanent_registration_certificate' => 'PMC Permanent Registration Certificate',
  'fcps_part_i_result' => 'FCPS Part-I Result',
  'experience_certificate' => 'Experience Certificate',
  'fifth_prof_attempt_cert' => 'Fifth Prof Attempt Certificate',
  'fourth_prof_attempt_cert' => 'Fourth Prof Attempt Certificate',
  'third_prof_attempt_cert' => 'Third Prof Attempt Certificate',
  'second_prof_attempt_cert' => 'Second Prof Attempt Certificate',
  'first_prof_attempt_cert' => 'First Prof Attempt Certificate',
  'no_of_paper_file_one' => 'Impact Factor Publication File 1',
  'no_of_paper_file_two' => 'Impact Factor Publication File 2',
  'no_of_non_impact_paper_file_one' => 'Non Impact Publication File 1',
  'no_of_non_impact_paper_file_two' => 'Non Impact Publication File 2',
  'two_photographs_attested' => 'Photograph',
  'addmission_fee_payment' => 'Admission Fee Payment',
);
$existing_documents = array();
foreach ($existing_document_labels as $field_name => $field_label) {
  if (!empty($existing_application[$field_name])) {
    $existing_documents[$field_name] = $existing_application[$field_name];
  }
}

if (!function_exists('render_existing_application_files')) {
  function render_existing_application_files($field_name, $existing_documents)
  {
    if (empty($existing_documents[$field_name])) {
      return;
    }

    echo '<small class="d-block mt-2 text-success">Current file(s): ';
    $documents = explode(',', $existing_documents[$field_name]);
    $document_links = array();

    foreach ($documents as $document_name) {
      $document_name = trim($document_name);
      if ($document_name === '') {
        continue;
      }

      $document_links[] = '<a href="' . base_url('assets/application-documents/' . rawurlencode($document_name)) . '" target="_blank">' . html_escape($document_name) . '</a>';
    }

    echo implode(' , ', $document_links);
    echo '</small>';
  }
}
?>

<div class="content-wrapper">

<div class="container-fluid"> 



  <div class="row">

    <div class="col-lg-12">

      <div class="card">

        <div class="card-header"> 

          <div class="row pt-2 pb-2">

            <div class="col-md-12">
            



                <!-- /* ********************** */ -->
                      <!-- MBBS Form Starts -->
                <!-- /* ********************** */ -->

                <!-- <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 mbbs-form-div" style="display:none;">
                  <p style="color:red;">Please add your information carefully, you will not be able to resubmit the form.</p>
                  <form id="mbbs-application_form" method="post" action="<?= base_url('Students/save_form'); ?>" class="general-form" enctype="multipart/form-data">
                    <input type="hidden" name="program" class="program_name" value="mbbs">
                    <div class="row">
                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4">
                        <div class="form-group">
                          <label>Applicant Name</label>
                          <input required="required" type="text" name="name" class="form-control text"> 
                        </div>
                      </div>

                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4">
                        <div class="form-group">
                          <label>CNIC (i.e 1234567899999)</label>
                          <input required="required" type="number" name="cnic" class="cnic form-control text" maxlength="14"  min="0"> 
                        </div>
                      </div>

                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4">
                        <div class="form-group">
                          <label>Mobile No (i.e 03*********)</label>
                          <input required="required" type="number" name="phone_no" class="phone_no form-control text" min="0"> 
                        </div>
                      </div>
                  

                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4">
                        <div class="form-group">
                          <label>Email</label>
                          <input required="required" type="email" name="email" class="email form-control text"> 
                        </div>
                      </div>

                    
                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4">
                        <div class="form-group">
                          <label>Obtained Marks (percentage)</label>
                          <input required="required" type="number" min="0" max="100" name="passing_percentage" class="passing_percentage form-control text"  maxlength="3"> 
                        </div>
                      </div>

                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4">
                        <div class="form-group">
                          <label>Degree completed in years</label>
                          <select required="required" class="form-control select2 passing_prof_attempt dropdown" name="passing_prof_attempt">
                            <option value="">Select</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                            <option value="7">7</option>
                            <option value="8">8</option>
                            <option value="9">9</option>
                            <option value="10">10</option>
							              <option value="11">10+</option>
                          </select> 
                        </div>
                      </div>

                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4">
                        <div class="form-group">
                          <label>Graduate of Medical College</label>
                          <select required="required" class="form-control select2 graduation_medical_college dropdown" name="graduation_medical_college">
                            <option value="">Select</option>
                            <?php 
                                $criteria_for_fcps_option = $this->db->get_where('criteria_for_fcps_option', array('deleted'=>0, 'status'=>1, 'label_for'=>'medCollege'));
                                if($criteria_for_fcps_option->num_rows() > 0){
                                  foreach($criteria_for_fcps_option->result() as $key_opt => $opt_val){
                                    echo '<option value="'.$opt_val->id.'">'.$opt_val->label.'</option>';
                                  }
                                }
                            ?>
                          </select> 
                        </div>
                      </div>

                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-4">
                        <div class="form-group">
                          <label>House Job</label>
                          <select required="required" class="form-control select2 house_job dropdown" name="house_job">
                            <option>Select</option>
							              <option value="0">No</option>
                            <?php 
                                $criteria_for_fcps_option = $this->db->get_where('criteria_for_fcps_option', array('deleted'=>0, 'status'=>1, 'label_for'=>'houseJob'));
                                if($criteria_for_fcps_option->num_rows() > 0){
                                  foreach($criteria_for_fcps_option->result() as $key_opt => $opt_val){
                                    echo '<option value="'.$opt_val->id.'">'.$opt_val->label.'</option>';
                                  }
                                }
                            ?>
                          </select> 
                        </div>
                      </div>

                      <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                        <div class="form-group">
                          <label>Experience</label>
                          <select required="required" class="form-control select2 experience dropdown" name="experience">
                            <option>Select</option>
							              <option value="0">No Experience</option>
                            <?php 
                                $criteria_for_fcps_option = $this->db->get_where('criteria_for_fcps_option', array('deleted'=>0, 'status'=>1, 'label_for'=>'experience'));
                                if($criteria_for_fcps_option->num_rows() > 0){
                                  foreach($criteria_for_fcps_option->result() as $key_opt => $opt_val){
                                    echo '<option value="'.$opt_val->id.'">'.$opt_val->label.'</option>';
                                  }
                                }
                            ?>
                          </select> 
                        </div>
                      </div>
					            <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                        <div class="form-group">
                          <label>FCPS Passing Year</label>
                          <select required="required" class="form-control select2 fcps_passing_year dropdown" name="fcps_passing_year">
                            <option value="">Select</option>							
                            <option value="Same-Year">Same Year</option>
                            <option value="2nd-Year">2nd Year</option>
                            <option value="3rd-Year">3rd Year</option>
                            <option value="4th-Year">4th Year</option>
                            <option value="5th-Year">5th Year</option>
                            <option value="6th-Year">6th Year and Beyond</option>
                          </select> 
                        </div>
                      </div>
						         
                      <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                        <div class="form-group">
                          <label>Addl</label>
                          <select required="required" class="form-control select2 addl dropdown" name="addl">
                            <option value="">Select</option>							
                            <option value="ShaheedWounded">Ward of Shaheed/War Wounded</option>
                            <option value="BestGraduate">Best Graduate of College</option>
                            <option value="armdF">Ward of Armed Forces Pers</option>
                          </select> 
                        </div>
                      </div>
						
                      <div class="col-md-12"><div class="row"><h5 style="margin-left: 15px;"> Publications in</h5></div></div>
                     
                      
                      <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                        <div class="form-group">
                          <label>CV / Resume (only PDF,Word and image file allowed)</label>
                          <input required="required" type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                        </div>
                      </div>

                      <div class="col-lg-12 col-xs-12 col-md-12 col-sm-12" ><hr></div> 
                      <div class="form-group" style="margin:0 auto;">
                        <button type="submit" class="btn btn-success m-1 submit-app" > 
                          <i class="fa fa-check"></i><span> Finalize Application </span> 
                        </button>  
                      </div>


                    </div>
                  </form>
                </div> -->
                <!-- MBBS Form ENDs -->

                <!-- /* ********************** */ -->
                      <!-- BDS Form Starts -->
                <!-- /* ********************** */ -->
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 bds-form-div" style="display:none;">
                  <p style="color:red;"><?= $application_edit_mode ? 'Update your application carefully and submit to save the changes.' : ' Please add your information carefully, you will not be able to resubmit the form.'; ?></p>
                  <?php if ($application_edit_mode && !empty($existing_documents)) : ?>
                    <div class="alert alert-info">
                      Existing uploaded documents are listed below. You only need to upload a file again if you want to replace it.
                      <ul class="mb-0 mt-2">
                        <?php foreach ($existing_documents as $field_name => $field_value) : ?>
                          <li>
                            <?= html_escape($existing_document_labels[$field_name]); ?>:
                            <?php foreach (explode(',', $field_value) as $document_name) : ?>
                              <?php if (trim($document_name) !== '') : ?>
                                <a href="<?= base_url('assets/application-documents/' . rawurlencode(trim($document_name))); ?>" target="_blank"><?= html_escape(trim($document_name)); ?></a>
                              <?php endif; ?>
                            <?php endforeach; ?>
                          </li>
                        <?php endforeach; ?>
                      </ul>
                    </div>
                  <?php endif; ?>
                  <form id="bds-application_form" method="post" action="<?= base_url('Students/save_bds_form'); ?>" class="general-form multi-step-form" enctype="multipart/form-data" data-success-url="<?= $application_edit_mode ? site_url('check-application') : site_url('success'); ?>">
                  <input type="hidden" name="application_id" value="<?= $application_edit_mode && !empty($existing_application['id']) ? (int) $existing_application['id'] : 0; ?>">
                  <div class="application-wizard-shell" id="application-wizard-shell"></div>
                  <div class="row" id="bds-form-content">
                  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12"> 
                  <div class="form-group"> 
                    <label>Program</label> 
                    <select required="required" class="form-control select2 program_name dropdown" name="program" id="program">
                      <option value="">Select program</option>
                      <?php foreach ($active_programs as $program): ?>
                        <option value="<?= html_escape(mb_strtolower($program['label'])); ?>"><?= html_escape($program['label']); ?></option>
                      <?php endforeach; ?>
                    </select>
                    <p id="program-unavailable" class="text-danger mt-2" hidden>Applications for this program are not available yet. Its form requirements are still being integrated.</p>
                  </div>
                </div>
                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3">
                        <div class="form-group">
                          <label>Applicant Name</label>
                          <input required="required" type="text" name="name" class="form-control text"> 
                        </div>
                      </div>

                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3">
                        <div class="form-group">
                          <label>CNIC (i.e 1234567899999)</label>
                            <input required type="text" name="cnic" class="cnic_bds form-control text">
                        </div>
                      </div>

                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3">
                        <div class="form-group">
                          <label>Mobile No (i.e 03*********)</label>
                          <input required type="text" name="phone_no" class="phone_no_bds form-control text">
                        </div>
                      </div>
                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3">
                          <div class="form-group">
                            <label>Attach Personal Photograph (only image file allowed)</label>
                            <input required="required" type="file" name="two_photographs_attested" class="form-control" accept=".jpg,.jpeg,.png"> 
                            <?php render_existing_application_files('two_photographs_attested', $existing_documents); ?>
                          </div>
                      </div>
                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3">
                        <div class="form-group">
                          <label>Email</label>
                          <input required="required" type="email" name="email" class="email form-control text"> 
                        </div>
                      </div>
                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3">
                        <div class="form-group">
                          <label>Father Name / Husband Name</label>
                          <input required="required" type="text" name="father_name" class="father_name form-control text"> 
                        </div>
                      </div>
                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3">
                      <div class="form-group">
                          <label>Gender</label>
                          <select required="required" class="form-control select2 gender dropdown" name="gender">
                            <option value="">Select</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                          </select> 
                        </div>
                      </div>
                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3">

                      </div>
                     
                    
                      <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
                        <div class="form-group">
                          <label>Choose Specialty</label>
                          <select required="required" class="form-control select2 specialty dropdown" name="specialty">
                            <option value="">Select</option>
                          </select> 
                        </div>
                      </div>

                      
                      <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3"> 
                        <div class="form-group"> 
                        <label>Marks in selected specialty <br>(Obtained Marks)</label> 
                              <input required="required" type="number" min="0" name="specialty_obt_mark"  id="specialty_obt_mark" placeholder="Specialty Obtained Marks" class="specialty-obt-mark form-control text">
                        </div>
                      </div>
                      <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3"> 
                        <div class="form-group"> 
                          <label>Marks in selected specialty <br>(Total Marks)</label> 
                              <input required="required" type="number" min="0" name="specialty_total_mark"  id="specialty_total_mark" placeholder="Specialty Total Marks" class="specialty-total-mark form-control text">
                        </div>
                      </div>
                      <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3"> 
                        <div class="form-group"> 
                          <label>Percentage in selected specialty<br>(%)</label> 
                              <input required="required" type="text"  readonly name="specialty_percentage"  id="specialty_percentage" placeholder="Specialty Percentage" class="specialty-total-mark form-control text">
                        </div>
                      </div>

             

                      <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" id="academic-record-block"> 
                        <div class="form-group"> 
                          <label id="qualification-label">Professional exam marks</label> 
                          <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                              <div class="form-group">
                                <label>Fourth Prof</label>
                                <div class="row">
                               
                                  <div class="col-xs-12 col-sm-12 col-md-2 col-lg-2" >
                                     <input type="checkbox"  name="fourth_prof_attempt" placeholder="fourth Prof Total Marks" class="fourth-pro-total-mark text" id="fourth_prof_attempt" onchange="fourthProfAttemptChange()">
                                     <label for="fourth_prof_attempt">Passed In first attempt</label>
                                  </div>
                                  <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3" id="fourth_prof_attempt_div" style="display:none" >
                                    <div class="form-group">
                                      <label>fourth PROF Attempt Certificate (only PDF,Word and image file allowed)</label>
                                      <input   type="file" name="fourth_prof_attempt_cert" id="fourth_prof_attempt_cert" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                                      <?php render_existing_application_files('fourth_prof_attempt_cert', $existing_documents); ?>
                                    </div>
                                  </div>
                                  <div class="col-xs-12 col-sm-12 col-md-3 col-lg-2"> 
                                  <div class="form-group"> 
                                    <label>Marks of fourth prof exam <br>(Obtained Marks)</label> 
                            
                                          <input required="required" type="number" min="0" name="fourth_obt_mark" id="fourth_obt_mark"  placeholder="fourth Prof Exam Obtained Marks" class="fourth-obt-mark form-control text">
                                  </div>
                                  </div>
                                  <div class="col-xs-12 col-sm-12 col-md-3 col-lg-2"> 
                                    <div class="form-group"> 
                                      <label>Marks of fourth prof exam <br>(Total Marks)</label> 
                                          <input required="required" type="number" min="0" name="fourth_total_mark"  id="fourth_total_mark" placeholder="fourth Prof Exam Total Marks" class="fourth-total-mark form-control text">
                                    </div>
                                  </div>
                                  <div class="col-xs-12 col-sm-12 col-md-3 col-lg-2"> 
                                    <div class="form-group"> 
                                      <label>Percentage  of fourth prof exam<br>(%)</label> 
                                          <input required="required" type="text"  readonly name="fourth_percentage" id="fourth_percentage" placeholder="fourth Prof Exam Percentage" class="fourth-total-mark form-control text">
                                    </div>
                                  </div>
                                
                                </div>
                              </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                              <div class="form-group">
                                <label>Third Prof</label>
                                <div class="row">
                                 
                                  <div class="col-xs-12 col-sm-12 col-md-2 col-lg-2">
                                     <input type="checkbox" name="third_prof_attempt" class="text" id="third_prof_attempt" onchange="thirdProfAttemptChange()">
                                     <label for="third_prof_attempt">Passed In first attempt</label>
                                  </div>
                                  <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3" id="third_prof_attempt_div" style="display:none" >
                                    <div class="form-group">
                                      <label>Third PROF Attempt Certificate <br>(only PDF,Word and image file allowed)</label>
                                      <input type="file" name="third_prof_attempt_cert" id="third_prof_attempt_cert" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                                      <?php render_existing_application_files('third_prof_attempt_cert', $existing_documents); ?>
                                    </div>
                                  </div>
                                  <div class="col-xs-12 col-sm-12 col-md-3 col-lg-2"> 
                                  <div class="form-group"> 
                                    <label>Marks of third prof exam <br>(Obtained Marks)</label> 
                            
                                          <input required="required" type="number" min="0" name="third_prof_obt_mark" id="third_prof_obt_mark"  placeholder="Third Prof Exam Obtained Marks" class="third-obt-mark form-control text">
                                  </div>
                                  </div>
                                  <div class="col-xs-12 col-sm-12 col-md-3 col-lg-2"> 
                                    <div class="form-group"> 
                                      <label>Marks of third prof exam <br>(Total Marks)</label> 
                                          <input required="required" type="number" min="0" name="third_prof_total_mark"  id="third_prof_total_mark" placeholder="Third Prof Exam Total Marks" class="third-total-mark form-control text">
                                    </div>
                                  </div>
                                  <div class="col-xs-12 col-sm-12 col-md-3 col-lg-2"> 
                                    <div class="form-group"> 
                                      <label>Percentage  of third prof exam<br>(%)</label> 
                                          <input required="required" type="text"  readonly name="third_prof_percentage" id="third_prof_percentage" placeholder="Third Prof Exam Percentage" class="third-total-mark form-control text">
                                    </div>
                                  </div>
                                 
                                </div> 
                              </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                              <div class="form-group">
                                <label>Second Prof</label>
                                <div class="row">
                                  
                                  <div class="col-xs-12 col-sm-12 col-md-2 col-lg-2">
                                     <input type="checkbox" name="second_prof_attempt" id="second_prof_attempt" onchange="secondProfAttemptChange()">
                                     <label for="second_prof_attempt">Passed In first attempt</label>
                                   </div>
                                   <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3" id="second_prof_attempt_div" style="display:none" >
                                    <div class="form-group">
                                      <label>Second PROF Attempt Certificate (only PDF,Word and image file allowed)</label>
                                      <input  type="file" name="second_prof_attempt_cert" id="second_prof_attempt_cert" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                                      <?php render_existing_application_files('second_prof_attempt_cert', $existing_documents); ?>
                                    </div>
                                  </div>
                                  <div class="col-xs-12 col-sm-12 col-md-3 col-lg-2"> 
                                  <div class="form-group"> 
                                    <label>Marks of second prof exam <br>(Obtained Marks)</label> 
                            
                                          <input required="required" type="number" min="0" name="second_prof_obt_mark" id="second_prof_obt_mark"  placeholder="Second Prof Exam Obtained Marks" class="second-obt-mark form-control text">
                                  </div>
                                  </div>
                                  <div class="col-xs-12 col-sm-12 col-md-3 col-lg-2"> 
                                    <div class="form-group"> 
                                      <label>Marks of second prof exam <br>(Total Marks)</label> 
                                          <input required="required" type="number" min="0" name="second_prof_total_mark"  id="second_prof_total_mark" placeholder="Second Prof Exam Total Marks" class="second-total-mark form-control text">
                                    </div>
                                  </div>
                                  <div class="col-xs-12 col-sm-12 col-md-3 col-lg-2"> 
                                    <div class="form-group"> 
                                      <label>Percentage  of second prof exam<br>(%)</label> 
                                          <input required="required" type="text"  readonly name="second_prof_percentage" id="second_prof_percentage" placeholder="Second Prof Exam Percentage" class="second-total-mark form-control text">
                                    </div>
                                  </div>
                                
                                </div>
                              </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                              <div class="form-group">
                                <label>First Prof</label>
                                <div class="row">
                                

                                  <div class="col-xs-12 col-sm-12 col-md-2 col-lg-2">
                                     <input type="checkbox" min="0" name="first_prof_attempt"class=" text" id="first_prof_attempt" onchange="firstProfAttemptChange()">
                                     <label for="first_prof_attempt">Passed In first attempt</label>
                                   </div>
                                  <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3" id="first_prof_attempt_div" style="display:none" >
                                    <div class="form-group">
                                      <label>First PROF Attempt Certificate (only PDF,Word and image file allowed)</label>
                                      <input  type="file" name="first_prof_attempt_cert" id="first_prof_attempt_cert" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                                      <?php render_existing_application_files('first_prof_attempt_cert', $existing_documents); ?>
                                    </div>
                                  </div>
                                  <div class="col-xs-12 col-sm-12 col-md-3 col-lg-2"> 
                                  <div class="form-group"> 
                                    <label>Marks of first prof exam <br>(Obtained Marks)</label> 
                            
                                          <input required="required" type="number" min="0" name="first_prof_obt_mark" id="first_prof_obt_mark"  placeholder="First Prof Exam Obtained Marks" class="first-obt-mark form-control text">
                                  </div>
                                  </div>
                                  <div class="col-xs-12 col-sm-12 col-md-3 col-lg-2"> 
                                    <div class="form-group"> 
                                      <label>Marks of first prof exam <br>(Total Marks)</label> 
                                          <input required="required" type="number" min="0" name="first_prof_total_mark"  id="first_prof_total_mark" placeholder="First Prof Exam Total Marks" class="first-total-mark form-control text">
                                    </div>
                                  </div>
                                  <div class="col-xs-12 col-sm-12 col-md-3 col-lg-2"> 
                                    <div class="form-group"> 
                                      <label>Percentage  of first prof exam<br>(%)</label> 
                                          <input required="required" type="text"  readonly name="first_prof_percentage" id="first_prof_percentage" placeholder="First Prof Exam Percentage" class="first-total-mark form-control text">
                                    </div>
                                  </div>
                                  
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                        <div class="form-group">
                          <label>Any other Subjects having more than 80%</label>
                          <select required="required" class="form-control select2 more_than_eighty dropdown" name="more_than_eighty"  id="more_than_eighty" onchange="moreThenEightySubjects()">
                            <option value="">Select</option>
							              <option value="0">0</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                          </select> 
                        </div>
                      </div>
                      <div  class="row col-12" id="more_than_eighty_first_div">
                      <div  class="row col-12" >
         
                        <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
                          <div class="form-group">
                            <label>Name of first subject</label>
                            <input  required="required"  type="text" name="more_than_eighty_first_name" id="more_than_eighty_first_name" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                          </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3"> 
                        <div class="form-group"> 
                          <label>First Subject (Obtained Marks)</label> 
                  
                                <input required="required" type="number" min="0" name="more_than_eighty_first_obt_mark" id="more_than_eighty_first_obt_mark"  placeholder="First Subject Obtained Marks" class="first-obt-mark form-control text">
                        </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3"> 
                          <div class="form-group"> 
                            <label>First Subject (Total Marks)</label> 
                                <input required="required" type="number" min="0" name="more_than_eighty_first_total_mark"  id="more_than_eighty_first_total_mark" placeholder="First Subject Total Marks" class="first-total-mark form-control text">
                          </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3"> 
                          <div class="form-group"> 
                            <label>Percentage of First Subject(%)</label> 
                                <input required="required" type="text"  readonly name="more_than_eighty_first_percentage" id="more_than_eighty_first_percentage" placeholder="First Subject Percentage" class="first-total-mark form-control text">
                          </div>
                        </div>
                      </div>
                      </div>
                      <div class="row col-12" id="more_than_eighty_second_div">
                      <div class="row col-12">
                      
                        <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
                          <div class="form-group">
                            <label>Name of second subject</label>
                            <input  required="required"  type="text" name="more_than_eighty_second_name" id="more_than_eighty_second_name" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                          </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3"> 
                        <div class="form-group"> 
                          <label>Second Subject (Obtained Marks)</label> 
                  
                                <input required="required" type="number" min="0" name="more_than_eighty_second_obt_mark" id="more_than_eighty_second_obt_mark"  placeholder="Second Subject Obtained Marks" class="second-obt-mark form-control text">
                        </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3"> 
                          <div class="form-group"> 
                            <label>Second Subject (Total Marks)</label> 
                                <input required="required" type="number" min="0" name="more_than_eighty_second_total_mark"  id="more_than_eighty_second_total_mark" placeholder="Second Subject Total Marks" class="second-total-mark form-control text">
                          </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3"> 
                          <div class="form-group"> 
                            <label>Percentage of Second Subject(%)</label> 
                                <input required="required" type="text"  readonly name="more_than_eighty_second_percentage" id="more_than_eighty_second_percentage" placeholder="Second Subject Percentage" class="second-total-mark form-control text">
                          </div>
                        </div>
                      </div>
                      </div>
                      <div class="row col-12" id="more_than_eighty_third_div">
                      <div class="row col-12">

                          <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
                            <div class="form-group">
                              <label>Name of third subject</label>
                              <input  required="required"  type="text" name="more_than_eighty_third_name" id="more_than_eighty_third_name" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                            </div>
                          </div>
                          <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3"> 
                          <div class="form-group"> 
                            <label>Third Subject (Obtained Marks)</label> 
                    
                                  <input required="required" type="number" min="0" name="more_than_eighty_third_obt_mark" id="more_than_eighty_third_obt_mark"  placeholder="Third Subject Obtained Marks" class="third-obt-mark form-control text">
                          </div>
                          </div>
                          <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3"> 
                            <div class="form-group"> 
                              <label>Third Subject (Total Marks)</label> 
                                  <input required="required" type="number" min="0" name="more_than_eighty_third_total_mark"  id="more_than_eighty_third_total_mark" placeholder="Third Subject Total Marks" class="third-total-mark form-control text">
                            </div>
                          </div>
                          <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3"> 
                            <div class="form-group"> 
                              <label>Percentage of Third Subject(%)</label> 
                                  <input required="required" type="text"  readonly name="more_than_eighty_third_percentage" id="more_than_eighty_third_percentage" placeholder="Third Subject Percentage" class="third-total-mark form-control text">
                            </div>
                          </div>
                        </div>
                      </div>
                 
                       <div class="col-md-12" id="publication-heading-block"><h5>Professional achievements &amp; experience</h5><p>Provide details that apply to your application.</p></div>
                      <div class="col-md-12">
                        <div class="row"> 
                          <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="form-group">
                              <label>Publications in a PM&DC recognized Journal</label>
                              <select required="required" class="form-control select2 no_of_paper dropdown" name="no_of_paper" id="no_of_paper" onchange="togglePublicationsDiv()">
                                <option value="">Select</option>							
                                <option value="0">0</option>							
                                <option value="1">1</option>
                                <option value="2">2</option>
                              </select>
                            
                            </div>
                          </div>
                          <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="form-group">
                              <label>Presentation in any national / international conference</label>
                              <select required="required" class="form-control select2 no_of_non_impact_paper dropdown" name="no_of_non_impact_paper" id="no_of_non_impact_paper" onchange="togglePublicationsInterDiv()">
                                <option value="">Select</option>							
                                <option value="0">0</option>							
                                <option value="1">1</option>
                                <option value="2">2</option>
                              </select>
                               
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="row"> 
                          <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="form-group">
                              <div id="no_of_paper_link_one_div">
                                <label>PM&DC recognized Journal (Web Link URL) - 1 </label>
                                <input type="url" name="no_of_paper_link_one"  id="no_of_paper_link_one"  class="form-control text">  
                              </div>
                              <div id="no_of_paper_link_two_div">
                                <label>PM&DC recognized Journal  (Web Link URL) - 2 </label>
                                <input type="url" name="no_of_paper_link_two"  id="no_of_paper_link_two"  class="form-control text">  
                              </div>
                              <div id="no_of_paper_file_one_div">
                                <label>PM&DC recognized Journal Hard Copies - 1 (only PDF,Word and image file allowed)</label>
                                <input  required="required"  type="file" name="no_of_paper_file_one" id="no_of_paper_file_one" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                                <?php render_existing_application_files('no_of_paper_file_one', $existing_documents); ?>
                              </div>
                              <div id="no_of_paper_file_two_div">
                                <label>PM&DC recognized Journal Hard Copies - 2 (only PDF,Word and image file allowed)</label>
                                <input  required="required"  type="file" name="no_of_paper_file_two" id="no_of_paper_file_two" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                                <?php render_existing_application_files('no_of_paper_file_two', $existing_documents); ?>
                              </div>
                            </div>
                          </div>
                          <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="form-group">
                            <div id="no_of_non_impact_paper_link_one_div">
                              <label>National / international conference presentation (Web Link URL) - 1</label>
                              <input type="url" name="no_of_non_impact_paper_link_one"  id="no_of_non_impact_paper_link_one"  class="form-control text"> 
                              </div>
                              <div id="no_of_non_impact_paper_link_two_div">
                              <label>National / international conference presentation (Web Link URL) - 2</label>
                              <input type="url" name="no_of_non_impact_paper_link_two"  id="no_of_non_impact_paper_link_two"  class="form-control text">  
                              </div>
                              <div id="no_of_non_impact_paper_file_one_div">
                                <label>Proof of presentation - 1 (only PDF,Word and image file allowed)</label>
                                <input  required="required"  type="file" name="no_of_non_impact_paper_file_one"  id="no_of_non_impact_paper_file_one" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                                <?php render_existing_application_files('no_of_non_impact_paper_file_one', $existing_documents); ?>
                              </div>
                              <div id="no_of_non_impact_paper_file_two_div">
                                <label>Proof of presentation - 2 (only PDF,Word and image file allowed)</label>
                                <input  required="required"  type="file" name="no_of_non_impact_paper_file_two" id="no_of_non_impact_paper_file_two" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                                <?php render_existing_application_files('no_of_non_impact_paper_file_two', $existing_documents); ?>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                       <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                        <div class="form-group">
                          <label>Graduated From</label>
                          <select required="required" class="form-control select2 graduate_from dropdown" name="graduate_from">
                            <option value="">Select</option>							
                            <option value="iod-cmh-lmc">IOD CMH LMC</option>
                            <option value="nums">NUMS Graduate</option>
                            <option value="other-college">Other College</option>
                          </select> 
                        </div>
                      </div>
                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                        <div class="form-group">
                          <label>Are you CMHLMC employee ?</label>
                          <select required="required" class="form-control select2 dropdown" name="is_cmhiod_emp">
                            <option value="">Select</option>							
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                          </select> 
                        </div>
                      </div>
                      <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                        <div class="form-group">
                          <label>Teaching experience in applied specialty, after house job</label>
                          <select required="required" class="form-control select2 experience_in_teaching dropdown" name="experience_in_teaching">
                            <option value="">Select</option>
							<option value="0">No Experience</option>
                            <option value="1">1 Year</option>
                            <option value="2">2 Year</option>
                            <option value="3">3 Year</option>
                            <option value="4">+3 Year</option>
                          
                          </select> 
                        </div>
                      </div>

                     
						         <div  class="col-12" id="document-block">

                 
                        <div class="col-md-12">
                          <div class="row">
                            <h5>Personal Statement</h5>
                          </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                          <div class="form-group">
                            <label for="application-purpose">Tell us about your application</label>
                            <Textarea required="required" id="application-purpose" name="purpose" class="purpose form-control text" placeholder="Add any other information that may help your application."></TextArea>
                          </div>
                        </div>
                
                      
                        <div class="col-md-12"><div class="row"><h5>Supporting Documents</h5></div></div>
                        <div class="row application-documents-grid" id="configured-documents"></div>                      </div>
                      <div class="col-lg-12 col-xs-12 col-md-12 col-sm-12" ><hr></div> 
                      <div class="form-group" style="margin:0 auto;">
                     
                        <button type="submit" class="btn btn-success m-1 submit-app" id="submit_button" > 
                          <i class="fa fa-check"></i><span> Process Application </span> 
                        </button>  
                      </div>


                    </div>
                  </form>
                </div>
                <!-- BDS Form ENDs -->

              </div>
            </div>

          </div>

        </div>

        <div class="card-body">

         <ul class="list-group">

          <?php 

          

        ?> 

      </ul>

    </div>

  </div>

</div>

</div>

</div>

</div>

<script>
  window.isApplicationEditMode = <?= $application_edit_mode ? 'true' : 'false'; ?>;
  window.applicationExistingData = <?= json_encode($existing_application, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
  window.applicationExistingFiles = <?= json_encode($existing_documents, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
  window.applicationPrograms = <?= json_encode($active_programs, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
  window.configuredExistingDocuments = <?= json_encode($configured_existing_documents, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
  window.applicationDocumentsUrl = <?= json_encode(base_url('assets/application-documents/'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;

  // Keep the existing first four field names so older applications remain editable.
  var profContainer = document.querySelector('#academic-record-block > .form-group > .row');
  var profRows = {};
  ['first', 'second', 'third', 'fourth'].forEach(function(name, index) {
    var original = document.getElementById(name + '_prof_attempt').parentElement.parentElement.parentElement.parentElement;
    var fieldset = document.createElement('fieldset');
    original.parentNode.insertBefore(fieldset, original);
    fieldset.appendChild(original);
    profRows[index + 1] = fieldset;
  });
  var profNames = ['','First','Second','Third','Fourth','Fifth','Sixth','Seventh','Eighth','Ninth','Tenth'];
  for (var profIndex = 5; profIndex <= 10; profIndex++) {
    (function(number) {
      var name = profNames[number];
      var prefix = number === 5 ? 'fifth' : 'prof_' + number;
      var attempt = number === 5 ? 'fifth_prof_attempt' : prefix + '_attempt';
      var certificate = number === 5 ? 'fifth_prof_attempt_cert' : prefix + '_attempt_cert';
      var row = document.createElement('fieldset');
      row.className = 'col-xs-12 col-sm-12 col-md-12 col-lg-12';
      row.innerHTML = '<div class="form-group"><label>' + name + ' Prof</label><div class="row">' +
        '<div class="col-md-2"><input type="checkbox" id="' + attempt + '" name="' + attempt + '"> <label for="' + attempt + '">Passed In first attempt</label></div>' +
        '<div class="col-md-3" data-attempt-file hidden><label>' + name + ' Prof Attempt Certificate</label><input type="file" class="form-control" name="' + certificate + '" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"></div>' +
        '<div class="col-md-2"><label>Obtained Marks</label><input required type="number" min="0" class="form-control" name="' + prefix + '_obt_mark"></div>' +
        '<div class="col-md-2"><label>Total Marks</label><input required type="number" min="0" class="form-control" name="' + prefix + '_total_mark"></div>' +
        '<div class="col-md-2"><label>Percentage (%)</label><input required readonly class="form-control" name="' + prefix + '_percentage"></div></div></div>';
      var checkbox = row.querySelector('input[type=checkbox]');
      var fileArea = row.querySelector('[data-attempt-file]');
      var file = fileArea.querySelector('input');
      checkbox.addEventListener('change', function() { fileArea.hidden = !checkbox.checked; file.required = checkbox.checked && shouldRequireApplicationFile(certificate); file.disabled = !checkbox.checked; });
      file.disabled = true;
      var obtained = row.querySelector('[name="' + prefix + '_obt_mark"]');
      var total = row.querySelector('[name="' + prefix + '_total_mark"]');
      var percentage = row.querySelector('[name="' + prefix + '_percentage"]');
      function updatePercentage() {
        var a = Number(obtained.value), b = Number(total.value);
        var complete = obtained.value !== '' && total.value !== '';
        var invalid = complete && (b <= 0 || a < 0 || a > b);
        obtained.setCustomValidity(invalid ? 'Enter valid marks; obtained marks cannot exceed total marks.' : '');
        percentage.value = complete && !invalid ? (a / b * 100).toFixed(2) + '%' : '';
      }
      obtained.addEventListener('input', updatePercentage);
      total.addEventListener('input', updatePercentage);
      profContainer.insertBefore(row, profContainer.firstChild);
      profRows[number] = row;
    })(profIndex);
  }

  // Present both the original and dynamically generated exams consistently.
  Object.keys(profRows).forEach(function(number) {
    var fieldset = profRows[number];
    var fields = fieldset.querySelector('.row');
    var heading = fields.previousElementSibling;
    fieldset.classList.add('professional-exam');
    fields.classList.add('professional-exam-fields');
    heading.classList.add('professional-exam-title');

    var checkbox = fields.querySelector('input[type="checkbox"]');
    checkbox.parentElement.classList.add('professional-exam-attempt');
    var attemptLabel = checkbox.parentElement.querySelector('label');
    attemptLabel.textContent = 'Passed in first attempt';

    var file = fields.querySelector('input[type="file"]');
    var fileColumn = file.closest('[data-attempt-file]') || file.parentElement.parentElement;
    fileColumn.classList.add('professional-exam-certificate');
    var fileLabel = fileColumn.querySelector('label');
    fileLabel.textContent = 'Upload first-attempt certificate';
    if (file.id) fileLabel.htmlFor = file.id;
    var fileHint = document.createElement('small');
    fileHint.className = 'professional-exam-upload-hint';
    fileHint.textContent = 'Please upload your first-attempt certificate. Accepted formats: PDF, Word or image.';
    file.insertAdjacentElement('afterend', fileHint);

    var markInputs = fields.querySelectorAll('input[type="number"], input[readonly]');
    ['Obtained marks', 'Total marks', 'Percentage (%)'].forEach(function(label, index) {
      var input = markInputs[index];
      var column = input.parentElement;
      var fieldLabel = column.querySelector('label');
      fieldLabel.textContent = label;
      if (!input.id) input.id = 'professional-exam-' + number + '-' + index;
      fieldLabel.htmlFor = input.id;
      input.placeholder = index === 2 ? 'Calculated automatically' : 'Enter marks';
    });
  });

  function updateProgramProfs(program) {
    var count = program ? Number(program.number_value) : 0;
    document.getElementById('qualification-label').textContent = program ? program.label + ' professional exam marks' : 'Professional exam marks';
    Object.keys(profRows).forEach(function(number) {
      var active = Number(number) <= count;
      profRows[number].hidden = !active;
      profRows[number].disabled = !active;
    });
  }

  function updateProgramSpecialties() {
    var programField = document.getElementById('program');
    var specialtyField = document.querySelector('#bds-application_form [name="specialty"]');
    var previous = specialtyField.value || (window.isApplicationEditMode && window.applicationExistingData.specialty) || '';
    var program = window.applicationPrograms.find(function(item) { return item.label.toLowerCase() === programField.value.toLowerCase(); });
    document.getElementById('program-unavailable').hidden = !program || (programField.value.toLowerCase() === 'bds' && Number(program.number_value) === 4);
    updateProgramProfs(program);
    renderConfiguredDocuments(program);
    specialtyField.replaceChildren(new Option('Select', ''));
    if (program) program.specialties.forEach(function(item) { specialtyField.add(new Option(item.label, item.label)); });
    specialtyField.value = previous;
    if (window.jQuery) jQuery(specialtyField).trigger('change.select2');
  }
  function renderConfiguredDocuments(program) {
    var container = document.getElementById('configured-documents');
    var programId = program ? String(program.id) : '';
    if (container.dataset.programId === programId) return;
    container.dataset.programId = programId;
    container.replaceChildren();
    var documents = program && program.documents || [];
    if (!documents.length) {
      var empty = document.createElement('p');
      empty.textContent = program ? 'No supporting documents have been configured for this program.' : 'Select a program to see its supporting documents.';
      container.appendChild(empty);
      return;
    }
    documents.forEach(function(doc) {
      var name = 'configured_document_' + doc.id;
      var existing = window.configuredExistingDocuments.find(function(item) { return String(item.program_id) === programId && item.document_label === doc.label; });
      var card = document.createElement('div');
      var group = document.createElement('div');
      group.className = 'form-group';
      var label = document.createElement('label');
      label.htmlFor = name;
      label.textContent = doc.label + (Number(doc.required) ? ' (Required)' : ' (Optional)');
      var input = document.createElement('input');
      input.type = 'file'; input.id = name; input.name = name; input.className = 'form-control';
      var types = String(doc.text_value || '').split(',').map(function(type) { return type.trim().toLowerCase(); }).filter(Boolean);
      input.accept = types.map(function(type) { return '.' + type; }).join(',');
      input.required = !!Number(doc.required) && !existing;
      var hint = document.createElement('small');
      hint.className = 'professional-exam-upload-hint';
      hint.textContent = 'Accepted formats: ' + types.join(', ').toUpperCase();
      group.append(label, input, hint);
      if (existing) {
        var link = document.createElement('a');
        link.href = window.applicationDocumentsUrl + encodeURIComponent(existing.file_name);
        link.target = '_blank'; link.rel = 'noopener'; link.textContent = 'View current file';
        group.appendChild(link);
      }
      card.appendChild(group); container.appendChild(card);
    });
  }
  document.getElementById('program').addEventListener('change', updateProgramSpecialties);
  if (window.jQuery) jQuery('#program').on('change', updateProgramSpecialties);
  updateProgramSpecialties();

  function normalizeApplicationFieldName(fieldName) {
    return String(fieldName || '').replace(/\[\]$/, '');
  }

  function hasExistingApplicationFile(fieldName) {
    var key = normalizeApplicationFieldName(fieldName);
    return !!(window.applicationExistingFiles && window.applicationExistingFiles[key]);
  }

  function shouldRequireApplicationFile(fieldName) {
    return !(window.isApplicationEditMode && hasExistingApplicationFile(fieldName));
  }

  function populateExistingApplicationData() {
    if (!window.isApplicationEditMode || !window.applicationExistingData || window.applicationDraftRestored) {
      return;
    }

    var form = document.getElementById('bds-application_form');
    if (!form) {
      return;
    }

    var programField = form.querySelector('[name="program"]');
    if (programField && window.applicationExistingData.program) {
      programField.value = window.applicationExistingData.program;
      updateProgramSpecialties();
    }
    Object.keys(window.applicationExistingData).forEach(function(fieldName) {
      var value = window.applicationExistingData[fieldName];
      if (value === null || typeof value === 'undefined') {
        return;
      }

      var fields = form.querySelectorAll('[name="' + fieldName + '"], [name="' + fieldName + '[]"]');
      if (!fields.length) {
        return;
      }

      Array.prototype.forEach.call(fields, function(field) {
        if (field.type === 'file') {
          return;
        }

        if (field.type === 'checkbox') {
          field.checked = value !== '' && value !== '0' && value !== 0 && value !== null;
          return;
        }

        if (field.type === 'radio') {
          field.checked = String(field.value) === String(value);
          return;
        }

        field.value = value;
      });
    });

    Array.prototype.forEach.call(form.querySelectorAll('input[type="file"]'), function(fileInput) {
      if (hasExistingApplicationFile(fileInput.name)) {
        fileInput.removeAttribute('required');
      }
    });

    if (window.jQuery) {
      jQuery('.select2').trigger('change');
    }
  }
</script>

<style>
  #academic-record-block > .form-group > #qualification-label {
    display: block;
    margin-bottom: 14px;
    color: #17324d;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: .06em;
  }
  #academic-record-block > .form-group > .row {
    display: grid;
    gap: 12px;
    margin: 0;
  }
  #academic-record-block > .form-group > .row::before,
  #academic-record-block > .form-group > .row::after,
  #academic-record-block .professional-exam-fields::before,
  #academic-record-block .professional-exam-fields::after { display: none; content: none; }
  #academic-record-block .professional-exam {
    min-width: 0;
    width: 100%;
    padding: 18px 20px;
    border: 1px solid #e1e9f1;
    border-radius: 14px;
    background: #fbfdff;
    box-shadow: 0 3px 12px rgba(23, 50, 77, .035);
  }
  #academic-record-block .professional-exam[hidden],
  #academic-record-block .professional-exam-certificate[hidden] { display: none; }
  #academic-record-block .professional-exam > .form-group,
  #academic-record-block .professional-exam > div > .form-group,
  #academic-record-block .professional-exam .form-group { margin-bottom: 0; }
  #academic-record-block .professional-exam > div[class*="col-"] { width: 100%; padding: 0; }
  #academic-record-block .professional-exam-title {
    display: block;
    margin: 0 0 14px;
    color: #17324d;
    font-size: 15px;
    font-weight: 700;
    letter-spacing: 0;
    text-transform: none;
  }
  #academic-record-block .professional-exam-fields {
    display: grid;
    grid-template-columns: 1.15fr repeat(3, minmax(0, 1fr));
    align-items: end;
    gap: 14px;
    margin: 0;
  }
  #academic-record-block .professional-exam-fields > div {
    float: none;
    width: auto;
    max-width: none;
    flex: none;
    min-width: 0;
    padding: 0;
  }
  #academic-record-block .professional-exam-fields label {
    display: block;
    margin-bottom: 7px;
    color: #52677d;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0;
    text-transform: none;
  }
  #academic-record-block .professional-exam-fields .form-control {
    width: 100%;
    min-width: 0;
    height: 42px;
    border: 1px solid #d7e1eb;
    border-radius: 8px;
    background: #fff;
    box-shadow: none;
  }
  #academic-record-block .professional-exam-fields .form-control:focus {
    border-color: #ed7352;
    box-shadow: 0 0 0 3px rgba(237, 115, 82, .13);
  }
  #academic-record-block .professional-exam-fields input[readonly] { background: #f0f5f9; color: #52677d; }
  #academic-record-block .professional-exam-attempt {
    display: flex;
    align-items: center;
    gap: 9px;
    min-height: 42px;
  }
  #academic-record-block .professional-exam-attempt input { margin: 0; accent-color: #ed6045; }
  #academic-record-block .professional-exam-attempt label { margin: 0; cursor: pointer; }
  #academic-record-block .professional-exam-fields > .professional-exam-certificate { grid-column: 1 / -1; grid-row: 2; }
  #academic-record-block .professional-exam-certificate input[type="file"] { height: auto; padding: 9px; }
  #academic-record-block .professional-exam-upload-hint { display: block; margin-top: 7px; color: #64788b; font-size: 12px; line-height: 1.5; }
  .application-form-step[data-step-index="2"] .application-step-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    margin: 0;
  }
  .application-form-step[data-step-index="2"] .application-step-grid::before,
  .application-form-step[data-step-index="2"] .application-step-grid::after { display: none; content: none; }
  .application-form-step[data-step-index="2"] .application-step-grid > div {
    width: auto;
    max-width: none;
    min-width: 0;
    padding: 18px 20px;
    margin: 0;
    border: 1px solid #e1e9f1;
    border-radius: 14px;
    background: #fbfdff;
  }
  .application-form-step[data-step-index="2"] .application-step-grid > #publication-heading-block {
    grid-column: 1 / -1;
    padding: 0 0 2px;
    border: 0;
    background: transparent;
  }
  #publication-heading-block h5 { margin: 0 0 4px; color: #17324d; font-size: 16px; font-weight: 700; }
  #publication-heading-block p { margin: 0; color: #718398; font-size: 13px; }
  .application-form-step[data-step-index="2"] .form-group { margin-bottom: 0; }
  .application-form-step[data-step-index="2"] .application-step-grid label {
    display: block;
    margin-bottom: 9px;
    color: #52677d;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0;
    text-transform: none;
  }
  .application-form-step[data-step-index="2"] .form-control,
  .application-form-step[data-step-index="2"] .select2-container { width: 100% !important; }
  .application-form-step[data-step-index="2"] .form-control {
    min-height: 42px;
    border: 1px solid #d7e1eb;
    border-radius: 8px;
    background: #fff;
    box-shadow: none;
  }
  .application-form-step[data-step-index="2"] .form-control:focus {
    border-color: #ed7352;
    box-shadow: 0 0 0 3px rgba(237, 115, 82, .13);
  }
  .application-form-step[data-step-index="2"] .merit-details {
    float: none;
    width: 100%;
    max-width: none;
    padding: 0;
    margin-top: 14px;
  }
  .merit-details:has(> .form-group > div[style*="display: block"]) { padding-top: 14px; border-top: 1px solid #e1e9f1; }
  .merit-details .form-group > div + div { margin-top: 12px; }
  .merit-details input[type="file"] { height: auto; padding: 9px; }
  @media (max-width: 767px) {
    .application-form-step[data-step-index="2"] .application-step-grid { grid-template-columns: minmax(0, 1fr); }
    .application-form-step[data-step-index="2"] .application-step-grid > #publication-heading-block { grid-column: auto; }
  }
  @media (max-width: 767px) {
    #academic-record-block .professional-exam { padding: 16px; }
    #academic-record-block .professional-exam-fields { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    #academic-record-block .professional-exam-fields > .professional-exam-attempt,
    #academic-record-block .professional-exam-fields > .professional-exam-certificate { grid-column: 1 / -1; }
    #academic-record-block .professional-exam-fields > .professional-exam-certificate { grid-row: auto; }
  }
  .application-wizard-shell {
    margin-bottom: 24px;
  }
  .application-wizard {
    border: 1px solid #e7eef6;
    border-radius: 18px;
    background: linear-gradient(135deg, #f7fbff 0%, #eef6ff 100%);
    padding: 20px;
    box-shadow: 0 18px 45px rgba(19, 72, 119, 0.08);
  }
  .application-wizard-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 18px;
  }
  .application-wizard-title h4 {
    margin: 0 0 6px;
    font-weight: 700;
    color: #17324d;
  }
  .application-wizard-title p,
  .application-step-copy p,
  .application-step-meta {
    margin: 0;
    color: #5f7083;
  }
  .application-step-counter {
    display: inline-flex;
    align-items: center;
    padding: 8px 14px;
    border-radius: 999px;
    background: #17324d;
    color: #fff;
    font-weight: 600;
    white-space: nowrap;
  }
  .application-step-track {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
  }
  .application-step-pill {
    display: flex;
    gap: 10px;
    align-items: center;
    padding: 12px 14px;
    border-radius: 14px;
    background: rgba(255,255,255,0.82);
    border: 1px solid #d7e7f6;
    transition: all 0.2s ease;
  }
  .application-step-pill.is-active {
    border-color: #fd600e;
    box-shadow: 0 12px 25px rgba(253, 96, 14, 0.18);
    transform: translateY(-1px);
  }
  .application-step-pill.is-complete {
    border-color: #22a06b;
    background: #f2fcf7;
  }
  .application-step-pill-index {
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #dfeaf7;
    color: #17324d;
    font-weight: 700;
    flex-shrink: 0;
  }
  .application-step-pill.is-active .application-step-pill-index {
    background: #fd600e;
    color: #fff;
  }
  .application-step-pill.is-complete .application-step-pill-index {
    background: #22a06b;
    color: #fff;
  }
  .application-step-pill-label {
    display: block;
    font-weight: 700;
    color: #17324d;
    line-height: 1.2;
  }
  .application-step-pill-note {
    display: block;
    margin-top: 3px;
    font-size: 12px;
    color: #5f7083;
    line-height: 1.3;
  }
  .application-form-step {
    display: none;
    width: 100%;
    max-width: 100%;
    flex: 0 0 100%;
    min-width: 0;
    animation: wizardFade 0.25s ease;
  }
  .application-form-step.is-active {
    display: block;
  }
  .application-step-card {
    border: 1px solid #e7eef6;
    border-radius: 18px;
    background: #fff;
    padding: 24px 22px 8px;
    box-shadow: 0 16px 40px rgba(15, 49, 76, 0.06);
  }
  .application-step-copy {
    margin-bottom: 18px;
  }
  .application-step-copy h5 {
    margin: 0 0 6px;
    font-size: 24px;
    color: #17324d;
  }
  .application-step-grid > [class*="col-"] {
    margin-bottom: 4px;
  }
  .application-form-step .form-control,
  .application-form-step .select2-container {
    max-width: 100%;
  }
  .application-form-step input[type="file"] {
    max-width: 100%;
  }
  .application-form-step[data-step-index="2"] .application-step-grid > div:last-child {
    grid-column: 1 / -1;
  }
  .application-wizard-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-top: 20px;
  }
  .application-wizard-actions-left,
  .application-wizard-actions-right {
    display: flex;
    gap: 10px;
    align-items: center;
  }
  .application-wizard-actions .btn {
    min-width: 140px;
  }
  .application-wizard-actions .btn[disabled] {
    opacity: 0.5;
    cursor: not-allowed;
  }
  .application-step-review {
    border: 1px dashed #d7e7f6;
    border-radius: 14px;
    background: #f9fcff;
    padding: 16px 18px;
    margin-bottom: 18px;
  }
  .application-step-review ul {
    margin: 0;
    padding-left: 18px;
    color: #17324d;
  }
  .application-step-review li + li {
    margin-top: 6px;
  }
  .application-form-step[data-step-index="3"] .application-step-review {
    background: #f7faff;
    border: 1px solid #e1eaf4;
    border-radius: 14px;
  }
  .application-form-step[data-step-index="3"] .application-step-review ul {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px 24px;
    padding: 0;
    list-style: none;
  }
  .application-form-step[data-step-index="3"] .application-step-review li {
    min-width: 0;
    margin: 0;
    overflow-wrap: anywhere;
  }
  #document-block h5 { margin: 10px 0 14px; color: #17324d; font-size: 17px; font-weight: 700; }
  #document-block label { color: #52677d; font-size: 12px; font-weight: 600; letter-spacing: 0; text-transform: none; }
  #document-block textarea {
    width: 100%;
    min-height: 110px;
    padding: 12px;
    border: 1px solid #d7e1eb;
    border-radius: 9px;
    resize: vertical;
  }
  #document-block .application-documents-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    margin: 0;
  }
  #document-block .application-documents-grid::before,
  #document-block .application-documents-grid::after { display: none; content: none; }
  #document-block .application-documents-grid > div {
    width: auto;
    max-width: none;
    min-width: 0;
    padding: 16px;
    border: 1px solid #e1e9f1;
    border-radius: 12px;
    background: #fbfdff;
  }
  #document-block .application-documents-grid .form-group { margin: 0; }
  #document-block .application-documents-grid input[type="file"] {
    width: 100%;
    height: auto;
    padding: 9px;
    border: 1px solid #d7e1eb;
    border-radius: 8px;
    background: #fff;
  }
  #more_than_eighty_first_div,
  #more_than_eighty_second_div,
  #more_than_eighty_third_div,
  #no_of_paper_link_one_div,
  #no_of_paper_link_two_div,
  #no_of_paper_file_one_div,
  #no_of_paper_file_two_div,
  #no_of_non_impact_paper_link_one_div,
  #no_of_non_impact_paper_link_two_div,
  #no_of_non_impact_paper_file_one_div,
  #no_of_non_impact_paper_file_two_div {
    display: none;
  }
  @keyframes wizardFade {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @media (max-width: 991px) {
    .application-step-track {
      grid-template-columns: 1fr 1fr;
    }
  }
  @media (max-width: 767px) {
    .application-form-step[data-step-index="3"] .application-step-review ul,
    #document-block .application-documents-grid { grid-template-columns: minmax(0, 1fr); }
    .application-step-card {
      padding: 18px 15px 8px;
    }
    .application-step-copy h5 {
      font-size: 21px;
    }
    .application-step-copy p,
    .application-step-review {
      overflow-wrap: anywhere;
    }
    .application-step-grid > [class*="col-"] {
      min-width: 0;
      max-width: 100%;
    }
    #document-block {
      padding-left: 0;
      padding-right: 0;
    }
    .application-form-step input[type="file"] {
      width: 100%;
      height: auto;
      white-space: normal;
    }
    .application-wizard {
      padding: 16px;
    }
    .application-wizard-header,
    .application-wizard-actions {
      flex-direction: column;
      align-items: stretch;
    }
    .application-step-track {
      grid-template-columns: 1fr;
    }
    .application-wizard-actions-left,
    .application-wizard-actions-right {
      width: 100%;
    }
    .application-wizard-actions .btn {
      width: 100%;
      min-width: 0;
    }
  }
</style>

<script>
// $(document).on('change','.publication',function(){

  
//   $val=$(this).val();
//   if($val != ''){
  
//     $string = $val.replace(/-/g, ' ');
//     $('.no-of-paper').html('<label>Total Number of Papers (Only '+$string+')</label>'+
//      '<input required="required" type="number" name="no_of_paper" min="0" max="20" class="no_of_paper form-control text"> ');
    
//   }
//   else{
//     $('.no-of-paper').html('');
//   }

// });

$(".bds-form-div").css("display", "block");
$(".mbbs-form-div").css("display", "none");
//$(document).on('change','.applied-program',function(){
  
//  $val=$(this).val();
//  if($val == 'mbbs'){
//    $(".mbbs-form-div").css("display", "block");
//    $(".bds-form-div").css("display", "none");
//  }
//  else{
//    $(".bds-form-div").css("display", "block");
//    $(".mbbs-form-div").css("display", "none");
//  }

//});
</script>

<script>
  function initializeApplicationWizard() {
    const form = document.getElementById("bds-application_form");
    const shell = document.getElementById("application-wizard-shell");
    const content = document.getElementById("bds-form-content");

    if (!form || !shell || !content || form.dataset.wizardReady === "1") {
      return;
    }

    form.dataset.wizardReady = "1";
    // Run validation ourselves so an invalid field on a hidden step can be shown first.
    form.noValidate = true;

    const steps = [
      {
        title: "Profile",
        note: "Personal details and chosen specialty",
        intro: "Start with the applicant profile and specialty marks. We’ll use this to identify the application and calculate relevant-subject percentage.",
        selectors: [
          '[name="program"]',
          '[name="name"]',
          '[name="cnic"]',
          '[name="phone_no"]',
          '[name="two_photographs_attested"]',
          '[name="email"]',
          '[name="father_name"]',
          '[name="gender"]',
          '[name="specialty"]',
          '#specialty_obt_mark',
          '#specialty_total_mark',
          '#specialty_percentage'
        ]
      },
      {
        title: "Academic Record",
        note: "Professional exams and 80% subjects",
        intro: "Add all professional exam marks and first-attempt details, then mention any additional subjects above 80%.",
        selectors: [
          '#academic-record-block',
          '[name="more_than_eighty"]',
          '#more_than_eighty_first_div',
          '#more_than_eighty_second_div',
          '#more_than_eighty_third_div'
        ]
      },
      {
        title: "Merit Factors",
        note: "Publications, graduation, and experience",
        intro: "Fill in publications, conference presentations, graduation source, employment, and teaching experience.",
        selectors: [
          '#publication-heading-block',
          '[name="no_of_paper"]',
          '#no_of_paper_link_one_div',
          '[name="no_of_non_impact_paper"]',
          '#no_of_non_impact_paper_link_one_div',
          '[name="graduate_from"]',
          '[name="is_cmhiod_emp"]',
          '[name="experience_in_teaching"]'
        ]
      },
      {
        title: "Statement & Uploads",
        note: "Personal statement and required documents",
        intro: "Finish with the personal statement and all document uploads, then submit the application.",
        selectors: [
          '#document-block',
          '#submit_button'
        ]
      }
    ];

    function getBlock(selector) {
      const element = form.querySelector(selector);
      if (!element) {
        return null;
      }

      if (selector === '#document-block') {
        return element;
      }

      if (selector === '#submit_button') {
        return element.closest('.form-group');
      }

      if (selector === '#more_than_eighty_first_div' || selector === '#more_than_eighty_second_div' || selector === '#more_than_eighty_third_div') {
        return element;
      }

      if (selector === '#no_of_paper_link_one_div' || selector === '#no_of_non_impact_paper_link_one_div') {
        return element.closest('.col-xs-12, .col-sm-12, .col-md-6, .col-lg-6');
      }

      return element.closest('.col-xs-12, .col-sm-12, .col-md-12, .col-md-6, .col-md-3, .col-lg-12, .col-lg-6, .col-lg-3, .col-12');
    }

    const wizard = document.createElement("div");
    wizard.className = "application-wizard";
    wizard.innerHTML = `
      <div class="application-wizard-header">
        <div class="application-wizard-title">
          <h4>FCPS Application Wizard</h4>
          <p>Your draft is saved in this browser. Finalize when all required fields are complete.</p>
        </div>
        <div class="application-step-counter" id="application-step-counter">Step 1 of ${steps.length}</div>
      </div>
      <div class="application-step-track" id="application-step-track"></div>
    `;
    shell.appendChild(wizard);

    const stepTrack = wizard.querySelector("#application-step-track");
    const builtSteps = [];
    const movedBlocks = new Set();

    steps.forEach((step, index) => {
      const pill = document.createElement("button");
      pill.type = "button";
      pill.className = "application-step-pill";
      pill.innerHTML = `
        <span class="application-step-pill-index">${index + 1}</span>
        <span>
          <span class="application-step-pill-label">${step.title}</span>
          <span class="application-step-pill-note">${step.note}</span>
        </span>
      `;
      stepTrack.appendChild(pill);

      const panel = document.createElement("section");
      panel.className = "application-form-step";
      panel.dataset.stepIndex = index;
      panel.innerHTML = `
        <div class="application-step-card">
          <div class="application-step-copy">
            <div class="application-step-meta">Step ${index + 1} of ${steps.length}</div>
            <h5>${step.title}</h5>
            <p>${step.intro}</p>
          </div>
          ${index === steps.length - 1 ? '<div class="application-step-review" id="application-step-review"><ul></ul></div>' : ''}
          <div class="row application-step-grid"></div>
        </div>
      `;

      const grid = panel.querySelector(".application-step-grid");

      step.selectors.forEach((selector) => {
        const block = getBlock(selector);
        if (block && !movedBlocks.has(block)) {
          movedBlocks.add(block);
          grid.appendChild(block);
        }
      });

      if (index === 2) {
        // Keep each set of conditional evidence beside the relevant selection.
        [['no_of_paper', 'no_of_paper_link_one_div'], ['no_of_non_impact_paper', 'no_of_non_impact_paper_link_one_div']].forEach(([name, detailsId]) => {
          const field = grid.querySelector('[name="' + name + '"]');
          const details = grid.querySelector('#' + detailsId).closest('.col-md-6');
          details.classList.add('merit-details');
          field.closest('.col-md-6').appendChild(details);
        });
      }

      builtSteps.push({ pill, panel });
    });

    content.innerHTML = "";
    builtSteps.forEach(({ panel }) => content.appendChild(panel));

    // Keep required indicators in sync with conditional fields and edit mode.
    function updateRequiredIndicators() {
      form.querySelectorAll(".form-group").forEach((group) => {
        const label = group.querySelector("label");
        if (!label) return;
        const required = Array.from(group.querySelectorAll("input, select, textarea"))
          .some((field) => field.required && !field.disabled && field.type !== "hidden");
        let marker = label.querySelector(".required-field-marker");
        if (required && !marker) {
          marker = document.createElement("span");
          marker.className = "required-field-marker";
          marker.style.color = "#d32f2f";
          marker.setAttribute("aria-label", "required");
          marker.textContent = " *";
          label.appendChild(marker);
        } else if (!required && marker) {
          marker.remove();
        }
      });
    }
    updateRequiredIndicators();
    new MutationObserver(updateRequiredIndicators).observe(form, {
      subtree: true,
      attributes: true,
      attributeFilter: ["required", "disabled"]
    });

    const actions = document.createElement("div");
    actions.className = "application-wizard-actions";
    actions.innerHTML = `
      <div class="application-wizard-actions-left">
        <button type="button" class="btn btn-outline-secondary" id="application-prev-step">Back</button>
      </div>
      <div class="application-wizard-actions-right">
        <button type="button" class="btn btn-primary" id="application-next-step">Save &amp; Next</button>
      </div>
    `;
    form.appendChild(actions);

    const stepCounter = document.getElementById("application-step-counter");
    const prevButton = document.getElementById("application-prev-step");
    const nextButton = document.getElementById("application-next-step");
    const submitButton = document.getElementById("submit_button");
    const submitButtonContainer = submitButton ? submitButton.closest(".form-group") : null;
    let currentStep = 0;
    const draftKey = 'application:' + (form.querySelector('[name="application_id"]').value || '0');
    let draftReady = false;
    let draftTimer;
    let draftQueue = Promise.resolve();

    function openDraftDatabase() {
      return new Promise(function(resolve, reject) {
        const request = indexedDB.open('fcps-application-drafts', 1);
        request.onupgradeneeded = function() { request.result.createObjectStore('drafts'); };
        request.onsuccess = function() { resolve(request.result); };
        request.onerror = function() { reject(request.error); };
        request.onblocked = function() { reject(new Error('Draft storage is blocked.')); };
      });
    }
    const draftDb = openDraftDatabase();
    function draftOperation(mode, action) {
      return draftDb.then(function(db) {
        return new Promise(function(resolve, reject) {
          const tx = db.transaction('drafts', mode);
          const request = action(tx.objectStore('drafts'));
          tx.oncomplete = function() { resolve(request.result); };
          tx.onerror = tx.onabort = function() { reject(tx.error || request.error); };
        });
      });
    }
    function captureDraft() {
      const fields = {};
      form.querySelectorAll('input, select, textarea').forEach(function(field) {
        if (!field.name || field.type === 'hidden' || field.type === 'submit') return;
        if (field.type === 'file') fields[field.name] = Array.from(field.files || []);
        else if (field.type === 'checkbox' || field.type === 'radio') fields[field.name] = {checked: field.checked, value: field.value};
        else fields[field.name] = field.value;
      });
      return {step: currentStep, fields: fields};
    }
    function saveDraft() {
      if (!draftReady) return Promise.reject(new Error('Draft is still loading.'));
      clearTimeout(draftTimer);
      const draft = captureDraft();
      draftQueue = draftQueue.catch(function() {}).then(function() { return draftOperation('readwrite', function(store) { return store.put(draft, draftKey); }); });
      return draftQueue;
    }
    function scheduleDraft() {
      if (!draftReady) return;
      clearTimeout(draftTimer);
      draftTimer = setTimeout(function() { saveDraft().catch(showDraftError); }, 400);
    }
    function showDraftError() {
      document.getElementById('application-draft-status').textContent = 'Draft could not be saved in this browser. Keep this page open and check browser storage.';
    }
    const draftStatus = document.createElement('p');
    draftStatus.id = 'application-draft-status';
    draftStatus.setAttribute('role', 'status');
    wizard.querySelector('.application-wizard-title').appendChild(draftStatus);

    function restoreDraft(draft) {
      if (!draft || !draft.fields) return;
      window.applicationDraftRestored = true;
      const fields = draft.fields;
      const program = form.querySelector('[name="program"]');
      if (typeof fields.program === 'string') { program.value = fields.program; updateProgramSpecialties(); }
      form.querySelectorAll('input, select, textarea').forEach(function(field) {
        if (!field.name || field.type === 'hidden' || !Object.prototype.hasOwnProperty.call(fields, field.name)) return;
        const value = fields[field.name];
        if (field.type === 'file') return;
        if (field.type === 'checkbox' || field.type === 'radio') field.checked = !!value.checked;
        else field.value = value;
      });
      form.querySelectorAll('select, input[type="checkbox"]').forEach(function(field) { field.dispatchEvent(new Event('change', {bubbles: true})); });
      form.querySelectorAll('input[type="file"]').forEach(function(field) {
        if (!Array.isArray(fields[field.name]) || !fields[field.name].length) return;
        try {
          const transfer = new DataTransfer();
          fields[field.name].forEach(function(file) { transfer.items.add(file); });
          field.files = transfer.files;
        } catch (error) {
          draftStatus.textContent = 'Some files could not be restored. Please select them again before finalizing.';
        }
      });
      if (window.jQuery) jQuery(form).find('.select2').trigger('change.select2');
      setStep(Math.max(0, Math.min(steps.length - 1, Number(draft.step) || 0)));
    }
    draftOperation('readonly', function(store) { return store.get(draftKey); }).then(function(draft) {
      restoreDraft(draft);
      draftReady = true;
    }).catch(function() { draftReady = true; showDraftError(); });
    form.addEventListener('input', scheduleDraft);
    form.addEventListener('change', scheduleDraft);
    builtSteps.forEach(function(step, index) {
      step.pill.addEventListener('click', function() { setStep(index); scheduleDraft(); });
    });

    function getStepInputs(stepIndex) {
      return Array.from(builtSteps[stepIndex].panel.querySelectorAll("input, select, textarea"))
        .filter((field) => !field.disabled && field.type !== "hidden" && field.name !== "");
    }

    function validateStep(stepIndex) {
      const fields = getStepInputs(stepIndex);
      for (const field of fields) {
        if (!field.checkValidity()) {
          field.reportValidity();
          field.focus();
          return false;
        }
      }
      return true;
    }

    function getFirstInvalidField() {
      const fields = Array.from(form.querySelectorAll("input, select, textarea"))
        .filter((field) => !field.disabled && field.type !== "hidden" && field.name !== "");
      for (const field of fields) {
        if (!field.checkValidity()) {
          return field;
        }
      }
      return null;
    }

    function getStepIndexForField(field) {
      const panel = field.closest(".application-form-step");
      return panel ? Number(panel.dataset.stepIndex) : 0;
    }

    function updateReview() {
      const review = document.querySelector("#application-step-review ul");
      if (!review) {
        return;
      }

      const getValue = (selector) => {
        const element = form.querySelector(selector);
        if (!element) {
          return "Not provided";
        }
        if (element.tagName === "SELECT") {
          return element.options[element.selectedIndex] ? element.options[element.selectedIndex].text : "Not provided";
        }
        return element.value ? element.value : "Not provided";
      };

      review.replaceChildren();
      [ ['Applicant', '[name="name"]'], ['Program', '[name="program"]'],
        ['Specialty', '[name="specialty"]'], ['Email', '[name="email"]'],
        ['Phone', '[name="phone_no"]'], ['Teaching Experience', '[name="experience_in_teaching"]'],
        ['Personal Statement', '[name="purpose"]'] ].forEach(function(item) {
          const li = document.createElement('li');
          const label = document.createElement('strong');
          label.textContent = item[0] + ': ';
          li.appendChild(label);
          li.appendChild(document.createTextNode(getValue(item[1])));
          review.appendChild(li);
        });
    }

    function setStep(stepIndex) {
      currentStep = stepIndex;
      builtSteps.forEach(({ pill, panel }, index) => {
        panel.classList.toggle("is-active", index === currentStep);
        pill.classList.toggle("is-active", index === currentStep);
        pill.classList.toggle("is-complete", index < currentStep);
      });

      prevButton.disabled = currentStep === 0;
      nextButton.style.display = currentStep === builtSteps.length - 1 ? "none" : "inline-flex";
      if (submitButtonContainer) {
        submitButtonContainer.style.display = currentStep === builtSteps.length - 1 ? "block" : "none";
      }
      stepCounter.textContent = `Step ${currentStep + 1} of ${builtSteps.length}`;

      if (currentStep === builtSteps.length - 1) {
        updateReview();
      }

      window.scrollTo({ top: form.offsetTop - 20, behavior: "smooth" });
    }

    function markAllStepsComplete() {
      draftReady = false;
      clearTimeout(draftTimer);
      draftQueue.catch(function() {}).then(function() { return draftOperation('readwrite', function(store) { return store.delete(draftKey); }); }).catch(showDraftError);
      builtSteps.forEach(({ pill, panel }) => {
        pill.classList.remove("is-active");
        pill.classList.add("is-complete");
        panel.classList.remove("is-active");
      });
      if (submitButtonContainer) {
        submitButtonContainer.style.display = "block";
      }
      nextButton.style.display = "none";
      prevButton.disabled = true;
      stepCounter.textContent = `Step ${builtSteps.length} of ${builtSteps.length} - Completed`;
    }

    if (submitButtonContainer) {
      submitButtonContainer.style.display = "none";
    }

    prevButton.addEventListener("click", function() {
      if (currentStep > 0) {
        setStep(currentStep - 1);
        scheduleDraft();
      }
    });

    nextButton.addEventListener("click", function() {
      nextButton.disabled = true;
      saveDraft().then(function() {
        if (currentStep < builtSteps.length - 1) setStep(currentStep + 1);
        return saveDraft();
      }).catch(showDraftError).finally(function() { nextButton.disabled = false; });
    });

    form.addEventListener("submit", function(event) {
      const invalidField = getFirstInvalidField();
      if (invalidField) {
        event.preventDefault();
        event.stopPropagation();
        const invalidStep = getStepIndexForField(invalidField);
        setStep(invalidStep);
        invalidField.reportValidity();
        invalidField.focus();
      }
    }, true);

    window.applicationWizardApi = window.applicationWizardApi || {};
    window.applicationWizardApi[form.id] = {
      setStep: setStep,
      markAllStepsComplete: markAllStepsComplete
    };

    setStep(0);
  }

  $(document).ready(function() {
    initializeApplicationWizard();
  });
</script>

<script>
  // function toggleDistinctionDiv() {
  //   var selectElement = document.getElementById("final_prof_obt_mark");
  //   var distinctionDiv = document.getElementById("distinctionDiv");
  //   var distinctionCertInput = document.getElementById('distinction_cert');

  //   if (selectElement.value === "1") {
  //     distinctionDiv.style.display = "block"; // Show the div
  //     distinctionCertInput.setAttribute("required", "required"); // Add the "required" attribute
  //     distinctionCertInput.disabled = false;
  //   } else {
  //     distinctionDiv.style.display = "none"; // Hide the div
  //     distinctionCertInput.removeAttribute("required"); // Remove the "required" attribute
  //     distinctionCertInput.disabled = true;
  //   }
  // }
  function moreThenEightySubjects() {
    var firstDiv = document.getElementById("more_than_eighty_first_div");
    var secondDiv = document.getElementById("more_than_eighty_second_div");
    var thirdDiv = document.getElementById("more_than_eighty_third_div");

    var mtefn = document.getElementById("more_than_eighty_first_name");
    var mtefo = document.getElementById("more_than_eighty_first_obt_mark");
    var mteft = document.getElementById("more_than_eighty_first_total_mark");
    var mtefp = document.getElementById("more_than_eighty_first_percentage");
    var mtesn = document.getElementById("more_than_eighty_second_name");
    var mteso = document.getElementById("more_than_eighty_second_obt_mark");
    var mtest = document.getElementById("more_than_eighty_second_total_mark");
    var mtesp = document.getElementById("more_than_eighty_second_percentage");
    var mtetn = document.getElementById("more_than_eighty_third_name");
    var mteto = document.getElementById("more_than_eighty_third_obt_mark");
    var mtett = document.getElementById("more_than_eighty_third_total_mark");
    var mtetp = document.getElementById("more_than_eighty_third_percentage");

    var moreThenEightyDropdown = document.getElementById("more_than_eighty");


    if (moreThenEightyDropdown.value == "1") {
      mtefn.setAttribute("required", "required");  
      mtefn.disabled = false;
      mtefo.setAttribute("required", "required"); 
      mtefo.disabled = false;
      mteft.setAttribute("required", "required"); 
      mteft.disabled = false;
      mtefp.setAttribute("required", "required"); 
      mtefp.disabled = false;
      firstDiv.style.display = "block";
      mtesn.removeAttribute("required");  
      mtesn.disabled = true;
      mteso.removeAttribute("required"); 
      mteso.disabled = true;
      mtest.removeAttribute("required"); 
      mtest.disabled = true;
      mtesp.removeAttribute("required"); 
      mtesp.disabled = true;
      secondDiv.style.display = "none"; 
      mtetn.removeAttribute("required"); 
      mtetn.disabled = true;
      mteto.removeAttribute("required"); 
      mteto.disabled = true;
      mtett.removeAttribute("required");  
      mtett.disabled = true;
      mtetp.removeAttribute("required"); 
      mtetp.disabled = true;
      thirdDiv.style.display = "none"; 
   
    } 
    else if (moreThenEightyDropdown.value == "2") {
      mtefn.setAttribute("required", "required"); 
      mtefn.disabled = false;
      mtefo.setAttribute("required", "required"); 
      mtefo.disabled = false;
      mteft.setAttribute("required", "required"); 
      mteft.disabled = false;
      mtefp.setAttribute("required", "required"); 
      mtefp.disabled = false;
      firstDiv.style.display = "block"; 
      mtesn.setAttribute("required", "required"); 
      mtesn.disabled = false;
      mteso.setAttribute("required", "required"); 
      mteso.disabled = false;
      mtest.setAttribute("required", "required"); 
      mtest.disabled = false;
      mtesp.setAttribute("required", "required"); 
      mtesp.disabled = false;
      secondDiv.style.display = "block"; 
      mtetn.removeAttribute("required"); 
      mtetn.disabled = true;
      mteto.removeAttribute("required"); 
      mteto.disabled = true;
      mtett.removeAttribute("required"); 
      mtett.disabled = true;
      mtetp.removeAttribute("required");
      mtetp.disabled = true;
      thirdDiv.style.display = "none"; 
    
    } else if (moreThenEightyDropdown.value == "3") {
      mtefn.setAttribute("required", "required"); 
      mtefn.disabled = false;
      mtefo.setAttribute("required", "required"); 
      mtefo.disabled = false;
      mteft.setAttribute("required", "required"); 
      mteft.disabled = false;
      mtefp.setAttribute("required", "required"); 
      mtefp.disabled = false;
      firstDiv.style.display = "block";
      mtesn.setAttribute("required", "required"); 
      mtesn.disabled = false;
      mteso.setAttribute("required", "required"); 
      mteso.disabled = false;
      mtest.setAttribute("required", "required"); 
      mtest.disabled = false;
      mtesp.setAttribute("required", "required"); 
      mtesp.disabled = false; 
      secondDiv.style.display = "block";
      mtetn.setAttribute("required", "required"); 
      mtetn.disabled = false;
      mteto.setAttribute("required", "required"); 
      mteto.disabled = false;
      mtett.setAttribute("required", "required"); 
      mtett.disabled = false;
      mtetp.setAttribute("required", "required"); 
      mtetp.disabled = false;       
      thirdDiv.style.display = "block"; 
    
    } else {
      mtefn.removeAttribute("required"); 
      mtefn.disabled = true;
      mtefo.removeAttribute("required"); 
      mtefo.disabled = true;
      mteft.removeAttribute("required"); 
      mteft.disabled = true;
      mtefp.removeAttribute("required");
      mtefp.disabled = true;
      firstDiv.style.display = "none";
      mtesn.removeAttribute("required"); 
      mtesn.disabled = true;
      mteso.removeAttribute("required"); 
      mteso.disabled = true;
      mtest.removeAttribute("required"); 
      mtest.disabled = true;
      mtesp.removeAttribute("required");
      mtesp.disabled = true; 
      secondDiv.style.display = "none";
      mtetn.removeAttribute("required"); 
      mtetn.disabled = true;
      mteto.removeAttribute("required"); 
      mteto.disabled = true;
      mtett.removeAttribute("required"); 
      mtett.disabled = true;
      mtetp.removeAttribute("required");
      mtetp.disabled = true; 
      thirdDiv.style.display = "none"; 

    }
  }
  
  // const finalProfPosition = document.getElementById("final_prof_position");
  // const finalProfCertDiv = document.getElementById("final_prof_position_div");
  // const finalProfPositionFile = document.getElementById("final_prof_position_cert");

  // finalProfPosition.addEventListener("change", function() {
  //   if (this.value === "0" || this.value.toLowerCase() === "no") {
  //     finalProfCertDiv.style.display = "none";
  //     finalProfPositionFile.removeAttribute("required"); // Remove the "required" attribute
  //     finalProfPositionFile.disabled = true;
  //   } else {
  //     finalProfCertDiv.style.display = "block";
  //     finalProfPositionFile.setAttribute("required", "required"); // Add the "required" attribute
  //     finalProfPositionFile.disabled = false;
  //   }
  // });
  // const thirdProfPosition = document.getElementById("third_prof_position");
  // const thirdProfCertDiv = document.getElementById("third_prof_position_div");
  // const thirdProfPositionFile = document.getElementById("third_prof_position_cert");

  // thirdProfPosition.addEventListener("change", function() {
  //   if (this.value === "0" || this.value.toLowerCase() === "no") {
  //     thirdProfCertDiv.style.display = "none";
  //     thirdProfPositionFile.removeAttribute("required"); // Remove the "required" attribute
  //     thirdProfPositionFile.disabled = true;
  //   } else {
  //     thirdProfCertDiv.style.display = "block";
  //     thirdProfPositionFile.setAttribute("required", "required"); // Add the "required" attribute
  //     thirdProfPositionFile.disabled = false;
  //   }
  // });
  // const secondProfPosition = document.getElementById("second_prof_position");
  // const secondProfCertDiv = document.getElementById("second_prof_position_div");
  // const secondProfPositionFile = document.getElementById("second_prof_position_cert");
  // secondProfPosition.addEventListener("change", function() {
  //   if (this.value === "0" || this.value.toLowerCase() === "no") {
  //     secondProfCertDiv.style.display = "none";
  //     secondProfPositionFile.removeAttribute("required"); // Remove the "required" attribute
  //     secondProfPositionFile.disabled = true;
  //   } else {
  //     secondProfCertDiv.style.display = "block";
  //     secondProfPositionFile.setAttribute("required", "required"); // Add the "required" attribute
  //     secondProfPositionFile.disabled = false;
  //   }
  // });
  // const firstProfPosition = document.getElementById("first_prof_position");
  // const firstProfCertDiv = document.getElementById("first_prof_position_div");
  // const firstProfPositionFile = document.getElementById("first_prof_position_cert");
  // firstProfPosition.addEventListener("change", function() {
  //   if (this.value === "0" || this.value.toLowerCase() === "no") {
  //     firstProfCertDiv.style.display = "none";
  //     firstProfPositionFile.removeAttribute("required"); // Remove the "required" attribute
  //     firstProfPositionFile.disabled = true;
  //   } else {
  //     firstProfCertDiv.style.display = "block";
  //     firstProfPositionFile.setAttribute("required", "required"); // Add the "required" attribute
  //     firstProfPositionFile.disabled = false;
  //   }
  // });


//for publications

  const noOfPaperDropdown = document.getElementById("no_of_paper");
    const noOfNonImpactPaperDropdown = document.getElementById("no_of_non_impact_paper");
    const noOfPaperLinkOneDiv = document.getElementById("no_of_paper_link_one_div");
    const noOfPaperLinkTwoDiv = document.getElementById("no_of_paper_link_two_div");
    const noOfPaperFileOneDiv = document.getElementById("no_of_paper_file_one_div");
    const noOfPaperFileTwoDiv = document.getElementById("no_of_paper_file_two_div");
    const noOfPaperFileOne = document.getElementById("no_of_paper_file_one");
    const noOfPaperFileTwo = document.getElementById("no_of_paper_file_two");
   
    const noOfNonImpactPaperLinkOneDiv = document.getElementById("no_of_non_impact_paper_link_one_div");
    const noOfNonImpactPaperLinkTwoDiv = document.getElementById("no_of_non_impact_paper_link_two_div");
    const noOfNonImpactPaperFileOneDiv = document.getElementById("no_of_non_impact_paper_file_one_div");
    const noOfNonImpactPaperFileTwoDiv = document.getElementById("no_of_non_impact_paper_file_two_div");
    const noOfNonImpactPaperFileOne = document.getElementById("no_of_non_impact_paper_file_one");
    const noOfNonImpactPaperFileTwo = document.getElementById("no_of_non_impact_paper_file_two");

    function togglePublicationsDiv() {
      const selectedValue = noOfPaperDropdown.value;
        if (selectedValue == "1") {
          
            noOfPaperFileOneDiv.style.display = "block";
            if (shouldRequireApplicationFile("no_of_paper_file_one")) {
              noOfPaperFileOne.setAttribute("required", "required");
            } else {
              noOfPaperFileOne.removeAttribute("required");
            }
            noOfPaperFileOne.disabled = false;
            noOfPaperFileTwoDiv.style.display = "none";
            noOfPaperFileTwo.removeAttribute("required"); // Remove the "required" attribute
            noOfPaperFileTwo.disabled = true;

            noOfPaperLinkOneDiv.style.display = "block";
            noOfPaperLinkTwoDiv.style.display = "none";
        } else if (selectedValue == "2") {
         
            noOfPaperLinkOneDiv.style.display = "block";
            if (shouldRequireApplicationFile("no_of_paper_file_one")) {
              noOfPaperFileOne.setAttribute("required", "required");
            } else {
              noOfPaperFileOne.removeAttribute("required");
            }
            noOfPaperFileOne.disabled = false;
            noOfPaperLinkTwoDiv.style.display = "block";
            if (shouldRequireApplicationFile("no_of_paper_file_two")) {
              noOfPaperFileTwo.setAttribute("required", "required");
            } else {
              noOfPaperFileTwo.removeAttribute("required");
            }
            noOfPaperFileTwo.disabled = false;
            
            noOfPaperFileOneDiv.style.display = "block";
            noOfPaperFileTwoDiv.style.display = "block";
        }
        else {
         
            noOfPaperFileOneDiv.style.display = "none";
            noOfPaperFileOne.removeAttribute("required"); // Remove the "required" attribute
            noOfPaperFileOne.disabled = true;
            noOfPaperFileTwoDiv.style.display = "none";
            noOfPaperFileTwo.removeAttribute("required"); // Remove the "required" attribute
            noOfPaperFileTwo.disabled = true;

            noOfPaperLinkOneDiv.style.display = "none";
            noOfPaperLinkTwoDiv.style.display = "none";
        } 
    }

    function togglePublicationsInterDiv() {
      const selectedValue = noOfNonImpactPaperDropdown.value;
       if (selectedValue == "1") {


        noOfNonImpactPaperLinkOneDiv.style.display = "block";
        noOfNonImpactPaperLinkTwoDiv.style.display = "none";

        noOfNonImpactPaperFileOneDiv.style.display = "block";
        if (shouldRequireApplicationFile("no_of_non_impact_paper_file_one")) {
          noOfNonImpactPaperFileOne.setAttribute("required", "required");
        } else {
          noOfNonImpactPaperFileOne.removeAttribute("required");
        }
        noOfNonImpactPaperFileOne.disabled = false;
        noOfNonImpactPaperFileTwoDiv.style.display = "none";
        noOfNonImpactPaperFileTwo.removeAttribute("required"); // Remove the "required" attribute
        noOfNonImpactPaperFileTwo.disabled = true;
        } else if (selectedValue == "2") {
       
          noOfNonImpactPaperLinkOneDiv.style.display = "block";
          noOfNonImpactPaperLinkTwoDiv.style.display = "block";

          noOfNonImpactPaperFileOneDiv.style.display = "block";
          if (shouldRequireApplicationFile("no_of_non_impact_paper_file_one")) {
            noOfNonImpactPaperFileOne.setAttribute("required", "required");
          } else {
            noOfNonImpactPaperFileOne.removeAttribute("required");
          }
          noOfNonImpactPaperFileOne.disabled = false;
          noOfNonImpactPaperFileTwoDiv.style.display = "block";
          if (shouldRequireApplicationFile("no_of_non_impact_paper_file_two")) {
            noOfNonImpactPaperFileTwo.setAttribute("required", "required");
          } else {
            noOfNonImpactPaperFileTwo.removeAttribute("required");
          }
          noOfNonImpactPaperFileTwo.disabled = false;
        }
        else
        {
         
          noOfNonImpactPaperLinkOneDiv.style.display = "none";
          noOfNonImpactPaperLinkTwoDiv.style.display = "none";
         
          noOfNonImpactPaperFileOneDiv.style.display = "none";
          noOfNonImpactPaperFileOne.removeAttribute("required"); // Remove the "required" attribute
          noOfNonImpactPaperFileOne.disabled = true;
          noOfNonImpactPaperFileTwoDiv.style.display = "none";
          noOfNonImpactPaperFileTwo.removeAttribute("required"); // Remove the "required" attribute
          noOfNonImpactPaperFileTwo.disabled = true;
        
        }
      
    }

    function firstProfAttemptChange() {
        const firstProfAttemptCheckbox = document.getElementById("first_prof_attempt");
        const firstProfAttemptDiv = document.getElementById("first_prof_attempt_div");
        const firstProfAttemptFileInput = document.getElementById("first_prof_attempt_cert");

        if (firstProfAttemptCheckbox.checked) {
            firstProfAttemptDiv.style.display = "block";
            if (shouldRequireApplicationFile("first_prof_attempt_cert")) {
              firstProfAttemptFileInput.setAttribute("required", "required");
            } else {
              firstProfAttemptFileInput.removeAttribute("required");
            }
            firstProfAttemptFileInput.disabled = false;
        } else {
            firstProfAttemptDiv.style.display = "none";
            firstProfAttemptFileInput.removeAttribute("required"); // Remove the "required" attribute
            firstProfAttemptFileInput.disabled = true;
        }
    }
    function secondProfAttemptChange() {
        const secondProfAttemptCheckbox = document.getElementById("second_prof_attempt");
        const secondProfAttemptDiv = document.getElementById("second_prof_attempt_div");
        const secondProfAttemptFileInput = document.getElementById("second_prof_attempt_cert");


        if (secondProfAttemptCheckbox.checked) {
          secondProfAttemptDiv.style.display = "block";
          if (shouldRequireApplicationFile("second_prof_attempt_cert")) {
            secondProfAttemptFileInput.setAttribute("required", "required");
          } else {
            secondProfAttemptFileInput.removeAttribute("required");
          }
          secondProfAttemptFileInput.disabled = false;
        } else {
          secondProfAttemptDiv.style.display = "none";
          secondProfAttemptFileInput.removeAttribute("required"); // Remove the "required" attribute
          secondProfAttemptFileInput.disabled = true;
        }
    }
    function thirdProfAttemptChange() {
        const thirdProfAttemptCheckbox = document.getElementById("third_prof_attempt");
        const thirdProfAttemptDiv = document.getElementById("third_prof_attempt_div");
        const thirdProfAttemptFileInput = document.getElementById("third_prof_attempt_cert");

        if (thirdProfAttemptCheckbox.checked) {
          thirdProfAttemptDiv.style.display = "block";
          if (shouldRequireApplicationFile("third_prof_attempt_cert")) {
            thirdProfAttemptFileInput.setAttribute("required", "required");
          } else {
            thirdProfAttemptFileInput.removeAttribute("required");
          }
          thirdProfAttemptFileInput.disabled = false;
        } else {
          thirdProfAttemptDiv.style.display = "none";
          thirdProfAttemptFileInput.removeAttribute("required");
          thirdProfAttemptFileInput.disabled = true;
        }
    }
    function fourthProfAttemptChange() {
        const fourthProfAttemptCheckbox = document.getElementById("fourth_prof_attempt");
        const fourthProfAttemptDiv = document.getElementById("fourth_prof_attempt_div");
        const fourthProfAttemptFileInput = document.getElementById("fourth_prof_attempt_cert");

        if (fourthProfAttemptCheckbox.checked) {
          fourthProfAttemptDiv.style.display = "block";
          if (shouldRequireApplicationFile("fourth_prof_attempt_cert")) {
            fourthProfAttemptFileInput.setAttribute("required", "required");
          } else {
            fourthProfAttemptFileInput.removeAttribute("required");
          }
          fourthProfAttemptFileInput.disabled = false;
        } else {
          fourthProfAttemptDiv.style.display = "none";
          fourthProfAttemptFileInput.removeAttribute("required");
          fourthProfAttemptFileInput.disabled = true;
        }
    }

    document.getElementById('bds_dmc_input').addEventListener('change', function (event) {
        if (this.files.length > 4) {
            alert('You can only select up to 4 files.');
            event.preventDefault();
            this.value = ''; // Clear the selected files
        }
    });
    document.getElementById('cnic_file').addEventListener('change', function (event) {
        if (this.files.length > 2) {
            alert('You can only select up to 2 files.');
            event.preventDefault();
            this.value = ''; // Clear the selected files
        }
    });
    // document.getElementById('additional_distinction_cert').addEventListener('change', function (event) {
      
    //   const total_distinction = document.getElementById("total_distinction").value;
    //     if (this.files.length > total_distinction) {
    //         alert('You can only select up to '+total_distinction+' files.');
    //         event.preventDefault();
    //         this.value = ''; // Clear the selected files
    //     }
    // });
    // noOfNonImpactPaperDropdown.addEventListener("change", function () {
       
    // });
</script>

<script>
  function calculatePercentage(obtainedInputId, totalInputId, percentageInputId) {
  const obtainedInput = document.getElementById(obtainedInputId);
  const totalInput = document.getElementById(totalInputId);
  const percentageInput = document.getElementById(percentageInputId);

  obtainedInput.addEventListener("input", updatePercentage);
  totalInput.addEventListener("input", updatePercentage);

  function updatePercentage() {
    const obtainedMarks = parseFloat(obtainedInput.value);
    const totalMarks = parseFloat(totalInput.value);

    if (obtainedInput.value !== '' && totalInput.value !== '') {
      const invalidTotal = !Number.isFinite(totalMarks) || totalMarks <= 0;
      const invalidObtained = !Number.isFinite(obtainedMarks) || obtainedMarks < 0 || obtainedMarks > totalMarks;
      totalInput.setCustomValidity(invalidTotal ? 'Total marks must be greater than zero.' : '');
      obtainedInput.setCustomValidity(invalidObtained ? 'Obtained marks cannot exceed total marks.' : '');
      percentageInput.value = invalidTotal || invalidObtained ? '' : ((obtainedMarks / totalMarks) * 100).toFixed(2) + "%";
    } else {
      totalInput.setCustomValidity('');
      obtainedInput.setCustomValidity('');
      percentageInput.value = ''; // Clear the percentage input if any of the inputs are empty
    }
  }
}


calculatePercentage("specialty_obt_mark", "specialty_total_mark", "specialty_percentage");
calculatePercentage("fourth_obt_mark", "fourth_total_mark", "fourth_percentage");
calculatePercentage("third_prof_obt_mark", "third_prof_total_mark", "third_prof_percentage");
calculatePercentage("second_prof_obt_mark", "second_prof_total_mark", "second_prof_percentage");
calculatePercentage("first_prof_obt_mark", "first_prof_total_mark", "first_prof_percentage");
calculatePercentage("more_than_eighty_first_obt_mark", "more_than_eighty_first_total_mark", "more_than_eighty_first_percentage");
calculatePercentage("more_than_eighty_second_obt_mark", "more_than_eighty_second_total_mark", "more_than_eighty_second_percentage");
calculatePercentage("more_than_eighty_third_obt_mark", "more_than_eighty_third_total_mark", "more_than_eighty_third_percentage");
</script>

<!-- <script>
  
$(document).ready(function() {
  $("#document-block").hide();
  $("#submit_button").hide();
  // Click event handler for the next_button
  $("#next_button").click(function() {
    const form = document.getElementById("bds-application_form");
    form.reportValidity();

    if (form.checkValidity()) {
      // The form is valid, continue with your next action
      $("#document-block").show();
      $("#submit_button").show();
      $("#next_button").hide();
    }
  });
  
});
</script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.maskedinput/1.4.1/jquery.maskedinput.min.js"></script>


<script>
$(document).ready(function() {
    populateExistingApplicationData();
    $(".cnic_bds").mask("99999-9999999-9");
    $(".phone_no_bds").mask("9999-9999999");
    moreThenEightySubjects();
    togglePublicationsDiv();
    togglePublicationsInterDiv();
    firstProfAttemptChange();
    secondProfAttemptChange();
    thirdProfAttemptChange();
    fourthProfAttemptChange();
    setTimeout(populateExistingApplicationData, 150);
});
</script>
