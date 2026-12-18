 
<div class="content-wrapper">
  <div class="container-fluid"> 
    <!-- Breadcrumb-->
     
    <!-- End Breadcrumb-->
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-header"> 
            <div class="row pt-2 pb-2">
                  <div class="col-sm-9">
                    <h4 class="page-title">FCPS Applicants</h4> 
                  </div>
                  <div class="col-sm-3">
                    <div class="btn-group float-sm-right">
                      <!-- <button type="button" class="btn btn-primary waves-effect waves-light m-1" data-toggle="modal" data-target="#modal-animation-14">
                        <i class="fa fa-plus"></i> <span>Add New</span>
                      </button>  -->
                    </div>
                  </div>
                </div>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <?php if($record_status == "yes"){ ?>
              <table id="default-datatable" class="table table-bordered">
                <thead>
                  <tr>
					  <th>Applicant Name</th>
					  <th>Program</th>
					  <th>Speciality</th>
					  <th>CNIC</th>
					  <th>Phone</th>
					  <th>Email</th>
					  <!-- <th>Passing Code</th> -->
					  <!-- <th>Eligibility Marks</th> -->
					  <th>CV File</th>
					  <th>Date Added</th>
					  <th>Action</th>
				 </tr>
                </thead>
                <tbody> 
                    <?= $users; ?>
                </tbody> 
              </table>
              <?php }else{ echo $users; } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
 
<div class="modal fade form_modal" id="modal-animation-14" >
  <div class="modal-dialog" style="max-width: 800px;">
    <div class="modal-content animated flipInX"> 
      <div class="modal-body">
         <div class="card bg-primary shadow-primary" style="margin-bottom: 0px;">
            <div class="card-body">
                <div class="card-title text-uppercase text-white"><i class="fa fa-address-book-o"></i> User Registration</div>
                <hr>
                <form class="color-form" id="record_form" method="post" action="<?= base_url("admin/save_record"); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="Table_Name" id="Table_Name" value="users">
                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="">
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="input-1">First Name</label>
                        <input type="text" class="form-control" id="First_Name" name="First_Name" placeholder="Enter First Name">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="input-2">Last Name</label>
                        <input type="text" class="form-control" id="Last_Name" name="Last_Name" placeholder="Enter Last Name">
                      </div>
                    </div>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label for="input-3">Email</label>
                        <input type="text" class="form-control" id="Email" name="Email" placeholder="Your Email">
                      </div>
                      <div class="form-group col-md-6">
                        <label for="input-4">Password</label>
                        <input type="text" class="form-control" id="Password" name="Password" placeholder="Your Password">
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="input-5">Contact Number</label>
                      <input type="text" class="form-control" id="Phone" name="Phone" placeholder="Enter Contact Number">
                    </div>
                    <div class="form-group">
                      <label for="input-5">Profile Picture</label>
                      <input type="file" class="form-control" id="Image" name="Image"  >
                    </div>   
                    <div class="form-group">  
                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
                        <i class="fa fa-times"></i> <span> Cancel</span> 
                      </button> 
                      <button type="submit" class="btn btn-success m-1" > 
                        <i class="fa fa-check"></i><span> Save User</span> 
                      </button>   
                    </div>
                </form>
            </div>
        </div>
      </div> 
    </div>
  </div>
</div> 



<script>
 $(document).ready(function() { 
    $('#default-datatable').DataTable({
				responsive: true,
				dom: 'Bfrtip',
				paginate: true,
                  scrollY: true, // Enable vertical scrolling based on content
                scrollX: true, // Enable horizontal scrolling based on content
                scrollCollapse: true, // Enable scroll collapse
				buttons: [
				'copy', 'csv', 'excel', 'pdf', 'print'
				],
				}); 
  }); 
</script>


<script>
   var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch')); 
</script>