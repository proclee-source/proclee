<div class="profile_view text-center">
	
	<?= cl_image_tag($profile_data->profilepic, array("height"=>100, "width"=>100, "crop"=>"scale")); ?>
	<h3><?= $profile_data->name; ?></h3>
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
				
				<label>Address</label>
				<p><?= $profile_data->bill_address; ?></p>

			</div>
			<div class="col-md-6">
				
				<label>Mobile Number</label>
				<input type="text" value="<?= $profile_data->mobile; ?>" onkeyup="edit_profile(<?= $profile_data->id ?>,this.value,'mobile')">

			</div>
			<div class="col-md-6">
				<label>Email Address</label>
				<input type="text" value="<?= $profile_data->bill_email; ?>" onkeyup="edit_profile(<?= $profile_data->id ?>,this.value,'bill_email')">
			</div>

		</div>	
	</div>
</div>