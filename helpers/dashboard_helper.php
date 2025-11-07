<?php
    if ( ! defined('BASEPATH')) exit('No direct script access allowed');

    function sort_icon($champ)    
    {
        if(isset($_GET["sort_by"]) && $_GET["sort_by"] == $champ)
        { 
            echo '<i class="fa fa-sort"></i>';
        }
    }
	
	function filter_icon($champ)    
    {
        if(isset($_POST["filter_criteria"]) && $_POST["filter_criteria"] == $champ)
        { 
            echo '<i class="fa fa-filter"></i>';
        }
    }
	
    function highlight($text, $words)
    {
        $highlighted = preg_filter('/' . preg_quote($words, '/') . '/i', '<span class="highlighted">$0</span>', $text);
        if (!empty($highlighted)) {
            $text = $highlighted;
        }
        return $text;
    }
	
	function filter_like_excel($th_title, $field_name, $field_table_name, $demands, $all_demands)
	{
		?>
			<div class="dropdown dashboard-dropdown">
				<span class="dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<?php echo $th_title; ?>
					<?php sort_icon($field_name); ?>
					<?php filter_icon($field_name); ?>
				</span>
			
				<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
					<form method="post" action="">
						<div class="entry-list">
							<?php
								$fields = [];
								
								foreach($demands as $dem)
								{
									$demands_array[] = $dem->$field_table_name;
								}
								
								if(!isset($_POST["filter_criteria"]))
								{
									$all_demands = $demands;
								}
								
								foreach($all_demands as $dem)
								{	
									if ( in_array($dem->$field_table_name, $fields) )
									{
										continue;
									}
									$fields[] = $dem->$field_table_name;
								}
								
								sort($fields);
								
								foreach($fields as $key => $value)
								{
                                                                        $value_display = "";
                                                                        switch ($value):
                                                                            case "NEW":
                                                                                $value_display = "nouvelle";
                                                                                break;
                                                                            case "CHECKED":
                                                                                $value_display = "vérifiée";
                                                                                break;
                                                                            case "VALIDATED_PS":
                                                                                $value_display = "à envoyer au labo";
                                                                                break;
                                                                            case "PENDING_LABO":
                                                                                $value_display = "vérifiée par PHARMASPECIFIC";
                                                                                break;
                                                                            case "VALIDATED_LABO":
                                                                                $value_display = "validée par le LABO";
                                                                                break;
                                                                            case "PAID":
                                                                                $value_display = "remboursée";
                                                                                break;
                                                                            case "REJECTED":
                                                                                $value_display = "refusée";
                                                                                break;
                                                                            default:
                                                                                $value_display = $value;
                                                                        endswitch;
									?>
										<label>
											<input type="checkbox" class="<?php echo $field_name; ?>" name="<?php echo $field_name; ?>[]" value="<?php echo $value; ?>" <?php if(in_array($value, $demands_array)){ echo "checked"; } ?> /> <?php echo $value_display; ?>
										</label>
										<br />
									<?php
								}
							?>
						</div>
						
						<div>
							<input type="hidden" name="filter_criteria" value="<?php echo $field_name; ?>" />
							<input type="submit" value="Filtrer" />
							<input type="button" value="Effacer" onclick="javascript:reset_checkboxes('<?php echo $field_name; ?>');" />
						</div>
					</form>
				</div>
			</div>
		<?php
	}