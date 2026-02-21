
function cartOperate(productid,page="")
  {

  $('#loader-css').css('right',0);

  if(page=="")
  {
  var qty=1;
  }
  else
  {
  var qty=document.getElementById("pqty"+productid).value;
  if(qty=="" || qty=="0")
  {
  return false;
  }
  }


  

  var data1='productid='+productid+'&qty='+qty; 

  $.ajax({
  'url': baseurll+"cartOperate",
  'type' : 'GET',
  'data' : data1,
  'dataType': "json",
  'success' : function(data){  
   // document.getElementById("cartcount").innerHTML=data.cartcount;

   $('.newcartcount').html(data.cartcount);

   /*$('#notimsg').modal('show');
   $('#notimsg1').html(data.msg);
   $('.modal-backdrop.fade.in').hide();*/

   
   $('#loader-css').css('right','-185px');
   
   $('.nawarttt').slideToggle(); 
   
   if(data.color == 0){
    $('#color-add').addClass('alert-danger');
    $('#msgtype').html('Error!');
    $('#main-msg').html(data.msg);

    // $('#cartOperate'+productid).html(

    //   '<div class="alert inbox-insideeee alert-danger" id="color-add"><strong id="msgtype">Error!</strong> <span id="main-msg">'+data.msg+'</span></div>'

    // );

   }else{
    $('#msgtype').html('Success!');
    $('#color-add').addClass('alert-success');
    $('#main-msg').html(data.msg);

    $('#cartOperate'+productid).html('Added to Cart <a href="'+baseurll+'cart">View cart</a>');

   }

   setTimeout(function() {
        $('.nawarttt').slideToggle();
    }, 3000);
   


   }
  }); 
  }

  function cartqty(rowid,productid) 
    {
    var qty=document.getElementById("cartqtypp"+productid).value;

 
    if(qty=="" || qty=="0")
    {
    return false;
    }

   
    var data1='productid='+productid+'&rowid='+rowid+'&qty='+qty; 
      $.ajax({
        'url': baseurll+"cartqty",
        'type' : 'GET',
        'data' : data1,
        'success' : function(data){
        location.reload();
        } 
      }); 
    }

    
  
    function shipcheckaddr()
    {
        if(document.getElementById("shipdifffer").checked)
        {
        document.getElementById("shipaddder").style.display="inline";  
        document.getElementById("ship_fname").required=true;  
        document.getElementById("ship_phone").required=true;  
        document.getElementById("ship_email").required=true;  
        document.getElementById("ship_state").required=true;  
        document.getElementById("ship_city").required=true;  
        document.getElementById("ship_pincode").required=true;  
        document.getElementById("ship_address").required=true; 
        
        document.getElementById("bill_state").required=false;  
        document.getElementById("ship_city").required=false;  

        }
        else
        {
        document.getElementById("shipaddder").style.display="none";    
        document.getElementById("ship_fname").required=false;  
        document.getElementById("ship_phone").required=false;  
        document.getElementById("ship_email").required=false;  
        document.getElementById("ship_state").required=false;  
        document.getElementById("ship_city").required=false;  
        document.getElementById("ship_pincode").required=false;  
        document.getElementById("ship_address").required=false; 

        document.getElementById("bill_state").required=true;  
        document.getElementById("ship_city").required=true; 
        }
    }