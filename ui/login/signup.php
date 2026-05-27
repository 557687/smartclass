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
                <div class="fs-3 xwhite text-center" style="margin-bottom:2.5rem;">Signup</div>
                <div class="form-floating xform-row">
                  <input type="email" class="form-control input input-email" required  id="email" placeholder="Enter email id" value="" autocomplete="off" onblur="validateInput('#email');">
                  <label for="email">Enter email id</label>
                </div>
                <div class="form-floating xform-row">
                  <input type="password" class="form-control input input-password is-invalid" id="password" required placeholder="Enter password" value="" autocomplete="off" onblur="validateInput('#password');">
                  <label for="email">Enter password</label>
                </div>
                <div class="form-floating xform-row">
                  <input type="password" class="form-control input input-password" id="cpassword" required placeholder="Enter confirm password" value="" autocomplete="off" onblur="validateInput('#password');">
                  <label for="email">Enter confirm password</label>
                </div>
                <div class="d-flex">
                    <div class="p-2 "><img src="" id="img_cap"  class="xpointer"/></div>
                    <div class="flex-fill form-floating xform-row">
                        <input type="text" class="form-control input input-text-number" required id="ccode" placeholder="Enter captcha" value="" autocomplete="off" maxlength=6>
                        <label for="email">Enter captcha</label>
                    </div>
                </div>
                <div class="form-floating xform-row">
                  <button class="btn btn-warning btn-lg px-4 w-100 btn-submit">REGISTER</button>
                </div>
                <div class="form-floating xform-row text-center">
                  <a href="./index" class=" px-4 text-white">Signin?</a>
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
    function __lc__(){
                const param="c=A"+(new Date()).getTime();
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
     function __i_loginsu__(){
      configPassword();
      __lc__();
      __qs("#img_cap").addEventListener("click", (_e)=>{__lc__();});
      __qs(".btn-submit").addEventListener("click", (_e)=>{
        let form_data=__get_form(".xform");
        if(!form_data.isValid) return;
        if(form_data.data.password!=form_data.data.cpassword) { __err("Password and Confirm password is not matching",4500); return;}
          __loginsu(__SERVER__+"/api/login/s-en",form_data.data,".btn-submit");
          
      });
     }
     window.onload=__i_loginsu__;
    </script>        
  </body>
</html>
