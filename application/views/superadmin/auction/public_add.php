<?php 

$date_of_notice     = !empty($row->date_of_notice) ? date("d-m-Y", strtotime($row->date_of_notice)) : '';
$finaldate_auction  = !empty($row->finaldate_auction) ? date("d-m-Y", strtotime($row->finaldate_auction)) : '';

$date_of_inspection = !empty($row->date_of_inspection) ? date("d-m-Y", strtotime($row->date_of_inspection)) : '';
$date_of_bid        = !empty($row->date_of_bid) ? date("d-m-Y", strtotime($row->date_of_bid)) : '';
?>



<?php 
echo form_open(admin_url().'auction/savePublicauction', 'method="post" enctype="multipart/form-data" id="public_notice" class="custom-validation"' );
?>

<div class="row">

    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Borrower name</label>
            <input id="name" name="name" value="<?php echo @$row->name?>"  type="text" class="form-control required">
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-3">
            <label class="form-label">Date Of Notice </label>
            <input id="date_of_notice" name="date_of_notice" 
                   value="<?php echo @$date_of_notice?>" 
                   readonly="readonly" required type="text" 
                   class="form-control date required">
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">Final Date Of Auction</label>
            <input id="finaldate_auction" name="finaldate_auction" 
                   value="<?php echo isset($finaldate_auction) ? $finaldate_auction : '' ?>" 
                   readonly="readonly" required type="text" 
                   class="form-control date required">
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">State</label>
            <select class="form-control required"  id="state_id" name="state_id" onchange="getvalueattribute(this.value)">
                <option value="">Select</option>
                <?php 
                if(!empty($states)) {
                    foreach ($states as $state) {
                        $sel = ($state_id == $state->st_id) ? "selected" : "";
                        echo "<option $sel value='$state->st_id'>" . ucfirst($state->st_name) . "</option>";
                    }
                }
                ?>
            </select>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">City</label>
            <select class="form-control required"  id="cid" name="city_id">
                <option value="">Select</option>
                <?php
                if(isset($cites)) {
                    foreach ($cites as $city) {
                        $sel = (isset($row) && ($row->city_id == $city->cid)) ? "selected" : "";
                        echo "<option $sel value='$city->cid'>" . ucfirst($city->name) . "</option>";
                    }
                }
                ?>
            </select>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label" for="news_id">News</label>
            <select class="form-control required"  id="news_id" name="news_id">
                <option value="">Select News</option>
                <?php 
                if(isset($published)) {
                    foreach ($published as $news) {
                        $sel = (isset($row) && $row->news_id == $news->news_id) ? "selected" : "";
                        echo "<option $sel value='{$news->news_id}'>" . htmlspecialchars($news->name) . "</option>";
                    }
                } ?>
            </select>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">Plot Number</label>
            <input id="plot_no" name="plot_no" value="<?php echo @$row->plot_no?>"  type="text" class="form-control required">
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">Khasra Number</label>
            <input id="khasra_no" name="khasra_no" value="<?php echo @$row->khasra_no?>"  type="text" class="form-control required">
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">Colony name</label>
            <input id="colony_name" name="colony_name" value="<?php echo @$row->colony_name?>"  type="text" class="form-control required">
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">Tehsil</label>
            <input id="tehsil" name="tehsil" value="<?php echo @$row->tehsil?>"  type="text" class="form-control required">
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">District</label>
            <input id="district" name="district" value="<?php echo @$row->district?>"  type="text" class="form-control required">
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">Town</label>
            <input id="town" name="town" value="<?php echo @$row->town?>"  type="text" class="form-control required">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" id="address"  class="form-control required" rows="5"><?php echo @$row->address?></textarea>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">Upload File(allowed only jpg|png|PDF|pdf)</label>

            <div class="drop-zone">
                <?php
                $required="required";
                if(isset($row->pn_img) && (!empty($row->pn_img))) {
                    $required="";
                    $img_path=base_url()."allimgs/legalServices/auctionNotice/".$row->pn_img;
                    echo "<div class='drop-zone__thumb' data-label='$img_path' style=\"background-image:url('$img_path')\"></div>";
                    echo "<input type='hidden' name='old_img' id='old_img' value='".$row->pn_img."'>";
                } else {
                    echo "<span class='drop-zone__prompt d-grid'><i class='display-4 text-muted uil uil-cloud-upload'></i></span>";
                }
                ?>
                <input type="file" name="pn_img" id="file" class="drop-zone__input" <?php //echo $required?> <?php //echo $required?> accept="image/*">
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">Boundary of Notice</label>
            <input id="boundary_of_notice" name="boundary_of_notice" value="<?php echo @$row->boundary_of_notice?>"  type="text" class="form-control required">
        </div>
    </div>

