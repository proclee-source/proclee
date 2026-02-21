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
            
      <form method="POST" action="<?=base_url()?>index.php/Emp/update_data" enctype="multipart/form-data">
         <h2>Task</h2>
         <div class = "form-row">
            <div class = "form-group col-md-4">
               <label for = "inputEmail4">Name</label>
               <input type = "text" class =" form-control" name="name"
                  id = "inputEmail4" placeholder = "Full Name" value="<?=$fetch_record->name; ?>">
            </div>
            
            <div class = "form-group col-md-4">
               <label for = "inputPassword4">Email</label>
               <input type = "text" class = "form-control" name="mail_id"
                  id = "email" value="<?=$fetch_record->mail_id; ?>" placeholder = "email">
            </div>
         </div>
         
         
         <div class = "form-row">
            <div class = "form-group col-md-4">
               <label for = "inputCity">Phone</label>
               <input type = "text" class = "form-control" name="mob_no" placeholder = "City" 
                  id = "mob_no" value="<?=$fetch_record->contact_no; ?>">
            </div>
            
            <div class = "form-group col-md-4">
               <label for = "gender">Gender</label>
               <select id = "gender" class = "form-control" name="gender">
                  <option selected disabled>Select Gender</option>
                  <option value="Male" <?=($fetch_record->gender=='Male'?'Selected':"")?>>Male </option>
                  <option value="Female" <?=($fetch_record->gender=='Female'?'Selected':"")?>>Female</option>
               </select>
            </div>
            
            <div class = "form-group col-md-4">
               <label for = "inputZip">Upload Image</label>
               <input type = "file" name="upload_img" class = "form-control" id = "inputImg"      placeholder = "Image" value="<?=$fetch_record->image_name ?>" accept="image/*" onchange="loadFile(event)">
            </div>
         </div>
         <input type="hidden" name="id" value="<?=$fetch_record->id ?>">

         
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
   
</body>
</html>