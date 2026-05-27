<?php include './../resources/php-resources.php' ?>
    <div class="xcontainer">
        <div class="page-container page-border bg-white rounded-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="xform xform-pd px-2"> 
                        <!-- Personal Details -->
                        <div class="page-title mb-3"><i></i>Personal Details</div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-floating xform-row">
                                    <input type="text" class="form-control input input-text-space" id="name" required placeholder="Full Name" autocomplete="off" />
                                    <label for="full_name">Full Name</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating xform-row">
                                    <input type="date" class="form-control input input-yyyymmdd" id="dob" required placeholder="Date of Birth" autocomplete="off" />
                                    <label for="dob">Date of Birth</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-floating xform-row">
                                    <select class="form-select input input-text" id="gender" required>
                                        <option value="">- Select -</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    <label for="gender">Gender</label>
                                </div>
                            </div>
                            
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-floating xform-row">
                                    <input type="text" class="form-control input input-phone10" id="mobile" required placeholder="Mobile No" autocomplete="off" />
                                    <label for="mobile">Contact Number</label>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-floating xform-row">
                                    <input type="email" class="form-control input input-email" id="email" required placeholder="Email" autocomplete="off" />
                                    <label for="email">Email</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating xform-row">
                                    <input type="text" class="form-control input input-address" id="address" required placeholder="Address" autocomplete="off" />
                                    <label for="address">Address</label>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-floating xform-row">
                                    <select class="form-control form-select input input-address" id="country" required placeholder="Country" autocomplete="off"></select>
                                    <label for="country">Country</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating xform-row">
                                    <select class="form-control input input-address" id="state" required placeholder="State" update="district" autocomplete="off" ></select>
                                    <label for="state">State</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating xform-row">
                                <select class="form-control input input-address" id="district" required placeholder="District" autocomplete="off" ></select>
                                    <label for="city">District</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-floating xform-row">
                                    <input type="url" class="form-control input" id="linkedin" placeholder="LinkedIn Profile (Optional)" autocomplete="off" />
                                    <label for="linkedin_profile">LinkedIn Profile (Optional)</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <button class="btn btn-warning btn-lg px-4 btn-submit-pd">Save Personal Details</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="xcontainer">
    <!--Education qualification starts here-->
        <div class="page-container page-border bg-white rounded-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="xform xform-ed px-2"> 
                        
                        <!-- Educational Qualification -->
                        <div class="page-title mb-3"><i></i>Educational Details</div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-floating xform-row">
                                    <input type="text" class="form-control input input-text-number-space-dot" id="qualification" required placeholder="Qualification" autocomplete="off" />
                                    <label for="degree">Qualification</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating xform-row mb-0">
                                    <input type="text" class="form-control input input-text-number-space-dot" id="specialization" target="specialization-list" required placeholder="Specialization" autocomplete="off" />
                                    <label for="specialization">Specialization</label>
                                </div>
                                <div class="mt-0 specialization-list" ref="specialization" >Options</div>
                                    
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-floating xform-row">
                                    <input type="text" class="form-control input input-number" id="passing_year" required placeholder="Passing Year" autocomplete="off" />
                                    <label for="passing_year">Passing Year</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-floating xform-row mb-0">
                                    <input type="text" class="form-control input input-decimal" id="percentage" required placeholder="Percentage" autocomplete="off" />
                                    <label for="percentage_cgpa">Percentage</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating xform-row">
                                    <input type="text" class="form-control input input-address" id="university_college" required placeholder="University/College/School" autocomplete="off" />
                                    <label for="university_college">University/College/School</label>
                                </div>
                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <button class="btn btn-warning btn-lg px-4 btn-submit-ql">Save Education</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- work experience starts here -->
    <div class="xcontainer">
        <div class="page-container page-border bg-white rounded-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="xform xform-we px-2"> 
                        
                        <!-- Work Experience Details -->
                        <div class="page-title mb-3"><i></i>Work Experience</div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-floating xform-row">
                                    <input type="text" class="form-control input input-address" id="company_name" required placeholder="Company Name" autocomplete="off" />
                                    <label for="company_name">Company Name</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating xform-row">
                                    <input type="text" class="form-control input input-address" id="job_title" required placeholder="Job Title" autocomplete="off" />
                                    <label for="job_title">Job Title</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating xform-row">
                                    <select class="form-control input input-number" id="exp_years" required placeholder="Year of experience" autocomplete="off">
                                    </select>
                                    <label for="start_date">Year of experience</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-floating xform-row">
                                    <input class="form-control input input-text-space" id="job_responsibilities" required placeholder="Job Responsibilities" />
                                    <label for="job_responsibilities">Job Responsibilities</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating xform-row">
                                    <input type="text" class="form-control input input-text-space" id="skills_used" required placeholder="Skills Used" autocomplete="off" />
                                    <label for="skills_used">Skills Used</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 text-end">
                                <button class="btn btn-warning btn-lg px-4 btn-submit-we">Save Work Experience</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include './../resources/footer-resources.php'; ?>
