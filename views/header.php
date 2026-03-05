<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Pharmaspecific | Remboursement patients</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/bootstrap/dist/css/bootstrap.min.css'); ?>">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/font-awesome/css/font-awesome.min.css'); ?>">
    <!-- Ionicons -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/Ionicons/css/ionicons.min.css'); ?>">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/dist/css/AdminLTE.min.css'); ?>">
    <!-- AdminLTE Skins. We have chosen the skin-blue for this starter
        page. However, you can choose any other skin. Make sure you
        apply the skin class to the body tag so the changes take effect. -->
	<!-- bootstrap datepicker -->
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo site_url('assets/admin-lte/dist/css/skins/skin-blue.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo site_url('assets/css/style.css'); ?>">
    
    
    <!-- datatables css -->
    <link rel="stylesheet" type="text/css" href="<?php echo site_url('assets/css/jquery-ui.css'); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo site_url('assets/css/dataTables.jqueryui.min.css'); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo site_url('assets/css/buttons.jqueryui.min.css'); ?>">
	<link rel="stylesheet" type="text/css" href="<?php echo site_url('assets/css/buttons.dataTables.min.css'); ?>">
	<link rel="stylesheet" type="text/css" href="<?php echo site_url('assets/css/select.dataTables.min.css'); ?>">
	<style>
    table.dataTable tbody tr.selected {
        color:darkmagenta;
       
    }
 .infobulle {
  position: relative;  /* les .infobulle deviennent r�f�rents */
  cursor: help;
}
table.dataTable thead tr th select.selectHeader option{
        color:darkmagenta;
        font-size: 12px !important;
        padding:10px 10px 10px 10px !important;
        height:50px !important;
       
    border: 1px solid red !important;;
}
table.dataTable thead tr th select.selectHeader{
    min-height:25px !important;
    line-height: 170%;
    outline: 0;
 
    padding-top: 5px;
    padding-left: 17px;
    padding-right: 17px;
    padding-bottom: 5px;
   
 
    border-radius: 3.5px;
}
/* on g�n�re un �l�ment :after lors du survol et du focus :*/

.infobulle:hover::after,
.infobulle:focus::after {
  content: attr(aria-label);  /* on affiche aria-label */
  position: absolute;
  color: darkmagenta;
  top: -1.4em;
  left: 50%;
  transform: translateX(-50%); /* on centre horizontalement  */
  z-index: 1; /* pour s'afficher au dessus des �l�ments en position relative */
  white-space: nowrap;  /* on interdit le retour � la ligne */
}
    
/* Blink for Webkit and others
(Chrome, Safari, Firefox, IE, ...)
*/

@-webkit-keyframes blinker {
  from {opacity: 1.0;}
  to {opacity: 0.0;}
}
.blink{
	text-decoration: blink;
	-webkit-animation-name: blinker;
	-webkit-animation-duration: 1s;
	-webkit-animation-iteration-count:infinite;
	-webkit-animation-timing-function:ease-in-out;
	-webkit-animation-direction: alternate;
}
 
/* Center the loader */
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

/* VERIFICATION 100% */
.date-filter {
    background-color: #8b3c8c;
    display: flex;
    justify-content: right;
    align-items: center;
    padding: 10px;
    .form-group {
        margin-left: 10px;
        margin-bottom: 0;
    }
    button {
        margin-left: 10px;
    }
}

/* FIN VERIFICATION 100% */
@-webkit-keyframes spin {
  0% { -webkit-transform: rotate(0deg); }
  100% { -webkit-transform: rotate(360deg); }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Add animation to "page content" */
.animate-bottom {
  position: relative;
  -webkit-animation-name: animatebottom;
  -webkit-animation-duration: 1s;
  animation-name: animatebottom;
  animation-duration: 1s
}

@-webkit-keyframes animatebottom {
  from { bottom:-100px; opacity:0 } 
  to { bottom:0px; opacity:1 }
}

@keyframes animatebottom { 
  from{ bottom:-100px; opacity:0 } 
  to{ bottom:0; opacity:1 }
}

#myDiv {
  display: none;
  text-align: center;
 
}
#table.dataTable tr.group-end td {
    text-align: center;
    background-color:darkmagenta;
    font-size:16;
    color:white;
}
        .dropdown-menu {
    
            border: 1px solid #ccc;
            box-shadow: 0 3px 5px rgba(0, 0, 0, 0.1);
            padding: 5px;

            
        }

        .dropdown-menu li {
            list-style: none;
        }

        .dropdown-menu li a {
            text-decoration: none;
            color: #2b2b2b !important;;
            
            
        }

        .dropdown-menu li a:hover {
            background-color: #e0e0e0;
        }
