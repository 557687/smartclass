const __SERVER__="http://localhost/smart-class";
const __gtimeid=()=>{
            const di=new Date("2024-01-01");
            const dx=new Date();
            const ctime=dx.getTime()-di.getTime();
            return(ctime);
}
const __cookie=(cname, cvalue, exdays)=>{
    const d = new Date();
    d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
    let expires = "expires="+d.toUTCString();
    document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
}
const ___cookie=(cname)=>{
    let name = cname + "=";
    let ca = document.cookie.split(';');
    for(let i = 0; i < ca.length; i++) {
      let c = ca[i];
      while (c.charAt(0) == ' ') {
        c = c.substring(1);
      }
      if (c.indexOf(name) == 0) {
        return c.substring(name.length, c.length);
      }
    }
    return "";
  }
const __qs=(_e)=>{ return(document.querySelector(_e));}
const __qsa=(_e)=>{ return(document.querySelectorAll(_e));}
const __enb=(_e)=>{document.querySelector(_e).removeAttribute("disabled");}
const __dis=(_e)=>{document.querySelector(_e).setAttribute("disabled",true);}
const __err=(_text,_t=3500)=>{
    //let err_div=document.querySelector(".err_toast");
    let _D=$("<div class='fixed-bottom xbg-danger text-center w-100 pt-3 pb-4 px-4' style='z-index:999999'><span class='err-toast-text' ></span></div>").fadeOut(_t,function(){$(this).remove();});
	$("body").append(_D);
    $(".err-toast-text").html("&#9888; "+_text);
}
const __success=(_text,_t=3500)=>{
    //let err_div=document.querySelector(".err_toast");
    let _D=$("<div class='fixed-bottom xbg-primary-dark text-center w-100 pt-3 pb-4 px-4' style='z-index:999999'><span class='err-toast-text' ></span></div>").fadeOut(_t,function(){$(this).remove();});
	$("body").append(_D);
    $(".err-toast-text").html("&#9888; "+_text);
}
const __spn_primary=()=>{
	return(`
		<div class="d-flex justify-content-center">
			<div class="spinner-border  text-primary" role="status">
			</div>
        <span class="visually-hidden">Wait...</span>
		</div>
		`
		);
}
const __spn_danger=()=>{
	return(`
		<div class="d-flex justify-content-center">
			<div class="spinner-border  text-danger" role="status">
			</div>
        <span class="visually-hidden">Wait...</span>
		</div>
		`
		);
}
const __spn_danger_sm=()=>{
	return(`
		<div class="d-flex justify-content-center">
			<div class="spinner-border spinner-border-sm  text-danger" role="status">
			</div>
        <span class="visually-hidden">Wait...</span>
		</div>
		`
		);
}
const __init__tips=()=>{
    const tips = document.querySelectorAll(".xaction-xtooltip");
    __qs("body").addEventListener('click', (e)=>{
                                    const f=document.querySelector(".xtooltip");
                                    if(f!=undefined) f.className="xtooltip-none";});
    tips.forEach(l=> {l.addEventListener('mouseenter', (e)=>{
                setTimeout(() => {
                    const ele=e.target;
                    let txt=ele.getAttribute("tip-text");
                    if(txt!=undefined && txt!=""){}
                    else txt=ele.innerText;
                        let p=ele.getBoundingClientRect();
                        const y=p.top+window.scrollY;
                        const x=p.left+p.width+window.scrollX;
                        const f=document.querySelector(".xtooltip");
                        let iDiv=null;
                        if(f==undefined){
                            iDiv = document.createElement('div');
                            iDiv.className = 'xtooltip';
                            iDiv.addEventListener('mouseout',()=>{document.querySelector(".xtooltip").className="xtooltip-none";});
                            document.getElementsByTagName('body')[0].appendChild(iDiv);
                        }else iDiv=f;
                        iDiv.style.left=(Math.floor(x))+"px";
                        iDiv.style.top=(Math.floor(y)-64)+"px";
                        iDiv.innerHTML=""+txt;
                    
                }, 180);    
            });
            l.addEventListener('mouseout', (e)=>{
                const f=document.querySelector(".xtooltip");
                if(f!=undefined) f.className="xtooltip-none";
            });   
    });
}
const __init__logout=()=>{
    const tips = document.querySelectorAll(".logout");
    tips.forEach(l=>{l.addEventListener('click', (e)=>{
        e.preventDefault();
        __logout(__SERVER__+"/api/login/v-out",{token:___cookie("__sp__")},"");
        return(false);
    })});
}
const configPassword=()=>{
    
    const inputs=document.querySelectorAll("input[type='password']");
    for(let i=0;i<inputs.length;i++){
        const input=inputs[i];
        input.addEventListener("dblclick", (event) => {
            const e=event.target;
            const t=e.getAttribute("type");
            if(t=="password") e.setAttribute("type","text");
            else e.setAttribute("type","password");
        });
    }
}
const validateInput=(_qs)=>{
    let isValid=true;
    const input=document.querySelector(_qs);
    const name=input.getAttribute("id");
    input.classList.remove("is-invalid");
    const is_required=input.getAttribute("required")!=undefined?true:false;
    let inputErrLabel=document.querySelector("."+name+"-err");
    let errMessage="";
    if(input.value.trim().length==0 && is_required){
        isValid=false;input.classList.add("is-invalid");
        errMessage="can't be empty";
    }
    else if(input.value.trim().length!=0){
        const classes=input.classList;
        const input_age=/^[0-9]{1,2}$/;
        const input_iadhaar=/^[0-9]{12}$/;
        
        if((classes.contains("input-text") && !/^[a-zA-Z]+$/i.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-decimal") && !/^\d+(\.\d+)?$/.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-integer") && !/^[0-9]+$/i.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-text-space") && !/^[a-zA-Z\s]+$/i.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-text-number") && !/^[a-zA-Z0-9]+$/i.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-text-number-space") && !/^[a-zA-Z0-9\s]+$/i.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-text-number-space-dot") && !/^[a-zA-Z0-9\s\.]+$/i.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-mixed") && !/^[a-zA-Z0-9\s\.\-_:]+$/i.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-freetext") && !/^[a-zA-Z0-9\s.\-_:,\'\"\/]+$/i.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-yyyymmdd") && !/^\d{4}\-(0?[1-9]|1[012])\-(0?[1-9]|[12][0-9]|3[01])$/.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-password") && !/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[@!#$%&\-_\^\.])[a-zA-Z0-9@!#$%&\-_\^\.]{8,}$/.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-email") && !/^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/i.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-phone10") && !/^[6-9][0-9]{9}$/.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-person-name") && !/^[A-Za-z\.\s]+$/.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-address") && !/^[A-Za-z0-9&,_\.\-\s\)\(]+$/.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-age") && !input_age.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-iadhaar") && !input_iadhaar.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if((classes.contains("input-path") && !/^[a-zA-Z0-9\s\.\-_:\/\\]+$/i.test(input.value))){isValid=false;input.classList.add("is-invalid");}
        else if ((classes.contains("input-url") && !/^(https?:\/\/)?([a-zA-Z0-9.-]+\.[a-zA-Z]{2,})(\/\S*)?$/i.test(input.value))) {isValid = false;input.classList.add("is-invalid");}

        
        errMessage=input.getAttribute("placeholder");
    }
    // create element
    if(isValid==false){
        if(inputErrLabel==undefined){
            inputErrLabel=document.createElement("div");
            inputErrLabel.classList.add("badge");
            inputErrLabel.classList.add("bg-danger");
            inputErrLabel.classList.add(name+"-err");
            
        }
        inputErrLabel.innerHTML=errMessage;
        document.querySelector("#"+name).parentElement.appendChild(inputErrLabel);
        
    }else{
        if(inputErrLabel!=undefined)
            document?.querySelector("."+name+"-err")?.remove();
    }
    return(isValid);
}
const __clear_form=(_e,ids=[])=>{
    const inputs=document.querySelector(_e).querySelectorAll(".input");
    for(let i=0;i<inputs.length;i++){
        const input=inputs[i];
        const id=input.getAttribute("id");
        const type=input.getAttribute("type");
        if(ids.indexOf(id)>=0) continue;
        if(type=="checkbox" || type=="radio") input.checked=false;
        else input.value="";
    }
}

