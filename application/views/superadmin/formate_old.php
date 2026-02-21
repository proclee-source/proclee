<!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">-->
<style>
                @page { margin-bottom: 0px!important; }

                p, .col-md-6{
                    font-size:18px;
                    color:black;
                   
                }
                .centersdasa{
                    text-align:center;
                }
                .centersdasa h3{
                    color:#0a475f;
                    font-size:20px;
                    text-transform: uppercase;
                }
                .leftcontent{
                    /* text-align:center; */
                   /* / margin-left:0%; */
                }

               
                
                .leftcontent ol li{
                    line-height: 20px;
                    padding-bottom:10px;
                }
                .leftcontent p strong{
                   font-size:20px;
                }
                .contactdetails{
                    text-align:center;
                }
                .col{
                    padding:0px 100px;
                }
                .address{
                   /* float: right; */
                   /* inline-size: 10px;
                    overflow-wrap: break-word; */
                }
                ul li{
                    font-size:15px;
                    color:black;
                    line-height:24px;
                }
                td {
                    font-size:15px;
                    color:black;
                }
                h3,b{
                    color:black;
                }

                </style>
                <div class="centersdasa">
                <img style="width:180px" src="<?= base_url('/assets/images/logo-proclee.png'); ?>">
                <h3 class="centersdasa w-100">
                <strong><u> Property Verification Certificate</u></strong></h3>
                 </div>
                <div class="row leftcontent">
                <table style="margin-left:2%;">
                    <tr>
                        <td style="width:30%; font-weight:bold">Search Property Address: </td>
                        <td style="padding-top:0%"> <?=$certidetail->plot_no ==""?"Not Applicable":$certidetail->plot_no; ?></td>
                    </tr>
                    <tr>
                        <td style="width:25%; font-weight:bold;padding-top:2%">Search Date: </td>
                        <td style="padding-top:2%"><?php echo date('d/m/Y', strtotime($certidetail->created_at))?></td>
                    </tr>
                 </table>
                    <div class="col-md-6">
                        <strong></strong> 
                    </div>
                      <br>
                    <div class="col-md-6">
                        <strong></strong> 
                    </div>
                <h4 style="text-align:center;color:black"><strong>Details of Search Property:</strong></h4>
                <ul type="1">
                    <li>There is <?=$publicdata->nt_id ==58?"":"not any"; ?> <b>Public Notice</b> regarding the subject property regarding Sale/Purchase</li>
                    <li>The subject property is <?= $certidetail->tncp==1?"":"not any"; ?> <b>TNCP (Town and Country Planning)</b> approved.</li>

                    <li>The subject property is <?= $certidetail->rera==1?"":"not any"; ?> registered in <b>RERA (Real Estate Regulatory Authority)</b> approved project</li>
                    <li>There is <?= $certidetail->auction==1?"":"not any"; ?> <b>Auction Notice</b> published in the daily news paper for last 5 years for the searched property </li>
                    <li>There is <?=$publicdata->nt_id ==25?"":"not any"; ?> <b>Property Dispute Notice</b> published in the daily news paper</li>
                    <li>There is <?= $certidetail->courtcase==1?"":"not any"; ?> <b>Civil Case</b> pending in the Honble Court <?= $certidetail->courtcase==1?"<b>(Case No: $courtcase->case_no , Court: $courtcase->court_name)</b>":""; ?></li>
                    <li>The subject property is not attached by <b>GST Department</b> as per the newspaper
                      public notice.</li>
                    <li>The subject property is not attached by <b>Income Tax Department</b> under Benami Property= as per the news paper public notice</li>
                </ul>
                 <br>
                <p style="text-align:center;font-size:16px">THIS CERTIFICATE HAS BEEN ISSUED ON THE BASIS OF THE DATA AVAILABLE</p>
                
                 <p style="text-align:center;"> Thanks for using <b>proclee.com</b></p>
                 
                 <table style="margin-top:-15%;">
                    <tr>
                        <td style="width:13%;font-size:12px;text-align:right"><b>Disclaimer: </b> </td>
                        <td style="padding-top:5%;font-size:12px;">The information provided on this certificate has been compiled from various sources and deemed reliable and it is accurate to the best of our knowledge and belief.However,Proclee cannot guarantee as to its accuracy, completeness and validity and cannot be held liable for any errors or omissions<br><br>
                        The users agree to assume all risk resulting from the application of any information provided in this certificate.Proclee assumes no liability or responsibility for the contents of this certificate.</td>
                    </tr>
                 </table><br><br><br><br><br><br><br><br><br><br><br><br>
                 <p style="text-align:center;font-size:13px;">Proclee Address, Gautam Nagar,Bhopal(MP) - 462023 * +919074740332 * info@proclee.com</p>
                </div>