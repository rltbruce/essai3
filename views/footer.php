<!-- Main Footer -->
<footer class="main-footer">
    <!-- To the right -->
    <div class="pull-right hidden-xs">
      <?php echo trans('recherche_clinique') ; ?>
    </div>
    <!-- Default to the left -->
    <strong><?php echo trans('copyright') ; ?> 2018 <a href="https://pharmaspecific.com/" target="_blank">Pharmaspecific</a>.</strong> <?php echo trans('all_reserved') ; ?>
</footer>
<?php /**
  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Create the tabs -->
    <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
      <li class="active"><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>
      <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>
    </ul>
    <!-- Tab panes -->
    <div class="tab-content">
      <!-- Home tab content -->
      <div class="tab-pane active" id="control-sidebar-home-tab">
        <h3 class="control-sidebar-heading">Recent Activity</h3>
        <ul class="control-sidebar-menu">
          <li>
            <a href="javascript:;">
              <i class="menu-icon fa fa-birthday-cake bg-red"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Langdon's Birthday</h4>

                <p>Will be 23 on April 24th</p>
              </div>
            </a>
          </li>
        </ul>
        <!-- /.control-sidebar-menu -->

        <h3 class="control-sidebar-heading">Tasks Progress</h3>
        <ul class="control-sidebar-menu">
          <li>
            <a href="javascript:;">
              <h4 class="control-sidebar-subheading">
                Custom Template Design
                <span class="pull-right-container">
                    <span class="label label-danger pull-right">70%</span>
                  </span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-danger" style="width: 70%"></div>
              </div>
            </a>
          </li>
        </ul>
        <!-- /.control-sidebar-menu -->

      </div>
      <!-- /.tab-pane -->
      <!-- Stats tab content -->
      <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div>
      <!-- /.tab-pane -->
      <!-- Settings tab content -->
      <div class="tab-pane" id="control-sidebar-settings-tab">
        <form method="post">
          <h3 class="control-sidebar-heading">General Settings</h3>

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Report panel usage
              <input type="checkbox" class="pull-right" checked>
            </label>

            <p>
              Some information about this general settings option
            </p>
          </div>
          <!-- /.form-group -->
        </form>
      </div>
      <!-- /.tab-pane -->
    </div>
  </aside>
  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
  immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
**/ ?>
</div>
<!-- ./wrapper -->

<!-- REQUIRED JS SCRIPTS -->

<!-- jQuery 3 -->
<!--<script src="<php echo site_url('assets/admin-lte/bower_components/jquery/dist/jquery.min.js'); ?>"></script>-->
<!-- Bootstrap 3.3.7 -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
<!-- AdminLTE App -->
<script src="<?php echo site_url('assets/admin-lte/dist/js/adminlte.min.js'); ?>"></script>
<!-- bootstrap datepicker -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js'); ?>"></script>
<!-- OKZoom plugin -->
<script src="<?php echo site_url('assets/okzoom/okzoom.min.js'); ?>"></script>
  

