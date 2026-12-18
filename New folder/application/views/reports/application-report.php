<?php
    
	$app_id = $this->uri->segment(3);
		if($app_id > 0)
		{
			$user_rec = $this->Admin_modal->get_fcps_bds_applicant($app_id);
			if($user_rec->num_rows() > 0)
			{
				$user_data = $user_rec->result_array();
				$user_data = $user_data[0];

				$img_src = "";
				$user_img = "assets/backend/images/default-user.png";
				if(!is_null($user_data['two_photographs_attested']) && $user_data['two_photographs_attested'] != "")
				{
				 	$user_img = ASSETS."application-documents/".$user_data['two_photographs_attested'];
				 	$img_src = "assets/application-documents/".$user_data['two_photographs_attested'];
				}
				 
				if(!file_exists($img_src))
                {
                   $user_img = ADMIN_ASSETS."/images/default-user.png";
                }
                
                $teaching_experience_options = [
                    "0" => "No Experience",
                    "1" => "1 Year",
                    "2" => "2 Years",
                    "3" => "3 Years",
                    "4" => "3+ Years",
                ];
              
				$graduate_from_options = [
					"iod-cmh-lmc" => "IOD CMH LMC",
					"nums" => "NUMS Graduate",
					"other-college" => "Other College",
				];
            }
        }	
 ?>

