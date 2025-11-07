<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo trans('title_site') ?></title>

    <style>
        @font-face {
            font-family: Calibri;
        }

        .flex-row {
            display: flex;
            align-items: flex-end;
            /* Aligne les éléments en bas */
        }
    </style>
    <script>
        //POUR TEST
        if (location.protocol != 'https:') {
            location.href = 'https:' + window.location.href.substring(window.location.protocol.length);
        }
    </script>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet"
        href="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/css/bootstrap.min.css'); ?>">
    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="<?php echo site_url('assets/admin-lte/bower_components/font-awesome/css/font-awesome.min.css'); ?>">
    <!-- Ionicons -->
    <link rel="stylesheet"
        href="<?php echo site_url('assets/admin-lte/bower_components/Ionicons/css/ionicons.min.css'); ?>">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/dist/css/AdminLTE.min.css'); ?>">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/plugins/iCheck/square/blue.css'); ?>">
    <!-- PS -->
    <link rel="stylesheet" href="<?php echo site_url('assets/css/style.css'); ?>">

    <link rel="shortcut icon"
        href="https://pharmaspecific.com/wp-content/uploads/2015/10/PS_logo_chromo_4coul_300.png" />
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <style>
        .custom_class_ahref {
            color: #ffffff !important;
            font-size: 21px;
            font-weight: bold;
        }

        .custom_class_ahref:hover {
            color: #000000 !important;
            font-size: 21px;
            font-weight: bold;
        }

        .fieldsetFils {
            border: 1px solid black;
            padding: 0px 10px 10px 10px;
            border-radius: 5px;
        }
    </style>
    </style>

    <link rel="stylesheet" type="text/css" href="<?php echo site_url('assets/css/dataTables.bootstrap.min.css'); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo site_url('assets/css/jquery.dataTables.min.css'); ?>">
    <link href="https://cdn.datatables.net/plug-ins/1.10.12/features/searchHighlight/dataTables.searchHighlight.css"
        rel="stylesheet" />
    <link href="https://cdn.datatables.net/plug-ins/preview/searchPane/dataTables.searchPane.min.css"
        rel="stylesheets" />
    <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.0.4/css/rowGroup.dataTables.min.css" />
    <!-- bootstrap datepicker -->
    <link rel="stylesheet"
        href="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/dist/css/skins/skin-blue.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo site_url('assets/css/style.css'); ?>">

    <style>
        div.dt-searchPanes {
            display: flex;
            flex-direction: row;
            flex-wrap: nowrap;
            justify-content: space-around;
            align-content: flex-start;
            align-items: stretch;
            height: 200px
        }

        div.dt-searchPanes div.pane {
            position: relative;
            flex: 1;
            margin: 1em 0.5%;
            border: 1px solid #ccc;
            border-radius: 3px
        }

        div.dt-searchPanes div.pane button[type=button] {
            display: none
        }

        div.dt-searchPanes div.pane.filtering button[type=button] {
            display: block;
            position: absolute;
            right: 6px;
            top: 6px;
            border: 1px solid #999;
            background: rgba(0, 0, 0, 0.1);
            border-radius: 16px;
            cursor: pointer
        }

        div.dt-searchPanes div.pane.filtering button[type=button]:hover {
            background: rgba(0, 0, 0, 0.2)
        }

        div.dt-searchPanes div.pane div.title {
            box-sizing: border-box;
            height: 46px;
            padding: 9px 0.35em;
            font-size: 0.9em;
            background-color: #e8e9eb;
            border-bottom: 1px solid rgba(0, 0, 0, 0.15);
            text-align: center
        }

        div.dt-searchPanes div.pane div.scroller {
            position: absolute;
            top: 56px;
            bottom: 0;
            left: 0;
            right: 0;
            overflow: auto
        }

        div.dt-searchPanes div.pane div.scroller ul {
            list-style: none;
            margin: 0;
            padding: 0
        }

        div.dt-searchPanes div.pane div.scroller ul li {
            position: relative;
            margin: 0;
            padding: 0;
            cursor: pointer
        }

        div.dt-searchPanes div.pane div.scroller ul li:nth-child(odd) {
            background: rgba(0, 0, 0, 0.03)
        }

        div.dt-searchPanes div.pane div.scroller ul li.selected {
            background: #3276b1;
            color: white
        }

        div.dt-searchPanes div.pane div.scroller ul li span.label {
            display: inline-block;
            box-sizing: border-box;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            width: 85%;
            vertical-align: middle;
            padding: 0.2em 0.3em
        }

        div.dt-searchPanes div.pane div.scroller ul li span.count {
            display: inline-block;
            width: 14%;
            margin-right: 1%;
            font-size: 0.8em;
            text-align: center;
            background-color: rgba(50, 118, 177, 0.5);
            border-radius: 3px
        }

        div.dt-searchPanes div.pane div.scroller ul li span.label {
            color: #000;
            text-align: left;
            font-family: sans-serif;
        }

        a.dt-button {
            background: #3c8dbc !important;
            color: #ffffff !important;
            margin-right: 1px !important;
        }

        #example_filter {
            float: left;
        }

        #example_filter label input[type=search] {
            height: 25px;
            background-color: #ffffff;
            border-radius: 5px;
            border: none;
            outline: none !important;
            border-bottom: solid: 1px #000 important;
        }

        .dataTables_wrapper .ui-toolbar {
            background-color: rgba(139, 60, 140, .5);
            padding: 15px 0 8px 8px !important;
        }

        #filtre-avance {
            background-color: #efefef;
        }

        #filtre-avance .dt-searchPanes+.dt-searchPanes {
            display: none !important;
        }

        .ui-corner-br {
            displayxx: none;
        }

        tfoot {
            font-weight: bold;
        }

        tfoot tr td {
            text-align: right;
        }

        div.ui-buttonset a.buttons-colvis {
            display: none !important;
        }

        .dataTables_length {
            margin-top: -35px;
            margin-left: 0px;
        }

        #example_length {
            position: absolute;
            top: 4.5rem;
            right: 1rem;
            ;
        }

        .marquee-rtl {
            overflow: hidden;
            /* important */
            max-width: 29em;
            /* A ADAPTER */

        }

        .marquee-rtl>div {
            display: inline-block;
            /* important */
            white-space: nowrap;
            /* important */
            animation: defilement-rtl 15s infinite linear;
            /* d�filement */
            cursor: pointer;
            padding: 10px 1em 0px 50%;
        }

        .marquee-rtl:hover>div {
            animation-play-state: paused;
            /* met en pause le d�filement */
        }

        .marquee-rtl>div:first-letter {
            font-weight: 500;

        }

        @keyframes defilement-rtl {
            0% {
                -webkit-transform: translate(0);
                transform: translate(0);
            }

            100% {
                -webkit-transform: translate(-100%);
                transform: translate(-100%);
            }
        }

        h2,
        p {
            text-align: center;
        }

        .marquee-rtl {
            margin: 0em 0em;
            border: 0px #FFFFFF;
            box-shadow: 0 .25em .5em #CCC, inset 0 0 1em .25em #FFF;
        }

        .marquee-rtl>div {
            font-size: 1em;
        }

        #loader {
            position: absolute;
            left: 50%;
            top: 50%;
            z-index: 1;
            width: 120px;
            height: 120px;
            margin: -76px 0 0 -76px;
            border: 16px solid #f3f3f3;
            border-radius: 50%;
            border-top: 16px solid darkmagenta;
            border-bottom: 16px solid darkmagenta;
            -webkit-animation: spin 2s linear infinite;
            animation: spin 2s linear infinite;
        }

        @-webkit-keyframes spin {
            0% {
                -webkit-transform: rotate(0deg);
            }

            100% {
                -webkit-transform: rotate(360deg);
            }
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        #idEtude {
            background-color: #f0f0f9;
            /* Couleur d'arrière-plan */
            border: 1px solid #ccc;
            /* Bordure */
            border-radius: 4px;
            /* Coins arrondis */
            padding: 10px;
            /* Espacement intérieur */
            font-size: 16px;
            /* Taille de la police */
            color: #333;
            /* Couleur du texte */
            width: 100%;
            /* Largeur */
            box-sizing: border-box;
            white-space: nowrap;
        }

        #idEtude option {
            background-color: #fff;
            /* Couleur d'arrière-plan des options */
            color: #333;
            /* Couleur du texte des options */
            padding: 10px;
        }

        /* Change la couleur du select au survol */
        #idEtude:hover {
            border-color: #007bff;
            /* Couleur de la bordure au survol */
        }
    </style>

    <script type="text/javascript">
        function inite() {
            $("#km_5000_addition").val('0');
            $("#km_5000_20000_addition").val('0');
            $("#km_20000_addition").val('0');
        }
        window.onload = inite;
    </script>