<script>
    //Function for removing param in url
    function paramRemover(key, sourceURL) {
        var rtn = sourceURL.split("?")[0],
            param,
            params_arr = [],
            queryString = (sourceURL.indexOf("?") !== -1) ? sourceURL.split("?")[1] : "";
        if (queryString !== "") {
            params_arr = queryString.split("&");
            for (var i = params_arr.length - 1; i >= 0; i -= 1) {
                param = params_arr[i].split("=")[0];
                if (param === key) {
                    params_arr.splice(i, 1);
                }
            }
            if(params_arr != "")
            {
                rtn = rtn + "?" + params_arr.join("&");
            }
        }
        return rtn;
    }

    //Function for activating the param removing function
    function removeParam()
    {
        var currentPage = window.location.href;
        var pageWithoutTabParam = paramRemover("tab", currentPage);
        window.history.replaceState("", "", pageWithoutTabParam)
    }
    
	$(function(){
        //Remove params in url
        removeParam();
        
        <?php
            //Go to current tab
            if(isset($tab))
            {
                switch($tab)
                {
                    case "new": echo "$('#tab_new').trigger('click');"; break;
                    case "checked": echo "$('#tab_checked').trigger('click');"; break;
                    case "validated_ps": echo "$('#tab_validated_ps').trigger('click');"; break;
                    case "pending_labo": echo "$('#tab_pending_labo').trigger('click');"; break;
                    case "validated_labo": echo "$('#tab_validated_labo').trigger('click');"; break;
                    case "paid": echo "$('#tab_paid').trigger('click');"; break;
                    case "rejected": echo "$('#tab_rejected').trigger('click');"; break;
                    default: echo ""; break;
                }
            }
        ?>
		
                $("#btn-4-exportpdf").click(function(){
                    $("#clicked-button-input-exports").val('pdf_val');
                });
                
                $("#btn-4-exportxls").click(function(){
                    $("#clicked-button-input-exports").val('xls_val');
                });
        
		//Datepicker limit from future On load
		$('.datepicker').datepicker({
			format: 'dd/mm/yyyy',
			endDate: '+0d',
			autoclose: true
		});
		
        //Search on verificator tab
        $(document).on('click','#submit-query',function(){
            $("#hidden-submit").trigger("click");
        });
        
        //Refresh query on verificator panel
        $(document).on('click','#refresh-query',function(){


            // Remove all filtering
           var table = $('#example').DataTable();
			table.search( '' ).columns().search( '' ).draw();
			
        	window.location = window.location.pathname;
         });
        
        //Payment method information
        $('#frmDemande').change(function() {
            if ($('#radio_paid').prop('checked')) {
                $('#paymentMethod').show();
            } else {
                $('#paymentMethod').hide();
            }
            
            if ($('#radio_check').prop('checked')) {
                $('#checkPayment').show();
            } else {
                $('#checkPayment').hide();
            }
            
            if ($('#radio_rib').prop('checked')) {
                $('#ribPayment').show();
            } else {
                $('#ribPayment').hide();
            }
            
            if ($('#radio_refused').prop('checked')) {
                $('#paymentMethod').hide();
                $('#checkPayment').hide();
                $('#ribPayment').hide();
            }
        });
        
        //Execute the OKZoom plugin
    	$('#zoom').okzoom({
 			width: 200,
        	height: 200,
        	round: true,
  			background: "#fff",
  			backgroundRepeat: "repeat",
  			shadow: "0 0 5px #000",
  			border: "1px solid black"
    	});
        
        //Detect change on revised form and require comment - vérificateur, validateur
        var changeRevised = false;
        
        $(".revised").change(function() {
            $(".comment").attr("required","required");
            $("#comment-requirement").html("(requis)");
            changeRevised = true;
        });
        
        //Detect change on verification-status radios and require comment - vérificateur
        $(".verification-status").change(function() {
            if ($('#verified').prop('checked') && changeRevised == false) {
                $(".comment").removeAttr("required");
                $("#comment-requirement").html("(facultatif)");
            }
            else if ($('#refused').prop('checked')) {
                $(".comment").attr("required","required");
                $("#comment-requirement").html("(requis)");
            }
        });
		
		//Detect change on validation-status radios and require comment - validateur
        $(".validation-status").change(function() {
            if ($('#validated').prop('checked') && changeRevised == false) {
                $(".comment").removeAttr("required");
                $("#comment-requirement").html("(facultatif)");
            }
            else if ($('#refused').prop('checked')) {
                $(".comment").attr("required","required");
                $("#comment-requirement").html("(requis)");
            }
        });
        
        //Detect change on validation-status-labo radios and require comment - labo
        $(".validation-labo-status").change(function() {
            if ($('#refused-labo').prop('checked') || $('#en-attente-labo').prop('checked')) {
                $("#validatorLaboComment").attr("required", "required");
                $("#comment-labo-requirement").html("(requis)");
            }
            else if ($('#validated-labo').prop('checked')) {
                $("#validatorLaboComment").removeAttr("required");
                $("#comment-labo-requirement").html("(facultatif)");
            }
        });
		
		//Reset checkboxes
		function reset_checkboxes(classname)
		{
			for(var i=0; i<classname.length; i++)
			{
				if ($(classname[i]).prop('checked'))
				{
					$(classname[i]).prop('checked', false);
				}
			}
		}
        
        //Check all checkboxes on dashboard
		/*$(document).on('change','#trigger-all-checkboxes',function(){
			var checkboxes = document.getElementsByClassName("checkboxes");
				
			for(var x=0; x<checkboxes.length; x++)
			{
				if($("#trigger-all-checkboxes").prop('checked'))
				{
					$(checkboxes[x]).prop('checked', true);
				}
				else
				{
					$(checkboxes[x]).prop('checked', false);
				}
			}
		});*/
		
		
		//Multiple checkboxes
		$(document).on('click', '#btn-1', function(){
			$("#clicked-button-input-reporter").val("validate");
			$("#global-checkboxes-form").submit();
		});
		
		$(document).on('click', '#btn-2', function(){
			$("#clicked-button-input-reporter").val("reject");
			$("#global-checkboxes-form").submit();
		});
		
		$(document).on('click', '#btn-3', function(){
			$("#clicked-button-input-reporter").val("pending");
			$("#global-checkboxes-form").submit();
		});
		
		
		//Avoid dropdown menu close on click inside
		$(document).on('click', '.dropdown-menu', function (e) {
		  e.stopPropagation();
		});
	});
</script>

<!-- Optionally, you can add Slimscroll and FastClick plugins.
     Both of these plugins are recommended to enhance the
     user experience. -->


</body>

</html>
