<?php $this->load->view('header'); ?>
<?php $user_role = $user["role"];
$nomPatient="";
$idPatient = 0;
$emailPatient ="";
if (!empty($patient['username'])){
    $nomPatient  = $patient['username'] .' '.$patient['name'];
    $idPatient = $patient['id'];
    $emailPatient = $patient['email'];
}

$disabled = "";
if(!in_array($user_role, ["administrator", "checker"])):
$disabled = "disabled='disabled'";
endif;

$nbMsgNonLu = 0;
foreach($list_patientNonLu  as $keyNl => $valueNl){
    $nbMsgNonLu = $nbMsgNonLu + $valueNl["nb"];
}
$this->session->set_userdata('nbMsgNonLu',$nbMsgNonLu);
?>

<!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/css/bootstrap.min.css'); ?>">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/font-awesome/css/font-awesome.min.css'); ?>">
    <!-- Ionicons -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/Ionicons/css/ionicons.min.css'); ?>">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/dist/css/AdminLTE.min.css'); ?>">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/plugins/iCheck/square/blue.css'); ?>">
    <!-- bootstrap datepicker -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css'); ?>">
    <!-- PS -->
    <link rel="stylesheet" href="<?php echo site_url('assets/css/style.css'); ?>">
	
	<link rel="shortcut icon" href="https://pharmaspecific.com/wp-content/uploads/2015/10/PS_logo_chromo_4coul_300.png"/>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    
    <!-- jQuery 3 -->
    <script src="<?php echo site_url('assets/admin-lte/bower_components/jquery/dist/jquery.min.js'); ?>"></script>
    <!-- Bootstrap 3.3.7 -->
    <script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
    <!-- iCheck -->
    <script src="<?php echo site_url('assets/admin-lte/plugins/iCheck/icheck.min.js'); ?>"></script>
    <!-- bootstrap datepicker -->
    <script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js'); ?>"></script>
    <!-- Google Map library -->
	<!--script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDq-69rw96aKWAprlPNDjKpdJ-tYEZne4s&libraries=places,geometry"></script-->
    
      <!-- Dialog library -->
	<!--<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBSYzE5NAIFz3hovepBqQ91NluAS7DqgRAS&libraries=places&sensor=true" async defer></script>-->
    <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.2/jquery.min.js"></script>
	<script src="http://ajax.aspnetcdn.com/ajax/jquery.ui/1.8.9/jquery-ui.js" type="text/javascript"></script>
	<link href="http://ajax.aspnetcdn.com/ajax/jquery.ui/1.8.9/themes/blitzer/jquery-ui.css"
    rel="stylesheet" type="text/css" />
   
     <!-- bootstrap datepicker -->
    <script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js'); ?>"></script>
    
<script>
 

	//Redirect to https POUR TEST 
		if (location.protocol != 'https:')
		{
 			location.href = 'https:' + window.location.href.substring(window.location.protocol.length);	
		}
		
		    </script>
 <script type="text/javascript">
 
function submitForm()
{
	//alert('test');
  document.getElementById('frmPatient').submit();
}
</script>  

    

