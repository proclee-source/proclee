<?php 
if(isset($row))
{
    $approval_date = date("d-m-Y", strtotime($row->approval_date));
}
echo form_open(admin_url().'tcp/savePublictcp', 'method="post" enctype="multipart/form-data" id="public_notice" class="custom-validation"'); ?>
	
	<div class="row">
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Project Name</label>
				<input id="name" name="name" value="<?php echo @$row->name?>"  type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Approval Date </label>
				<input id="approval_date" name="approval_date" value="<?php echo @$approval_date?>" readonly="readonly" required type="text" class="form-control date required">
			</div>
		</div>

		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Architect name</label>
				<input id="architect_name" name="architect_name" value="<?php echo @$row->architect_name?>"  type="text" class="form-control required">
			</div>
		</div>

		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Proprietor Name</label>
				<input id="proprietor_name" name="proprietor_name" value="<?php echo @$row->proprietor_name?>"  type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">State</label>
				<select class="form-control required"  id="state_id" name="state_id" onchange="getvalueattribute(this.value)">
    <option value="">Select</option>
    <?php 
    if(!empty($states))
    {
        foreach ($states as $state)
        {
            $sel = "";
            if($state_id == $state->st_id)
            {
                $sel = "selected";
            }
    ?>
        <option <?php echo $sel?> value="<?= $state->st_id; ?>"><?= ucfirst($state->st_name); ?></option>
    <?php }}?>
</select>
			</div>
		</div>
			
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Project title</label>
				<input id="p_tittle" name="p_tittle" value="<?php echo @$row->p_tittle?>"  type="text" class="form-control required">
			</div>
		</div>
		
		<!-- City Dropdown -->
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">City</label>
				<select class="form-control required"  id="cid" name="cid">
					<option value="">Select</option>
					<?php 
					if(isset($cites)) {
						foreach ($cites as $city) {
							$sel = (isset($row) && $row->city_id == $city->cid) ? "selected" : "";
							echo "<option $sel value='{$city->cid}'>".ucfirst($city->name)."</option>";
						}
					}
					?>
				</select>
			</div>
		</div>

		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="plot_no">Plot Number</label>
				<input id="plot_no" name="plot_no" value="<?php echo set_value('plot_no', @$row->plot_no); ?>" 
					   type="text" class="form-control <?php echo (form_error('plot_no')) ? 'is-invalid' : ''; ?>" >
				<?php if (form_error('plot_no')): ?>
					<div class="invalid-feedback">
						<?php echo form_error('plot_no'); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Khasra Number</label>
				<input id="khasra_no" name="khasra_no" value="<?php echo @$row->khasra_no?>"  type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Colony Name</label>
				<input id="colony_name" name="colony_name" value="<?php echo @$row->colony_name?>"  type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Tehsil</label>
				<input id="tehsil" name="tehsil" value="<?php echo @$row->tehsil?>"  type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">District</label>
				<input id="district" name="district" value="<?php echo @$row->district?>"  type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Town</label>
				<input id="town" name="town" value="<?php echo @$row->town?>"  type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Developer Name</label>
				<input id="dev_name" name="dev_name" value="<?php echo @$row->dev_name?>"  type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Total</label>
				<input id="total" name="total" value="<?php echo @$row->total?>"  type="text" class="form-control required">
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-4">
			<div class="mb-3">
				<label class="form-label" for="validationCustom02">Project address </label>
				<textarea name="address" id="address"  class="form-control required" placeholder="Description" rows="5"><?php echo @$row->address?></textarea>
			</div>
		</div>
		<div class="col-lg-4">	
			<div class="mb-3">
				<label class="form-label" for="validationCustom04">Upload File(allowed only PDF|pdf)</label>
				<div class="drop-zone">
				<?php
				$required = "required";
				if(isset($row->pn_img) && (!empty($row->pn_img)))
				{
					$pn_img = $row->pn_img;
					$required = "";
					$img_path = base_url()."allimgs/legalServices/tncpNotice/".$row->pn_img;
				?>
					<div class="drop-zone__thumb" data-label="<?php echo $img_path?>" style="background-image:url('<?= $img_path ?>')"></div>
					<input type="hidden" name="old_img" id="old_img" value="<?php echo $pn_img?>">
				<?php } else { ?>
					<span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span>
				<?php } ?>
					<input type="file" name="files" id="file" class="drop-zone__input" <?php //echo $required?> <?php //echo $required?> accept="application/pdf">
				</div>
			</div>
		</div>
		
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Status</label>
				<select class="form-control required"  id="pn_status" name="pn_status">
					<option value="">Select</option>
					<?php foreach ($status_array as $s_key => $s_vale): 
						$sel = "";
						if(isset($row) && ($row->pn_status == $s_key))
						{
							$sel = "selected";
						}
					?>
						<option <?php echo $sel?> value="<?= $s_key; ?>"><?= $s_vale; ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>
	</div>
	<div class="row mt-2">
		<div class="col text-end">
		<?php
		if(isset($row))
		{
		?>
			<input type="hidden" name="edit_id" id="edit_id" value="<?php echo base64_encode($row->id) ?>">
		<?php
		}
		?>
			<a href="<?= admin_url('tcp/tcp') ?>" class="btn btn-danger"> <i class="uil uil-times me-1"></i> Cancel </a>
			<button type="submit" class="btn btn-success"> <i class="uil uil-file-alt me-1"></i> Save </button>
		</div> <!-- end col -->
	</div>     