<script>


function preare_editable_selectbox(_edbox_name,_list){
let edbox_name=_edbox_name;
let splz=_list;
let edbox=$("#"+edbox_name);
let listdiv_name=edbox.attr("target"); console.log("LIST DIV NAME="+listdiv_name);
let listdiv=$("."+listdiv_name);
listdiv.css("display","none");
listdiv.html("<select class='form-control "+edbox_name+"_sel' ref='"+edbox_name+"' size=5></select>");

$("."+edbox_name+"_sel").on("change",e=>{
    let ed=e.target.getAttribute("ref"); 
    let v=e.target.value; 
    $("#"+ed).val(v);
    let ln=$("#"+ed).attr("target");
    $("."+ln).css("display","none");
});
splz.map(data=>{
    $("."+edbox_name+"_sel").append("<option value='"+data+"' >"+data+"</option>");
});

edbox.on("focus",e=>{
    let ln=e.target.getAttribute("target");
    $("."+ln).css("display","block");
})
edbox.on("blur",e=>{
    let ln=e.target.getAttribute("target");
    if(e.relatedTarget.getAttribute("ref")==undefined || e.target.getAttribute("id")!=e.relatedTarget.getAttribute("ref"))
        $("."+ln).css("display","none");
})

}// function ednd edit
</script>
<script>
let __states__=[];
function __isd(){
    const param={
            date:new Date().getTime(),
            token:___cookie("__sp__"),
          }
          __reqencasync(__SERVER__+"/api/indiasd.json",param,
                (response)=>{
                  if(response.states.length>=1) {__states__=response.states;__ist("#state");}
                },
                (error)=>{
                }
          );
}
function __ist(_id){
    $(_id).append(`<option value="">select</option>`)
    __states__.map(data=>{
        $(_id).append(`<option value="${data.state}">${data.state}</option>`)
    });
    $(_id).on("change",(e)=>{
        const idst=$("#"+e.target.getAttribute("update"));
        idst.empty()
        idst.append(`<option value="">select</option>`)
        const s=e.target.value;
        __states__.map(data=>{
            if(data.state==s){
                data.districts.map(d=>{
                    idst.append(`<option value="${d}">${d}</option>`)
                })
            }
        })
    })
}
window.onload=()=>{
    $("#country").append(`<option value="INDIA">INDIA</option>`);
    let splz=["Computer Scienece","English","Commerce","Physics","Math","Oracle","Information Technology"];
    preare_editable_selectbox("specialization",splz);
    __isd();
    __qsa(".input").forEach(l=>{
        l.addEventListener('blur', (e)=>{
            validateInput("#"+e.target.getAttribute("id"));
        });
    });
    __qs(".btn-submit-pd").addEventListener("click", (_e)=>{
        let form_data=__get_form(".xform-pd");
        if(!form_data.isValid) return;
        __dis(".btn-submit-pd");
        __reqencasync(__SERVER__+"/api/resume/form-pd.php",form_data.data,
                (response)=>{
                    if(response.status==1){
                        __enb(".btn-submit-pd");
                        __success("Successfully saved");
                    }else{
                        __enb(".btn-submit-pd");
                        __err(response.msg);
                    }
                    
                },
                (error)=>{
                    __enb(".btn-submit-pd");
                    __success("Something went wrong");
                    console.log("fail");
                    console.log(response);
                }
          );
    
          
    });// Personal-Details
}

</script>
