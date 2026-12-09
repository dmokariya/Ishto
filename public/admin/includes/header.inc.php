<div class="navbar-inner">
    <div class="container-fluid">
        <!-- BEGIN LOGO -->
        <a class="brand" href="dashboard.php"><!--<img src="images/logo2.png" style="margin-top:-13px;" width="80"  />-->
        <b style="font-size:18px; color:#fff"><?php echo $_SESSION['site_name'];?></b>
        </a>
        <!-- END LOGO -->
        <!-- BEGIN RESPONSIVE MENU TOGGLER -->
        <a href="javascript:;" class="btn-navbar collapsed" data-toggle="collapse" data-target=".nav-collapse">
        <img src="assets/img/menu-toggler.png" alt="" />
        </a>          
        <!-- END RESPONSIVE MENU TOGGLER -->            
        <!-- BEGIN TOP NAVIGATION MENU -->              
        <ul class="nav pull-right">
            
            <?php if($_SESSION['pcb_admin_id']!='') { ?>
					<li class="dropdown user">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <?php
                                $admn_det = $objData->getAll("SELECT * FROM admin where id = '".$_SESSION['pcb_admin_id']."'");
                                if($admn_det[0]['image'] == "" || $admn_det[0]['image'] == 'NULL'){
                            ?>
						<img alt="" src="assets/img/profile-pic.jpg" />
                        <?php }else{
                            ?>
                            <img alt="" src="images/admin_profile/profile_30/<?php echo $admn_det[0]['image']; ?>" />
                        <?php } ?>
						<i class="icon-angle-down"></i>
						</a>
						<ul class="dropdown-menu">
							<?php /* ?><li><a href="site_setting.php"><i class="icon-cogs"></i>&nbsp;&nbsp;Site setting</a></li><?php */ ?>
                            <li><a href="edit_profile.php?id=<?php echo $_SESSION['pcb_admin_id']; ?>"><i class="icon-user"></i>&nbsp;&nbsp;My Profile</a></li>
							<li><a href="logout.php"><i class="icon-key"></i>&nbsp;&nbsp;Log Out</a></li>
						</ul>
					</li><?php } ?>
            <!-- END USER LOGIN DROPDOWN -->
            <!-- END USER LOGIN DROPDOWN -->
        </ul>
        <!-- END TOP NAVIGATION MENU --> 
    </div>
</div>