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
    <link href="https://cdn.datatables.net/plug-ins/1.10.12/features/searchHighlight/dataTables.searchHighlight.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/plug-ins/preview/searchPane/dataTables.searchPane.min.css" rel="stylesheets" />
    <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.0.4/css/rowGroup.dataTables.min.css" />
    <!-- bootstrap datepicker -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css'); ?>">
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
