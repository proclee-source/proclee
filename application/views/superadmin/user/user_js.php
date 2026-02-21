
<script src="<?= base_url() ?>new_assets/libs/jquery-ui-dist/jquery-ui.min.js"></script>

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
<script type="text/javascript" src="<?php echo base_url()?>assets/admins/jscripts/tiny_mce/tiny_mce.js"></script>
<script type="text/javascript">
    tinyMCE.init({
        mode : "exact",
        elements : "desc",
        theme : "advanced",
        plugins : " jbimages,autolink,lists,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,contextmenu,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template,wordcount,advlist,autosave,pramukhime",
        language : "en",
        // Theme options
        theme_advanced_buttons1 : "save,newdocument,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,formatselect,fontselect,fontsizeselect,link,unlink,anchor,image,jbimages,code,|,insertdate,inserttime,preview,|,forecolor,backcolor"
    }); 
 


$(function() {

$('.custom-validation').parsley();
	
	var table = $('#datatable-buttons').DataTable({
        lengthChange: false,
        buttons: ['copy', 'excel', 'pdf', 'colvis']
    });
    table.buttons().container()
        .appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
    $(".dataTables_length select").addClass('form-select form-select-sm');
	
	$( "#sortable" ).sortable(
		{
			delay: 50,
			scroll: true,
			placeholder: "ui-state-highlight",
			axis: "Y",
			classes: {"ui-sortable": "highlight"},
			stop: function( event, ui ) { 
			var body_id = $(this).attr('id');
			ids=new Array();
			s_order=new Array();
			k=1
			$('#'+body_id+' > tr').each(function(index, tr) { 
				s_order[index]=k;
				tr_id=$(this).attr('id');			  
				ids[index]=tr_id;
				k++;
			});
			$.ajax({
						url: "<?= @$order_url?>",
						type:'GET',
						data:"tr_id="+ids+"&s_order="+s_order,
						success:function(data){
							if(data!=''){
								data=jQuery.parseJSON(data);
								if(data.status==200){
									//window.location.reload();
								}else if(data.status==400){
									
									//window.location.reload();
									
								}
							}else{
								
								//window.location.reload();
									
							}
						}
					});
			
			
			}
		}
	);
	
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



});

var count=1;
function addbar(){
	var htmltext=$('#conbar').html();		
	$('#mainbar').append('<div id="conbar_'+count+'">'+htmltext+'</div>');	
	remove_btn='<button type="button" class="btn btn-danger ms-1 removebtn" onclick="removebar('+count+')" class="btn btn-info">-</button>'
  
	$("#conbar_"+count).find('.addbtn').after(remove_btn);
	count++;
}
function removebar(count_id)
{
	$("#conbar_"+count_id).remove();
}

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