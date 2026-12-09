<?php
session_start();
include('../lib/module.php');
if(isset($_SESSION['pcb_admin_id'])){$objModule->redirect('dashboard.php');}

if(isset($_POST['login']))
{
	$strUsername = isset($_POST['username']) ? trim($_POST['username']) : '';
	$strPassword = isset($_POST['password']) ? $_POST['password'] : '';
	if($strUsername == '' || $strPassword == '' || strlen($strUsername) > 100 || strlen($strPassword) > 100)
	{
		$objModule->setMessage('Invalid Username Password','error');
		$objModule->redirect('login.php');
	}
	$admin=$objData->login('admin',array('*'),'username',$strUsername,$strPassword);
	if(!is_array($admin) || count($admin) !== 1)
	{
		$objModule->setMessage('Invalid Username Password','error');
		$objModule->redirect('login.php');
	}
	else
	{
		session_regenerate_id(true);
		$_SESSION['pcb_admin_id']=$admin[0]['id'];		
		$objModule->redirect('dashboard.php');
	}
}
?>
<!DOCTYPE html>
<!--[if IE 8]> <html lang="en" class="ie8"> <![endif]-->
<!--[if IE 9]> <html lang="en" class="ie9"> <![endif]-->
<!--[if !IE]><!--> <html lang="en"> <!--<![endif]-->
<head>
  <meta charset="utf-8" />
<?php
$select_site = $objData->getAll("select * from tbl_sitename where Id = '1'");
if(!isset($_SESSION['site_name']))
{
    $_SESSION['site_name']=$select_site[0]['Name'];
}
?>  
  <title>Login | <?php echo $_SESSION['site_name']; ?></title>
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
	<link rel="stylesheet" type="text/css" href="assets/plugins/select2/select2_metro.css" />
	<!-- END GLOBAL MANDATORY STYLES -->
	<!-- BEGIN PAGE LEVEL STYLES -->
	<link href="assets/css/pages/login-soft.css" rel="stylesheet" type="text/css"/>
	<!-- END PAGE LEVEL STYLES -->
	<link rel="shortcut icon" href="favicon.ico" />
</head>
<!-- END HEAD -->
<!-- BEGIN BODY -->
<body class="login">
	<!-- BEGIN LOGO -->
    <?php include('includes/login_logo.inc.php');?>
	<!-- END LOGO -->
	<!-- BEGIN LOGIN -->
	<div class="content">
    <!-- BEGIN LOGIN FORM -->
        <form class="form-vertical login-form" name="login"  method="post">
        <input type="hidden" name="_csrf" value="<?php echo $objModule->getCsrfToken(); ?>" />
          <h3 class="form-title">Login to admin account</h3>
          <?php echo $objModule->getMessage();?>
          <div class="alert alert-error hide">
            <button class="close" data-dismiss="alert"></button>
            <span>Enter any username and passowrd.</span>
          </div>
          <div class="control-group">
            <!--ie8, ie9 does not support html5 placeholder, so we just show field title for that-->
            <label class="control-label visible-ie8 visible-ie9">Username</label>
            <div class="controls">
              <div class="input-icon left">
                <i class="icon-user"></i>
                <input class="m-wrap placeholder-no-fix" type="text" placeholder="Username" name="username" onkeypress="submit_form(event)"/>
              </div>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label visible-ie8 visible-ie9">Password</label>
            <div class="controls">
              <div class="input-icon left">
                <i class="icon-lock"></i>
                <input class="m-wrap placeholder-no-fix" type="password" placeholder="Password" name="password" onkeypress="submit_form(event)"/>
              </div>
            </div>
          </div>
          <div class="form-actions">
            <button type="submit" style="margin-right:110px;" name="login" id="login" class="btn green btn-block">
            Login <i class="m-icon-swapright m-icon-white"></i>
            </button>  
           <a href="forget_password.php">Forgot Password?</a>
          </div>
        </form>
        <!-- END LOGIN FORM -->        
        <!-- BEGIN FORGOT PASSWORD FORM -->
      </div>
	<!-- END LOGIN -->
	<!-- BEGIN COPYRIGHT -->
	<div class="copyright">
		<?php echo date('Y'); ?> &copy; <?php echo $_SESSION['site_name']; ?>
	</div>
	<!-- END COPYRIGHT -->
	<!-- BEGIN JAVASCRIPTS(Load javascripts at bottom, this will reduce page load time) -->
	<!-- BEGIN CORE PLUGINS -->   <script src="assets/plugins/jquery-1.10.1.min.js" type="text/javascript"></script>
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
	<script src="assets/plugins/jquery-validation/dist/jquery.validate.min.js" type="text/javascript"></script>
	<script src="assets/plugins/backstretch/jquery.backstretch.min.js" type="text/javascript"></script>
	<script type="text/javascript" src="assets/plugins/select2/select2.min.js"></script>
	<!-- END PAGE LEVEL PLUGINS -->
	<!-- BEGIN PAGE LEVEL SCRIPTS -->
	<script src="assets/scripts/app.js" type="text/javascript"></script>
	<script src="assets/scripts/login-soft.js" type="text/javascript"></script>      
	<!-- END PAGE LEVEL SCRIPTS --> 
	<script>
		jQuery(document).ready(function() {     
		  App.init();
		  Login.init();
		});
		 function submit_form(event)
		  {
			 if(event.keyCode==13){
				jQuery("#login").trigger('click');
			}
		}
	</script>
	<!-- END JAVASCRIPTS -->
</body>
<!-- END BODY -->
</html>