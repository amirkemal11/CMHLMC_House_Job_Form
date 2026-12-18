<!DOCTYPE html>
<html>
<head>
  <title><?= isset($report_title) ? html_escape($report_title) : 'Applications Report'; ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style type="text/css">
    @page {
      size: A4 portrait;
      margin: 8mm;
    }
    * {
      box-sizing: border-box;
    }
    body {
      font-family: "Montserrat","Helvetica Neue",Arial,sans-serif;
      -moz-osx-font-smoothing: grayscale;
      -webkit-font-smoothing: antialiased;
      width: 900px;
      margin: 0 auto;
      background: #ffffff;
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
    hr {
      margin-top: 0;
      margin-bottom: 20px;
      margin-left: -5.5%;
      margin-right: -5.5%;
      border: 0.5px solid #9a9a9a;
    }
    .info-bar {
      position: relative;
      text-align: center;
      width: 100%;
      background: #1cb7e3;
      float: left;
    }
    .info-bar ul li {
      background-repeat: no-repeat;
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
    .main-content {
      position: relative;
      display: block;
      margin-top: 100px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    table, th, td {
      border: 1px solid #9a9a9a;
    }
    th, td {
      padding: 8px 10px;
      font-size: 13px;
      vertical-align: top;
      word-break: break-word;
    }
    tr:nth-child(even) {
      background-color: #f2f2f2;
    }
    th {
      width: 170px;
      text-align: left;
    }
    .report-wrapper {
      margin-bottom: 50px;
      padding-bottom: 30px;
      border: 1px solid #000;
      page-break-after: always;
    }
    .report-wrapper:last-child {
      page-break-after: auto;
    }
    .report-toolbar {
      margin: 20px 0;
      padding: 15px 20px;
      border: 1px solid #d9d9d9;
      background: #f8f9fa;
    }
    .report-toolbar .btn {
      display: inline-block;
      padding: 10px 16px;
      color: #fff;
      background: #343a40;
      text-decoration: none;
      border-radius: 4px;
    }
    @media print {
      @page {
        size: A4 portrait;
        margin: 6mm;
      }
      .report-toolbar {
        display: none;
      }
      body {
        width: 100%;
        margin: 0;
        font-size: 11px;
      }
      .report-wrapper {
        width: 100%;
        min-height: 285mm;
        margin: 0 0 6mm;
        padding-bottom: 10px;
        page-break-inside: avoid;
        break-inside: avoid-page;
      }
      .page-header {
        min-height: 120px;
        padding: 20px 18px;
      }
      .container {
        max-width: 96%;
      }
      .cc-profile-image {
        margin-left: 15px;
      }
      .cc-profile-image img {
        width: 110px;
        height: 110px;
        border-width: 8px;
      }
      .self {
        margin-right: 15px;
        padding-top: 0;
        margin-bottom: 8px;
      }
      h1 {
        font-size: 28px;
        margin-left: 0;
      }
      h2 {
        font-size: 22px;
        margin-left: 0;
      }
      hr {
        margin-left: 0;
        margin-right: 0;
      }
      .info-bar ul {
        margin: 8px 0;
        padding: 0 10px;
      }
      .info-bar ul li {
        height: auto;
        margin-right: 18px;
        font-size: 12px;
      }
      .main-content {
        margin-top: 55px;
      }
      th, td {
        padding: 5px 6px;
        font-size: 11px;
      }
    }
  </style>
</head>
<body>
  <div class="report-toolbar">
    <strong>Applications Report</strong><br>
    <?php if (!empty($from_date) && !empty($to_date)) { ?>
      Date Range: <?= html_escape($from_date); ?> to <?= html_escape($to_date); ?><br>
    <?php } ?>
    Total Applications: <?= is_array($applications) ? count($applications) : 0; ?><br><br>
    <a href="javascript:window.print();" class="btn">Print</a>
  </div>

  <?php if (!empty($error_message)) { ?>
    <div class="report-wrapper">
      <div class="page-header">
        <div class="container">
          <h2><?= html_escape($error_message); ?></h2>
        </div>
      </div>
    </div>
  <?php } elseif (!empty($applications)) { ?>
    <?php foreach ($applications as $user_data) { ?>
      <?php $this->load->view('reports/application-report-content', array('user_data' => $user_data)); ?>
    <?php } ?>
  <?php } else { ?>
    <div class="report-wrapper">
      <div class="page-header">
        <div class="container">
          <h2>No applications found for the selected date range.</h2>
        </div>
      </div>
    </div>
  <?php } ?>
</body>
</html>
