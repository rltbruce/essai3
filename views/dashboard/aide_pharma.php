<?php $this->load->view('header'); 
?>

<!-- Content Wrapper. Contains page content -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo trans('aide'); ?>
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom">
            <div class="tab-content">
                <div class="tab-pane active" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
					 <?php $user_role = $user["role"]; ?>
					<form  action="" method="post" id="frmDemande" enctype="multipart/form-data" >
                       				
					<fieldset>
                            <div class="form-group">
                                <div class="row">
								<?php 
								
								if(in_array($user_role, ["checker","validator"])){
								?>
                                
                                    <div class="col-xs-3">
                                        <legend><?php echo trans('manu_pharma'); ?></legend>
                                        <div>
											<?php 
												$filename = site_url('manuels/pharma/DC-SUP-416 Manuel dutilisation verif valid admin V1 08dec20.pdf');
												$file = explode(".", $filename);
												$file_extension = end($file);
												
												?>
														<iframe src="<?php echo site_url('manuels/pharma/DC-SUP-416 Manuel dutilisation verif valid admin V1 08dec20.pdf'); ?>" width="150" height="150" align="middle" border-width:2px></iframe> <br/> <br/>
												        <p><a href="<?php echo site_url('manuels/pharma/DC-SUP-416 Manuel dutilisation verif valid admin V1 08dec20.pdf'); ?>" class="btn btn-primary" target="_blank"><?php echo trans('view_real_sieze'); ?></a></p>
										</div> 
										
                                    </div>
									
								<?php  }?>
                            </div>
						</form>
					 <a class="btn btn-primary" href="<?php echo site_url('/dashboard'); ?>"><?php echo trans('back'); ?></a>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.tab-pane -->
            </div>
            <!-- /.tab-content -->
        </div>
        <!-- nav-tabs-custom -->
    </section>
</div>
<?php $this->load->view('footer'); ?>