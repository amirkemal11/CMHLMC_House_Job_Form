	<div class="modal fade" id="view_record"> </div> 
	<!--Start footer-->
	<footer class="footer">
      <div class="container">
        <div class="text-center">
          Copyright © <?= date("Y") ?> Developed By Software Operations Team CMH Medical College 
        </div>
      </div>
    </footer>
	<!--End footer-->
   
  </div><!--End wrapper-->

  <!-- Bootstrap core JavaScript-->
 
  <script src="<?= ADMIN_ASSETS ?>js/popper.min.js"></script>
  <script src="<?= ADMIN_ASSETS ?>js/bootstrap.min.js"></script>
	<script src="<?= ADMIN_ASSETS ?>/plugins/inputtags/js/bootstrap-tagsinput.js"></script>
  <!-- simplebar js -->
  <script src="<?= ADMIN_ASSETS ?>plugins/simplebar/js/simplebar.js"></script>
  <!-- waves effect js -->
  <script src="<?= ADMIN_ASSETS ?>js/waves.js"></script>
  <!-- sidebar-menu js -->
  <script src="<?= ADMIN_ASSETS ?>js/sidebar-menu.js"></script>
  <!-- Custom scripts -->
  <script src="<?= ADMIN_ASSETS ?>js/app-script.js"></script>
   
  <!-- Sparkline JS -->
  <script src="<?= ADMIN_ASSETS ?>plugins/sparkline-charts/jquery.sparkline.min.js"></script>
  <!-- Chart js -->
  <script src="<?= ADMIN_ASSETS ?>plugins/Chart.js/Chart.min.js"></script>
  <!--notification js -->
  <script src="<?= ADMIN_ASSETS ?>plugins/notifications/js/lobibox.min.js"></script>
  <script src="<?= ADMIN_ASSETS ?>plugins/notifications/js/notifications.min.js"></script>
  <!-- Index js -->
   <!--<script src="<?= ADMIN_ASSETS ?>js/index.js"></script> -->
  

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.2/dist/sweetalert2.all.min.js" /> 

  <script src="<?= ADMIN_ASSETS ?>/plugins/bootstrap-datatable/js/jquery.dataTables.min.js"></script>
  <script src="<?= ADMIN_ASSETS ?>/plugins/bootstrap-datatable/js/dataTables.bootstrap4.min.js"></script>
  <script src="<?= ADMIN_ASSETS ?>/plugins/bootstrap-datatable/js/dataTables.buttons.min.js"></script>
  <script src="<?= ADMIN_ASSETS ?>/plugins/bootstrap-datatable/js/buttons.bootstrap4.min.js"></script>
  <script src="<?= ADMIN_ASSETS ?>/plugins/bootstrap-datatable/js/jszip.min.js"></script>
  <script src="<?= ADMIN_ASSETS ?>/plugins/bootstrap-datatable/js/pdfmake.min.js"></script>
  <script src="<?= ADMIN_ASSETS ?>/plugins/bootstrap-datatable/js/vfs_fonts.js"></script>
  <script src="<?= ADMIN_ASSETS ?>/plugins/bootstrap-datatable/js/buttons.html5.min.js"></script>
  <script src="<?= ADMIN_ASSETS ?>/plugins/bootstrap-datatable/js/buttons.print.min.js"></script>
  <script src="<?= ADMIN_ASSETS ?>/plugins/bootstrap-datatable/js/buttons.colVis.min.js"></script>



  <script src="<?= ADMIN_ASSETS ?>/plugins/bootstrap-touchspin/js/jquery.bootstrap-touchspin.js"></script>
  <script src="<?= ADMIN_ASSETS ?>/plugins/bootstrap-touchspin/js/bootstrap-touchspin-script.js"></script> 
  <!--Select Plugins Js-->
  <script src="<?= ADMIN_ASSETS ?>/plugins/select2/js/select2.min.js"></script>
  <!--Inputtags Js-->
  

  <!--Bootstrap Datepicker Js-->
  <script src="<?= ADMIN_ASSETS ?>/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>


  <script src="<?= ADMIN_ASSETS ?>/plugins/jquery-multi-select/jquery.multi-select.js"></script>
  <script src="<?= ADMIN_ASSETS ?>/plugins/jquery-multi-select/jquery.quicksearch.js"></script>


  <script src="<?= ADMIN_ASSETS ?>/plugins/switchery/js/switchery.min.js"></script>
    <script>
      var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
      $('.js-switch').each(function() {
            new Switchery($(this)[0], $(this).data());
       });
    </script>

   
    <script src="<?= ADMIN_ASSETS ?>/plugins/bootstrap-switch/bootstrap-switch.min.js"></script>
    <script>

      // SWITCHES
      $(".bt-switch input[type='checkbox'], .bt-switch input[type='radio']").bootstrapSwitch();
      var radioswitch = function() {
          var bt = function() {
              $(".radio-switch").on("switch-change", function() {
                  $(".radio-switch").bootstrapSwitch("toggleRadioState")
              }), $(".radio-switch").on("switch-change", function() {
                  $(".radio-switch").bootstrapSwitch("toggleRadioStateAllowUncheck")
              }), $(".radio-switch").on("switch-change", function() {
                  $(".radio-switch").bootstrapSwitch("toggleRadioStateAllowUncheck", !1)
              })
          };
          return {
              init: function() {
                  bt()
              }
          }
      }();
      $(document).ready(function() {
          radioswitch.init()
      });
      
      // DATE PICKERS
      $('#default-datepicker').datepicker({
        todayHighlight: true
      });
      $('#autoclose-datepicker').datepicker({
        autoclose: true,
        todayHighlight: true
      });

      $('#inline-datepicker').datepicker({
         todayHighlight: true
      });

      $('#dateragne-picker .input-daterange').datepicker({ });
  

      // SELECT 2
      $('.select2').select2();
       
    </script>




    <script src="<?= ADMIN_ASSETS ?>/plugins/lightboxgallery/js/lightboxgallery-min.js"></script>
    <script type="text/javascript">
      jQuery(function($) {
       $(document).on('click', '.lightboxgallery-gallery-item', function(event) {
        event.preventDefault();
        $(this).lightboxgallery({
          showCounter: true,
          showTitle: true,
          showDescription: true
        });
      });
    });
    </script>

  
</body>

</html>

 