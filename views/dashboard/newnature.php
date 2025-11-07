<?php $this->load->view('header'); ?>
<div class="hold-transition login-page home-body">
    <div class="container">
        <div class="patient-box">

            <div class="content-wrapper" 
                        style="overflow-y: auto; overflow:auto  white-space : nowrap;height:5px; 
                        width: auto;min-height: 5px; height: auto;">
                <div class="content-wrapper">
                    <section class="content-header">
                        <h1>
                            <?php echo trans('creation_nature'); ?>
                        </h1>
                    </section>
                    <section class="content">
                        <div class="nav-tabs-custom">
                            <div class="tab-content">
                                <div class="tab-pane active" id="tab_1">
                                    <div class="box-body no-padding">

                                        <form id="global-checkboxes-forms" method="post" action=""
                                            enctype="multipart/form-data">
                                            <div class="form-group">
                                                <table id="example" class="table table-striped" >
                                                    <meta charset="UTF-8">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <?php echo trans('nature_of_expense'); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo trans('codentr'); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo trans('Action'); ?>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <input type="text"  name="texte" class="form-control" required="required"/>
                                                            </td>
                                                            <td>
                                                                <input type="text"  name="code" class="form-control" required="required"/>
                                                            </td>
                                                            <td>
                                                                <input type="submit" id="formSubmit" name="formSubmit" 
                                                                    class="btn btn-primary" value="<?php echo trans('registration_btn_save'); ?>" />
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                
                                                <div class="form-group">
                                                    <a href="<?php echo site_url('dashboard/nature_de_depense') ?>"
                                                        class="btn btn-primary"><?php  echo trans('back');?></a>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
</script>
<?php $this->load->view('footer'); ?>