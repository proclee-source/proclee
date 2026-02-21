<!-- Required datatable js -->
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

<script type="text/javascript">



$(function() {
	
	
	
	end_dt='<?php echo @$end_dt ?>';
 $(".date").daterangepicker({
		autoUpdateInput: true,
		singleDatePicker: true,
		showDropdowns: true,
		maxDate: end_dt,
		locale: {
		  format: 'DD-MM-YYYY'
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
						url: "<?= $del_url?>"+dataid,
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




});

//  function onlyNumberKey(evt) {
          
//         // Only ASCII character in that range allowed
//         var ASCIICode = (evt.which) ? evt.which : evt.keyCode
//         if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
//             return false;
//         return true;
//     }
    function onlyNumberKey(evt) {
          var theEvent = evt || window.event;
          var key = theEvent.keyCode || theEvent.which;
          key = String.fromCharCode(key);
          if (key.length == 0) return;
          var regex = /^[0-9.,\b]+$/;
          if (!regex.test(key)) {
              theEvent.returnValue = false;
              if (theEvent.preventDefault) theEvent.preventDefault();
          }
}

function getvalueattribute(value) {
	
	$.ajax({
	  type: "GET",
	  url: "<?php echo admin_url() ?>notice/getCites/"+value,
	  success: function(data){
		$('#cid').html(data);

	  }
	});
}
</script>