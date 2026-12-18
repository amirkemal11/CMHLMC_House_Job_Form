 

<div class="content-wrapper">

  <div class="container-fluid"> 

 

    <div class="row">

      <div class="col-lg-12">

        <div class="card">

          <div class="card-header"> 

            <div class="row pt-2 pb-2">

                  <div class="col-sm-9">

                    <h4 class="page-title">Change Password</h4> 

                  </div>

                  <div class="col-sm-3">
 
                  </div>

                </div>

          </div>

          <div class="card-body">
            <form method="post" action="<?= base_url("student/save_new_password"); ?>">
              <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12">
                    <?php echo $this->session->flashdata("message"); ?>
                  </div>
                </div>
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <label>Enter New Password</label>
                        <input type="password" name="Password" id="Password" class="form-control">
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12"><hr></div>
                    <div class="col-lg-12 col-md-12 col-sm-12"> 
                        <button type="submit" class="btn btn-primary btn-large">Change Passowrd</button>
                    </div>
                </div>
              </div>

          </div>

        </div>

      </div>

    </div>

  </div>

</div>

 