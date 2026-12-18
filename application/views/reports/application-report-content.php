<?php
$img_src = '';
$user_img = ADMIN_ASSETS . '/images/default-user.png';

if (!empty($user_data['two_photographs_attested'])) {
    $user_img = ASSETS . 'application-documents/' . $user_data['two_photographs_attested'];
    $img_src = FCPATH . 'assets/application-documents/' . $user_data['two_photographs_attested'];
}

if ($img_src !== '' && !file_exists($img_src)) {
    $user_img = ADMIN_ASSETS . '/images/default-user.png';
}

$program = isset($user_data['program']) ? $user_data['program'] : '';
?>

<div class="report-wrapper">
  <div class="page-header">
    <div class="container">
      <div class="cc-profile-image">
        <a href="#"><img src="<?= $user_img; ?>" alt="Image"></a>
      </div>
      <div class="self">
        <h1 class="name"><?= isset($user_data['name']) ? html_escape($user_data['name']) : 'N/A'; ?><br></h1>
        <span style="font-size: 20px;"><?= isset($user_data['cnic']) ? html_escape($user_data['cnic']) : 'N/A'; ?></span>
        <br>
        <span style="font-size: 20px;"><?= isset($user_data['specialty']) ? html_escape($user_data['specialty']) : 'N/A'; ?></span>
      </div>
    </div>
  </div>
  <div class="info-bar">
    <div>
      <ul>
        <li class="ad"><?= isset($user_data['phone_no']) ? html_escape($user_data['phone_no']) : 'N/A'; ?></li>
        <li class="mail"><?= isset($user_data['email']) ? html_escape($user_data['email']) : 'N/A'; ?></li>
        <li class="tel"><?= isset($user_data['program']) ? html_escape($user_data['program']) : 'N/A'; ?></li>
      </ul>
    </div>
  </div>
  <div class="container">
    <div class="main-content">
      <div class="heading">
        <h2>Information</h2><hr>
      </div>
      <div style="text-align: center;">
        <table>
          <?php if ($program === 'mbbs') { ?>
            <tr>
              <th>Fifth Prof Obtained Marks / Total Marks</th>
              <td><?= $user_data['fifth_obt_mark'] . ' / ' . $user_data['fifth_total_mark']; ?></td>
              <th>Fifth Prof Passed in First Attempt</th>
              <td><?= (!empty($user_data['fifth_prof_attempt']) && $user_data['fifth_prof_attempt'] === 'on') ? 'YES' : 'NO'; ?></td>
            </tr>
          <?php } ?>
          <tr>
            <th>Fourth Prof Obtained Marks / Total Marks</th>
            <td><?= $user_data['fourth_obt_mark'] . ' / ' . $user_data['fourth_total_mark']; ?></td>
            <th>Fourth Prof Passed in First Attempt</th>
            <td><?= (!empty($user_data['fourth_prof_attempt']) && $user_data['fourth_prof_attempt'] === 'on') ? 'YES' : 'NO'; ?></td>
          </tr>
          <tr>
            <th>Third Prof Obtained Marks / Total Marks</th>
            <td><?= $user_data['third_prof_obt_mark'] . ' / ' . $user_data['third_prof_total_mark']; ?></td>
            <th>Third Prof Passed in First Attempt</th>
            <td><?= (!empty($user_data['third_prof_attempt']) && $user_data['third_prof_attempt'] === 'on') ? 'YES' : 'NO'; ?></td>
          </tr>
          <tr>
            <th>Second Prof Obtained Marks / Total Marks</th>
            <td><?= $user_data['second_prof_obt_mark'] . ' / ' . $user_data['second_prof_total_mark']; ?></td>
            <th>Second Prof Passed in First Attempt</th>
            <td><?= (!empty($user_data['second_prof_attempt']) && $user_data['second_prof_attempt'] === 'on') ? 'YES' : 'NO'; ?></td>
          </tr>
          <tr>
            <th>First Prof Obtained Marks / Total Marks</th>
            <td><?= $user_data['first_prof_obt_mark'] . ' / ' . $user_data['first_prof_total_mark']; ?></td>
            <th>First Prof Passed in First Attempt</th>
            <td><?= (!empty($user_data['first_prof_attempt']) && $user_data['first_prof_attempt'] === 'on') ? 'YES' : 'NO'; ?></td>
          </tr>
          <?php if ($program === 'mbbs') { ?>
            <tr>
              <th>Percentage of Fifth Prof Exam</th>
              <td><?= $user_data['fifth_percentage']; ?></td>
              <th>Percentage of Third Prof Exam</th>
              <td><?= $user_data['third_prof_percentage']; ?></td>
            </tr>
          <?php } ?>
          <tr>
            <th>Percentage of Fourth Prof Exam</th>
            <td><?= $user_data['fourth_percentage']; ?></td>
            <th>Percentage of Third Prof Exam</th>
            <td><?= $user_data['third_prof_percentage']; ?></td>
          </tr>
          <tr>
            <th>Percentage of Second Prof Exam</th>
            <td><?= $user_data['second_prof_percentage']; ?></td>
            <th>Percentage of First Prof Exam</th>
            <td><?= $user_data['first_prof_percentage']; ?></td>
          </tr>
          <tr>
            <th>Other Subjects More than 80% (Count: <?= isset($user_data['more_than_eighty']) ? html_escape($user_data['more_than_eighty']) : '0'; ?>)</th>
            <td>
              <?php
              $subjects = array();
              if (!empty($user_data['more_than_eighty_first_name'])) {
                  $subjects[] = $user_data['more_than_eighty_first_name'] . ' (' . $user_data['more_than_eighty_first_percentage'] . ')';
              }
              if (!empty($user_data['more_than_eighty_second_name'])) {
                  $subjects[] = $user_data['more_than_eighty_second_name'] . ' (' . $user_data['more_than_eighty_second_percentage'] . ')';
              }
              if (!empty($user_data['more_than_eighty_third_name'])) {
                  $subjects[] = $user_data['more_than_eighty_third_name'] . ' (' . $user_data['more_than_eighty_third_percentage'] . ')';
              }
              echo count($subjects) > 0 ? html_escape(implode(', ', $subjects)) : '0';
              ?>
            </td>
            <th>Marks in Relevant Subject Obtained Marks / Total Marks</th>
            <td colspan="3"><?= $user_data['specialty_obt_mark'] . ' / ' . $user_data['specialty_total_mark']; ?></td>
          </tr>
          <tr>
            <th style="color: #0890b7">All Prof Attempt and Exam Marks</th>
            <td style="color: #0890b7">
              <?php
              $fifth_prof_attempt = (!empty($user_data['fifth_prof_attempt']) && $user_data['fifth_prof_attempt'] === 'on') ? 1 : 0;
              $fourth_prof_attempt = (!empty($user_data['fourth_prof_attempt']) && $user_data['fourth_prof_attempt'] === 'on') ? 1 : 0;
              $third_prof_attempt = (!empty($user_data['third_prof_attempt']) && $user_data['third_prof_attempt'] === 'on') ? 1 : 0;
              $second_prof_attempt = (!empty($user_data['second_prof_attempt']) && $user_data['second_prof_attempt'] === 'on') ? 1 : 0;
              $first_prof_attempt = (!empty($user_data['first_prof_attempt']) && $user_data['first_prof_attempt'] === 'on') ? 1 : 0;
              $total_prof_attempt_marks = ($program === 'mbbs')
                  ? $fifth_prof_attempt + $fourth_prof_attempt + $third_prof_attempt + $second_prof_attempt + $first_prof_attempt
                  : $fourth_prof_attempt + $third_prof_attempt + $second_prof_attempt + $first_prof_attempt;

              $fifth_prof_percentage = 0;
              $fourth_prof_percentage = 0;
              $third_prof_percentage = 0;
              $second_prof_percentage = 0;
              $first_prof_percentage = 0;

              if (isset($user_data['fifth_percentage']) && $user_data['fifth_percentage'] !== '') {
                  $percentage = (float) $user_data['fifth_percentage'];
                  $fifth_prof_percentage = ($percentage < 65) ? 0 : (($percentage < 75) ? 1 : (($percentage < 80) ? 2 : 3));
              }
              if (isset($user_data['fourth_percentage']) && $user_data['fourth_percentage'] !== '') {
                  $percentage = (float) $user_data['fourth_percentage'];
                  $fourth_prof_percentage = ($percentage < 65) ? 0 : (($percentage < 75) ? 1 : (($percentage < 80) ? 2 : 3));
              }
              if (isset($user_data['third_prof_percentage']) && $user_data['third_prof_percentage'] !== '') {
                  $percentage = (float) $user_data['third_prof_percentage'];
                  $third_prof_percentage = ($percentage < 65) ? 0 : (($percentage < 75) ? 1 : (($percentage < 80) ? 2 : 3));
              }
              if (isset($user_data['second_prof_percentage']) && $user_data['second_prof_percentage'] !== '') {
                  $percentage = (float) $user_data['second_prof_percentage'];
                  $second_prof_percentage = ($percentage < 65) ? 0 : (($percentage < 75) ? 1 : (($percentage < 80) ? 2 : 3));
              }
              if (isset($user_data['first_prof_percentage']) && $user_data['first_prof_percentage'] !== '') {
                  $percentage = (float) $user_data['first_prof_percentage'];
                  $first_prof_percentage = ($percentage < 65) ? 0 : (($percentage < 75) ? 1 : (($percentage < 80) ? 2 : 3));
              }

              $total_prof_marks = ($program === 'mbbs')
                  ? $fifth_prof_percentage + $fourth_prof_percentage + $third_prof_percentage + $second_prof_percentage + $first_prof_percentage
                  : $fourth_prof_percentage + $third_prof_percentage + $second_prof_percentage + $first_prof_percentage;

              $total = $total_prof_attempt_marks + $total_prof_marks;
              echo $total > 0 ? $total : '0';
              ?>
            </td>
            <th style="color: #0890b7">Relevant Subject Marks</th>
            <td style="color: #0890b7">
              <?php
              $marks_in_specialty = 0;
              if (isset($user_data['specialty_percentage']) && $user_data['specialty_percentage'] !== '') {
                  $percentage = (float) $user_data['specialty_percentage'];
                  $marks_in_specialty = ($percentage < 65) ? 0 : (($percentage < 75) ? 1 : (($percentage < 80) ? 2 : 3));
              }
              echo $marks_in_specialty;
              ?>
            </td>
          </tr>
          <tr>
            <th>Publication in a PM&DC Recognized Journal</th>
            <td><?= $user_data['no_of_paper']; ?></td>
            <th>Presentation in any National / International Conference</th>
            <td><?= $user_data['no_of_non_impact_paper']; ?></td>
          </tr>
          <tr>
            <th style="color: #0890b7">Other Subjects More than 80% Marks</th>
            <td style="color: #0890b7">
              <?php
              $other_subjects_having_more_than_eighty = 0;
              $other_subjects_having_more_than_eighty += (!empty($user_data['more_than_eighty_first_percentage']) && (float) $user_data['more_than_eighty_first_percentage'] > 79) ? 2 : 0;
              $other_subjects_having_more_than_eighty += (!empty($user_data['more_than_eighty_second_percentage']) && (float) $user_data['more_than_eighty_second_percentage'] > 79) ? 2 : 0;
              $other_subjects_having_more_than_eighty += (!empty($user_data['more_than_eighty_third_percentage']) && (float) $user_data['more_than_eighty_third_percentage'] > 79) ? 2 : 0;
              echo $other_subjects_having_more_than_eighty;
              ?>
            </td>
            <th style="color: #0890b7">Publication Marks</th>
            <td colspan="3" style="color: #0890b7">
              <?php
              $no_of_paper_marks = (!empty($user_data['no_of_paper']) && $user_data['no_of_paper'] > 0) ? $user_data['no_of_paper'] * 2 : 0;
              $no_of_non_impact_paper_marks = (!empty($user_data['no_of_non_impact_paper']) && $user_data['no_of_non_impact_paper'] > 0) ? $user_data['no_of_non_impact_paper'] * 2 : 0;
              echo $no_of_paper_marks + $no_of_non_impact_paper_marks;
              ?>
            </td>
          </tr>
          <tr>
            <th style="color: #0890b7">Graduation Marks</th>
            <td style="color: #0890b7">
              <?php
              $graduate_from_marks = 0;
              if (!empty($user_data['graduate_from'])) {
                  if ($user_data['graduate_from'] === 'iod-cmh-lmc') {
                      $graduate_from_marks = 4;
                  } elseif ($user_data['graduate_from'] === 'nums') {
                      $graduate_from_marks = 2;
                  }
              }
              echo $graduate_from_marks;
              ?>
            </td>
            <th style="color: #0890b7">Teaching Experience Marks</th>
            <td style="color: #0890b7">
              <?php
              $experience_in_teaching_marks = 0;
              if (isset($user_data['experience_in_teaching']) && $user_data['experience_in_teaching'] !== '' && $user_data['experience_in_teaching'] !== '4') {
                  $experience_in_teaching_marks = $user_data['experience_in_teaching'];
              } elseif (isset($user_data['experience_in_teaching']) && $user_data['experience_in_teaching'] === '4') {
                  $experience_in_teaching_marks = '3';
              }
              echo $experience_in_teaching_marks;
              ?>
            </td>
          </tr>
          <tr>
            <th>Date Created</th>
            <td><?= $user_data['date_added']; ?></td>
            <th>Total Marks</th>
            <td><?= $user_data['eligibility_total_marks']; ?>/40</td>
          </tr>
          <tr>
            <th>Purpose</th>
            <td colspan="3"><?= isset($user_data['purpose']) ? html_escape($user_data['purpose']) : ''; ?></td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>
