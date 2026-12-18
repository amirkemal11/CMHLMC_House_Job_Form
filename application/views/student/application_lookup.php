<div class="content-wrapper">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-header">
            <h4 class="mb-0">Check And Edit Application</h4>
          </div>
          <div class="card-body">
            <p class="text-muted">Enter the same CNIC and email used in the application form.</p>

            <form method="post" action="<?= base_url('check-application/check'); ?>" class="mb-4">
              <div class="row">
                <div class="col-md-5">
                  <div class="form-group">
                    <label>CNIC</label>
                    <input type="text" name="cnic" class="form-control cnic_bds" required value="<?= isset($search_cnic) ? html_escape($search_cnic) : ''; ?>">
                  </div>
                </div>
                <div class="col-md-5">
                  <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required value="<?= isset($search_email) ? html_escape($search_email) : ''; ?>">
                  </div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                  <button type="submit" class="btn btn-primary btn-block">Check</button>
                </div>
              </div>
            </form>

            <?php if (!empty($searched)) : ?>
              <?php if (!empty($applications)) : ?>
                <div class="table-responsive">
                  <table class="table table-bordered">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Program</th>
                        <th>Specialty</th>
                        <th>Email</th>
                        <th>CNIC</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($applications as $application) : ?>
                        <tr>
                          <td><?= (int) $application->id; ?></td>
                          <td><?= html_escape($application->name); ?></td>
                          <td><?= html_escape($application->program); ?></td>
                          <td><?= html_escape($application->specialty); ?></td>
                          <td><?= html_escape($application->email); ?></td>
                          <td><?= html_escape($application->cnic); ?></td>
                          <td>
                            <a href="<?= base_url('check-application/edit/' . (int) $application->id); ?>" class="btn btn-sm btn-success">Edit Application</a>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              <?php else : ?>
                <div class="alert alert-warning mb-0">No application found for this CNIC and email.</div>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.maskedinput/1.4.1/jquery.maskedinput.min.js"></script>
<script>
  $(document).ready(function() {
    $(".cnic_bds").mask("99999-9999999-9");
  });
</script>
