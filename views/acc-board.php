<style>
.skin-blue .wrapper, .skin-blue .main-sidebar, .skin-blue .left-side { background-color : #ffffff !important; }
</style>

<?php $this->load->view('header'); ?>


<div class="container-fluid">
      
      <h1>Tableau de bord</h1>
     
      <ul class="nav nav-tabs">
        <li class="active"><a href="#demandes" data-toggle="tab">Nouvelles</a></li>
        <li><a href="#verifier" data-toggle="tab">Vérifier</a></li>
        <li><a href="#valider" data-toggle="tab">Valider</a></li>
      </ul>
      
      
      <div class="tab-content">
        <div id="demandes" class="tab-pane fade in active">
            <form class="navbar-form navbar-left" role="search">
                <div class="form-group">
                    <input type="text" class="form-control" placeholder="Rechercher">
                </div>
                <button type="submit" class="btn btn-default">Go</button>
            </form>
        </div>
        <div id="verifier" class="tab-pane fade">
          <h3>Verification</h3>
        </div>
        <div id="valider" class="tab-pane fade">
          <h3>Validation</h3>
        </div>
</div>

<div style="margin: 100px 0 !important"></div>
<?php $this->load->view('footer'); ?>
