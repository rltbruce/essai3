<?php $this->load->view('header'); ?>




<script>
 

	//Redirect to https POUR TEST 
		if (location.protocol != 'https:')
		{
 			location.href = 'https:' + window.location.href.substring(window.location.protocol.length);	
		}
</script>
   
<script type="text/javascript" src="https://js.stripe.com/v2/"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
<script>
function myFunction() {
	  //myVar = setTimeout(showPage, 3000);
	}

Stripe.setPublishableKey('pk_test_51IoUEDEmPB9bHPXEDqmLq9zzIXBhRMzXiqMAQ35RomDtZEaXIOGaScvQvUuNlu2FmIrx3AUpg6OFWAXHYtY7xbW3000u7wX8pY')
var $form= $("#payment_form");
$form.submit(function (e){
	e.preventDefault();
	$form.find('.button').attr('disabled',true);
	Stripe.card.createToken({$form},function( status,response){
		if (response.error){
			$form.find('.message').remove();
			$form.prepend('<div class="ui negative mesage"> <p>resultat erreur:'+response.error.message+'</p></div>');
		}else{
			 var token = response.id;
			$form.append('<input type="hidden" name="stripToken">').val(token);
			$form.get(0).submit();
		}
	
	});
});

</script>
    

<div class="hold-transition login-page home-body" >
<div class="container" >
        <div class="patient-box" >
        
        <div class="login-box-body" style="background:#FAFAFA">
         <section class="content-header">
       			 <h1>
            			<?php echo trans('payment_demand'); ?>
        		</h1>
    			</section>
                <div class="login-logo" >
                   
                </div>
    <!-- Content Header (Page header) -->
    
    <!-- Main content -->
    <section class="content" >
        <!-- Custom Tabs -->
        <div class="nav-tabs-custom" style="background:#FAFAFA">
        
            <ul class="nav nav-tabs" >
                 <li class="active"><h4><a href="#tab_1" data-toggle="tab"><?php echo trans('demand'); ?> N°44444</a><h4></li>
            </ul>
            
            <div class="tab-content" >
                <div class="tab-pane active" id="tab_1">
                    <!-- /.box-header -->
                    <div class="box-body no-padding">
					
					 <form action="" id="payment_form" method="post">
					 <legend><h4><a href="#" data-toggle="tab"><?php echo utf8_encode(trans('beneficiaire')). "/".trans('paiement'); ?></a></h4></legend>	
			
						
			<div class="form-group" style="width:49%">
                            <label><b><?php echo trans('payment_name'); ?></b></label>
                            <input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
							name="name"  placeholder="votre nom" class="form-control" />
                        </div>
									
			<div class="form-group" style="width:49%">
                            <label><b><?php echo trans('payment_email'); ?></b></label>
                            <input type="email" name="email"placeholder="votre@email.fr" class="form-control" />
							
			 </div>			
			
						
			<div class="form-group" style="width:49%">
                            <label><b><?php echo "Information sur la carte bleu" ?></b></label>
                            <input type="text" placeholder="Votre code de carte blue"  data-stripe="number" class="form-control"/>
                            <br>
                            <div class="row rowDep" >
                               	<div class="col-xs-4">
                               		<input type="text" placeholder="MM"  data-stripe="exp_month" class="form-control"/>
                               	</div>
                               	<div class="col-xs-4">
                               		<input type="text" placeholder="YY" data-stripe="exp_year" class="form-control"/>
                               	</div>
                               	<div class="col-xs-4">
                               		<input type="text" placeholder="CVC"  data-stripe="cvc" class="form-control"/>
                               	</div>
                             </div>
           </div>
           <div class="form-group">
							<a href="<?php echo site_url('dashboard/validated_labo') ?>" class="btn btn-primary"><?php echo trans('cancel'); ?></a>
                            <button class="ui button" type="submit">Payer</button>
           </div>
                        
                        </br>
					 </form>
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
    </div>
</div>
</div>



<?php $this->load->view('footer'); ?>
     





							
                           

                     	 