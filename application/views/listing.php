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
               
         <table id="task_list" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>Name</th>
                <th>Mail id</th>
                <th>Contact No</th>
                <th>Gender</th>
                <th>Image</th>
                <th>Edit</th>
                <th>Delete</th>
                
            </tr>
        </thead>
        <tbody ><?php foreach($all as $val){ ?>
            <tr>
                <td><?php echo $val->name; ?></td>
                <td><?php echo $val->mail_id; ?></td>
                <td><?php echo $val->contact_no; ?></td>
                <td><?php echo $val->gender; ?></td>
                <td><img src="<?php echo base_url();?>assets/upload/<?php echo $val->image_name; ?>" width="100" height="100"/></td>
                <td><a href="<?=base_url()?>index.php/Emp/View_record/<?=$val->id; ?>">Edit</a></td>
                <td><a href="<?=base_url()?>index.php/Emp/del_record/<?=$val->id; ?>">Delete</a></td>
            </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <th>Name</th>
                <th>Mail id</th>
                <th>Contact No</th>
                <th>Gender</th>
                <th>Image</th>
                <th>Edit</th>
                <th>Delete</th>
                
            </tr>
        </tfoot>
    </table>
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

      <script src="https://code.jquery.com/jquery-3.5.1.js">
      </script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js">
      </script>
      <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js">
      </script>
      <script src="https://cdn.datatables.net/fixedheader/3.2.3/js/dataTables.fixedHeader.min.js">
      </script>
      <script>
         $(document).ready(function() {
    var table = $('#example').DataTable( {
        fixedHeader: true
    } );
} );
      </script>

      <script type="text/javascript">
 
     
    showAllProjects();
 
    /*
        This function will get all the project records
    */
    function showAllProjects()
    {
        let url = $('meta[name=app-url]').attr("content") + "project/show-all";
        $.ajax({
            url: url,
            type: "GET",
            success: function(response) {
                $("#task_list").html("");
                let projects = response;
                for (var i = 0; i < projects.length; i++) 
                {
                    let showBtn =  '<button ' +
                                        ' class="btn btn-outline-info" ' +
                                        ' onclick="showProject(' + projects[i].id + ')">Show' +
                                    '</button> ';
                    let editBtn =  '<button ' +
                                        ' class="btn btn-outline-success" ' +
                                        ' onclick="editProject(' + projects[i].id + ')">Edit' +
                                    '</button> ';
                    let deleteBtn =  '<button ' +
                                        ' class="btn btn-outline-danger" ' +
                                        ' onclick="destroyProject(' + projects[i].id + ')">Delete' +
                                    '</button>';
 
                    let projectRow = '<tr>' +
                                        '<td>' + projects[i].name + '</td>' +
                                        '<td>' + projects[i].description + '</td>' +
                                        '<td>' + showBtn + editBtn + deleteBtn + '</td>' +
                                    '</tr>';
                    $("#projects-table-body").append(projectRow);
                }
 
                 
            },
            error: function(response) {
                console.log(response)
            }
        });
    }
 </script>
   </body>
</html>