</style>
	
    <link rel="stylesheet" type="text/css" href="<?php echo site_url('assets/css/dataTables.bootstrap.min.css'); ?>"><link rel="stylesheet" type="text/css" href="<?php echo site_url('assets/css/jquery.dataTables.min.css'); ?>">
    <link href="https://cdn.datatables.net/plug-ins/1.10.12/features/searchHighlight/dataTables.searchHighlight.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/plug-ins/preview/searchPane/dataTables.searchPane.min.css" rel="stylesheets"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.0.4/css/rowGroup.dataTables.min.css" />
    <!--Style for SearchPane -->
    <style>
    div.dt-searchPanes{display:flex;flex-direction:row;flex-wrap:nowrap;justify-content:space-around;align-content:flex-start;align-items:stretch;height:200px}div.dt-searchPanes div.pane{position:relative;flex:1;margin:1em 0.5%;border:1px solid #ccc;border-radius:3px}div.dt-searchPanes div.pane button[type=button]{display:none}div.dt-searchPanes div.pane.filtering button[type=button]{display:block;position:absolute;right:6px;top:6px;border:1px solid #999;background:rgba(0,0,0,0.1);border-radius:16px;cursor:pointer}div.dt-searchPanes div.pane.filtering button[type=button]:hover{background:rgba(0,0,0,0.2)}div.dt-searchPanes div.pane div.title{box-sizing:border-box;height:46px;padding:9px 0.35em;font-size:0.9em;background-color:#e8e9eb;border-bottom:1px solid rgba(0,0,0,0.15);text-align:center}div.dt-searchPanes div.pane div.scroller{position:absolute;top:56px;bottom:0;left:0;right:0;overflow:auto}div.dt-searchPanes div.pane div.scroller ul{list-style:none;margin:0;padding:0}div.dt-searchPanes div.pane div.scroller ul li{position:relative;margin:0;padding:0;cursor:pointer}div.dt-searchPanes div.pane div.scroller ul li:nth-child(odd){background:rgba(0,0,0,0.03)}div.dt-searchPanes div.pane div.scroller ul li.selected{background:#3276b1;color:white}div.dt-searchPanes div.pane div.scroller ul li span.label{display:inline-block;box-sizing:border-box;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;width:85%;vertical-align:middle;padding:0.2em 0.3em}div.dt-searchPanes div.pane div.scroller ul li span.count{display:inline-block;width:14%;margin-right:1%;font-size:0.8em;text-align:center;background-color:rgba(50,118,177,0.5);border-radius:3px}
    div.dt-searchPanes div.pane div.scroller ul li span.label { color : #000; text-align: left; font-family : sans-serif; }
    a.dt-button { background : #3c8dbc !important; color : #ffffff !important; margin-right : 1px !important;}
    #example_filter {float : left ;}
    #example_filter label input[type=search] { height: 25px; background-color: #ffffff ; border-radius : 5px; border: none ; outline : none !important; border-bottom : solid : 1px #000 important ;}
    .dataTables_wrapper .ui-toolbar { background-color : rgba(139,60,140,.5); padding : 15px 0 8px 8px !important ; }
    #filtre-avance {background-color : #efefef ;}
    #filtre-avance .dt-searchPanes + .dt-searchPanes { display : none !important; }
    .ui-corner-br { displayxx : none ; }
    tfoot {font-weight : bold ;}
    tfoot tr td {text-align : right ;}
    div.ui-buttonset a.buttons-colvis { display: none !important; }
    .dataTables_length{
        margin-top :-35px;
        margin-left:0px;
       }
	   #example_length {
           position: absolute;
	       top: 4.5rem;
	       right: 1rem;;
    }
    
.marquee-rtl {
  overflow: hidden; /* important */
  max-width: 29em; /* A ADAPTER */
   
}
.marquee-rtl > div {
  display: inline-block; /* important */
  white-space: nowrap; /* important */
  animation: defilement-rtl 15s infinite linear; /* d�filement */
  cursor: pointer;
  padding: 10px 1em 0px 50%;
}
.marquee-rtl:hover > div {
  animation-play-state: paused; /* met en pause le d�filement */
}
.marquee-rtl > div:first-letter {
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

h2, p { text-align:center; }

.marquee-rtl {
  margin: 0em  0em;
  border: 0px  #FFFFFF;
  box-shadow: 0 .25em .5em #CCC,inset 0 0 1em .25em #FFF;
}
.marquee-rtl > div {
  font-size: 1em;
}
    
    </style>


    <link rel="shortcut icon" href="https://pharmaspecific.com/wp-content/uploads/2015/10/PS_logo_chromo_4coul_300.png"/>

    
    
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
<script src="https://cdn.datatables.net/plug-ins/1.10.12/features/searchHighlight/dataTables.searchHighlight.min.js"></script>
<script src="https://cdn.datatables.net/plug-ins/preview/searchPane/dataTables.searchPane.min.js"></script>
<script src="https://cdn.datatables.net/rowgroup/1.1.2/js/dataTables.rowGroup.min.js"></script>


<!--SearchPane-->
<script>
var $jscomp=$jscomp||{};$jscomp.scope={};$jscomp.findInternal=function(a,e,c){a instanceof String&&(a=String(a));for(var g=a.length,d=0;d<g;d++){var l=a[d];if(e.call(c,l,d,a))return{i:d,v:l}}return{i:-1,v:void 0}};$jscomp.ASSUME_ES5=!1;$jscomp.ASSUME_NO_NATIVE_MAP=!1;$jscomp.ASSUME_NO_NATIVE_SET=!1;$jscomp.defineProperty=$jscomp.ASSUME_ES5||"function"==typeof Object.defineProperties?Object.defineProperty:function(a,e,c){a!=Array.prototype&&a!=Object.prototype&&(a[e]=c.value)};
$jscomp.getGlobal=function(a){return"undefined"!=typeof window&&window===a?a:"undefined"!=typeof global&&null!=global?global:a};$jscomp.global=$jscomp.getGlobal(this);$jscomp.polyfill=function(a,e,c,g){if(e){c=$jscomp.global;a=a.split(".");for(g=0;g<a.length-1;g++){var d=a[g];d in c||(c[d]={});c=c[d]}a=a[a.length-1];g=c[a];e=e(g);e!=g&&null!=e&&$jscomp.defineProperty(c,a,{configurable:!0,writable:!0,value:e})}};
$jscomp.polyfill("Array.prototype.find",function(a){return a?a:function(a,c){return $jscomp.findInternal(this,a,c).v}},"es6-impl","es3");
(function(a){"function"===typeof define&&define.amd?define(["jquery","datatables.net"],function(e){return a(e,window,document)}):"object"===typeof exports?module.exports=function(e,c){e||(e=window);c&&c.fn.dataTable||(c=require("datatables.net")(e,c).$);return a(c,e,e.document)}:a(jQuery,window,document)})(function(a,e,c,g){function d(b,h){var f=this;b=new l.Api(b);this.classes=a.extend(!0,{},d.classes);this.dom={container:a("<div/>").addClass(this.classes.container)};this.c=a.extend(!0,{},d.defaults,
h);this.s={dt:b};b.settings()[0].searchPane=this;b.columns(this.c.columns).eq(0).each(function(a){f._pane(a)});a(this.dom.container).on("click","li",function(){f._toggle(this)}).on("click","button."+this.classes.clear,function(){f._clear(a(this).closest("div."+f.classes.pane.container))});this._attach()}var l=a.fn.dataTable;a.extend(d.prototype,{rebuild:function(){var a=this;this.s.dt.columns(this.c.columns).eq(0).each(function(b){a._pane(b)})},_attach:function(){var b=this.c.container,b="function"===
typeof b?b(this.s.dt):b;"prepend"===this.c.insert?a(this.dom.container).prependTo(b):a(this.dom.container).appendTo(b)},_binData:function(a){var b={};a.each(function(a){a&&(b[a]?b[a]++:b[a]=1)});return b},_clear:function(a){var b=this.classes,f=b.item.selected;a.find("li."+f).removeClass(f);a.removeClass(b.pane.active);this.s.dt.column(a.data("column")).search("").draw()},_pane:function(b){var h=this.classes,f=h.item,h=h.pane,c=this.s.dt.column(b),e=a("<ul/>"),d=this._binData(c.data().flatten());
if(!(this._variance(d)<this.c.threshold)){for(var g=c.search(),g=g?g.substr(1,g.length-2).split("|"):[],m=c.data().unique().sort().toArray(),k=0,l=m.length;k<l;k++)if(m[k]){var n=a("<li/>").html('<span class="'+f.label+'">'+m[k]+"</span>").data("filter",m[k]).append(a("<span/>").addClass(f.count).html(d[m[k]]));if(g.length){var p=m[k].replace?a.fn.dataTable.util.escapeRegex(m[k]):m[k];-1!==a.inArray(p,g)&&n.addClass(f.selected)}e.append(n)}f=a("<div/>").data("column",b).addClass(h.container).addClass(g.length?
h.active:"").append(a('<button type="button">&times;</button>').addClass(this.classes.clear)).append(a("<div/>").addClass(h.title).html(a(c.header()).text())).append(a("<div/>").addClass(h.scroller).append(e));h=this.dom.container;c=h.children().map(function(){if(a(this).data("column")==b)return this});c.length?c.replaceWith(f):a(h).append(f)}},_toggle:function(b){var c=this.classes,f=c.item.selected,e=this.s.dt;b=a(b);var d=b.closest("div."+c.pane.container);b.toggleClass(f,!b.hasClass(f));b=d.find("li."+
f);0===b.length?(d.removeClass(c.pane.active),e.column(d.data("column")).search("").draw()):(d.addClass(c.pane.active),e.column(d.data("column")).search("^"+a.map(b,function(b){b=a(b).data("filter").toString();return a.fn.dataTable.util.escapeRegex(b)}).join("|")+"$",!0,!1).draw())},_variance:function(b){b=a.map(b,function(a,b){return a});for(var c=b.length,f=0,d=0,e=c;d<e;d++)f+=b[d];for(var f=f/c,g=0,d=0,e=c;d<e;d++)g+=Math.pow(f-b[d],2);return g/(c-1)}});d.classes={container:"dt-searchPanes",clear:"clear",
pane:{active:"filtering",container:"pane",title:"title",scroller:"scroller"},item:{selected:"selected",label:"label",count:"count"}};d.defaults={container:function(a){return a.table().container()},columns:g,insert:"prepend",threshold:.5};d.version="0.0.1";a.fn.dataTable.SearchPanes=d;a.fn.DataTable.SearchPanes=d;l.Api.register("searchPanes.rebuild()",function(){return this.iterator("table",function(a){a.searchPane&&a.searchPane.rebuild()})});a(c).on("init.dt",function(b,c,e){"dt"===b.namespace&&(b=
c.oInit.searchPane,e=l.defaults.searchPane,b||e)&&(e=a.extend({},b,e),!1!==b&&new d(c,e))})});
</script>
<!--End searchPane-->

<!-- Somme des column -->
<script>jQuery.fn.dataTable.Api.register( 'sum()', function () {
    
    if(this.flatten().row().length!=0){
        
    return this.flatten().reduce( function ( a, b ) {
       
        return (a*1) + (b*1); // cast values in-case they are strings
    });
    }
});
</script>
<!-- End somme des columns -->

<script>
    function extractzero(a)
    {   
        var ia=0;
        for (let index = 0; index < a.length; index++) {
            //console.log('a '+a.substring(index-1,index));
            if (index == 0) {
                if (a.substr(0,1)!=0) {
                    //console.log('index0 '+index);
                    ia=0;
                    return ia;
                }            
            }else{
                
                if (a.substr(index,1)!=0) {
                    ia=index;
                    return ia;
                }
            }
        }
        return ia;
    }
    function naturalSort (a, b, html) {
        var ia=extractzero(a);
        var ib=extractzero(b);
                
        var c=a.substring(ia,a.length);
        var d=b.substring(ib,b.length);
        var re = /(^-?[0-9]+(\.?[0-9]*)[df]?e?[0-9]?%?$|^0x[0-9a-f]+$|[0-9]+)/gi,
            sre = /(^[ ]*|[ ]*$)/g,
            dre = /(^([\w ]+,?[\w ]+)?[\w ]+,?[\w ]+\d+:\d+(:\d+)?[\w ]?|^\d{1,4}[\/\-]\d{1,4}[\/\-]\d{1,4}|^\w+, \w+ \d+, \d{4})/,
            hre = /^0x[0-9a-f]+$/i,
            ore = /^0/,
            htmre = /(<([^>]+)>)/ig,
            // convert all to strings and trim()
            x = c.toString().replace(sre, '') || '',
            y = d.toString().replace(sre, '') || '';
            
            x=x.toLowerCase();
            y=y.toLowerCase();
            // remove html from strings if desired
            if (!html) {
                x = x.replace(htmre, '');
                y = y.replace(htmre, '');
            }
            // chunk/tokenize
        var xN = x.replace(re, '\0$1\0').replace(/\0$/,'').replace(/^\0/,'').split('\0'),
            yN = y.replace(re, '\0$1\0').replace(/\0$/,'').replace(/^\0/,'').split('\0'),
            // numeric, hex or date detection
            xD = parseInt(x.match(hre), 10) || (xN.length !== 1 && x.match(dre) && Date.parse(x)),
            yD = parseInt(y.match(hre), 10) || xD && y.match(dre) && Date.parse(y) || null;
    
        // first try and sort Hex codes or Dates
        if (yD) {
            if ( xD < yD ) {
                return -1;
            }
            else if ( xD > yD ) {
                return 1;
            }
        }
    
        // natural sorting through split numeric strings and default strings
        for(var cLoc=0, numS=Math.max(xN.length, yN.length); cLoc < numS; cLoc++) {
            // find floats not starting with '0', string or 0 if not defined (Clint Priest)
            var oFxNcL = !(xN[cLoc] || '').match(ore) && parseFloat(xN[cLoc], 10) || xN[cLoc] || 0;
            var oFyNcL = !(yN[cLoc] || '').match(ore) && parseFloat(yN[cLoc], 10) || yN[cLoc] || 0;
            //console.log(oFxNcL);
            //console.log(oFyNcL);
            // handle numeric vs string comparison - number < string - (Kyle Adams)
            if (isNaN(oFxNcL) !== isNaN(oFyNcL)) {
                return (isNaN(oFxNcL)) ? 1 : -1;
            }
            // rely on string comparison if different types - i.e. '02' < 2 != '02' < '2'
            else if (typeof oFxNcL !== typeof oFyNcL) {
                oFxNcL += '';
                oFyNcL += '';
            }
            if (oFxNcL < oFyNcL) {
                return -1;
            }
            if (oFxNcL > oFyNcL) {
                return 1;
            }
        }
        return 0;
    }
jQuery.extend( jQuery.fn.dataTableExt.oSort, {
    "date-eu-pre": function ( date ) {
        date = date.replace(" ", "");
         
        if ( ! date ) {
            return 0;
        }
 
        var year;
        var eu_date = date.split(/[\.\-\/]/);
 
        /*year (optional)*/
        if ( eu_date[2] ) {
            year = eu_date[2];
        }
        else {
            year = 0;
        }
 
        /*month*/
        var month = eu_date[1];
        if ( month.length == 1 ) {
            month = 0+month;
        }
 
        /*day*/
        var day = eu_date[0];
        if ( day.length == 1 ) {
            day = 0+day;
        }
 
        return (year + month + day) * 1;
    },
 
    "date-eu-asc": function ( a, b ) {
        return ((a < b) ? -1 : ((a > b) ? 1 : 0));
    },
 
    "date-eu-desc": function ( a, b ) {
        return ((a < b) ? 1 : ((a > b) ? -1 : 0));
    },
    "string-int-pre": function ( centre ) {
        if ( !centre ) {
            return 0;
        }
        var element='0';
        if(isNaN(centre) === false) {
            var elementint = parseInt(centre);
           for (let i = 0; i < elementint.length; i++) {
                element = element + elementint.charCodeAt(i);        
            }
            
        }else{
            for (let i = 0; i < centre.length; i++) {
                element = element + centre.charCodeAt(i);
            }
        }
        return  element;
    }, 
    "string-int-asc": function ( a, b ) {
        return ((a < b) ? -1 : ((a > b) ? 1 : 0));
    }, 
    "string-int-desc": function ( a, b ) {
        return ((a < b) ? 1 : ((a > b) ? -1 : 0));
    },
    "stringnum-asc": function ( a, b ) {console.log('mande');
        return naturalSort(a,b,true);
       // return ((a < b) ? -1 : ((a > b) ? 1 : 0));
    },
 
    "stringnum-desc": function ( a, b ) {console.log('mande1');
        return naturalSort(a,b,true) * -1;
        //return ((a < b) ? 1 : ((a > b) ? -1 : 0));
    },
    "date-tim-pre": function ( date ) {       
       
        var dateorigine = date;
        date = date.substr(0, 10);
        date = date.replace("<br>", "");
        date = date.replace(" ", "");
        var time_date = dateorigine.substring(10, 20);
        time_date = time_date.replace(" ", "");
        if ( ! date && !time_date) {
            return 0;
        }
 
        
        var year;
        var eu_date = date.split(/[\.\-\/]/);
        if ( eu_date[2] ) {
            year = eu_date[2];
        }
        else {
            year = 0;
        }
 
        /*month*/
        var month = eu_date[1];
        if ( month.length == 1 ) {
            month = 0+month;
        }
 
        /*day*/
        var day = eu_date[0];
        if ( day.length == 1 ) {
            day = 0+day;
        }

        var second;
        var time_dates = time_date.split(":");
        
        /*second (optional)*/
        if ( time_dates[2] ) {
            second = time_dates[2];
        }
        else {
            second = 0;
        }
 
        /*minute*/
        var minu = time_dates[1];
        if ( time_dates[1] ) {
            minu = time_dates[1];
        }
        else {
            minu = 0;
        }
 
        /*haure*/
        var heure = time_dates[0];
        if ( time_dates[0] ) {
            heure = time_dates[0];
        }
        else {
            heure = 0;
        }
        return (year + month + day + heure + minu + second) * 1;
    },
    "date-etu-pre": function ( date ) {  
        
        var Date_result=null;
        var dateregex = date.match(/[0-9]{2}[\.\-\/]{1}[0-9]{2}[\.\-\/]{1}[0-9]{4}/g);
        if (dateregex) {
            Date_result=dateregex[0];
        }
        if ( ! Date_result ) {
            return 0;
        }
        var year;
        var eu_date = Date_result.split(/[\.\-\/]/);
        /*year (optional)*/
        if ( eu_date[2] ) {
            year = eu_date[2];
        }
        else {
            year = 0;
        }
 
        /*month*/
        var month = eu_date[1];
        if ( month.length == 1 ) {
            month = 0+month;
        }
 
        /*day*/
        var day = eu_date[0];
        if ( day.length == 1 ) {
            day = 0+day;
        }
        //console.log((year + month + day) * 1);
        return (year + month + day) * 1;
    },
    "textarea-pre": function ( data ) {  console.log('textarea');
        var value="";
        var re = /id="[a-zA-Z_0-9]*"/;
        if (data.match(re).length!=0) {
            var id=data.match(re)[0];
            var valueid = id.split('"')[1];
            
            valuetextarea=$("#"+valueid).val();            
        } 
        console.log(valuetextarea);
        return valuetextarea;
    },
    "date-rel-pre": function ( date ) { 
        var daterela=null;
        var dateregex = date.match(/[0-9]{2}[\.\-\/]{1}[0-9]{2}[\.\-\/]{1}[0-9]{4}/g);

        if (dateregex) {
            daterela=dateregex[0] ;
        }else{
            return 0;
        }
        //console.log('date'); 
        //console.log(dateregex) ;
            
        var year="";
        var relance_date = daterela.split(/[\.\-\/]/);
 
        /*year (optional)*/
        if ( relance_date[2] ) {
            year = relance_date[2];
        }
        else {
            year = 0;
        }
 
        /*month*/
        var month = relance_date[1];
        if ( month.length == 1 ) {
            month = 0+month;
        }
 
        /*day*/
        var day = relance_date[0];
        if ( day.length == 1 ) {
            day = 0+day;
        }
 
        return (year + month + day) * 1;
    },
    "date-rel-asc": function ( a, b ) {
        return ((a < b) ? -1 : ((a > b) ? 1 : 0));
        
    },
    "date-rel-desc": function ( a, b ) {
        return ((a < b) ? 1 : ((a > b) ? -1 : 0));
    },
    "dateinput-pre": function ( value ) {  //version 1.1.4B 058 Bruce (filtre de date)
        var $value = $(value);
        var dateInput = $value.find('input.datepicker');
        var dateValue =null;
        if (dateInput.length > 0) {
            var inputId = dateInput.attr('id');
            dateValue = $("#"+inputId).val();
            
        }
        var year="";
        var dateValueInput = dateValue.split(/[\.\-\/]/);
 
        if ( dateValueInput[2] ) {
            year = dateValueInput[2];
        }
        else {
            year = 0;
        }
        
        var month = "";
        if ( dateValueInput[1] ) {
            month = dateValueInput[1];
        }
        if ( month.length == 1 ) {
            month = 0+month;
        }
 
        var day="";
        if ( dateValueInput[0]) {
            day = dateValueInput[0];
        }
        if ( day.length == 1 ) {
            day = 0+day;
        }
 
        return (year + month + day) * 1;
        
    },
    "dateinput-asc": function ( a, b ) {
        return ((a < b) ? -1 : ((a > b) ? 1 : 0));
        
    },
    "dateinput-desc": function ( a, b ) {
        return ((a < b) ? 1 : ((a > b) ? -1 : 0));
    }
} );
</script>



    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:/-->
    <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <script> $(document).ready(function() {

   
	    //<script>//
		//Redirect to https
		//POUR TEST 

		if (location.protocol != 'https:')
		{
 			location.href = 'https:' + window.location.href.substring(window.location.protocol.length);	
		}

		//Reset checkboxes
		function reset_checkboxes(classname)
		{
			var checkboxes = document.getElementsByClassName(classname);
			
			for(var i=0; i<checkboxes.length; i++)
			{
				if ($(checkboxes[i]).prop('checked'))
				{
					$(checkboxes[i]).prop('checked', false);
				}
			}
		}
        
        
    });
    
	</script>
	<style>
		.table-striped>tbody>tr:nth-of-type(odd) {
			background-color: rgba(139,60,140,0.15) !important ;
		}
	</style>
	
</head>

<!--
BODY TAG OPTIONS:
=================
Apply one or more of the following classes to get the
desired effect
|---------------------------------------------------------|
| SKINS         | skin-blue                               |
|               | skin-black                              |
|               | skin-purple                             |
|               | skin-yellow                             |
|               | skin-red                                |
|               | skin-green                              |
|---------------------------------------------------------|
|LAYOUT OPTIONS | fixed                                   |
|               | layout-boxed                            |
|               | layout-top-nav                          |
|               | sidebar-collapse                        |
|               | sidebar-mini                            |
|---------------------------------------------------------|
-->

<body  onload="myFunction();"  onunload="myFunction();" class="hold-transition skin-blue layout-top-nav">
    <div class="wrapper">

        <header class="main-header">
            <nav class="navbar navbar-static-top">
                <div class="container">
                    <div class="navbar-header">
                        <a href="<?php echo site_url("/"); ?>" class="navbar-brand"><img src="<?php echo site_url('assets/images/PS_logo_4coul-WH.png'); ?>" ></a>
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
                            <i class="fa fa-bars"></i>
                        </button>
                    </div>


                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
                        
                    </div>
                    <!-- /.navbar-collapse -->
                    <!-- Navbar Right Menu -->
                    <div class="navbar-custom-menu">
                        <ul class="nav navbar-nav">
                            <!-- User Account Menu -->
                            <?php $user_role = $this->session->userData('userRole'); ?>
                            <?php if ($user_role == "administrator") : ?>
                            <li class="dropdown user user-menu">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="display: none;">
                                    <span class="hidden-xs">Se connecter en tant que</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li class="user-body">
                                        <form class="form-horizontal" method="post" action="<?php echo site_url('dashboard/oauth') ?>">
                                            <div class="box-body">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">Email</label>
                                                    <input type="email" class="form-control" id="email" name="email" placeholder="Email">
                                                </div>
                                            </div>
                                            <div class="box-footer">
                                                <button type="submit" name="oauth" class="btn btn-info pull-right">Se connecter</button>
                                            </div>
                                        </form>
                                        <!-- /.row -->
                                    </li>
                                </ul>
                            </li>
                            <?php endif; ?>

                            <li class="dropdown user user-menu">
                                <!-- Menu Toggle Button -->
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="display: none;">
                                    <!-- hidden-xs hides the username on small devices so only the image appears. -->
                                    <span class="hidden-xs"></span>
                                </a>
                                <a href="<?php echo site_url("dashboard"); ?>"><?php echo ucfirst($this->session->userdata('userName')); ?></a>
								<!--
                                <ul class="dropdown-menu">
                                    <!-- The user image in the menu
                                    <li class="user-header">
                                        <p>
                                            <?php //echo ucfirst($this->session->userdata('userName')); ?> <?php //echo ucfirst($this->session->userdata('userRole')); ?>
                                        </p>
                                    </li>
                                    <!-- Menu Footer
                                    <li class="user-footer">
                                        <div class="pull-left">
                                            <!--<a href="<?php //echo site_url('users/account'); ?>" class="btn btn-default btn-flat">Mon profil</a>
                                        </div>
                                        <div class="pull-right">
                                            <a href="<?php //echo site_url('users/logout'); ?>" class="btn btn-default btn-flat">Déconnexion</a>
                                        </div>
                                    </li>
                                </ul>
								-->
                            </li>
							
							<li>
								<a href="<?php echo site_url("users/logout"); ?>">
                                    <?php if (in_array($user_role, array('patients', 'labo'))) : ?>
                                    <?php echo trans('logout'); ?>
                                    <?php else: ?>
                                        <!--Déconnexion*/-->
                                        <?php 
                                            if ($this->session->userdata('isUserLoggedIn')) { echo trans('logout'); } 
                                        ?>
                                        
                                    <?php endif; ?>
                                </a>
							</li>
							
                            <?php 
                          //BUG T04
                         
                            if (in_array($user_role, array('patients'))) : ?>
                                <?php $langue = $this->session->userdata('site_lang'); ?>
                                <?php 
                                switch ($langue) {
                                    case 'french':
                                        $langue = 'french';
                                        break;
                                    case 'english':
                                        $langue = 'english';
                                        break;
                                    case 'espagnol':
                                        $langue = 'spain';
                                        break;
				                    case 'neerlandais':
                                        $langue = 'neerlandais';
                                        break;
                                    case 'allemand':
                                        $langue = 'allemand';
                                        break;
                                    case 'portugais':
                                        $langue = 'portugais';
                                        break;
                                    case 'italien':
                                        $langue = 'italien';
                                        break;
                                    case 'polonais':
                                        $langue = 'polonais';
                                        break;
                                    case 'hongrois':
                                        $langue = 'hongrois';
                                        break;
                                    case 'roumain':
                                        $langue = 'roumain';
                                        break;
                                    case 'tcheque':
                                        $langue = 'tcheque';
                                        break;
                                    case 'grec':
                                        $langue = 'grec';
                                        break;
                                }
                                
                                $devise = $this->session->userdata('devise'); 
                                ?>

                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><?php echo trans($langue); ?><span class="caret"></span></a>
                                    <ul class="dropdown-menu" role="menu">
                                        <li class="selected"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=fr');?>"><?php echo 'Français'; ?></a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=en');?>"><?php echo 'English'; ?></a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=esp');?>"><?php echo 'Español'; ?></a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=nl');?>"><?php echo 'Nederlands'; ?></a></li>  
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=al');?>"><?php echo 'Deutsch'; ?></a></li> 
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=po');?>"><?php echo 'Português'; ?></a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=it');?>"><?php echo 'Italiano'; ?></a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=pl');?>"><?php echo 'Polski'; ?></a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=ho');?>"><?php echo 'Magyar'; ?></a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=ro');?>"><?php echo 'Română'; ?></a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=tc');?>"><?php echo 'Čeština'; ?></a></li> 
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=gr');?>"><?php echo 'Ελληνικά'; ?></a></li>    
				                    </ul>
                                </li>
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><?php echo $devise; ?><span class="caret"></span></a>
                                    <ul class="dropdown-menu" role="menu">
                                        <li class="selected"><a href="<?php echo site_url('LanguageSwitcher/switchDevise?devise=Euros');?>">Euros</a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchDevise?devise=Zloty');?>">Zloty</a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchDevise?devise=Forint');?>">Forint</a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchDevise?devise=Dollars');?>">Dollars</a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchDevise?devise=Ron');?>">Ron</a></li>
                                     
                                     </ul>
                                </li>
                            <?php else: ?>
                            <?php 
                                if (in_array($user_role, array('labo', 'checker','','validator','administrator', 'checkerpseudo','','validatorpseudo','administratorpseudo'))) : ?>
                                <?php $langue = $this->session->userdata('site_lang'); ?>
                                <?php 
                                switch ($langue) {
                                    case 'french':
                                        $langue = 'french';
                                        break;
                                    case 'english':
                                        $langue = 'english';
                                        break;
                                    case 'espagnol':
                                        $langue = 'spain';
                                        break;
				                    case 'neerlandais':
                                        $langue = 'neerlandais';
                                        break;
                                    case 'roumain':
                                        $langue = 'roumain';
                                        break;
                                }
                                
                                $devise = $this->session->userdata('devise'); 
                                ?>

                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><?php echo trans($langue); ?><span class="caret"></span></a>
                                    <ul class="dropdown-menu" role="menu">
                                        <li class="selected"><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=fr');?>"><?php echo 'Français'; ?></a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=en');?>"><?php echo 'English'; ?></a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=esp');?>"><?php echo 'Español'; ?></a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=nl');?>"><?php echo 'Nederlands'; ?></a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchLang?language=ro');?>"><?php echo 'Română'; ?></a></li>       
				                    </ul>
                                </li>
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><?php echo $devise; ?><span class="caret"></span></a>
                                    <ul class="dropdown-menu" role="menu">
                                        <li class="selected"><a href="<?php echo site_url('LanguageSwitcher/switchDevise?devise=Euros');?>">Euros</a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchDevise?devise=Zloty');?>">Zloty</a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchDevise?devise=Forint');?>">Forint</a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchDevise?devise=Dollars');?>">Dollars</a></li>
                                        <li><a href="<?php echo site_url('LanguageSwitcher/switchDevise?devise=Ron');?>">Ron</a></li>
                                     </ul>
                                </li>
                            <?php endif; ?>
                            <?php endif; ?>
							  <li>
								<a href="<?php echo site_url("users/aide"); ?>" target="_blank";>
                                    <?php if (in_array($user_role, array('patients', 'labo', 'checker','','validator','administrator', 'checkerpseudo','','validatorpseudo','administratorpseudo'))) : ?>
                                    <?php echo trans('aide'); ?>
                                    <?php endif; ?>
                                </a>
							</li>
                        </ul>
                    </div>
                    <!-- /.navbar-custom-menu -->
                </div>
                <!-- /.container-fluid -->
            </nav>
        </header>
