<?php
$url=pathinfo($_SERVER['REQUEST_URI'],PATHINFO_FILENAME);
if(!isset($_SESSION['site_name'])){
	$select_site = $objData->getAll("select * from tbl_sitename where Id = '1'");
	$_SESSION['site_name']=$select_site[0]['Name'];
}
?>
<div class="page-sidebar nav-collapse collapse">
    <!-- BEGIN SIDEBAR MENU -->        
    <ul class="page-sidebar-menu">
        <li>
            <!-- BEGIN SIDEBAR TOGGLER BUTTON -->
            <div class="sidebar-toggler hidden-phone"></div>
            <!-- BEGIN SIDEBAR TOGGLER BUTTON -->
        </li>
        <li>
            <!-- BEGIN RESPONSIVE QUICK SEARCH FORM -->
            <!--<form class="sidebar-search">
                <div class="input-box">
                    <a href="javascript:;" class="remove"></a>
                    <input type="text" placeholder="Search..." />
                    <input type="button" class="submit" value=" " />
                </div>
            </form>-->
            <!-- END RESPONSIVE QUICK SEARCH FORM -->
        </li>
        <li class="start <?php if($url=='dashboard'){?> active<?php }?>">
            <a href="dashboard.php">
            <i class="icon-home"></i> 
            <span class="title">Dashboard</span>
            <span class="selected"></span>
            </a>
        </li>
        <?php /* ?>
        <li class="<?php 
		if(in_array($url,array('country_list','country_add','user_list','user_add','cat_add','cat_list','subcat_list','subcat_add','subcat_csv','cat_csv','feedbktype_list','feedbktype_add'))){?> active<?php }?>" >
            <a href="javascript:;">
            <i class="icon-sitemap"></i> 
            <span class="title">Add New</span>
            <span class="arrow "></span>
            </a>
            <ul class="sub-menu">            
            	<li class="<?php if(in_array($url,array('country_list','country_add'))){?>active<?php }?>"><a href="country_list.php">Country</a></li>
               	<li class="<?php if(in_array($url,array('user_list','user_add'))){?>active<?php }?>"><a href="user_list.php">User</a></li>
                <li class="<?php if(in_array($url,array('cat_list','cat_add'))){?>active<?php }?>"><a href="cat_list.php">Exhibition Hall</a></li>
                <li class="<?php if(in_array($url,array('subcat_list','subcat_add'))){?>active<?php }?>"><a href="subcat_list.php">Discussion room</a></li>
                <li class="<?php if(in_array($url,array('feedbktype_list','feedbktype_add'))){?>active<?php }?>"><a href="feedbktype_list.php">Feedback Type</a></li>
            </ul>
        </li><?php */ ?>
        <li class="<?php 
		if(in_array($url,array('country_list','country_add'))){?> active<?php }?>" >
            <a href="country_list.php">                         
            <i class="icon-map-marker"></i> 
            <span class="title">Country</span>
            </a>
        </li>
        <li class="<?php 
		if(in_array($url,array('user_list','user_add'))){?> active<?php }?>" >
            <a href="user_list.php">                         
            <i class="icon-group"></i> 
            <span class="title">User</span>
            </a>
        </li>
        <li class="<?php 
		if(in_array($url,array('cat_list','cat_add'))){?> active<?php }?>" >
            <a href="cat_list.php">                         
            <i class="icon-file-text"></i> 
            <span class="title">Exhibition Hall</span>
            </a>
        </li>
        <li class="<?php 
		if(in_array($url,array('subcat_list','subcat_add'))){?> active<?php }?>" >
            <a href="subcat_list.php">                         
            <i class="icon-sitemap"></i> 
            <span class="title">Discussion room</span>
            </a>
        </li>
        <li class="<?php 
		if(in_array($url,array('feedbktype_list','feedbktype_add'))){?> active<?php }?>" >
            <a href="feedbktype_list.php">                         
            <i class="icon-bar-chart"></i> 
            <span class="title">Feedback Type</span>
            </a>
        </li>
        <li class="<?php if(in_array($url,array('con_user_list','investor_list','con_user_add','investor_add'))) {?> active<?php }?>" >
            <a href="javascript:;">
                <i class="icon-folder-open"></i> 
                <span class="title">Contact Details</span>
                <span class="arrow "></span>
            </a>
            <ul class="sub-menu"> 
            	<li class="<?php if(in_array($url,array('con_user_list','con_user_add'))){?>active<?php }?>"><a href="con_user_list.php">Users</a></li>
                <li class="<?php if(in_array($url,array('investor_list','investor_add'))){?>active<?php }?>"><a href="investor_list.php">Investor</a></li>
               
               <?php /* ?><li class="<?php if(in_array($url,array('abuseusr_list','abuseusr_view'))){?>active<?php }?>"><a href="abuseusr_list.php">Abuse Users</a></li> <?php */ ?>
            </ul>
        </li>
        <li class="<?php if(in_array($url,array('interst_list','interst_add'))){?> active<?php }?>" >
            <a href="interst_list.php">                         
            <i class="icon-bar-chart"></i> 
            <span class="title">Interest</span>
            </a>
        </li>
        <li class="<?php if(in_array($url,array('categories_list','categories_add'))){?> active<?php }?>" >
            <a href="categories_list.php">                         
            <i class="icon-ticket"></i> 
            <span class="title">Categories</span>
            </a>
        </li>
        <li class="<?php if(in_array($url,array('tags_list','tags_add'))){?> active<?php }?>" >
            <a href="tags_list.php">                         
            <i class="icon-tags"></i> 
            <span class="title">Tags</span>
            </a>
        </li>
        <li class="<?php if(in_array($url,array('discuss_post_list','discuss_edit'))){?> active<?php }?>" >
            <a href="discuss_post_list.php">                         
            <i class="icon-tags"></i> 
            <span class="title">Discuss Posts</span>
            </a>
        </li>
        <li class="<?php if(in_array($url,array('discuss_reply_list','discuss_reply_edit'))){?> active<?php }?>" >
            <a href="discuss_reply_list.php">                         
            <i class="icon-tags"></i> 
            <span class="title">Discuss Reply</span>
            </a>
        </li>
        <li class="<?php if(in_array($url,array('comment_list','comment_edit'))){?> active<?php }?>" >
            <a href="comment_list.php">                         
            <i class="icon-tags"></i> 
            <span class="title">Comment</span>
            </a>
        </li>
        <li class="<?php if(in_array($url,array('list_custreview','list_feedbk','list_product','view_product','bmsg_list','bmsg_add'))) {?> active<?php }?>" >
            <a href="javascript:;">
                <i class="icon-folder-open"></i> 
                <span class="title">View Details</span>
                <span class="arrow "></span>
            </a>
            <ul class="sub-menu"> 
            	<li class="<?php if(in_array($url,array('list_product','view_product'))){?>active<?php }?>"><a href="list_product.php">Products</a></li>
                <li class="<?php if($url=='list_custreview'){?>active<?php }?>"><a href="list_custreview.php">Customer Review</a></li>
                <li class="<?php if($url=='list_feedbk'){ ?>active<?php }?>"><a href="list_feedbk.php">FeedBack</a></li>
                <li class="<?php if(in_array($url,array('bmsg_list','bmsg_add'))){ ?>active<?php }?>"><a href="bmsg_list.php">Broadcast Message</a></li>
                <li class="<?php if(in_array($url,array('push_msg_list','bmsg_add'))){ ?>active<?php }?>"><a href="push_msg_list.php">Push notifications</a></li>
               <?php /* ?><li class="<?php if(in_array($url,array('abuseusr_list','abuseusr_view'))){?>active<?php }?>"><a href="abuseusr_list.php">Abuse Users</a></li> <?php */ ?>
            </ul>
        </li>
        <li class="<?php if(in_array($url,array('email_template'))){?> active<?php }?>" >
            <a href="email_template.php">                         
            <i class="icon-envelope"></i> 
            <span class="title">Email Template</span>
            </a>
        </li>
        <!-- BEGIN FRONT DEMO -->
        <!-- END FRONT DEMO -->
    </ul>
    <!-- END SIDEBAR MENU -->
</div>