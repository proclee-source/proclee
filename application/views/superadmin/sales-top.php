 <div class="col-md-12">
    <div class="list-group" style="display: flex;">


    <a href="<?php echo base_url();?>superadmin/saleReport/year" class="list-group-item <?php if (strpos($_SERVER['REQUEST_URI'],"saleReport/year") !== false) { echo 'active';}?>"  style="margin-right: 14px;"><i class="fa fa-cog"></i> This Year </a>


       <a href="<?php echo base_url();?>superadmin/saleReport/last_month" class="list-group-item <?php if (strpos($_SERVER['REQUEST_URI'],"saleReport/last_month") !== false) { echo 'active';}?>"  style="margin-right: 14px;"><i class="fa fa-cog"></i> Last Month </a>   



        <a href="<?php echo base_url();?>superadmin/saleReport/month" class="list-group-item <?php if (strpos($_SERVER['REQUEST_URI'],"saleReport/month") !== false) { echo 'active';}?>"  style="margin-right: 14px;"><i class="fa fa-cog"></i> This Month </a>



    <a href="<?php echo base_url();?>superadmin/saleReport/lastseven" class="list-group-item <?php if (strpos($_SERVER['REQUEST_URI'],"saleReport/lastseven") !== false) { echo 'active';}?>"  style="margin-right: 14px;"><i class="fa fa-cog"></i> Last 7 Days </a>


    <?php echo form_open(base_url().'superadmin/saleReport/CustomDate', 'method="get" enctype="multipart/form-data" onSubmit="return demo()" ');?>

    <div class="col-md-3 form-group">
    <input type="text" name="startdate" id="startdate" value="" autocomplete="off" placeholder="Start Date" required class="form-control" style="padding: 18px 8px;">
    </div>

    <div class="col-md-3 form-group">
    <input type="text" name="enddate" id="enddate"  value="" autocomplete="off" placeholder="End Date" required class="form-control" style="padding: 18px 8px;">
    </div>

    <div class="col-md-4 form-group" style="margin-top: 2px;">
    <button type="submit" class="btn btn-success">Custom Date</button>
    </div>


    </div>
    </div>