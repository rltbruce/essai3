<div class="form-group" style="width:49%">
    <label><b><?php echo trans('payment_firstname'); ?></b></label>
    <input type="text" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode > 31 && event.charCode < 33) || (event.charCode == 8)|| (event.charCode == 38)|| (event.charCode == 39)|| (event.charCode == 45) || (event.charCode == 46) || (event.charCode > 107)"
        name="tierFirstName" value="<?= $payment_firstname ?>" class="form-control" <?php echo $disabled; ?> />
</div>