</head>

<body class="hold-transition login-page" onload="myFunction();" onunload="myFunction();">
    <header class="main-header" style="background-color:#6E0095!important;">
        <nav class="navbar navbar-static-top">
            <div class="container">
                <div class="navbar-header">
                    <a href="<?php echo site_url("/"); ?>" class="navbar-brand"><img alt=""
                            src="<?php echo base_url('assets/images/PS_logo_4coul-WH.png');  ?>"></a>
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                        data-target="#navbar-collapse">
                        <i class="fa fa-bars"></i>
                    </button>
                </div>
                <div class="collapse navbar-collapse pull-left" id="navbar-collapse"></div>
                <div class="navbar-custom-menu" style="margin-right: 10%!important;">
                    <ul class="nav navbar-nav">

                        <?php $langue = $this->session->userdata('site_lang'); ?>
                        <?php

                    switch ($langue) {
                        case 'french':
                            $langue = 'Français';
                            break;
                        case 'english':
                            $langue = 'English';
                            break;
                        case 'espagnol':
                            $langue = 'Espa&ntilde;ol';
                            break;
                        case 'neerlandais':
                            $langue = 'N&eacute;erlandais';
                            break;
                        default:
                            break;
                    }
                    ?>

                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><?php echo $langue; ?><span class="caret"></span></a>
                            <ul class="dropdown-menu" role="menu">
                                <li class="selected"><a
                                        href="<?php echo site_url('LanguageSwitcher/switchLang?language=fr');?>"><?php echo trans('french');?></a>
                                </li>
                                <li><a
                                        href="<?php echo site_url('LanguageSwitcher/switchLang?language=en');?>"><?php echo trans('anglais');?></a>
                                </li>
                                <li><a
                                        href="<?php echo site_url('LanguageSwitcher/switchLang?language=esp');?>"><?php echo trans('espagnol');?></a>
                                </li>
                                <li><a
                                        href="<?php echo site_url('LanguageSwitcher/switchLang?language=nl');?>"><?php echo trans('neerlandais');?></a>
                                </li>

                            </ul>
                        </li>

                    </ul>
                </div>
                <!-- /.navbar-custom-menu -->
            </div>
            <!-- /.container-fluid -->
        </nav>
    </header>
    <div>
        <div class="" style="margin-left:20px; margin-right:20px !important">
            <div class="patient-box">

                <div class="login-box-body" style="background:#FAFAFA; border:1px solid darkmagenta">
                    <section class="content-header">
                        <h3>
                            <?php echo trans('historique'); ?>
                        </h3>
                        <div id="showDoublon" style="display:none;color:red">
                            <span><?php echo trans('tentative_doublon') ?></span></div>
                    </section>

                    <!-- Content Header (Page header) -->

                    <!-- Main content -->
                    <section class="content">
                        <!-- Custom Tabs -->
                        <div class="nav-tabs-custom" style="background:#FAFAFA">

                            <div class="tab-content">
                                <div class="tab-pane active" id="tab_1">

                                    <!-- /.box-header -->
                                    <div class="box-body no-padding">
                                        <div id="loader"></div>
                                        <div style="display:none;" id="myDiv" class="animate-bottom">
                                            <form onSubmit="" action="" method="post" enctype="multipart/form-data">
                                                <table id="exemple" class="table table-striped">
                                                    <thead>
                                                        <tr>

                                                            <th>
                                                                <?php echo trans('action'); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo trans('description'); ?>
                                                            </th>

                                                            <th>
                                                                <?php echo trans('date_modification'); ?>
                                                            </th>
                                                            <th>
                                                                <?php echo trans('user_nom'); ?>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                            if(!empty($historique)) : foreach($historique as $histo):
                                            ?>

                                                        <tr>
                                                            <td><?php echo trans($histo->action); ?></td>
                                                            <td>
                                                                <?php $detailModif=array();
                                                                    if ($histo->description) {
                                                                        $detailModif= json_decode($histo->description);
                                                                        
                                                                    }
                                                                ?>
                                                                <?php
                                                                        foreach($detailModif as $detail){
                                                                            if($histo->action=="creation"){?>

                                                                                <span>-<?php echo trans("amendements") ?> :<b><?php echo $detail->montant ?></b></span><br>
                                                                                <span>-<?php echo trans("dateChangeOrder") ?> :<b><?php echo $detail->date ?></b></span><br>
                                                                                <span>-<?php echo trans("justificatif") ?> :<b><?php echo $detail->justificatif ?></b></span><br>
                                                                            <?php }else{ ?>
                                                                                <span>-<?php echo trans($detail->label1) ?> <b><?php echo $detail->oldVal ?></b> <?php echo trans($detail->label2) ?> <b><?php echo $detail->newVal ?></b></span><br>
                                                                                <?php } ?>
                                                                        <?php } ?>
                                                                   

                                                            </td>
                                                            <td><?php
                                                                $dates       = new DateTime($histo->date_creation);
                                                                $resultNow   = $dates->format('d/m/Y');
                                                                echo $resultNow;
                                                                ?>
                                                            </td>
                                                            <td><?php echo $histo->nom_user; ?></td>

                                                        </tr>
                                                        <?php endforeach; endif; ?>
                                                    </tbody>
                                                </table>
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

                    <div class="form-group">
                        <a class="btn btn-primary" href="<?php echo site_url('AmendementEtude/showAmendement')?>/<?php echo $amendement->id_etude ; ?>"><?php echo trans('back'); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

