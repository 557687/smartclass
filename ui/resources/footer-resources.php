<script src="./../assets/bootstrap.bundle.min.js"></script>
<script src="./../assets/jquery-3.7.1.min.js"></script>
<script src="./../assets/jquery.dataTables.min.js"></script>
<script src="./../assets/form.js"></script>
<script src="./../assets/components-vrita.js"></script>
<script src="./../assets/crypto-js.min.js"></script>
<script src="./../assets/aes.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener("DOMContentLoaded", function(event) {
        const showNavbar = (toggleId, navId, bodyId, headerId) =>{
        const toggle = document.getElementById(toggleId),
        nav = document.getElementById(navId),
        bodypd = document.getElementById(bodyId),
        headerpd = document.getElementById(headerId)
        if(toggle && nav && bodypd && headerpd){
            toggle.addEventListener('click', ()=>{
                nav.classList.toggle('show-menu')
                toggle.classList.toggle('bx-x')
                bodypd.classList.toggle('body-pd')
                headerpd.classList.toggle('body-pd')
            });
        }
        }
        showNavbar('header-toggle','nav-bar','body-pd','header')
        const linkColor = document.querySelectorAll('.nav_link')
        function colorLink(){
        if(linkColor){
        linkColor.forEach(l=> l.classList.remove('active'))
        this.classList.add('active')
        }
        }
        linkColor.forEach(l=> l.addEventListener('click', colorLink))
        const acc = document.getElementsByClassName("xaccordion");
        let i;
        for (i = 0; i < acc.length; i++) {
        acc[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var panel = this.nextElementSibling;
            if (panel.style.display === "block") {
            panel.style.display = "none";
            } else {
            panel.style.display = "block";
            }
        });
        }
        __init__tips();
        __init_topbar();
    });
    function __init_topbar(){
        __qs("#tb_dp_icon").addEventListener("click", function() {
            //document.location=__SERVER__+"/ui/profile/profile-image?token="+___cookie("__sp__");
            const offcanvasElement = __qs('.xrightmenu');
            offcanvasElement.classList.toggle("xhide");
        });
        __qs(".xrightmenu-close").addEventListener("click", function() {
            const offcanvasElement = __qs('.xrightmenu');
            offcanvasElement.classList.toggle("xhide");
        });
        __qs(".xrightmenu-edit-profile-dp").addEventListener("click", function() {
            document.location=__SERVER__+"/ui/profile/profile-image.php?token="+___cookie("__sp__");
        });
        __qs(".xaction-change-key").addEventListener("click", function() {
            document.location=__SERVER__+"/ui/login/update.php?token="+___cookie("__sp__");
        });
        const fximg=__SERVER__+"/ui/assets/icons/dp2.png";
        const pfimf=__SERVER__+"/api/profile/profile-image.php?token="+___cookie("__sp__");
        __reqasync(pfimf,"",(res)=>{
           
            __qsa(".profile-pc").forEach(ele=>{
                ele.addEventListener("error", function() {ele.setAttribute("src",fximg);});
                ele.setAttribute("src",res.data);
            });
        },(fres)=>{});
        /*__qsa(".profile-pc").forEach(ele=>{
            const fximg=__SERVER__+"/ui/assets/icons/dp2.png";
            ele.addEventListener("error", function() {ele.setAttribute("src",fximg);});
            ele.setAttribute("src",__SERVER__+"/api/profile/profile-image?token="+___cookie("__sp__"));
        });*/

        __qs(".xsearch-global").addEventListener("keypress",(e)=>{
            if(e.key==="Enter"){
                const v=e.target.value;
                let path = window.location.pathname;
                let fileName = path.substring(path.lastIndexOf('/') + 1).split(".")[0];
                if(fileName=="listof"){
                    __lprintall(v);
                }
            }
        });

    }
    </script>