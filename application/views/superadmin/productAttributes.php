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
                        <h4 class="mb-0">Product Attributes</h4>
                        
                        <div class="page-title-right">
                            
                        </div>
            
                    </div>
                </div>
            </div>
            <?php require("producttop.php");?>
            <div class="row">
            	<div class="col-12">
                	<div class="card">
                    	<div class="card-body">
                        	<h2 class="card-title"><?php echo $gettestrow->name; ?> - Product</h2>
                            <?php
								if($this->session->has_userdata('msg')){
								?>
                            	<div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert">
                                	<i class="uil uil-check me-2"></i>
                                    <?= strip_tags($this->session->flashdata('msg')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php
								}
								if($this->session->has_userdata('err')){
								?>
                                <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
                                	<i class="uil uil-exclamation-octagon me-2"></i>
                                    <?= strip_tags($this->session->flashdata('err')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php
								}
								?>
                                
                                
                                <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#product_attributes" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Attributes List</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#add_product_attributes" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-plus"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-plus"></i>Add Attributes</span>
                                        </a>
                                    </li>
                                    </ul>
                            	<div class="tab-content p-3 text-muted">
                                    <div class="tab-pane active" id="product_attributes" role="tabpanel">
                                        <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>S. no.</th>
                                                <th>Brand Name</th>
                                                <th>Attribute Value</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody id="sortable-1">
                                        <?php 
                                        $i=1;
                                        foreach ($assigned_product_attribute as $attribute_list): ?>
                                        <tr>
                                            <td><?= $i ?></td>
                                            <td><?= getablerow('tbl_attribute','id',$attribute_list->parent_attribute)->name; ?></td>
                                            <td>
                                                <select disabled id="add_alloption<?= $attribute_list->parent_attribute; ?>" data-toggle="tooltip" onchange="changevalueajax(<?= $attribute_list->id ?>,this.value)">
                                                        <option hidden><?= getablerow('tbl_attribute_value','id',$attribute_list->child_attribute)->attribute_values; ?></option>
                                                    </select> <a href="JavaScript:void(0)" onclick="getvalueforchnage(<?= $attribute_list->parent_attribute; ?>)"><i class="fa fa-pencil-square-o" data-toggle="tooltip" title="Change Value" ></i></a>
                                                    
                                            </td>
                                            <td><i class="fa fa-trash" aria-hidden="true" onclick="deleteattribute(<?= $attribute_list->id; ?>)"></i></td>
                                        </tr>
                                        
                                    <?php
                                    $i++;
                                    endforeach; ?>
                                        </tbody>
                                    </table>
                                    </div>
                                    <div class="tab-pane" id="add_product_attributes" role="tabpanel">
                                        <div class="row">   
                                            <div class="col-md-5">
                                                <div class="attributess">
                                                    <select class="form-control" onchange="getvalueattribute(this.value)" id="parent_attribute">
                                                        <option value="" hidden >Select</option>
                                                        <?php foreach ($all_attributes as $attribute): ?>
                                                            <option value="<?= $attribute->id; ?>"><?= $attribute->name; ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                    
                                            <div class="col-md-5">
                                                <div class="attributess" id="child_attrribute_data">
                                                    <select class="form-control" id="child_attribute">
                                                        <option value="" hidden>Select</option>
                                                        
                                                    </select>
                                                </div>
                                            </div>
                                    
                                             <div class="col-md-2">
                                                <button class="btn btn-info" onclick="submitdata()">Add</button>
                                            </div>
                                    
                                    
                                        </div>
                                    </div>
                                </div>    
                        </div>
                    </div>
                </div>
            </div>
            
       </div> <!-- container-fluid -->
 </div>
                <!-- End Page-content -->
</div>                


<?php require_once('footer.php'); ?>
<script>

        function deleteattribute(delete_id) {
            $.ajax({
              type: "GET",
              url: "<?php echo base_url() ?>superadmin/deleteattribute/"+delete_id,
              success: function(data){
                
                if($.trim(data) == "true"){
                    $('#delete_row'+delete_id).fadeOut();
                    location.reload();
                }else{
                    alert("Something Went Wrong, Please try again later") 
                }

              }
            });
        }

        function changevalueajax(product_id,value) {

            

            $.ajax({
              type: "GET",
              url: "<?php echo base_url() ?>superadmin/update_product_at/"+product_id+"/"+value,
              success: function(data){
                
                if($.trim(data) == "true"){
                    alert("Successfully Changed.")
                }else{
                   
                    alert("Please Select Different Value From Previous.") 
                }

              }
            });
        }

        function getvalueforchnage(parent_id) {
            $.ajax({
              type: "GET",
              url: "<?php echo base_url() ?>superadmin/get_option/"+parent_id,
              success: function(data){
                $('#add_alloption'+parent_id).prop('disabled', false);
                $('#add_alloption'+parent_id).html(data);

              }
            });
            
        }

        function getvalueattribute(value) {
            
            product_id = <?php echo $gettestrow->id; ?>;

            $.ajax({
              type: "GET",
              url: "<?php echo base_url() ?>superadmin/checkattributeavailable/"+product_id+"/"+value,
              success: function(data){
                
                if($.trim(data) == "true"){
                    alert("Attribute is already Created");
                    $('#parent_attribute').prop('selectedIndex',0);
                }else{

                    $.ajax({
                      type: "GET",
                      url: "<?php echo base_url() ?>superadmin/getchildattribute/"+value,
                      success: function(data){
                        
                        $('#child_attribute').html(data);

                      }
                    });

                }

              }
            });

            // =============

            

        }

        function submitdata() {
            parent_attribute = $('#parent_attribute').val();
            child_attribute = $('#child_attribute').val();




            product_id = <?php echo $gettestrow->id; ?>;

            if(parent_attribute == "" || child_attribute == ""){
                alert('Please Select Attribute.');
            }else{
                $.ajax({
                  type: "GET",
                  url: "<?php echo base_url() ?>superadmin/updateattribute/"+parent_attribute+"/"+child_attribute+"/"+product_id,
                  success: function(data){
                   
                    if($.trim(data) == "true"){
                    
                    var str = "";    

                    str += '<div class="col-md-6">';

                        str += '<ul class="attlistinside">';
                            str += '<li style="color:green; font-size: 14px;">Attribute is added, Please refresh the page for see changes.</li>';
                           

                        str += '</ul>';

                    str += '</div>';

                    $('#attributelistaddajax').append(str);
                        location.reload();
                    }else{
                        alert("Something Went Wrong, Please try again later!");
                    }
                    

                  }
                });
            }

            
        }

    </script>