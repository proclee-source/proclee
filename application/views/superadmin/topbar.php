<div class="top_nav">
<div class="nav_menu">
<nav>
<div class="nav toggle">
<a id="menu_toggle"><i class="fa fa-bars nonprintable"></i></a>
</div>
<ul class="nav navbar-nav navbar-right nonprintable">
    
<li class="dropdown">
    <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
    <?php
    $rw=getablerow("tbl_superadmin","id",$this->session->userdata('superid'));
    if($rw->profilepic!=""){
    echo cl_image_tag("$rw->profilepic", array("height"=>30, "width"=>30, "crop"=>"scale"));
    }
    else
    {
    $pimg=base_url()."assets/admins/img/img1.jpg";
    echo '<img src="'.$pimg.'">';
    }     
    ?>
    <?php echo $rw->name;?> <span class=" fa fa-angle-down"></span></a>
    <ul class="dropdown-menu dropdown-usermenu pull-right">
    <li><a href="<?php echo base_url();?>superadmin/profile"><i class="fa fa-user pull-right"></i> Profile</a></li>   
    <li><a href="<?php echo base_url();?>superadmin/changepasswordd"><i class="fa fa-unlock pull-right"></i>Change Password</a></li>
    <li><a href="<?php echo base_url();?>superadmin/logout"> <i class="fa fa-sign-out pull-right"></i> Log Out</a></li>
    </ul>
    </li>

    
    <?php
    $total_review_count = 0; 
    
    $stock_count = count(getallconditionstatusactive('tbl_product','stock_unlimited',0,'stock_qty <',6));
    $review_count = count(getreviewcount('tbl_order_details'));
    $new_customer_count = count(getallcondition('tbl_customer','new_notification',1));

    if  ($stock_count > 0){
        $total_review_count += 1;
    }
    if ($review_count > 0) {
        $total_review_count += 1;
    }
    if ($new_customer_count > 0) {
        $total_review_count += 1;
    }

    ?>


    <li role="presentation" class="dropdown">
    <a href="javascript:;" class="dropdown-toggle info-number" data-toggle="dropdown" aria-expanded="false">
    <i class="fa fa-envelope-o"></i> <span class="badge bg-red"><?= $total_review_count; ?></span></a>
    <ul id="menu1" class="dropdown-menu list-unstyled msg_list" role="menu">


    <li>
    <a href="<?php echo base_url();?>superadmin/inventory">
    <span class="notli">Low Stock <span class="badge bg-red"><?php echo $stock_count;  ?></span></span>
    </a>
    </li>

    <li>
    <a href="<?php echo base_url();?>superadmin/allreview/0">
    <span class="notli">Panding Reviews <span class="badge bg-red"><?php echo $review_count; ?></span></span>
    </a>
    </li>

    <li>
    <a href="<?php echo base_url();?>superadmin/customer">
    <span class="notli">New Customers <span class="badge bg-red"><?php echo $new_customer_count; ?></span></span>
    </a>
    </li>

    </ul>
    </li>    

    <li role="presentation">
     <a href="<?php echo base_url();?>" class="visitclass" target="_blank">Visit Website</a>
    </li>    



    </ul>	

</nav>
</div>
</div>