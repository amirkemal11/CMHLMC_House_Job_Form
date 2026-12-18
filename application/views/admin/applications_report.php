<div class="content-wrapper">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-header">
            <div class="row pt-2 pb-2">
              <div class="col-sm-8">
                <h4 class="page-title">Applications Report</h4>
                <p class="mb-0 text-muted">Filter applications by submission date and open a printable combined report.</p>
              </div>
              <div class="col-sm-4 text-sm-right">
                <?php if (!empty($report_url)) { ?>
                  <a href="<?= $report_url; ?>" target="_blank" class="btn btn-dark waves-effect waves-light m-1">
                    <i class="fa fa-print"></i> Print Combined Report
                  </a>
                <?php } ?>
              </div>
            </div>
          </div>
          <div class="card-body">
            <form method="get" action="<?= base_url('admin/applications_report'); ?>">
              <div class="form-row align-items-end">
                <div class="form-group col-md-4">
                  <label for="from_date">From Date</label>
                  <input type="date" class="form-control" id="from_date" name="from_date" value="<?= html_escape($from_date); ?>" required>
                </div>
                <div class="form-group col-md-4">
                  <label for="to_date">To Date</label>
                  <input type="date" class="form-control" id="to_date" name="to_date" value="<?= html_escape($to_date); ?>" required>
                </div>
                <div class="form-group col-md-4">
                  <button type="submit" class="btn btn-primary waves-effect waves-light m-1">
                    <i class="fa fa-search"></i> Get Report
                  </button>
                  <a href="<?= base_url('admin/applications_report'); ?>" class="btn btn-light waves-effect m-1">Reset</a>
                </div>
              </div>
            </form>

            <?php if (!empty($error_message)) { ?>
              <div class="alert alert-danger mt-3 mb-0"><?= html_escape($error_message); ?></div>
            <?php } ?>

            <?php if ($from_date !== '' && $to_date !== '' && empty($error_message)) { ?>
              <div class="mt-4 mb-3">
                <strong>Range:</strong> <?= html_escape($from_date); ?> to <?= html_escape($to_date); ?>
                <br>
                <strong>Total Applications:</strong> <?= (int) $total_records; ?>
              </div>
            <?php } ?>

            <div class="table-responsive">
              <?php if ($record_status == "yes") { ?>
                <table id="applications-report-datatable" class="table table-bordered">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Applicant Name</th>
                      <th>Program</th>
                      <th>Speciality</th>
                      <th>CNIC</th>
                      <th>Phone</th>
                      <th>Email</th>
                      <th>Date Added</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?= $users; ?>
                  </tbody>
                </table>
              <?php } elseif ($from_date !== '' && $to_date !== '' && empty($error_message)) { ?>
                <?= $users; ?>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if ($record_status == "yes") { ?>
<script>
  $(document).ready(function() {
    $('#applications-report-datatable').DataTable({
      responsive: true,
      dom: 'Bfrtip',
      paginate: true,
      scrollY: true,
      scrollX: true,
      scrollCollapse: true,
      buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
    });
  });
</script>
<?php } ?>