const __get_form=(_e)=>{
  const document=window?.document;
  let formData={
    token:___cookie("__sp__")
  };
  let isValid=false;
  const inputs=document.querySelector(_e).querySelectorAll(".input");
  for(let i=0;i<inputs.length;i++){
      if(i==0) isValid=true;
      const input=inputs[i];
      const id=input.getAttribute("id");
      const type=input.getAttribute("type");
      if(type=="checkbox") { const name=input.getAttribute("name");
            if(input.checked==true) {
                formData[name]=formData[name]==undefined?[input.value]:[...formData[name],input.value];
            }
      }
      else formData[id]=input.value;
      isValid=validateInput("#"+id) && isValid;
    }
  console.log({isValid:isValid,data:formData}) ;
  return({isValid:isValid,data:formData});
}
const __get_formi=(_e,ids=[])=>{
    const document=window?.document;
    let formData={
      token:___cookie("__sp__")
    };
    let isValid=false;
    const inputs=document.querySelector(_e).querySelectorAll(".input");
    for(let i=0;i<inputs.length;i++){
        if(i==0) isValid=true;
        const input=inputs[i];
        const id=input.getAttribute("id");
        const type=input.getAttribute("type");
        if(ids.indexOf(id)==-1) continue;
        if(type=="checkbox") { const name=input.getAttribute("name");
              if(input.checked==true) {
                  formData[name]=formData[name]==undefined?[input.value]:[...formData[name],input.value];
              }
        }
        else formData[id]=input.value;
        isValid=validateInput("#"+id) && isValid;
      }
    return({isValid:isValid,data:formData});
  }
