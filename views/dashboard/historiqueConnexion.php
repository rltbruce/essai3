<?php $this->load->view('header'); ?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <a><th> Liste des dates des dernières connexions</th></a>
        </h1>
        <br>
        <?php 
        ?>
        <table class="table table-striped">
            
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date de connexion</th>
            </tr>
            
            <?php foreach ($date_conx as $cnx): ?>
                <tr>
                    <td>
                        <?php 
                            echo  $cnx['name'];
                        ?>
                    </td>
                    <td>
                        <?php 
                            echo  $cnx['username'];
                        ?>
                    </td>
                    <td>
                        <?php 
                            $dateTime = new DateTime($cnx['dtconnexion']);
                            echo  $dateTime->format(' d/m/Y H:i:s').'</br>';
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>
</div>

<?php $this->load->view('footer'); ?>