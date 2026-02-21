<html>

    <head>
    <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"> -->

        <style>
            /** Define the margins of your page **/
            @page {
                margin: 100px 25px;
            }

            header {
                position: fixed;
                top: -60px;
                left: 0px;
                right: 0px;
                padding-bottom:10px!important;
                /** Extra personal styles **/
                /* background-color: #03a9f4; */
                color: black;
                /* text-align: center; */
                line-height: 35px;
                border-bottom: 1px solid #ccc;
            }

             .right_side{
                text-align: left;
                line-height: 1;
            }
            .right_side p{
              font-size: 15px;
            }
             .left_side{
                text-align:right;
                margin-top: -550px;
            }

            footer {
                position: fixed; 
                bottom: 20px; 
                left: 0px; 
                right: 0px;
                height: 50px; 
                /* padding-top:10px; */
                /** Extra personal styles **/
                 /* background-color: #03a9f4; */
                /* color: white;  */
                /* text-align: center; */
                line-height: 35px;
                 /* justify-content:space-around; */
                /* overflow: hidden; */
            }
            .inline-block{
                display: inline-block;
                width:120px;
               
                text-align:center;
                
               
            }
            .centersdasa{
                    text-align:center;
                    
                }
                .centersdasa h3{
                    color:#0a475f;
                    font-size:20px;
                    text-transform: uppercase;
                    /* margin-top:2%!important; */
                }
                .leftcontent ul li{
                    line-height: 20px;
                    padding-bottom:10px;
                }
                .leftcontent p strong{
                   font-size:20px;
                }
                body{

                    text-transform: capitalize;
                }


                /* main p{ page-break-after: always; }
                main p:last-child { page-break-after: never; } */
                
           
        </style>
    </head>
    <?php $rw=getablerow("tbl_webconfig",array("id"=>1));
					$logo=base_url()."allimgs/home_images/banner/".$rw->logo ; ?>
    <body>
        <!-- Define header and footer blocks before your content -->
        <header>
            <div class="row">
                <div class="right_side col-md-6">
                <p><b>Support No.: </b>0755-3595526</p>
                <p><b>Email:</b> info@proclee.com</p>
                <p><b>Web: </b>Proclee.com</p>
                </div>
                <div class="left_side col-md-6">
                    <img style="width:120px" src="<?= $logo; ?>">
                </div>
            </div>
        </header>
         <footer>
       
           <div class="row" style="margin: 0 auto">
           <!--  -->
              
                <div class="inline-block" >
                    <img style="" src="<?= base_url('allimgs/SNG.png'); ?>" >   
                </div>
                <!--<div class="inline-block" >-->
                <!--<img  src="<?= base_url('allimgs/MSME.png'); ?>" >-->
                <!--</div>-->
                <div class="inline-block" >
                <img style="" src="<?= base_url('allimgs/SI.png'); ?>" >
                </div>
                <div class="inline-block" >
                   <img  src="<?= base_url('allimgs/ROC.png'); ?>" >
                </div>
                <div class="inline-block" >
                   <img  src="<?= base_url('allimgs/MI.png'); ?>" >
                </div>
                <div class="inline-block" >
                   <img  src="<?= base_url('allimgs/iso.png'); ?>" >
                </div>
           </div>
        </footer>
       
        <!-- Wrap the content of your PDF inside a main tag -->
        <main >
            <p class="centersdasa">
            <h3 class="centersdasa w-100" style="margin-top:10%">
            <strong><u> Property Verification Certificate</u></strong>
            </h3>


                <div class="row leftcontent">
                    <table style="margin-left:2%;">
                        <tr>
                            <td style="width:30%; font-weight:bold;">Search Parameter: </td>
                            <td style="">
                            <?php
                             if($certidetail->name!=""){
                                 echo $certidetail->name.'&nbsp;';
                             }
                             if($certidetail->plot_no!=""){
                                 echo $certidetail->plot_no.'&nbsp;';
                             }
                             if($certidetail->khasra_no!=""){
                                 echo $certidetail->khasra_no.'&nbsp;';
                             }
                             if($certidetail->colony_name!=""){
                                 echo $certidetail->colony_name.'&nbsp;';
                             }
                             if($certidetail->address!=""){
                                 echo $certidetail->address.'&nbsp;';
                             }
                             if($certidetail->tehsil!=""){
                                 echo $certidetail->tehsil.'&nbsp;';
                             }
                             if($certidetail->district!=""){
                                 echo $certidetail->district.'&nbsp;';
                             }
                            ?>
                            </td>
                        </tr>
                        <tr>
                            <td style="width:30%; font-weight:bold"></td>
                            <td style=""> </td>
                        </tr>
                        <tr>
                            <td style="width:30%; font-weight:bold">Address as per Database: </td>
                            <td style="padding-top:2%"> <?=$certidetail->sel_address.'&nbsp;'.$certidetail->sel_district ?></td>
                        </tr> 
                        <tr>
                            <td style="width:25%; font-weight:bold;padding-top:2%">Search Date: </td>
                            <td style="padding-top:2%"><?php echo date('d/m/Y', strtotime($certidetail->created_at))?></td>
                        </tr>
                    </table>
                    <h4 style="text-align:center;color:black"><strong>Details of Search Property:</strong></h4>
                    <ul type="1">

                        <li>There is <?=$certidetail->publicnotice ==1?"a":"not any"; ?> <b>Public Notice</b>  published in all newspapers regarding Sale/Purchase of the subject property.</li>
                        <li>The subject property is <?= $certidetail->tncp==1?"":"not"; ?> <b>TNCP (Town and Country Planning)</b> approved Colony/Society/Project.</li>

                        <li>The subject property is <?= $certidetail->rera==1?"":"not"; ?> registered in <b>RERA (Real Estate Regulatory Authority)</b> approved Colony/Society/Project</li>
                        <li>There is <?= $certidetail->auction==1?"a":"not any"; ?> <b>Auction Notice</b> published in the daily newspaper for the searched property. </li>
                        <li>There is <?=$certidetail->property_dispute ==1?"a":"not any"; ?> <b>Property Dispute Notice</b> published in the daily newspapers</li>
                        <li>There is <?= $certidetail->courtcase==1?"a":"not any"; ?> <b>Civil Case</b> pending in the Honble Court <?= $certidetail->courtcase==1?"<b>(Case No: $courtcase->case_no , Court: $courtcase->court_name)</b>":""; ?></li>
                        <li>The subject property <b>is not</b> attached by <b>GST Department</b> as per the newspaper
                        public notice.</li>
                        <li>The subject property <b>is not</b> attached by <b>Income Tax Department</b> under Benami Property as per the newspaper public notice</li>

                       
                    </ul>       
                    <p style="text-align:center;font-size:16px">THIS CERTIFICATE HAS BEEN ISSUED ON THE BASIS OF THE DATA AVAILABLE</p>

                    <p style="text-align:center;"> Thanks for using <b>proclee.com</b></p>

                    <table style="margin-top:-15%;">
                    <tr>
                        <td style="width:13%;font-size:12px;text-align:right"><b>Disclaimer: </b> </td>
                        <td style="padding-top:5%;font-size:12px;">The information provided on this certificate has been compiled from various sources and deemed reliable and it is accurate to the best of our knowledge and belief.However,Proclee cannot guarantee as to its accuracy, completeness and validity and cannot be held liable for any errors or omissions<br><br>
                        The users agree to assume all risk resulting from the application of any information provided in this certificate.Proclee assumes no liability or responsibility for the contents of this certificate.</td>
                    </tr>
                    </table>
                </div>
                
            </p>
            
            
            
            
           <?php /*if(!empty($publicdata)) { 
           //$img='10apr2022-ab-ujn-pn1.jpg';   
           $path = $publicdata->path.''.$publicdata->pn_img;
           $type = pathinfo($path, PATHINFO_EXTENSION);
           $data = file_get_contents($path);
           $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);    
                
            

            
            ?>
            
            <div class="row" style="margin: 0 auto">
           <!--  -->
              <h1 align='center'>Public Notice</h1>
                <div class="inline-block" >
                    
                
                    <img style="" src="<?= $base64 ?>" >   
                </div>
                <!--<div class="inline-block" >-->
                <!--<img  src="<?= base_url('allimgs/MSME.png'); ?>" >-->
                <!--</div>-->
                
           </div>
           <?php  } */?>
           
        <!-- <p style="page-break-after: never;" >
        <h3 class="centersdasa w-100">
        <strong><u> Property Verification Certificate</u></strong></h3>

        </p> -->
        </main>
        
    </body>
</html>