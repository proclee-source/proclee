<?php require_once("header.php");?>
            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">

						<!-- start page title -->
                            <div class="row">
                                <div class="col-12">
                                    <div class="page-title-box d-flex align-items-center justify-content-between">
                                        <h4 class="mb-0">Dashboard</h4>
                                        
                                        <div class="page-title-right">
                                            <!--<ol class="breadcrumb m-0">
                                                <li class="breadcrumb-item"><a href="javascript: void(0);">Minible</a></li>
                                                <li class="breadcrumb-item active">Dashboard</li>
                                            </ol>-->
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- end page title -->
                            <div class="row">
                                <div class="col-md-12 col-xl-12">
                                    <div class="card">
                                        <div class="card-body">
                                            Welcome
                                        </div>
                                    </div>
                                </div> <!-- end col-->
                                
                            </div> <!-- end row-->

                            <div class="row">
                                <div class="col-md-6 col-xl-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="float-end mt-0">
                                                <i style="font-size: 40px;" class="uil-black-berry text-primary"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-1 mt-1"><span data-plugin="counterup"><?php echo $rera->count ?></span></h4>
                                                <p class="text-muted mb-0">RERA Approved Plots</p>
                                            </div>
                                            <!-- <p class="text-muted mt-3 mb-0"><span class="text-success me-1"><i class="mdi mdi-arrow-up-bold me-1"></i>2.65%</span> since last week
                                            </p> -->
                                        </div>
                                    </div>
                                </div> 
                                <div class="col-md-6 col-xl-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="float-end mt-0">
                                                <i style="font-size: 40px;" class="uil-black-berry text-info"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-1 mt-1"><span data-plugin="counterup"><?php echo $tncp->count ?></span></h4>
                                                <p class="text-muted mb-0">T&CP Approved Plots</p>
                                            </div>
                                            <!-- <p class="text-muted mt-3 mb-0"><span class="text-success me-1"><i class="mdi mdi-arrow-up-bold me-1"></i>2.65%</span> since last week
                                            </p> -->
                                        </div>
                                    </div>
                                </div> <!-- end col-->
                                <div class="col-md-6 col-xl-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="float-end mt-0">
                                                <i style="font-size: 40px;" class="uil-black-berry text-danger"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-1 mt-1"><span data-plugin="counterup"><?php echo $auction->count ?></span></h4>
                                                <p class="text-muted mb-0">Auction Notices</p>
                                            </div>
                                            <!-- <p class="text-muted mt-3 mb-0"><span class="text-success me-1"><i class="mdi mdi-arrow-up-bold me-1"></i>2.65%</span> since last week
                                            </p> -->
                                        </div>
                                    </div>
                                </div> <!-- end col-->
                                <div class="col-md-6 col-xl-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="float-end mt-0">
                                                <i style="font-size: 40px;" class="uil-black-berry text-success"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-1 mt-1"><span data-plugin="counterup"><?php echo $public_notice->count ?></span></h4>
                                                <p class="text-muted mb-0">Public Notices</p>
                                            </div>
                                            <!-- <p class="text-muted mt-3 mb-0"><span class="text-success me-1"><i class="mdi mdi-arrow-up-bold me-1"></i>2.65%</span> since last week
                                            </p> -->
                                        </div>
                                    </div>
                                </div> <!-- end col-->

                                <div class="col-md-6 col-xl-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="float-end mt-0">
                                                <i style="font-size: 40px;" class="uil-black-berry text-success"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-1 mt-1"><span data-plugin="counterup"><?php echo $courtcase->count ?></span></h4>
                                                <p class="text-muted mb-0">Court Cases</p>
                                            </div>
                                            <!-- <p class="text-muted mt-3 mb-0"><span class="text-success me-1"><i class="mdi mdi-arrow-up-bold me-1"></i>2.65%</span> since last week
                                            </p> -->
                                        </div>
                                    </div>
                                </div> <!-- end col-->


                               <div class="col-md-6 col-xl-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="float-end mt-0">
                                                <i style="font-size: 40px;" class="uil-black-berry text-success"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-1 mt-1"><span data-plugin="counterup"><?php echo $total_count ?></span></h4>
                                                <p class="text-muted mb-0">Total Records</p>
                                            </div>
                                            <!-- <p class="text-muted mt-3 mb-0"><span class="text-success me-1"><i class="mdi mdi-arrow-up-bold me-1"></i>2.65%</span> since last week
                                            </p> -->
                                        </div>
                                    </div>
                                </div> <!-- end col-->

                                <?php
// Load directly from config file to avoid stale cached values
include(APPPATH . 'config/custom_config.php');
$right_click = isset($config['disable_right_click']) ? $config['disable_right_click'] : false;
?>

<p>Right Click Protection is: <?= $right_click ? 'Enabled' : 'Disabled' ?></p>

<a href="<?= base_url('admin/toggleRightClick') ?>" class="btn btn-primary">
    <?= $right_click ? 'Disable' : 'Enable' ?> Right Click
</a>
                            </div> <!-- end row-->

                        <!-- end row -->

                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->


<?php require_once('footer.php'); ?>
<script src="<?= base_url() ?>new_assets/libs/apexcharts/apexcharts.min.js"></script>
<script src="<?= base_url() ?>new_assets/js/pages/dashboard.init.js"></script>