const __reqerr=(response)=>{
    console.log(response);
    let errcode=Math.floor(response.status/100);
    if(errcode==4) __err("Something went wrong [P400]",4500);
    else if(errcode==5) __err("Something went wrong[P500]",4500);
    else if(errcode==0) __err("Kindly check your internet connection",4500);
    else __err("Something went wrong",4500);
}
const __CryptoJSAesJson = {
    stringify: function (cipherParams) {
        const j = {ct: cipherParams.ciphertext.toString(CryptoJS.enc.Base64)};
        if (cipherParams.iv) j.iv = cipherParams.iv.toString();
        if (cipherParams.salt) j.s = cipherParams.salt.toString();
        return JSON.stringify(j);
    },
    parse: function (jsonStr) {
        const j = JSON.parse(jsonStr);
        const cipherParams = CryptoJS.lib.CipherParams.create({ciphertext: CryptoJS.enc.Base64.parse(j.ct)});
        if (j.iv) cipherParams.iv = CryptoJS.enc.Hex.parse(j.iv)
        if (j.s) cipherParams.salt = CryptoJS.enc.Hex.parse(j.s)
        return cipherParams;
    }
}
const __enc=(jdata)=>{ 
        const aes=CryptoJS.AES.encrypt(JSON.stringify(jdata), 'HBsgds3784632784',{format: __CryptoJSAesJson});
        console.log(aes);
        return aes.toString();
    }
const __reqasync=async(_target,_param="",_callback,_fail,_restype="json")=>{
    if(_param=="") _param="token="+___cookie("__sp__");
    $.post(_target,_param, function(result) {
        _callback(result);
    },_restype)
    .fail(function(response) {
        _fail(response);
    })
} 
const __reqencasync=async(_target,_param="",_callback,_fail,_restype="json")=>{
    if(_param=="") _param="token="+___cookie("__sp__");
    else _param.token=___cookie("__sp__");
    $.post(_target,__enc(_param), function(result) {
        _callback(result);
    },_restype)
    .fail(function(response) {
        _fail(response);
    })
}   
const __loginsu=(_target,_param,_source)=>{
    __dis(".btn-submit");
    __qs(".btn-submit").innerHTML=__spn_danger(); 
    
    $.post(_target,__enc(_param), function(result) {
        if(result.status==-1) __err(result.data+" "+result.msg,4500);
        else  if(result.status==1) {
            window.location.replace(__SERVER__+"/ui/login/index.php");
            //document.location=__SERVER__+"/ui/dashboard/index?token="+result.token;
        }
        __enb(".btn-submit");
        __qs(".btn-submit").innerHTML="REGISTER";  
    },'json')
    .fail(function(response) {
        __enb(".btn-submit");
        __qs(".btn-submit").innerHTML="REGISTER";  
        __reqerr(response);
    })
}
const __logout=(_target,_param,_source)=>{
    $.post(_target,__enc(_param), function(result) {
        window.history.go(-1);
        window.location.replace(__SERVER__+"/ui/login/index.php");
    },'json')
    .fail(function(response) {
        window.history.go(-1);
        window.location.replace(__SERVER__+"/ui/login/index.php");
    })
}
const __login=(_target,_param,_source,_callback=null)=>{
    __dis(".btn-submit");
    __qs(".btn-submit").innerHTML=__spn_danger(); 
    $.post(_target,__enc(_param), function(result) {
        if(result.status==-1) __err(result.data+" "+result.msg,4500);
        else  if(result.status==1) {
            __cookie("__sp__",result.token);
            __cookie("__dps__",result.data.dept==undefined?"":result.data.dept);
            window.location.replace(__SERVER__+"/ui/dashboard/index.php?token="+result.token);
            //document.location=__SERVER__+"/ui/dashboard/index?token="+result.token;
        }
        __enb(".btn-submit");
        __qs(".btn-submit").innerHTML="LOGIN";  
    },'json')
    .fail(function(response) {
        __enb(".btn-submit");
        __qs(".btn-submit").innerHTML="LOGIN";  
        
    })
}
const __loginup=(_target,_param,_source)=>{
    __dis(".btn-submit");
    __qs(".btn-submit").innerHTML=__spn_danger(); 
    
    $.post(_target,__enc(_param), function(result) {
        console.log(result);
        if(result.status==-1) __err(result.data+" "+result.msg,4500);
        else  if(result.status==1) {
            window.location.replace(__SERVER__+"/ui/login/index.php");
        }
        __enb(".btn-submit");
        __qs(".btn-submit").innerHTML="UPDATE";  
    },'json')
    .fail(function(response) {
        console.log(response);
        __enb(".btn-submit");
        __qs(".btn-submit").innerHTML="UPDATE";  
        
    })
}
__init__logout();

