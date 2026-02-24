<?php $this->load->view('header'); ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <?php echo trans('detail_audit'); ?> N° <?php echo $demandeinfo['id_demande'] ; ?>  
        </h1>
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom">
		<?php $user_role = $user["role"]; ?>
		 <?php $this->load->view("dashboard/navigation"); ?>
            <ul class="nav nav-tabs">
                <li class="active"><a href="#tab_1" data-toggle="tab">Audit N° <?php echo $demandeinfo['id_demande'] ; ?> </a></li>
            </ul>
            <div class="tab-content">
			<div class="tab-pane <?php if (in_array($user_role, ["administrator"])) {echo "active";} ?>" id="tab_1">
                    
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
                        <form id="global-checkboxes-form" method="post" action="">
                                <table class="table table-striped">
                                        <tr>
											
											<th>
                                                <?php echo trans('action'); ?>
                                            </th>
											<th>
                                                <?php echo trans('detail_action'); ?>
                                            </th>
											<th>
                                                <?php echo trans('commentary'); ?>
                                            </th>
											<th>
                                                <?php echo trans('date_action'); ?>
                                            </th>
											
                                            <th>
                                                <?php echo trans('user'); ?>
                                            </th>
                                            <th>
                                                <?php echo trans('email_address'); ?>
                                            </th>
                                            
                                            <th>
                                                <?php echo trans('role'); ?>
                                            </th>
                                            <th>
                                                <?php echo trans('ip_address'); ?>
                                            </th>
										</tr>
                                        
                                            <?php foreach($detailsAudit as $audit): ?>
                                                <tr>
													
													<td>
													 <?php if ($audit->action=='CHECK_REQUEST') echo trans('CHECK_REQUEST');  
													 elseif ($audit->action=='VALIDATE_REQUEST') echo trans('VALIDATE_REQUEST'); 
													 elseif ($audit->action=='VALIDATE_LABO_REQUEST') echo trans('VALIDATE_LABO_REQUEST');
													 elseif ($audit->action=='REFUSE_REQUEST') echo trans('REFUSE_REQUEST');
													 elseif ($audit->action=='MODIFY_NEW_REQUEST') echo trans('MODIFY_NEW_REQUEST');
													 elseif ($audit->action=='SEND_LABO_REQUEST') echo trans('SEND_LABO_REQUEST');
													 elseif ($audit->action=='ACCEPT_REMB_REQUEST') echo trans('ACCEPT_REMB_REQUEST');
													 elseif ($audit->action=='REFUSE_REMB_REQUEST') echo trans('REFUSE_REMB_REQUEST');
													 elseif ($audit->action=='REFUSE_CHECKED_REQUEST') echo trans('REFUSE_CHECKED_REQUEST');
													 elseif ($audit->action=='REFUSE_AFTER_CHECKED_REQUEST') echo trans('REFUSE_AFTER_CHECKED_REQUEST');
													 elseif ($audit->action=='WAITING_REQUEST') echo trans('WAITING_REQUEST');
													 elseif ($audit->action=='VALIDATE_MASSE_NEW_REQUEST') echo trans('VALIDATE_MASSE_NEW_REQUEST');
													 elseif ($audit->action=='REFUSE_MASSE_NEW_REQUEST') echo trans('REFUSE_MASSE_NEW_REQUEST');
													 elseif ($audit->action=='UPDATE_MASSE_WAITING_REQUEST') echo trans('UPDATE_MASSE_WAITING_REQUEST');
													?>
													</td>
													<td><?php echo $audit->description; ?></td>
													<td><?php echo $audit->verificatorComment." ".$audit->validatorLaboComment." ".$audit->validatorComment." ".$audit->payerComment; ?></td>
													<td><?php 
                                                        $dates       = new DateTime($audit->date_modif);
                                                        $resultNow   = $dates->format('d-m-Y H:i:s');
                                                        echo $resultNow; 
														?>
													</td>
													<td>
													<?php
													$ci = &get_instance();
													$ci->load->model('User');
													$usr = $ci->user->getById($audit->id_user);
													?>
													<?php echo $usr->nom." ".$usr->prenom;  ?></td>
                                                    <td><?php echo $audit->mail;  ?></td>
																									
                                                    <td>
													<?php if ($audit->role=='administrator') echo trans('administrator');  
													 elseif ($audit->role=='checker') echo trans('verificator');
													elseif ($audit->role=='validator') echo trans('validator');	
													elseif ($audit->role=='patient') echo "Patient";
													elseif ($audit->role=='labo') echo "Labo";
													?>
													</td>
                                                    <td><?php echo $audit->ip;  ?></td>
                                                    <!--td><?php //echo $audit->description;  ?></td-->
                                                    
                                                </tr>
                                            <?php endforeach; ?>
											</table>
                                <input type="hidden" id="clicked-button-input-reporter" name="clicked_button" value="" />
                        </form>
						<a class="btn btn-primary" href="<?php echo site_url("dashboard/audit");?>"><?php echo trans('back'); ?></a>
<?php $this->load->view('footer'); ?>