<div class="hold-transition login-page home-body" >
<div class="container" >
        <div class="patient-box" >
        
        <div class="login-box-body" style="background:#FAFAFA">
         <section class="content-header">
         
         <div class="row rowDep" >
         <div class="col-xs-3" style="align: left;">
         	<div class="input-group" style="width:100%">
         		<h3><?php echo trans('message_administrator') ; ?></h3>
         		<form   action="" method="post" id="frmPatient" >
                	<select class="form-control" id="patientId" name="patient" onchange="javascript:submitForm();">
                   		<option value=""  ><?php  echo "Veuillez choisir un patient";?></option>
                       <?php 
                       $nbMsgNonLu = 0;
                       foreach($list_patient  as $key => $value) : 
                       $nb = $value["nb"]; ?>
                       		<?php foreach($list_patientNonLu  as $keyNl => $valueNl) :?>
                       		<?php 
                       	 
                       	         if($value["idExp"] == $valueNl["idExp"]){
                       	        $nb = $valueNl["nb"];
                       	        break;
                       	    }
                       	    
                       	endforeach; ?>
                       <option <?php if($value["idExp"] == $idPatient) : ?>selected="selected"<?php endif; ?> value="<?php echo $value["idExp"];?>"><?php echo $value["prenomPatient"].' '.$value["nomPatient"].' ('.$nb.' non lu)';?></option>
                                    
                       <?php endforeach;?> 
                      
                   	</select>
                   	
                   	
                   </form>
         	</div>
         </div>
         
          </div>
       			 
            			
        		
    			</section>
                <div class="login-logo" >
                   
                </div>
    <!-- Content Header (Page header) -->
    
    <!-- Main content -->
    <section class="content" >
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom" style="background:#FAFAFA">
        <?php if (!empty($new_message)) {?>
            <ul class="nav nav-tabs" >
                <!--  <li class="active"><h4><a href="#tab_1" data-toggle="tab"><?php echo trans('txt_administrator') ." : " .$user["username"].'  '.$user["name"] ?> </a><h4></li>-->
              <li class="active"><h4><a href="#tab_1" data-toggle="tab"><?php echo "PHARMASPECIFIC";?> </a><h4></li>
            
            </ul>
           <?php }?> 
            <div class="tab-content" >
                <div class="tab-pane active" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding" style="overflow-y: auto; overflow:auto  white-space : nowrap;height:500px; width: auto;">
					
					
                    
                      <?php
                      $Maxid = 0;
                      if (!empty($new_message)) : foreach ($new_message as $dem):	?>
                        <fieldset>
                       <div class="form-group">
                       		<?php if (!empty($dem->msgNouv)) {?>
                            <div class="col-xs-6">
                            	<div class="col-xs-12 blcMessage blcExp" style="color:white;text-align:left;background:rgba(139,60,140,.5);">
                                	<div class="timeLeft" style="color:#337ab7; "><?php  echo "<b>".trans("txt_patient") ."</b>: <i>".$nomPatient .', '.$dem->date_msg.'</i>';?></div>
                                	<h4 style="text-align:left;"><?php echo $dem->msgNouv;?></h4>
                                	
                                	
                            	</div>
                            	<?php 
                            	$lu = "Envoye";
                            	if (!empty($dem->lu) && $dem->lu == '1') {
                            	    $lu = "Vu";
                            	}?>
                                	<div  style="color:#337ab7;position: absolute;bottom: -20px;padding-top: 115px;left: 0;"></div>
                                	
                                	<div style="color:#337ab7;position: absolute;bottom:-1px;right:60px;font-size:12px;"><i><?php echo $lu ;?></i></div>
                            </div>
                            
                            <?php }else{?>
                           <div class="col-xs-6">
                            	<div class="col-xs-12 blcMessage blcExp" style="color:white;text-align:left;background:#FFFFFF;">
                                	<div class="timeLeft" style="color:#FFFFFF;">.vvv</div>
                                	<h4 style="text-align:left;color:#FFFFFF;">vvv.</h4>
                               </div>
                            	
                            </div>
                            
                            <?php }?>
                         </div>
                         </br></br>
                         <div class="form-group" >   
                            <?php if (!empty($dem->msgRep)) {
                            ?>
                            <div class="col-xs-6" >
                            	<div class="col-xs-12 blcMessage blcAdmin" style="color:gray;text-align:right;background:rgba(139,60,140,.15);">
                                	<!--  <div class="timeRight" style="width:auto;color:#337ab7;"><?php echo "<b>".trans('txt_administrator')."</b>: <i>".$dem->prenomAdmin . ' '.$dem->nomAdmin  .' '.$dem->date_rep.'</i>';?></div>-->
                                	<div class="timeRight" style="width:auto;color:#337ab7;"><?php echo "<b>PHARMASPECIFIC</b>: <i>".', '.$dem->date_rep.'</i>';?></div>
                                	
                                	<h4 style="text-align:left;"><?php echo $dem->msgRep;?></h4>
                            	</div>
                            </div> 
                            <?php 
                            $lu_rep = "Envoyee";
                            if (!empty($dem->lu_rep) && $dem->lu_rep == '1') {
                                $lu_rep = "Vuee";
                            }?>
                                	<div class="seeRight" style="text-align:Right;"></div>
                                	
                                	<div class="seeRight" style="text-align:Right;"><?php echo $lu_rep ;?></div>
                                	
                         </div>
						<?php }?>
					
					</fieldset>
						<?php
						if ($dem->id > $Maxid){
						    $Maxid = $dem->id;
						    $msgRep = $dem->msgRep;
						}
						endforeach; endif;?>
					
                  
                    <!-- /.box-body -->
                </div>
                <?php if (!empty($new_message)) {?>
					<form   action="" method="post" id="frmDemande" >
					<input type="hidden" name="IdMsg" value="<?php echo $Maxid ;?>">
					<input type="hidden" name="patient" value="<?php echo $idPatient ;?>">
					<input type="hidden" name="email" value="<?php echo $emailPatient ;?>">
					<input type="hidden" name="msgRep" value="<?php echo $msgRep ;?>">
						<div class="col-xs-10 resetPad">	
						    <textarea name="msgNouv" class="comment" style="alig:center;width: 100%; height:5%;"></textarea>
						</div>
                        <div class="col-xs-1">
                            <input type="submit" id="formSubmit" name="formSubmit" class="btn btn-primary" value="<?php echo trans('send') ; ?>"/>
                        </div>
						
                    </form>
                    <?php }?>
                     <br><br>
                     <div class="col-xs-3 pl-7">
					  <a class="btn btn-primary"  href="<?php echo site_url("dashboard"); ?>"><?php echo trans('back') ; ?></a>
                   
                   </div>
                <!-- /.tab-pane -->
            </div>
         
           
            <!-- /.tab-content -->
        </div>
        <!-- nav-tabs-custom -->
    </section>
  
    </div>
   <br><br>
    </div>
</div>

</div>

</div>

<?php $this->load->view('footer'); ?>

     
                        