/* Upload */
class CUploadFile{
    // ''
    // const upload=new UploadFile("#sfprg","#status","/api/upload/upload-grievance-file.php");
    constructor(_progressbarid,_statusid,_targetUrl){
      this.progressbarcontainer=_progressbarid+"container";
      this.progressbarid=_progressbarid;
      this.statusid=_statusid;
      this.targetUrl=_targetUrl;
      this.callback=null;
      this.uploadProgressHandler = this.uploadProgressHandler.bind(this);
      this.loadHandler = this.loadHandler.bind(this);
      this.errorHandler = this.errorHandler.bind(this);
      this.abortHandler = this.abortHandler.bind(this);
      
      
    }
    uploadProgressHandler(event) {
       console.log("UPOADING");
       console.log(event);
       console.log(this);
        //$("#loaded_n_total").html("Uploaded " + event.loaded + " bytes of " + event.total);
        var percent = (event.loaded / event.total) * 100;
        var progress = Math.round(percent);
        //$("#uploadProgressBar").html(progress + " percent na ang progress");
        $(this.progressbarid).css("width", progress + "%");
        $(this.statusid).html(progress + "% uploaded ");
        
    }

    loadHandler(event) {
        let jsonRes=null;
        try{
            jsonRes=JSON.parse(event.target.responseText);
            if(jsonRes.status==0){
                $(this.statusid).html("<span class='err-text'>"+jsonRes.msg+"</span>");
            } else if(jsonRes.status==1) {
                $(this.statusid).html("");
                $(this.progressbarcontainer).css("display", "none");
            }
        //$("#uploadProgressBar").css("width", "0%");
        }catch(e){
            $(this.statusid).html("Something went wrong");
        }
        this.callback(jsonRes);
    }

    errorHandler(event) {
        $(this.statusid).html("Upload Failed");
    }

    abortHandler(event) {
        $(this.statusid).html("Upload Aborted");
    } 

    upload(_file,_fileName=null,_callback=null){
        const _this=this;
        this.callback=_callback;
        var file = _file;
        console.log(" FILE IS");
          console.log(file);
        
        var formData = new FormData();
        if(_fileName==null)
        formData.append("upf", file);
        else formData.append("upf", file,_fileName);
        formData.append("token",___cookie("__sp__"));

        $.ajax({
            url: __SERVER__+this.targetUrl+"?token="+___cookie("__sp__"),
            method: 'POST',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            xhr: function () {
                var xhr = new window.XMLHttpRequest();
                $(_this.progressbarcontainer).css("display", "block");
                $(_this.progressbarid).css("width", "0%");
                xhr.upload.addEventListener("progress",
                    _this.uploadProgressHandler,
                    false
                );
                
                xhr.addEventListener("load", _this.loadHandler, false);
                xhr.addEventListener("error", _this.errorHandler, false);
                xhr.addEventListener("abort", _this.abortHandler, false);

                return xhr;
            }
        });
    }
} // class

