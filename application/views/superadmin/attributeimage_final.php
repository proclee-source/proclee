
    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
    <thead>
    <tr>
    <th>S. no.</th>
    <th>Attribute Name</th>

    <th>Image</th>
   
    </tr>
    </thead>
    <tbody>
    <?php 
    $count=1; 
    if(!empty($attribute_values))
    {
    foreach($attribute_values as $row){
    ?>              
    <tr>
    <td><?php echo $count;?></td>
    <td><?php echo $row->attribute_values;?></td>

    <td><?php echo cl_image_tag($row->image, array("height"=>70, "width"=>70, "crop"=>"scale")); ?></td>

    

  
    </tr>                 
    <?php $count++; } }?>
    </tbody>
    </table>