<!DOCTYPE html>
<html><head>
	<title>Applicant Information</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<style type="text/css">
		body{
		    font-family: "Montserrat","Helvetica Neue",Arial,sans-serif;
		    -moz-osx-font-smoothing: grayscale;
		    -webkit-font-smoothing: antialiased;
		    width: 900px;
		    margin: 0 auto;
		}
		.page-header {
			min-height: 160px;
			position: relative;
    		padding: 50px 25px;
    		background: #ffffff;
		}
		.container {
		    max-width: 90%;
    		margin: 0 auto;
    		position: relative;
		}
		.cc-profile-image img {
			position: relative;
			border-radius: 50%;
			height: 150px;
			width: 150px;
			padding: 0;
			margin: 0;
			border: 15px solid #24bdd7;
			z-index: 9999;
			-webkit-transition: all .3s ease-out;
			transition: all .3s ease-out;
		}
		.cc-profile-image {
			position: relative;
			margin-left: 40px;
		    float: left;
		}
		.self {
			position: relative;
		    float: right;
		    padding-top: 11px;
		    margin-right: 40px;
		    margin-bottom: 15px;
		    text-align: right;
		    color: #433f3f;
		}
		h1 {
		    font-size: 42px;
		    margin-left: 10px;
		    margin-bottom: 3px;
		    clear: both;
		}
		h2 {

		    font-size: 30px;
		    margin-bottom: 2px;
		    clear: both;
		    margin-left: -3.5%;
		}
		hr{
			margin-top: 0;
    		margin-bottom: 20px;
    		margin-left: -5.5%;
    		margin-right: -5.5%;
    		border:0.5px solid #9a9a9a;

		}
		.info-bar{
			position: relative;
			text-align: center;
			width: 100%;
		    background: #1cb7e3;
    		float: left;
		}
		.info-bar ul li {
		    background-repeat: no-repeat;
		    /*padding-left: 26px;*/
		    background-position: 0 .1em;
		    height: 25px;
		    display: inline-block;
		    margin-top: -2px;
		    text-align: center;
		    margin-right: 30px;		    
		    font-size: 14px;
		    color: white;
		    font-weight: 600;
		}
		.info-bar ul li.ad {
		    background-image: url(icn-ad.gif);
		}
		.info-bar ul li.mail {
		    background-image: url(icn-mail.gif);
		}
		.info-bar ul li.tel {
		    background-image: url(icn-tel.gif);
		}
		.main-content{
			position: relative;
    		display: block;
    		margin-top: 100px;
		}
		table {
			width: 100%;
		}
		table {
			  border-collapse: collapse;
			}
		table,th, td {
			border: 1px solid #9a9a9a;
		}
		tr:nth-child(even) {background-color: #f2f2f2;}
		th {
			width: 170px;
			text-align: left;
		}
		.wrapper{
			/*width: 80%;
			margin: 0 auto;*/
			margin-bottom: 50px;
			padding-bottom: 30px;
			border: 1px solid #000;
			/*margin-left:5px;*/
		}
	</style>
</head>
<body>
	<div class="wrapper">
		<div class="page-header">
			<div class="container">
				<div class="cc-profile-image">
					<a href="#"><img src="<?php if (isset($user_img)) { echo $user_img; } else { echo ADMINASSETS .'img/default-user.jpg'; }?>" alt="Image"></a>
				</div>
				<div class="self">
		            <h1 class="name"><?php if(isset($user_data['name'])){ echo $user_data['name'];}else{echo 'N/A';} ?><br /></h1>
		               <span style="font-size: 20px;"><?php if(isset($user_data['cnic'])){ echo $user_data['cnic'];}else{echo 'N/A';}?></span> 
					   <br />
					   <span style="font-size: 20px;"><?php if(isset($user_data['specialty'])){ echo $user_data['specialty'];}?></span> 
		          </div>        
			</div>
		</div>
		<div class="info-bar">
		    <div class="">
				<ul>            
		          <li class="ad"><?php if(isset($user_data['phone_no'])){ echo $user_data['phone_no'];}else{echo 'N/A';}?></li>
		          <li class="mail"><?php if(isset($user_data['email'])){ echo $user_data['email'];}else{echo 'N/A';}?></li>
		          <li class="tel"><?php if(isset($user_data['program'])){ echo $user_data['program'];}else{echo 'N/A';}?></li>
		        </ul>
		    </div>
		</div>
		<div class="container">
			<div class="main-content">
				<div class="heading">
					<h2> Information </h2><hr>
				</div>
				<div style="text-align: center;">
				<table>
                <?php
                if($user_data['program'] == 'mbbs'){
                    ?>
					<tr>
                        <th>Fifth Prof Obtained Marks / Total Marks</th>
						<td><?php echo $user_data['fifth_obt_mark'] .' / '. $user_data['fifth_total_mark'] ?></td>
						<th>Fifth Prof Passed in First Attempt</th>
						<td><?php echo (!empty($user_data['fifth_prof_attempt']) && $user_data['fifth_prof_attempt'] == 'on' ? 'YES' : 'NO') ?></td>
						
					</tr>
                    <?php
                }
                ?>
					<tr>
                        <th>Fourth Prof Obtained Marks / Total Marks</th>
						<td><?php echo $user_data['fourth_obt_mark'] .' / '. $user_data['fourth_total_mark'] ?></td>
						<th>Fourth Prof Passed in First Attempt</th>
						<td><?php echo (!empty($user_data['fourth_prof_attempt']) && $user_data['fourth_prof_attempt'] == 'on' ? 'YES' : 'NO') ?></td>
						
					</tr>
					
					<tr>
                        <th>Third Prof Obtained Marks / Total Marks</th>
						<td><?php echo $user_data['third_prof_obt_mark'] .' / '. $user_data['third_prof_total_mark'] ?></td>
                        <th>Third Prof Passed in First Attempt</th>
						<td><?php echo (!empty($user_data['third_prof_attempt']) && $user_data['third_prof_attempt'] == 'on' ? 'YES' : 'NO') ?></td>
						
					</tr>

                    <tr>
						
						<th>Second Prof Obtained Marks / Total Marks</th>
						<td><?php echo $user_data['second_prof_obt_mark'] .' / '. $user_data['second_prof_total_mark'] ?></td>
                        <th>Second Prof Passed in First Attempt</th>
						<td><?php echo (!empty($user_data['second_prof_attempt']) && $user_data['second_prof_attempt'] == 'on' ? 'YES' : 'NO') ?></td>
						
					</tr>
					
					<tr>
						
						<th>First Prof Obtained Marks / Total Marks</th>
						<td><?php echo $user_data['first_prof_obt_mark'] .' / '. $user_data['first_prof_total_mark'] ?></td>
                        <th>First Prof Passed in First Attempt</th>
						<td><?php echo (!empty($user_data['first_prof_attempt']) && $user_data['first_prof_attempt'] == 'on' ? 'YES' : 'NO') ?></td>
					</tr>
				<?php
                if($user_data['program'] == 'mbbs'){
                ?>
                	<tr>
						<th>Percentage of Fifth Prof Exam</th>
						<td><?php echo $user_data['fifth_percentage']?></td>
						<th>Percentage of Third Prof Exam</th>
						<td><?php echo $user_data['third_prof_percentage']?></td>
					</tr>
                <?php
                }
                ?>
					<tr>
						<th>Percentage of Fourth Prof Exam</th>
						<td><?php echo $user_data['fourth_percentage']?></td>
						<th>Percentage of Third Prof Exam</th>
						<td><?php echo $user_data['third_prof_percentage']?></td>
					</tr>
					<tr>
						<th>Percentage of Second Prof Exam</th>
						<td><?php echo $user_data['second_prof_percentage']?></td>
						<th>Percentage of First Prof Exam</th>
						<td><?php echo $user_data['first_prof_percentage']?></td>
					</tr>
                      <tr>
						
						<th>Other Subjects More than 80% (Count: <?php echo $user_data['more_than_eighty']; ?>)</th>
						<td>
							<?php
							$subjects = [];

							if (!empty($user_data['more_than_eighty_first_name'])) {
								$subjects[] = $user_data['more_than_eighty_first_name'] . ' (' . $user_data['more_than_eighty_first_percentage'] . ')';
							}

							if (!empty($user_data['more_than_eighty_second_name'])) {
								$subjects[] = $user_data['more_than_eighty_second_name'] . ' (' . $user_data['more_than_eighty_second_percentage'] . ')';
							}

							if (!empty($user_data['more_than_eighty_third_name'])) {
								$subjects[] = $user_data['more_than_eighty_third_name'] . ' (' . $user_data['more_than_eighty_third_percentage'] . ')';
							}
							if(count($subjects)>0){
								echo implode(', ', $subjects);
							} else {
								echo '0';
							}
							?>
						</td>
                        <th>Marks in Relevant Subject Obtained Marks / Total Marks</th>
						<td colspan="3"><?php echo $user_data['specialty_obt_mark'] .' / '. $user_data['specialty_total_mark'] ?></td>
					</tr>
						
					<tr>
						<th style='color: #0890b7'>All Prof Attempt and Exam Marks </th>
						<td style='color: #0890b7'>
							<?php
                                $fifth_prof_attempt = 0;
								$fourth_prof_attempt = 0; 
								$third_prof_attempt = 0; 
								$second_prof_attempt = 0; 
								$first_prof_attempt = 0; 
								$total_prof_attempt_marks = 0;
								if(isset($user_data['fifth_prof_attempt']) && $user_data['fifth_prof_attempt'] == 'on'){
									$fifth_prof_attempt = 1; 
								}
                                if(isset($user_data['fourth_prof_attempt']) && $user_data['fourth_prof_attempt'] == 'on'){
									$fourth_prof_attempt = 1; 
								}
								if(isset($user_data['third_prof_attempt']) && $user_data['third_prof_attempt'] == 'on'){
									$third_prof_attempt = 1; 
								}
								if(isset($user_data['second_prof_attempt']) && $user_data['second_prof_attempt'] == 'on'){
									$second_prof_attempt = 1; 
								}
								if(isset($user_data['first_prof_attempt']) && $user_data['first_prof_attempt'] == 'on'){
									$first_prof_attempt = 1; 
								}
                                if($user_data['program'] == 'mbbs'){
								$total_prof_attempt_marks = $fifth_prof_attempt + $fourth_prof_attempt + $third_prof_attempt + $second_prof_attempt + $first_prof_attempt;
                                }else{
								$total_prof_attempt_marks = $fourth_prof_attempt + $third_prof_attempt + $second_prof_attempt + $first_prof_attempt;
                                }
                                $fifth_prof_percentage = 0;
								$fourth_prof_percentage = 0;
								$third_prof_percentage = 0;
								$second_prof_percentage = 0;
								$first_prof_percentage = 0;
                                if (isset($user_data['fifth_percentage']) && $user_data['fifth_percentage'] !== '') {
									$percentage = floatval($user_data['fifth_percentage']); // Convert to a float

									if ($percentage < 65) {
										$fifth_prof_percentage = 0;
									} elseif ($percentage >= 65 && $percentage < 75) {
										$fifth_prof_percentage = 1;
									} elseif ($percentage >= 75 && $percentage < 80) {
										$fifth_prof_percentage = 2;
									} else {
										$fifth_prof_percentage = 3;
									}
								}
								if (isset($user_data['fourth_percentage']) && $user_data['fourth_percentage'] !== '') {
									$percentage = floatval($user_data['fourth_percentage']); // Convert to a float

									if ($percentage < 65) {
										$fourth_prof_percentage = 0;
									} elseif ($percentage >= 65 && $percentage < 75) {
										$fourth_prof_percentage = 1;
									} elseif ($percentage >= 75 && $percentage < 80) {
										$fourth_prof_percentage = 2;
									} else {
										$fourth_prof_percentage = 3;
									}
								}
								if (isset($user_data['third_prof_percentage']) && $user_data['third_prof_percentage'] !== '') {
									$percentage = floatval($user_data['third_prof_percentage']); // Convert to a float

									if ($percentage < 65) {
										$third_prof_percentage = 0;
									} elseif ($percentage >= 65 && $percentage < 75) {
										$third_prof_percentage = 1;
									} elseif ($percentage >= 75 && $percentage < 80) {
										$third_prof_percentage = 2;
									} else {
										$third_prof_percentage = 3;
									}
								}
								if (isset($user_data['second_prof_percentage']) && $user_data['second_prof_percentage'] !== '') {
									$percentage = floatval($user_data['second_prof_percentage']); // Convert to a float

									if ($percentage < 65) {
										$second_prof_percentage = 0;
									} elseif ($percentage >= 65 && $percentage < 75) {
										$second_prof_percentage = 1;
									} elseif ($percentage >= 75 && $percentage < 80) {
										$second_prof_percentage = 2;
									} else {
										$second_prof_percentage = 3;
									}
								}
								if (isset($user_data['first_prof_percentage']) && $user_data['first_prof_percentage'] !== '') {
									$percentage = floatval($user_data['first_prof_percentage']); // Convert to a float

									if ($percentage < 65) {
										$first_prof_percentage = 0;
									} elseif ($percentage >= 65 && $percentage < 75) {
										$first_prof_percentage = 1;
									} elseif ($percentage >= 75 && $percentage < 80) {
										$first_prof_percentage = 2;
									} else {
										$first_prof_percentage = 3;
									}
								}
								//
                                if($user_data['program'] == 'mbbs'){
								$total_prof_marks = $fifth_prof_percentage + $fourth_prof_percentage + $third_prof_percentage + $second_prof_percentage + $first_prof_percentage;
                                }else{
								$total_prof_marks = $fourth_prof_percentage + $third_prof_percentage + $second_prof_percentage + $first_prof_percentage;
                                }

								$total = $total_prof_attempt_marks + $total_prof_marks;
								if($total > 0){
									echo $total;
								} else {
									echo '0';
								}
							?>
						</td>

                        <th style='color: #0890b7'>Relevant Subject Marks</th>
						<td style='color: #0890b7'>
							<?php
								$marks_in_specialty = 0;
								if (isset($user_data['specialty_percentage']) && $user_data['specialty_percentage'] !== '') {
									$percentage = floatval($user_data['specialty_percentage']); // Convert to a float
				
									if ($percentage < 65) {
										$marks_in_specialty = 0;
									} elseif ($percentage >= 65 && $percentage < 75) {
										$marks_in_specialty = 1;
									} elseif ($percentage >= 75 && $percentage < 80) {
										$marks_in_specialty = 2;
									} else {
										$marks_in_specialty = 3;
									}
								}
								echo $marks_in_specialty;
							?>
						</td>
					</tr>
                  
					
					<tr>
						<th>Publication in a PM&DC Recognized Journal</th>
						<td><?php echo $user_data['no_of_paper']?></td>
						<th>Presentation in any National / International Conference</th>
						<td><?php echo $user_data['no_of_non_impact_paper']?></td>
					</tr>

					<tr>
                    <th style='color: #0890b7'>Other Subjects More than 80% Marks</th>
						<td style='color: #0890b7'>
							<?php
								$other_subjects_having_more_than_eighty = 0;
								$more_than_eighty_first_percentage = 0;
								$more_than_eighty_second_percentage = 0;
								$more_than_eighty_third_percentage = 0;
				
								if (isset($user_data['more_than_eighty_first_percentage']) && $user_data['more_than_eighty_first_percentage'] !== '') {
									$percentage = floatval($user_data['more_than_eighty_first_percentage']);
							
									if ($percentage > 79) {
										$more_than_eighty_first_percentage = 2;
										
									}
								}
				
								if (isset($user_data['more_than_eighty_second_percentage']) && $user_data['more_than_eighty_second_percentage'] !== '') {
									$percentage = floatval($user_data['more_than_eighty_second_percentage']);
									
									if ($percentage > 79) {
										$more_than_eighty_second_percentage = 2;
										
									}
								}
				
								if (isset($user_data['more_than_eighty_third_percentage']) && $user_data['more_than_eighty_third_percentage'] !== '') {
									$percentage = floatval($user_data['more_than_eighty_third_percentage']);
									
									if ($percentage > 79) {
										$more_than_eighty_third_percentage = 2;
									
									}
								}
				
								$other_subjects_having_more_than_eighty = $more_than_eighty_first_percentage + $more_than_eighty_second_percentage + $more_than_eighty_third_percentage;
								echo $other_subjects_having_more_than_eighty;
							?>
						</td>
						<th style='color: #0890b7'>Publication Marks</th>
						<td colspan="3" style='color: #0890b7'>
							<?php
								$publication_marks = 0;
								$no_of_paper_marks = 0;
								$no_of_non_impact_paper_marks = 0;
								if(isset($user_data['no_of_paper']) && $user_data['no_of_paper'] != ''){
									if($user_data['no_of_paper'] > 0){
										$no_of_paper_marks = $user_data['no_of_paper'] * 2;
									}
								}
								if(isset($user_data['no_of_non_impact_paper']) && $user_data['no_of_non_impact_paper'] != ''){
									if($user_data['no_of_non_impact_paper'] > 0){
										$no_of_non_impact_paper_marks = $user_data['no_of_non_impact_paper'] * 2;
									}
								}
								//
								$publication_marks = $no_of_paper_marks + $no_of_non_impact_paper_marks;
								echo $publication_marks;
							?>
						</td>
					</tr>

					

					<tr>
						<th style='color: #0890b7'>Graduation Marks</th>
						<td style='color: #0890b7'>
							<?php
								$graduate_from_marks = 0;
								if(isset($user_data['graduate_from']) && $user_data['graduate_from'] != ''){
									if($user_data['graduate_from'] == 'iod-cmh-lmc'){
										$graduate_from_marks = 4;
									}
									else if($user_data['graduate_from'] == 'nums'){
										$graduate_from_marks = 2;
									}
									else{
										if($user_data['graduate_from'] == 'other-college'){
											$graduate_from_marks = 0;
										}
									}
								}
								echo $graduate_from_marks;
							?>
						</td>
                        <th style='color: #0890b7'>Teaching Experience Marks</th>
						<td  style='color: #0890b7'>
							<?php
								$experience_in_teaching_marks = 0;
								if(isset($user_data['experience_in_teaching']) && $user_data['experience_in_teaching'] != '' && $user_data['experience_in_teaching'] != '4'){
									$experience_in_teaching_marks = $user_data['experience_in_teaching'];
								}
								else if (isset($user_data['experience_in_teaching']) && $user_data['experience_in_teaching'] == '4'){
									$experience_in_teaching_marks = '3';
								}
								echo $experience_in_teaching_marks;
							?>
						</td>
					</tr>

				
                    <!-- <tr>	
						<th>Passing Code</th>
						<td><?php echo $user_data['random_string']?></td>
						<th>Is Pass</th>
						<td><?php echo $user_data['is_pass']?></td>	
					</tr> -->
					<tr>	
						<th>Date Created</th>
						<td><?php echo $user_data['date_added']?></td>
						<th>Total Marks</th>
						<td><?php echo $user_data['eligibility_total_marks']?>/40</td>
					
					</tr>
				
					<tr>
						<th>Purpose</th>
						<td colspan="3"><?php echo $user_data['purpose']?></td>
					</tr>
										
				</table>
				</div>


				<!-- <div class="heading">
					<h2>Address</h2><hr>
				</div>
				<h3>Permanent Address</h3>
				<div style="text-align: center;">

				<table>
					<tr><th>Permanent Country</th><td><?php if(isset($record_data->perm_country)) { echo $record_data->country_name; }else{echo 'N/A';} ?></td><th>Province / State</th><td><?php if(isset($record_data->perm_state)) { echo $record_data->state_name; } else{echo 'N/A';} ?></td></tr>
					<tr><th>Permanent City</th><td><?php if(isset($record_data->perm_city)) { echo $record_data->city_name; } else{echo 'N/A';} ?></td><th>Permanent Zip Code</th><td><?php if(isset($record_data->perm_zipcode)) { echo $record_data->perm_zipcode; } else{echo 'N/A';} ?></td></tr>
					<tr><th>Permanent Address</th><td colspan="3"><?php if(isset($record_data->perm_address)) { echo $record_data->perm_address; } else{echo 'N/A';} ?></td></tr>
				</table>
				</div>
				<h3>Postal Address</h3>
				<div style="text-align: center;">
				<table>
					<tr><th>Country</th><td><?php if(isset($record_data->pcountry_name)) { echo $record_data->pcountry_name; } else{if(isset($record_data->perm_country)) { echo $record_data->country_name; }else{echo "N/A";}} ?></td><th>Province / State</th><td><?php if(isset($record_data->pstate_name)) { echo $record_data->pstate_name; } else{if(isset($record_data->perm_state)) { echo $record_data->state_name; }else{echo "N/A";}} ?></td></tr>
					<tr><th>City</th><td><?php if(isset($record_data->pcity_name)) { echo $record_data->pcity_name; } else{if(isset($record_data->perm_city)) { echo $record_data->city_name; }else{echo "N/A";}} ?></td><th>Zip Code</th><td><?php if(isset($record_data->postal_zipcode)) { echo $record_data->postal_zipcode; } else{if(isset($record_data->perm_zipcode)) { echo $record_data->perm_zipcode; }else{echo "N/A";}} ?></td></tr>
					<tr><th>Address</th><td colspan="3"><?php if(isset($record_data->postal_address)) { echo $record_data->postal_address; } else{if(isset($record_data->perm_address)) { echo $record_data->perm_address; }else{echo "N/A";}} ?></td></tr>
				</table>
				</div>
				<div class="heading">
					<h2> Job Information </h2><hr>
				</div>
				<h3>CMH-LMC Work Experience</h3>
			 -->
				
				
                  
					

				
			
				
				
				
				
				
				
				
				
				
			</div>	
		</div>
	</div>
</body>
</html>
