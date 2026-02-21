<div class="allvalue">
	<ul>
		<?php foreach ($allvalue as $value): ?>
			<li id="displayhide<?php echo $value->id; ?>">
				<span id="main_value_att<?= $value->id; ?>"><?= $value->attribute_values; ?></span>
				(<?php echo $count = get_inner_count($value->id); ?>)
				<?php if($count < 1): ?>
					<a href="JavaScript:Void(0)" onclick="delete_sub_attribute(<?= $value->id; ?>)">Delete</a>
				<?php endif; ?>

				<a href="JavaScript:Void(0)" onclick="edit_att_value(<?= $value->id; ?>)"><i class="fa fa-edit text-warning"></i></a>

			</li>
		<?php endforeach; ?>
	</ul>
</div>

<script>
	function delete_sub_attribute(id) {
		$.ajax({
          type: "GET",
          url: "<?php echo base_url() ?>superadmin/deleteraw_ajex/"+id,
          success: function(data){
           	if($.trim(data) == "true"){
           		$('#displayhide'+id).hide();
           	}else{
           		alert('Something Went Wrong, Please try again later.')
           	}
		  }
        });
	}


	function edit_att_value(id) {
		var value = $('#main_value_att'+id).html();
		// var txt;
		var person = prompt("Edit Attribute Value:", value);
		if (person == null || person == "") {
		
		} else {
			
			$.ajax({
                url: "<?php echo base_url() ?>superadmin/changeattname",
                type: "post",
                data: {id : id, value : person},
                success: function(data) {
                    if($.trim(data) == "true"){

                    	$('#main_value_att'+id).html(person);

                    }else{
                    	alert('Something Went Wrong, Please try again later.')
                    }
                }
            });

		}
		
	} 
</script>