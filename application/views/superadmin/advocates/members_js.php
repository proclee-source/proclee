<script src="<?= base_url() ?>new_assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<!-- Buttons examples -->
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/jszip/jszip.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/pdfmake/build/pdfmake.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/pdfmake/build/vfs_fonts.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
<!-- Sweet alert init js-->
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>
<script src="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/parsleyjs/parsley.min.js"></script>
<!-- Plugins js -->


<!-- Datepicker-->
<script type="text/javascript" src="<?= base_url() ?>new_assets/js/moment.min.js"></script>
<script type="text/javascript" src="<?= base_url() ?>new_assets/js/daterangepicker.min.js"></script>
<!--End Datepicker-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.js"></script>
<script type="text/javascript">
$('.data-status').click(function () {
	var dataid=$(this).data('id');
	var status_val=$(this).attr('rel');
	Swal.fire({
		title: 'Are you sure?',
		text: $(this).data('html'),
		icon: 'warning',
		showCancelButton: true,
		confirmButtonText: 'Yes!',
		cancelButtonText: 'No, cancel!',
		buttonsStyling: false
	}).then(function (result) {
		if (result.value) {
			Swal.fire({
				title: 'Please Wait...',
				icon: 'warning',
				showConfirmButton:false
			})
			$.ajax({
					url: "<?= @$status_url?>"+dataid,
				type:'GET',
				data:"status="+status_val,
				success:function(data){
					if(data!=''){
						data=jQuery.parseJSON(data);
						if(data.status==200){
							Swal.fire({
							  title: 'Updated!',
							  text: data.respdata,
							  icon: 'success'
							}).then(function (result) {
								window.location.reload();
							});
						}else if(data.status==400){
							Swal.fire({
							  title: 'Something Went Wrong',
							  text: data.respdata,
							  icon: 'error'
							})
						}
					}else{
						Swal.fire({
							  title: 'Something Went Wrong',
							  icon: 'error'
						})
					}
				}
			});
			
		  } 
	});
});

$('.data-delete').click(function () {
	
	var dataid=$(this).data('id');
	//alert(dataid);
	Swal.fire({
		title: 'Are you sure?',
		text: $(this).data('html'),
		icon: 'warning',
		showCancelButton: true,
		confirmButtonText: 'Yes, delete it!',
		cancelButtonText: 'No, cancel!',
		buttonsStyling: false
	}).then(function (result) {
		if (result.value) {
			Swal.fire({
				title: 'Please Wait...',
				icon: 'warning',
				showConfirmButton:false
			})
			$.ajax({
					url: "<?= @$del_url?>"+dataid,
				type:'GET',
				data:{},
				success:function(data){
					if(data!=''){
						data=jQuery.parseJSON(data);
						if(data.status==200){
							Swal.fire({
							  title: 'Deleted!',
							  text: data.respdata,
							  icon: 'success'
							}).then(function (result) {
								window.location.reload();
							});
						}else if(data.status==400){
							Swal.fire({
							  title: 'Something Went Wrong',
							  text: data.respdata,
							  icon: 'error'
							})
						}
					}else{
						Swal.fire({
							  title: 'Something Went Wrong',
							  icon: 'error'
						})
					}
				}
			});
			
		  } else if (
			// Read more about handling dismissals
			result.dismiss === Swal.DismissReason.cancel
		  ) {
			Swal.fire({
			  title: 'Cancelled',
			  text: 'Your data is safe :)',
			  icon: 'error'
			})
		  }
	});
});


$(function() {

end_dt='2022';
$(".date").daterangepicker({
	autoUpdateInput: true,
	singleDatePicker: true,
	showDropdowns: true,
	maxYear: end_dt,
	endDate:end_dt,
	locale: {
	  format: 'YYYY'
	}
})

$('.custom-validation').parsley();
	
var table = $('#datatable-buttons').DataTable({
	lengthChange: false,
	buttons: ['copy', 'excel', 'pdf', 'colvis']
});
table.buttons().container()
	.appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
$(".dataTables_length select").addClass('form-select form-select-sm');

	
	
 



 
	
	$('[data-type="adhaar-number"]').keyup(function() {
	  var value = $(this).val();
	  value = value.replace(/\D/g, "").split(/(?:([\d]{4}))/g).filter(s => s.length > 0).join("-");
	  $(this).val(value);
	});

	$('[data-type="adhaar-number"]').on("change, blur", function() {
	  var value = $(this).val();
	  var maxLength = $(this).attr("maxLength");
	  if (value.length != maxLength) {
		$(this).addClass("highlight-error");
	  } else {
		$(this).removeClass("highlight-error");
	  }
	});
	
	$('[data-type="PAN-CARD"]').keyup(function(event) {
		var pan = $(this).val();
		//console.log(pan);
		var regExp = /[a-zA-z]{5}\d{4}[a-zA-Z]{1}/; 
		var maxLength = $(this).attr("maxLength");
		if (pan.length != maxLength) {
		  $(this).addClass("highlight-error");
		 // event.preventDefault(); 
		}
		else
		{
			if(pan.match(regExp)){ 			
			$(this).removeClass("highlight-error");
			//event.preventDefault(); 
			}
			else {			
			$(this).addClass("highlight-error");
			//event.preventDefault(); 
			}
		}
	});
	
	
$('[data-type="PAN-CARD"]').on("change, blur", function(event) {
		var pan = $(this).val();
		//console.log(pan);
		var regExp = /[a-zA-z]{5}\d{4}[a-zA-Z]{1}/; 
		var maxLength = $(this).attr("maxLength");
		if (pan.length != maxLength) {
		  $(this).addClass("highlight-error");
		 // event.preventDefault(); 
		}
		else
		{
			if(pan.match(regExp)){ 
			//console.log("match");
				$(this).removeClass("highlight-error");
			//event.preventDefault(); 
			}
			else {
				//console.log("not match");
			$(this).addClass("highlight-error");
			//event.preventDefault(); 
			}
		}
	});

	
	

});

function getvalueattribute(value) {
	
	$.ajax({
	  type: "GET",
	  url: "<?php echo admin_url() ?>notice/getCites/"+value,
	  success: function(data){
		$('#city').html(data);

	  }
	});
}

</script>