<!-- jQuery 3 -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/jquery/dist/jquery.min.js'); ?>"></script>
<!-- Bootstrap 3.3.7 -->
<script src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
<!-- iCheck -->
<script src="<?php echo site_url('assets/admin-lte/plugins/iCheck/icheck.min.js'); ?>"></script>
<script src="https://ajax.aspnetcdn.com/ajax/jquery.ui/1.12.1/jquery-ui.js" type="text/javascript"></script>

<!-- datatable js -->
<script type="text/javascript" src="<?php echo site_url('assets/js/jquery-3.5.1.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/jquery.dataTables.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/dataTables.jqueryui.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/dataTables.buttons.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/buttons.jqueryui.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/jszip.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/pdfmake.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/vfs_fonts.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/buttons.html5.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/buttons.print.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/app.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/jquery.mark.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/datatables.mark.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/buttons.colVis.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/dataTables.select.min.js'); ?>"></script>
<script type="text/javascript" src="<?php echo site_url('assets/js/buttons.flash.min.js'); ?>"></script>

<script type="text/javascript" src="<?php echo site_url('assets/js/dataTables.searchPanes.min.js'); ?>"></script>

<script src="https://bartaz.github.io/sandbox.js/jquery.highlight.js"></script>
<script src="https://cdn.datatables.net/plug-ins/1.10.12/features/searchHighlight/dataTables.searchHighlight.min.js">
</script>
<script src="https://cdn.datatables.net/plug-ins/preview/searchPane/dataTables.searchPane.min.js"></script>
<script src="https://cdn.datatables.net/rowgroup/1.1.2/js/dataTables.rowGroup.min.js"></script>
<!-- bootstrap datepicker -->
<script
    src="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js'); ?>">
</script>

<script type="text/javascript">
    var myVar;

    function myFunction() {
        myVar = setTimeout(showPage, 1000);
    }

    function showPage() {
        document.getElementById("loader").style.display = "none";
        document.getElementById("myDiv").style.display = "block";
        //$('#example').DataTable().columns.adjust().responsive.recalc();
    }
    $(document).ready(function() {
        var tableEtude = $('#exemple').DataTable({
            lengthChange: false,
            searching: false,
            info: false,
            paging: false,
            select: true,
            select: {
                style: 'single'
            },
            language: {
                emptyTable: "<?php echo trans('no_request_found_standart'); ?>" // Message personnalisé
            }
        });
        tableEtude.buttons().container().insertBefore('#exemple');
    });
</script>

</html>