
<form method="post" action="">
	<label for="pseudo">Pseudo : </label>
	<input type="text" name="pseudo" value="<?php echo set_value('pseudo'); ?>" />
	<?php echo form_error('pseudo'); ?>
	<br>
	<label for="mdp">Mot de passe :</label>
	<input type="password" name="mdp" value="" />
	<?php echo form_error('mdp'); ?>
	<br>
	<input type="submit" value="Envoyer" />
</form>

