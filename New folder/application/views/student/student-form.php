 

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
                          <i class="fa fa-check"></i><span> Process Application </span> 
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
                  <p style="color:red;"> Please add your information carefully, you will not be able to resubmit the form.</p>
                  <form id="bds-application_form" method="post" action="<?= base_url('Students/save_bds_form'); ?>" class="general-form" enctype="multipart/form-data">

                  <div class="row">
                  <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12"> 
                  <div class="form-group"> 
                    <label>Program</label> 
                    <select required="required" class="form-control select2 program_name dropdown" name="program" id="program">
                      <!-- <option value="">Select</option>-->
                      <option value="bds">BDS</option>
                    </select>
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
                            <option value="Oral & Maxillofacial Surgery">Oral & Maxillofacial Surgery</option>
                             <option value="Prosthodontics">Prosthodontics</option>
                            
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

             

                      <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12"> 
                        <div class="form-group"> 
                          <label>Qualification BDS Total Marks</label> 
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
                 
                       <div class="col-md-12"><div class="row"><h5> Publications in</h5></div></div>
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
                              </div>
                              <div id="no_of_paper_file_two_div">
                                <label>PM&DC recognized Journal Hard Copies - 2 (only PDF,Word and image file allowed)</label>
                                <input  required="required"  type="file" name="no_of_paper_file_two" id="no_of_paper_file_two" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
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
                              </div>
                              <div id="no_of_non_impact_paper_file_two_div">
                                <label>Proof of presentation - 2 (only PDF,Word and image file allowed)</label>
                                <input  required="required"  type="file" name="no_of_non_impact_paper_file_two" id="no_of_non_impact_paper_file_two" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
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
                            <h5> Personal Statement </h5>
                          </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                          <div class="form-group">
                            <label></label>
                            <Textarea required="required" type="text" name="purpose" class="purpose form-control text" placeholder="Add any other information that may help your application."></TextArea>
                          </div>
                        </div>
                
                      
                        <div class="col-md-12"><div class="row"><h5> Documents</h5></div></div>
                        <div class="row">
                      
                          <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                  
                            <div class="form-group">
                              <label>Updated CV (only PDF,Word and image file allowed)</label>
                              <input required="required" type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                            </div>
                          </div>
                          <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="form-group">
                              <label>CNIC (Front & Back) (Select multiple Upto 2) (only PDF,Word and image file allowed)</label>
                              <input required="required" type="file" multiple name="cnic_file[]" id="cnic_file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                            </div>
                          </div>
                          <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="form-group">
                              <label>All Detailed Marks Certificates of BDS (Select multiple Upto 4) (only PDF,Word and image file allowed)</label>
                              <input required="required" type="file" multiple name="bds_dmc_input[]" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" id="bds_dmc_input"> 
                            </div>
                          </div>
                          
                          <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="form-group">
                              <label>House Job Certificate (only PDF,Word and image file allowed)</label>
                              <input required="required" type="file" name="house_job_certificate" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                            </div>
                          </div>

                          
                          <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="form-group">
                              <label> MBBS/BDS Degree (only PDF,Word and image file allowed)</label>
                              <input required="required" type="file"  name="bds_degree" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" > 
                            </div>
                          </div>
                          

                          <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="form-group">
                              <label>PMDC/PMC Permanent Registration Certificate (only PDF,Word and image file allowed)</label>
                              <input required="required" type="file" name="pmc_permanent_registration_certificate" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                            </div>
                          </div>

                          <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="form-group">
                              <label>FCPS Part I Result (only PDF,Word and image file allowed)</label>
                              <input required="required" type="file" name="fcps_part_i_result" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                            </div>
                          </div>

                          <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="form-group">
                              <label>Experience Certificate (If working) (only PDF,Word and image file allowed)</label>
                              <input required="required" type="file" name="experience_certificate" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                            </div>
                          </div>

                          <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="form-group">
                              <label>Proof of Admission Fee Payment (only PDF,Word and image file allowed)</label>
                              <input  required="required" type="file" name="addmission_fee_payment" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"> 
                            </div>
                          </div>
                        </div>

                       
                      </div>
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
            noOfPaperFileOne.setAttribute("required", "required"); // Add the "required" attribute
            noOfPaperFileOne.disabled = false;
            noOfPaperFileTwoDiv.style.display = "none";
            noOfPaperFileTwo.removeAttribute("required"); // Remove the "required" attribute
            noOfPaperFileTwo.disabled = true;

            noOfPaperLinkOneDiv.style.display = "block";
            noOfPaperLinkTwoDiv.style.display = "none";
        } else if (selectedValue == "2") {
         
            noOfPaperLinkOneDiv.style.display = "block";
            noOfPaperFileOne.setAttribute("required", "required"); // Add the "required" attribute
            noOfPaperFileOne.disabled = false;
            noOfPaperLinkTwoDiv.style.display = "block";
            noOfPaperFileTwo.setAttribute("required", "required"); // Add the "required" attribute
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
        noOfNonImpactPaperFileOne.setAttribute("required", "required"); // Add the "required" attribute
        noOfNonImpactPaperFileOne.disabled = false;
        noOfNonImpactPaperFileTwoDiv.style.display = "none";
        noOfNonImpactPaperFileTwo.removeAttribute("required"); // Remove the "required" attribute
        noOfNonImpactPaperFileTwo.disabled = true;
        } else if (selectedValue == "2") {
       
          noOfNonImpactPaperLinkOneDiv.style.display = "block";
          noOfNonImpactPaperLinkTwoDiv.style.display = "block";

          noOfNonImpactPaperFileOneDiv.style.display = "block";
          noOfNonImpactPaperFileOne.setAttribute("required", "required"); // Add the "required" attribute
          noOfNonImpactPaperFileOne.disabled = false;
          noOfNonImpactPaperFileTwoDiv.style.display = "block";
          noOfNonImpactPaperFileTwo.setAttribute("required", "required"); // Add the "required" attribute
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
            firstProfAttemptFileInput.setAttribute("required", "required");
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
          secondProfAttemptFileInput.setAttribute("required", "required");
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
          thirdProfAttemptFileInput.setAttribute("required", "required");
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
          fourthProfAttemptFileInput.setAttribute("required", "required");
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
    const obtainedMarks = parseFloat(obtainedInput.value) || 0;
    const totalMarks = parseFloat(totalInput.value) || 1; // Prevent division by zero

    if (obtainedInput.value !== '' && totalInput.value !== '') {
      const percentage = (obtainedMarks / totalMarks) * 100;
      percentageInput.value = percentage.toFixed(2) + "%";
    } else {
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
    $(".cnic_bds").mask("99999-9999999-9");
    $(".phone_no_bds").mask("9999-9999999");
});
</script>

