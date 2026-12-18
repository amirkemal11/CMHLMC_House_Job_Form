 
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
                    <h4 class="page-title">Manage Web Pages</h4> 
                  </div>
                  <div class="col-sm-3">
                    <div class="btn-group float-sm-right">
                      <button type="button" class="btn btn-primary waves-effect waves-light m-1" data-toggle="modal" data-target="#modal-animation-14">
                        <i class="fa fa-plus"></i> <span>Add New</span>
                      </button> 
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
                    <th>Name</th> 
                    <th>Parent Page</th> 
                    <th>Sort Order</th> 
                    <th>Status</th> 
                    <th>Action</th>  
                  </tr>
                </thead>
                <tbody> 
                    <?= $records; ?>
                </tbody> 
              </table>
              <?php }else{ echo $records; } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
 
<div class="modal fade form_modal" id="modal-animation-14" >
  <div class="modal-dialog" style="max-width: 800px;">
    <div class="modal-content animated fadeInUp"> 
      <div class="modal-body">
         <div class="card bg-primary shadow-primary" style="margin-bottom: 0px;">
            <div class="card-body">
                <div class="card-title text-uppercase text-white"><i class="fa fa-address-book-o"></i> Manage Web Page</div>
                <hr>
                <form class="color-form" id="record_form" method="post" action="<?= base_url("admin/save_record"); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="Table_Name" id="Table_Name" value="web_pages">
                    <input type="hidden" name="Edit_Recorde" id="Edit_Recorde" value="">
                     
                     
                    <div class="form-group">
                      <label for="input-5">Select Parent Page</label>
                      <select class="form-control select2" id="Parent_Page" name="Parent_Page">
                          <option>Select Parent Page</option>
                           <?= $pages; ?>
                      </select>
                    </div>
                    <div class="form-group">
                      <label for="input-5">Page Name</label>
                      <input type="text" class="form-control" id="Name" name="Name" placeholder="Enter Page Name">
                    </div>
                    <div class="form-group">
                      <label for="input-5">Sort Order</label>
                      <select class="form-control select2" id="Sort_Order" name="Sort_Order">
                          <option>Select Sort Order</option>
                           <?php 
                            for ($i=1; $i < 20; $i++) { 
                              echo '<option value="'.$i.'">'.$i.'</option>';
                            }
                           ?>
                      </select>
                    </div>
                    
                    <div class="form-group">  
                      <button type="submit" class="btn btn-danger m-1" class="close" data-dismiss="modal" aria-label="Close">
                        <i class="fa fa-times"></i> <span> Cancel</span> 
                      </button> 
                      <button type="submit" class="btn btn-success m-1" > 
                        <i class="fa fa-check"></i><span> Save Page</span> 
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
    $('#default-datatable').DataTable(); 
  }); 
</script>


<script>
   var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch')); 
</script>