<div class="col-lg-4">
    <div class="mb-3">
        <label class="form-label">Date of Inspection</label>
       <input id="date_of_inspection" name="date_of_inspection"
       value="<?php echo $date_of_inspection; ?>"
       readonly type="text" class="form-control date">
    </div>
</div>

<div class="col-lg-4">
    <div class="mb-3">
        <label class="form-label">Last Date of Bid Submission</label>
       
<input id="date_of_bid" name="date_of_bid"
       value="<?php echo $date_of_bid; ?>"
       readonly type="text" class="form-control date">
    </div>
</div>


<div class="col-lg-4">
    <div class="mb-3">
        <label class="form-label">Type of Property</label>
        <input id="type_of_property" name="type_of_property" value="" type="text" class="form-control">
    </div>
</div>


<div class="row">

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">Reserved auction Amount</label>
            <input id="reserved_auction_amt" name="reserved_auction_amt" value="<?php echo @$row->reserved_auction_amt?>"  type="text" class="form-control required">
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">Emd Amount</label>
            <input id="emd_amt" name="emd_amt" value="<?php echo @$row->emd_amt?>"  type="text" class="form-control required">
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">Increase Slab</label>
            <input id="increase_slab" name="increase_slab" value="<?php echo @$row->increase_slab?>"  type="text" class="form-control required">
        </div>
    </div>

    <div class="col-lg-3">
        <div class="mb-3">
            <label class="form-label">Location Of Property</label>
            <input id="location_of_property" name="location_of_property" value="<?php echo @$row->location_of_property?>"  type="text" class="form-control required">
        </div>
    </div>

    <div class="col-lg-3">
        <div class="mb-3">
            <label class="form-label">Bank Name</label>
            <select class="form-control required"  id="bank_name" name="bank_name">
                <option value="">Select</option>
                <?php 
                if(!empty($bank)) {
                    foreach ($bank as $bnk) {
                        $sel = ($bnk->bank_name==$row->bank_name) ? "selected" : "";
                        echo "<option $sel value='{$bnk->bank_name}'>" . ucfirst($bnk->bank_name) . "</option>";
                    }
                } ?>
            </select>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="mb-3">
            <label class="form-label">Bank Account Number</label>
            <input id="bank_acc" name="bank_acc" value="<?php echo @$row->bank_acc?>"  type="text" class="form-control required">
        </div>
    </div>

    <div class="col-lg-3">
        <div class="mb-3">
            <label class="form-label">Bank Email</label>
            <input id="bank_email" name="bank_email" value="<?php echo @$row->bank_email?>"  type="text" class="form-control required">
        </div>
    </div>

    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label">Bank Address </label>
            <textarea name="bank_address" id="bank_address"  class="form-control required" rows="5"><?php echo @$row->bank_address?></textarea>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">Bank Possession</label>
            <input id="bank_possession" name="bank_possession" value="<?php echo @$row->bank_possession?>"  type="text" class="form-control required">
        </div>
    </div>

    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-control required"  id="pn_status" name="pn_status">
                <option value="">Select</option>
                <?php 
                foreach ($status_array as $s_key=>$s_value) {
                    $sel = (isset($row) && ($row->pn_status==$s_key)) ? "selected" : "";
                    echo "<option $sel value='$s_key'>$s_value</option>";
                }
                ?>
            </select>
        </div>
    </div>

</div>

<div class="row mt-2">
    <div class="col text-end">
       <?php if(isset($row) && !empty($row->id)) { ?>
    <input type="hidden" name="edit_id" id="edit_id" value="<?php echo base64_encode($row->id); ?>">
<?php } ?>


        <a href="<?= admin_url('auction/auction') ?>" class="btn btn-danger">
            <i class="uil uil-times me-1"></i> Cancel
        </a>

        <button type="submit" class="btn btn-success">
            <i class="uil uil-file-alt me-1"></i> Save
        </button>
    </div>
</div>

<?php echo form_close();?>

<script>
$(document).ready(function() {

    // Global defaults override
    $.fn.datepicker.defaults.autoclose = true;
    $.fn.datepicker.defaults.todayHighlight = false;
    $.fn.datepicker.defaults.defaultViewDate = false;
    $.fn.datepicker.defaults.startDate = null;

    // Required date fields
   // REMOVE the default .datepicker on all .date inputs
$('.date').each(function () {
    if(this.id !== 'date_of_inspection' && this.id !== 'date_of_bid') {
        $(this).datepicker();
    }
});

// Now initialize only optional fields separately
$('#date_of_inspection, #date_of_bid').datepicker({
    format: "dd-mm-yyyy",
    clearBtn: true,
    autoclose: true,
    todayHighlight: false,
    defaultViewDate: null
}).datepicker('setDate', null).val('');



});
</script>

