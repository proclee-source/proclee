<html lang = "en">
   <head>
      <!-- Meta tags -->
      <meta charset = "utf-8">
      <meta name = "viewport" content = "width = device-width, initial-scale = 1, shrink-to-fit = no">
      
      <!-- Bootstrap CSS -->
      <link rel = "stylesheet" 
         href = "https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" 
         integrity = "sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" 
         crossorigin = "anonymous">
      
      <title>Task Insignia</title>

      <style>
         

      </style>

   
   </head>
   
   <body>
      <div class = "container">
         <div class="row">
            <div class="col-md-10 offset-1" style="margin-top:50px;">
               <?php if($this->session->flashdata('error')!='')
                            { ?>
                             <div class="alert alert-danger">
            <button type="button" class="close" data-dismiss="alert">x</button>                    
            <strong></strong>  <?=$this->session->flashdata('error') ?> </div>
            <?php $this->session->unset_userdata('error');}  if($this->session->flashdata('success')!='') { ?>

            <div class="alert alert-success alert-dissmissable">
                <button type="button" class="close" data-dismiss="alert">x</button>
            <strong></strong> <?php echo $this->session->flashdata('success'); 

            ?>

             </div>

       <?php $this->session->unset_userdata('success'); } ?>
               
         <form method="POST" name="myform" action="<?=base_url()?>index.php/Emp/feed_data" id="feed_data" name="feed_data" method="post" onsubmit="return validateform()" enctype="multipart/form-data">
            <h2>Task</h2>
            <div class = "form-row">
               <div class = "form-group col-md-4">
                  <label for = "inputEmail4">Name</label>
                  <input type = "text" class =" form-control" name="name"
                     id = "name" placeholder = "Full Name" value="<?php echo $name; ?>">
                     <?php echo form_error('name'); ?>
               </div>
               
               <div class = "form-group col-md-4">
                  <label for = "inputPassword4">Email</label>
                  <input type = "text" class = "form-control" name="mail_id"
                     id = "email" placeholder = "email" value="<?php echo $mail_id; ?>">
                  <?php echo form_error('mail_id'); ?>   
               </div>
            </div>
            
            
            <div class = "form-row">
               <div class = "form-group col-md-4">
                  <label for = "inputCity">Phone</label>
                  <input type = "text" class = "form-control" name="mob_no" placeholder = "Phone" 
                     id = "mob_no" maxlength="10" value="<?php echo $mob_no; ?>" onkeypress=" return isNumber(event)">
                     <?php echo form_error('mob_no'); ?>
               </div>
               
               <div class = "form-group col-md-4">
                  <label for = "gender">Gender</label>
                  <select id = "gender" class = "form-control" name="gender">
                     <option selected disabled>Select Gender</option>
                     <option value="Male">Male </option>
                     <option value="Female">Female</option>
                  </select>
                  <?php echo form_error('gender'); ?>

               </div>
               
               <div class = "form-group col-md-4">
                  <label for = "inputZip">Upload Image</label>
                  <input type = "file" name="upload_img" class = "form-control" id = "upload_img" 
                     placeholder = "Image" accept="image/*" onchange="loadFile(event)">
                     <?php echo form_error('upload_img'); ?>

               </div>

            </div>

            
            <button type = "submit" class = "btn btn-primary">Submit</button>
         </form>
          </div>
         </div>
       </div>
      </div>
      <!-- jQuery first, then Popper.js, then Bootstrap JS -->
      <script src = "https://code.jquery.com/jquery-3.3.1.slim.min.js" 
         integrity = "sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" 
         crossorigin = "anonymous">
      </script>
      
      <script src = "https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" 
         integrity = "sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" 
         crossorigin = "anonymous">
      </script>
      
      <script src = "https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" 
         integrity = "sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" 
         crossorigin = "anonymous">
      </script>
      
   <script>
      $('#feed_data').submit('click',function(){
      var name = $('#name').val();
      var email = $('#email').val();
      var gender = $('#gender').val();
      var mob_no = $('#mob_no').val();
      var img_name=$('#upload_img').val(); 
      
      $.ajax({
         type : "POST",
         url  : "<?php base_url().'Emp/feed_data'?>",
         dataType : "JSON",
         data : {name:name, mail_id:email, contact_no:empDesignation, gender:gender, image_nam:img_name},
         success: function(data){
            alert('hello');
           
            listEmployee();
         }
      });
      return false;
   });

   </script>
<script>

function validateform(){  
var name=document.myform.name.value;  
var email=document.myform.mail_id.value;  
  
if (name==null || name==""){  
  alert("Name can't be blank");  
  return false;  
} 
}  

</script>
<script>
function isNumber(evt)
 {
evt = (evt) ? evt : window.event;
var charCode = (evt.which) ? evt.which : evt.keyCode;
if (charCode > 31 && (charCode < 48 || charCode > 57)) {
    return false;
}
return true; }
</script>

   </body>
</html>