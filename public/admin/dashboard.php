<?php
include('../lib/module.php');
include("includes/chksession.php");
$arrUser = $objData->getAll("select count(*) as total_user from users GROUP BY u_status order by u_status asc");
$arrProd = $objData->getAll("select count(*) as total_prod from tbl_item");
$arrCat = $objData->getAll("SELECT count(*) as total_cat FROM tbl_category");
$arrScat = $objData->getAll("SELECT count(*) as total_scat FROM tbl_subcat");
$arrOrders = $objData->getAll("SELECT COUNT(tor.Id) as torder FROM tbl_order tor INNER JOIN users  tu ON tu.u_id = tor.uid");
$strSql = "tbl_order tor
                INNER JOIN users  tu ON tu.u_id = tor.uid";
$arrFiedls = array("tor.*", "tu.u_name",
        "case tor.status
         WHEN 1 THEN 'Placed'
         WHEN 2 THEN 'Payment Done'
         WHEN 3 THEN 'Fabrication'
         WHEN 4 THEN 'Delivery'
         WHEN 5 THEN 'Received'
         ELSE 'Shared'
         end as status");
$arrLastOrder = $objData->getAll($strSql, $arrFiedls, "tor.status = 1", "tor.Id", "tor.Id DESC", 0, 10);
?>
<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9"> <![endif]-->
<!--[if !IE]><!--> <html lang="en"> <!--<![endif]-->
    <!-- BEGIN HEAD -->
    <head>
        <meta charset="utf-8" />
        <?php
        if (!isset($_SESSION['site_name'])) {
            $select_site = $objData->getAll("select * from tbl_sitename where Id = '1'");
            $_SESSION['site_name'] = $select_site[0]['Name'];
        }
        ?>  
        <title>Dashboard | <?php echo $_SESSION['site_name']; ?></title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport" />
        <meta content="" name="description" />
        <meta content="" name="author" />
        <!-- BEGIN GLOBAL MANDATORY STYLES -->        
        <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/css/style-metro.css" rel="stylesheet" type="text/css"/>
        <link href="assets/css/style.css" rel="stylesheet" type="text/css"/>
        <link href="assets/css/style-responsive.css" rel="stylesheet" type="text/css"/>
        <link href="assets/css/themes/default.css" rel="stylesheet" type="text/css" id="style_color"/>
        <link href="assets/plugins/uniform/css/uniform.default.css" rel="stylesheet" type="text/css"/>
        <!-- END GLOBAL MANDATORY STYLES -->
        <!-- BEGIN PAGE LEVEL PLUGIN STYLES --> 
        <?php /* ?><link href="assets/plugins/gritter/css/jquery.gritter.css" rel="stylesheet" type="text/css"/><?php */ ?>
        <link href="assets/plugins/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet" type="text/css" />
        <link href="assets/plugins/fullcalendar/fullcalendar/fullcalendar.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/jqvmap/jqvmap/jqvmap.css" rel="stylesheet" type="text/css" media="screen"/>
        <link href="assets/plugins/jquery-easy-pie-chart/jquery.easy-pie-chart.css" rel="stylesheet" type="text/css" media="screen"/>
        <!-- END PAGE LEVEL PLUGIN STYLES -->
        <!-- BEGIN PAGE LEVEL STYLES --> 
        <link href="assets/css/pages/tasks.css" rel="stylesheet" type="text/css" media="screen"/>
        <!-- END PAGE LEVEL STYLES -->
        <link rel="shortcut icon" href="../upload/site/favicon.ico" />
    </head>
    <!-- END HEAD -->
    <!-- BEGIN BODY -->
    <body class="page-header-fixed">
        <!-- BEGIN HEADER -->   
        <div class="header navbar navbar-inverse navbar-fixed-top">
            <!-- BEGIN TOP NAVIGATION BAR -->
            <?php include('includes/header.inc.php'); ?>
            <!-- END TOP NAVIGATION BAR -->
        </div>
        <!-- END HEADER -->
        <!-- BEGIN CONTAINER -->
        <div class="page-container">
            <!-- BEGIN SIDEBAR -->
            <?php include('includes/leftbar.inc.php'); ?>
            <!-- END SIDEBAR -->
            <!-- BEGIN PAGE -->
            <div class="page-content">
                <!-- BEGIN SAMPLE PORTLET CONFIGURATION MODAL FORM-->
                <div id="portlet-config" class="modal hide">
                    <div class="modal-header">
                        <button data-dismiss="modal" class="close" type="button"></button>
                        <h3>Widget Settings</h3>
                    </div>
                    <div class="modal-body">
                        Widget settings form goes here
                    </div>
                </div>
                <!-- END SAMPLE PORTLET CONFIGURATION MODAL FORM-->
                <!-- BEGIN PAGE CONTAINER-->
                <div class="container-fluid">
                    <!-- BEGIN PAGE HEADER-->
                    <!-- END PAGE HEADER-->
                    <div class="row-fluid">
                        <div class="span12">
                            <!-- BEGIN STYLE CUSTOMIZER -->
                            <div class="color-panel hidden-phone">
                                <?php //include('includes/inner_header.inc.php');    ?>
                            </div>
                            <!-- END BEGIN STYLE CUSTOMIZER -->    
                            <!-- BEGIN PAGE TITLE & BREADCRUMB-->
                            <h3 class="page-title">
                                Dashboard <small>Statistics And More</small>
                            </h3>
                            <ul class="breadcrumb">
                                <li>
                                    <i class="icon-home"></i>
                                    <a href="dashboard.php">Home</a> 
                                    <i class="icon-angle-right"></i>
                                </li>
                                <li>Dashboard</li>
                            </ul>
                            <!-- END PAGE TITLE & BREADCRUMB-->
                        </div>
                    </div>
                    <div id="dashboard">
                        <!-- BEGIN DASHBOARD STATS -->
                        <div class="row-fluid">
                            <div class="span3 responsive" data-tablet="span6" data-desktop="span3">
                                <div class="dashboard-stat blue">
                                    <div class="visual">
                                        <i class="icon-group"></i>
                                    </div>
                                    <div class="details">
                                        <div class="number">
                                            <?php echo $arrUser[0]['total_user'] + $arrUser[1]['total_user'];
                                            ;
                                            ?>
                                        </div>
                                        <div class="desc">                           
                                            All Users
                                        </div>
                                    </div>
                                    <a class="more" href="user_list.php">
                                        View more <i class="m-icon-swapright m-icon-white"></i>
                                    </a>                 
                                </div>
                            </div>
                            <div class="span3 responsive" data-tablet="span6" data-desktop="span3">
                                <div class="dashboard-stat green">
                                    <div class="visual">
                                        <i class="icon-user"></i>
                                    </div>
                                    <div class="details">
                                        <div class="number"><?php if($arrUser[1]['total_user'] > 0){ echo $arrUser[1]['total_user']; }else { echo '0'; } ?></div>
                                        <div class="desc">Active Users</div>
                                    </div>
                                    <a class="more" href="user_list.php?sort=1">
                                        View more <i class="m-icon-swapright m-icon-white"></i>
                                    </a>                 
                                </div>
                            </div>
                           <div class="span3 responsive" data-tablet="span6  fix-offset" data-desktop="span3">
                                <div class="dashboard-stat purple">
                                    <div class="visual">
                                        <i class="icon-reorder"></i>
                                    </div>
                                    <div class="details">
                                        <div class="number"><?php echo $arrCat[0]['total_cat']; ?></div>
                                        <div class="desc">Exhibition Hall</div>
                                    </div>
                                    <a class="more" href="cat_list.php">
                                        View more <i class="m-icon-swapright m-icon-white"></i>
                                    </a>                 
                                </div>
                            </div>
                            <div class="span3 responsive" data-tablet="span6" data-desktop="span3">
                                <div class="dashboard-stat yellow">
                                    <div class="visual">
                                        <i class="icon-bar-chart"></i>
                                    </div>
                                    <div class="details">
                                        <div class="number"><?php echo $arrScat[0]['total_scat']; ?></div>
                                        <div class="desc">Discussion Room</div>
                                    </div>
                                    <a class="more" href="subcat_list.php">
                                        View more <i class="m-icon-swapright m-icon-white"></i>
                                    </a>                 
                                </div>
                            </div>
                        </div>
                        <!-- END DASHBOARD STARTS -->
                        <div class="clearfix"></div>
                        <div class="row-fluid">
                            <div class="span6" style="width:340px">
                                <div class="portlet box blue">
                                    <div class="portlet-title">
                                        <div class="caption"><i class="icon-bell"></i>User Statistics</div>
                                        <!--<div class="actions">
                                                <div class="btn-group" style="display:none">
                                                        <a class="btn" href="#" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                                                        Filter By
                                                        <i class="icon-angle-down"></i>
                                                        </a>
                                                        <div class="dropdown-menu hold-on-click dropdown-checkboxes pull-right">
                                                                <label><input type="checkbox"> Finance</label>
                                                                <label><input type="checkbox" checked=""> Membership</label>
                                                                <label><input type="checkbox"> Customer Support</label>
                                                                <label><input type="checkbox" checked=""> HR</label>
                                                                <label><input type="checkbox"> System</label>
                                                        </div>
                                                </div>
                                        </div>-->
                                    </div>
                                    <div class="portlet-body">
                                        <div class="scroller" style="height:200px;" data-always-visible="1" data-rail-visible="0">
                                            <ul class="feeds">
                                                <li>
                                                    <div class="col1">
                                                        <div class="cont" style=" width: 100%;">
                                                            <div class="cont-col1">
                                                                <div class="icon-group">                        
                                                                </div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc">
                                                                    <a href="user_list.php">Total Members
                                                                        <div class="number" style="float:right;">[<?php echo $arrUser[0]['total_user'] + $arrUser[1]['total_user']; ?>]</div></a>                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col2">
                                                        <div class="date">
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="col1">
                                                        <div class="cont" style=" width: 100%;">
                                                            <div class="cont-col1">
                                                                <div class="icon-user"> </div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc">
                                                                    <a href="user_list.php?sort=1">Active Members
                                                                        <div class="number" style="float:right;">[<?php if($arrUser[1]['total_user'] > 0){ echo $arrUser[1]['total_user'];}else{ echo '0';} ?>]</div></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col2">
                                                        <div class="date">
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                   <?php /* ?> <div class="col1">
                                                        <div class="cont" style=" width: 100%;">
                                                            <div class="cont-col1">
                                                                <div class="icon-shopping-cart"></div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc">
                                                                    <a href="list_product.php?sort=1">Total Products
                                                                        <div class="number" style="float:right;">[<?php echo $arrProd[0]['total_prod']; ?>]</div></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div><?php */ ?>
                                                    <div class="col2">
                                                        <div class="date">
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="scroller-footer">
                                            <div class="pull-right">
                                                <a href="user_list.php">See All Records <i class="m-icon-swapright m-icon-gray"></i></a> &nbsp;
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php /* ?><div class="span6" style="width:340px">
                                <div class="portlet box yellow tasks-widget">
                                    <div class="portlet-title">
                                        <div class="caption"><i class="icon-bell"></i>Order Statistics</div>
                                        <div class="actions">
                                        </div>
                                    </div>
                                    <div class="portlet-body">
                                        <div class="scroller" style="height:200px;" data-always-visible="1" data-rail-visible="0">
                                            <ul class="feeds">
                                                <li>
                                                    <div class="col1" >
                                                        <div class="cont" style=" width: 100%;">
                                                            <div class="cont-col1">
                                                                <div class="">                        
                                                                    <img src="images/Approve Inactive to Active.png"/>
                                                                </div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc">
                                                                    <a href="list_post.php?status=runing">Total order
                                                                        <div class="number" style="float:right;">[0  Order]</div>
                                                                    </a>                                                           
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col1">
                                                        <div class="cont" style=" width: 100%;">
                                                            <div class="cont-col1">
                                                                <div class="">                        
                                                                    <img src="images/Website Parameter Settings.png"/>
                                                                </div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc">
                                                                    <a href="javascript:;">This month
                                                                        <div class="number" style="float:right;">[0 Order]</div></a>                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col2">
                                                        <div class="date">
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="col1">
                                                        <div class="cont" style=" width: 100%;">
                                                            <div class="cont-col1">
                                                                <div class="">                        
                                                                    <img src="images/Approve Paid to Featured.png"/>
                                                                </div>
                                                            </div>
                                                            <div class="cont-col2">
                                                                <div class="desc">
                                                                    <a href="javascript:;">This year
                                                                        <div class="number" style="float:right;">[0 Order]</div></a>                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col2">
                                                        <div class="date">
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="scroller-footer">
                                            <div class="pull-right">
                                                <a href="javascript:;">See All Records <i class="m-icon-swapright m-icon-gray"></i></a> &nbsp;
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div><?php */ ?>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                   <?php /* ?> <div id="dashboard">
                        <div class="row-fluid">
                            <div class="span12">
                                <!-- BEGIN BORDERED TABLE PORTLET-->
                                <div class="portlet box yellow">
                                    <div class="portlet-title">
                                        <div class="caption"><i class="icon-list"></i>Latest Orders</div>
                                        <div class="tools">
                                            <a class="collapse" href="javascript:;"></a>
                                        </div>
                                    </div>
                                    <div class="portlet-body" style="display: block;">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Order No</th>
                                                    <th>Username</th>
                                                    <th>Size</th>
                                                    <th>Quantity</th>
                                                    <th>Total Amount</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($arrLastOrder as $intKey => $strValue): ?>
                                                <tr>
                                                    <td><?php echo $intKey+1;?></td>
                                                    <td><?php echo $strValue['orderno']; ?></td>
                                                    <td><?php echo $strValue['u_name']; ?></td>
                                                    <td><?php echo $strValue['length']; ?>X<?php echo $strValue['width']; ?></td>
                                                     <td><?php echo $strValue['quanity'];?></td>
                                                    <td>$<?php echo $strValue['totalcost'];?></td>
                                                    <td>
                                                        <?php echo $strValue['status'];?>
                                                    </td>
                                                </tr>
                                                <?php endforeach;?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- END BORDERED TABLE PORTLET-->
                            </div>
                        </div>
                        <!-- END PAGE CONTENT-->
                    </div><?php */ ?>
                     <!-- START CHART -->
                    <?php 
                       $mod_date = date("Y-m-d",strtotime($date."- 6 days"));
                    ?>
                   <script type="text/javascript" src="https://www.google.com/jsapi"></script>
                            <script type="text/javascript">
                            google.load("visualization", "1", {packages:["corechart"]});
                            google.setOnLoadCallback(drawChart);
                            function drawChart() {
                              var data = google.visualization.arrayToDataTable([
                                ['Date', 'Registration',{ role: 'style' }],
                                <?php 
                                $yr = date("Y");
                                $zro = 1;
                                /*$mnt1 = date('m', strtotime('-2 months'));
                                $mnt2 = date('m', strtotime('-1 months'));
                                $mnt3 = date("m");*/
                                $mnt_current = array($mnt1,$mnt2,$mnt3);
                                for($i=0;$i<7;$i++) {
									$orddta = $objData->getAll("SELECT count(*) AS cuser FROM  users WHERE created_at LIKE '%".$mod_date."%'");
                                    //$orddta = $objData->getAll("SELECT SUM(OrderAmount) AS Price,MONTH(OrderDate) AS month  FROM tblorder WHERE MONTH(OrderDate) = '".$mnt_current[$i]."' AND YEAR(OrderDate)='".$yr."' ");
                                     echo "['".date("d M",strtotime($mod_date))."', ".$orddta[0]['cuser'].",'fantasy'],";
                                    $mod_date = strtotime($mod_date);
                                    $mod_date = date("Y-m-d",strtotime("+1 day", $mod_date)); 
                                }
                            ?>
                          ]);
                          var options = {
                            title: 'Weekly user registration report',
                            width: 800,
                            height: 400,
                            bar: {groupWidth: "55%"},
                            hAxis: {title: 'Date', titleTextStyle: {color: '#0d638f'}}
                          };
                          var chart = new google.visualization.ColumnChart(document.getElementById('chart_div'));
                          chart.draw(data, options);
                        }
                        </script>
                        <div class="portlet solid light-grey bordered"> 
                        <div id="chart_div" style="width: 1000px; height: 500px;"></div>
                        </div>   
                        <div class="clearfix"></div>

                        <!-- END CHART -->
                </div>

            </div>
        </div>
        <!-- END PAGE CONTAINER-->    
    </div>
    <!-- END PAGE -->
</div>
<!-- END CONTAINER -->
<!-- BEGIN FOOTER -->
<?php include('includes/footer.inc.php'); ?>
<!-- END FOOTER -->
<!-- BEGIN JAVASCRIPTS(Load javascripts at bottom, this will reduce page load time) -->
<!-- BEGIN CORE PLUGINS -->   
<script src="assets/plugins/jquery-1.10.1.min.js" type="text/javascript"></script>
<script src="assets/plugins/jquery-migrate-1.2.1.min.js" type="text/javascript"></script>
<!-- IMPORTANT! Load jquery-ui-1.10.1.custom.min.js before bootstrap.min.js to fix bootstrap tooltip conflict with jquery ui tooltip -->
<script src="assets/plugins/jquery-ui/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>      
<script src="assets/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<script src="assets/plugins/bootstrap-hover-dropdown/twitter-bootstrap-hover-dropdown.min.js" type="text/javascript" ></script>
<!--[if lt IE 9]>
<script src="assets/plugins/excanvas.min.js"></script>
<script src="assets/plugins/respond.min.js"></script>  
<![endif]-->   
<script src="assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js" type="text/javascript"></script>
<script src="assets/plugins/jquery.blockui.min.js" type="text/javascript"></script>  
<script src="assets/plugins/jquery.cookie.min.js" type="text/javascript"></script>
<script src="assets/plugins/uniform/jquery.uniform.min.js" type="text/javascript" ></script>
<!-- END CORE PLUGINS -->
<!-- BEGIN PAGE LEVEL PLUGINS -->
<script src="assets/plugins/jqvmap/jqvmap/jquery.vmap.js" type="text/javascript"></script>   
<script src="assets/plugins/jqvmap/jqvmap/maps/jquery.vmap.russia.js" type="text/javascript"></script>
<script src="assets/plugins/jqvmap/jqvmap/maps/jquery.vmap.world.js" type="text/javascript"></script>
<script src="assets/plugins/jqvmap/jqvmap/maps/jquery.vmap.europe.js" type="text/javascript"></script>
<script src="assets/plugins/jqvmap/jqvmap/maps/jquery.vmap.germany.js" type="text/javascript"></script>
<script src="assets/plugins/jqvmap/jqvmap/maps/jquery.vmap.usa.js" type="text/javascript"></script>
<script src="assets/plugins/jqvmap/jqvmap/data/jquery.vmap.sampledata.js" type="text/javascript"></script>  
<script src="assets/plugins/flot/jquery.flot.js" type="text/javascript"></script>
<script src="assets/plugins/flot/jquery.flot.resize.js" type="text/javascript"></script>
<script src="assets/plugins/jquery.pulsate.min.js" type="text/javascript"></script>
<script src="assets/plugins/bootstrap-daterangepicker/date.js" type="text/javascript"></script>
<script src="assets/plugins/bootstrap-daterangepicker/daterangepicker.js" type="text/javascript"></script>     
<?php /* ?><script src="assets/plugins/gritter/js/jquery.gritter.js" type="text/javascript"></script><?php */ ?>
<script src="assets/plugins/fullcalendar/fullcalendar/fullcalendar.min.js" type="text/javascript"></script>
<script src="assets/plugins/jquery-easy-pie-chart/jquery.easy-pie-chart.js" type="text/javascript"></script>
<script src="assets/plugins/jquery.sparkline.min.js" type="text/javascript"></script>  
<!-- END PAGE LEVEL PLUGINS -->
<!-- BEGIN PAGE LEVEL SCRIPTS -->
<script src="assets/scripts/app.js" type="text/javascript"></script>
<script src="assets/scripts/index.js" type="text/javascript"></script>
<script src="assets/scripts/tasks.js" type="text/javascript"></script>        
<!-- END PAGE LEVEL SCRIPTS -->  
<script>
    jQuery(document).ready(function() {
        App.init(); // initlayout and core plugins
        Index.init();
        Index.initJQVMAP(); // init index page's custom scripts
        Index.initCalendar(); // init index page's custom scripts
        Index.initCharts(); // init index page's custom scripts
        Index.initChat();
        Index.initMiniCharts();
        Index.initDashboardDaterange();
        Index.initIntro();
        Tasks.initDashboardWidget();
    });
</script>
<!-- END JAVASCRIPTS -->
</body>
<!-- END BODY -->
</html>