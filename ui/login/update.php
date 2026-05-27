<?php include './../../api/cors.php';
$requestAuthority0->validateSession();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>V2</title>
    <link href="./../assets/bootstrap.min.css" rel="stylesheet"/>
    <link href="./../assets/style.css" rel="stylesheet"/>
    <style>
      .xpointer{cursor:pointer;}
      .xbg-primary{background-color:#762b95;}
      .xbg-primary-dark{background-color:#562185;}
      .xbg-secondary{background-color:#f3f0f5;}
      .xblack{color:#1a1a1a;}
      .xwhite{color:#fafafa;}
      .xdisabled{color:#aaa;}
      .xform .xform-row{margin-bottom:1.75rem;}
      .form-control {
          display: block;
          border: 0px solid #ced4da;
          border-radius: .175rem;
          transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
      }
      .form-control:focus {
        border-color: #ccc;
        box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.075), 0 0 2px rgba(255, 255, 255, 0.6);
      }
      .btn {
          
          border: 0px solid #ced4da;
          border-radius: .175rem;
          
      }
      #img_cap{ width:160px;}
    </style>
  </head>
  <body>
    <div class="xbg-secondary  mx-0 my-0">
        <div class="row gx-0">
          <div class="col-md-4 mx-auto xbg-primary  px-3 ">
            <div class="xform vh-100 py-3 d-flex align-items-center">
              <div class="flex-fill">
                <div class="fs-5 xwhite text-center" style="margin-bottom:1.5rem;">BABA BASUKINATH MANDIR</div>
                <div class="fs-3 xwhite text-center" style="margin-bottom:2.5rem;">Update Password</div>
                <div class="form-floating xform-row">
                  <input type="password" class="form-control input input-password" id="oldx" required placeholder="Enter old password" value="" autocomplete="off" onblur="validateInput('#oldx');">
                  <label for="email">Enter old password</label>
                </div>
                <div class="form-floating xform-row">
                  <input type="password" class="form-control input input-password" id="newx" required placeholder="Enter new password" value="" autocomplete="off" onblur="validateInput('#newx');">
                  <label for="email">Enter new password</label>
                </div>
                <div class="form-floating xform-row">
                  <input type="password" class="form-control input input-password" id="confirmx" required placeholder="Enter confirm password" value="" autocomplete="off" onblur="validateInput('#confirmx');">
                  <label for="email">Enter confirm password</label>
                </div>
                <div class="d-flex">
                    <div class="p-2 "><img src="" id="img_cap" class="xpointer"/></div>
                    <div class="flex-fill form-floating xform-row">
                        <input type="text" class="form-control input input-text-number" required id="ccode" placeholder="Enter captcha" value="" autocomplete="off" maxlength=6>
                        <label for="email">Enter captcha</label>
                    </div>
                </div>
                <div class="form-floating xform-row">
                  <button class="btn btn-warning btn-lg px-4 w-100 btn-submit">UPDATE</button>
                </div>
                <div class="form-floating xform-row text-center">
                  
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
    <script src="./../assets/bootstrap.bundle.min.js"></script>
    <script src="./../assets/jquery-3.7.1.min.js"></script>
    <script src="./../assets/form.js"></script>
    <script src="./../assets/crypto-js.min.js"></script>
    <script src="./../assets/aes.min.js"></script>
    <script>
    function __lc__up__(){

                const param={
                    token:"<?php echo $requestAuthority0->getSessionPrefix();?>",
                    cdate:new Date()
                };
                $.post("./../captcha/get-captcha", param, function(result) {
                       if(result==="Unauthorized") {alert("Your Captcha Session has been expired , after 5 attempt");}
                       const img=document.querySelector("#img_cap");
                       const newImg = new Image();
                        newImg.onload = function() {
                            img.src = this.src;
                        }
                        newImg.src =result;
                    }, '')
                    .fail(function(response) {
                     });
                return(false);
            }
     function __i_login__up__(){
        __lc__up__();
        __qs("#img_cap").addEventListener("click", (_e)=>{__lc__up__();});
        __qs(".btn-submit").addEventListener("click", (_e)=>{
        let form_data=__get_form(".xform");
        if(!form_data.isValid) return;
        form_data.data.token="<?php echo $requestAuthority0->getSessionPrefix();?>";
        if(form_data.data.newx!=form_data.data.confirmx) { __err("New and Confirm password is not matching",4500); return;}
            __loginup(__SERVER__+"/api/login/v-up",form_data.data,".btn-submit");
          
      });
     }
     window.onload=__i_login__up__;
    </script>        
  </body>
</html>
