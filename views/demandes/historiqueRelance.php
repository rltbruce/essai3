<?php $this->load->view('header'); ?>

<?php //$user_role = $user["role"];?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Liste des dates des dernieres relances
        </h1>
        <br>
        <?php 
        ?>
        <table class="table table-striped">
            <tr>
                <th>Labo</th>
                <th>Code d'études</th>
                <th>Date de rélance</th>
            </tr>
            <?php foreach($relance as $rlc) : ?>
            <tr>
                <td><?php echo $rlc->labo; ?></td>
                <td><?php echo $rlc->code; ?></td>
                <td>
                    <?php 
                        $date       = new DateTime($rlc->dtrelance);
                        $resultdt   = $date->format('d-m-Y H:i:s');
                        echo $resultdt;
                    ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </section>
</div>

<?php $this->load->view('footer'); ?>