<?php echo form_close();?>

<script>
function getvalueattribute(stateId) {
    // Clear city dropdown and show loading
    const cityDropdown = document.getElementById('cid');
    cityDropdown.innerHTML = '<option value="">Loading...</option>';

    if (!stateId) {
        cityDropdown.innerHTML = '<option value="">Select</option>';
        return;
    }

    // Make AJAX request to fetch cities
    $.ajax({
        url: "<?php echo admin_url('tcp/getCites/'); ?>" + stateId, // Append stateId to URL
        type: "GET", // Use GET since getCites expects a URL parameter
        dataType: "json",
        success: function(response) {
            let options = '<option value="">Select</option>';
            if (response.status === 'success' && response.data.length > 0) {
                response.data.forEach(function(city) {
                    let selected = "<?php echo isset($row) ? $row->city_id : ''; ?>" == city.cid ? 'selected' : '';
                    options += `<option value="${city.cid}" ${selected}>${city.name}</option>`;
                });
            } else {
                options = '<option value="">No cities found</option>';
            }
            cityDropdown.innerHTML = options;
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', error, xhr.responseText);
            cityDropdown.innerHTML = '<option value="">Error loading cities</option>';
        }
    });
}

// Plot number validation
document.getElementById('public_notice').addEventListener('submit', function(e) {
    var plot_no = document.getElementById('plot_no').value.trim();
    if (/^\d+$/.test(plot_no)) {
        alert('Plot Number cannot be digits only.');
        e.preventDefault();
        document.getElementById('plot_no').focus();
    }
});

// Trigger city dropdown population on page load if state is pre-selected
document.addEventListener('DOMContentLoaded', function() {
    var stateId = document.getElementById('state_id').value;
    if (stateId) {
        getvalueattribute(stateId);
    }
});

// Existing plot number validation
document.getElementById('public_notice').addEventListener('submit', function(e) {
    var plot_no = document.getElementById('plot_no').value.trim();
    if (/^\d+$/.test(plot_no)) {
        alert('Plot Number cannot be digits only.');
        e.preventDefault();
        document.getElementById('plot_no').focus();
    }
});

// Trigger city dropdown population on page load if state is pre-selected
document.addEventListener('DOMContentLoaded', function() {
    var stateId = document.getElementById('state_id').value;
    if (stateId) {
        getvalueattribute(stateId);
    }
});
</script>