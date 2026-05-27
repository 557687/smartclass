  
<?php include './../resources/php-resources.php' ?>
    <!--Container Main start-->
    <style>
        
    </style>
    <div class="xcontainer">
        <div class="page-title"><i></i>Add Classroom</div>
        <div class="page-container page-border bg-white">
            <div class="row">
                <div class="col-md-12">
                    <div class="xform py-3"> 
                    <!-- dont change above code -->
                    <!-- you design -->

                    <div class="row">

                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating xform-row">
                                        <select  class="form-select input input-number" id="_class" autocomplete="off" onblur="validateInput('#_class');">                                           
                                            <option value="">--Select--</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                            <option value="9">9</option>
                                            <option value="10">10</option>

                                        </select>
                                        <label for="_class">Class</label>
                                    </div>
                                </div>
                          
                                <div class="col-md-6">
                                    <div class="form-floating xform-row">
                                        <select  class="form-select input input-text-space" id="_subject" required placeholder="Subject" autocomplete="off" onblur="validateInput('#_subject');">                                           
                                            <option value="">--Select--</option>
                                            <option value="hindi">Hindi</option>
                                            <option value="english">English</option>
                                            <option value="math">Math</option>
                                            <option value="socialscience">Social science</option>
                                            <option value="computerscience">Computer Science</option>
                                           
                                        </select>
                                        <label for="subject">Subject</label>
                                    </div>
                                </div>
                           
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-floating xform-row">
                                        <input type="text" class="form-control input input-text-number" id="_chapterNo" required placeholder="Chapter Number" value="" autocomplete="off" onblur="validateInput('#_chapterNo');"/>
                                        <label for="chapter number">Chapter Number</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating xform-row">
                                    <input type="text" class="form-control input input-text-space" id="_chapterName" required placeholder="Chapter Name" value="" autocomplete="off" onblur="validateInput('#_chapterName');"/>
                                    <label for="chapter name">Chapter Name</label>
                                    </div>
                                </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-floating xform-row">
                                    <input type="date" class="form-control input input-freetext" id="_classDate" required placeholder="Date" value="" autocomplete="off" onblur="validateInput('#_classDate');"/>
                                    <label for="class date">Class Date</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating xform-row">
                                        <input type="time" class="form-control input input-freetext" id="_classTime" required placeholder="Class Time" value="" autocomplete="off" onblur="validateInput('#_classTime');"/>
                                        <label for="class time">Class Time</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-floating xform-row">
                                        <input type="number" class="form-control input input-number" id="_classDuration" required placeholder="class Duration" value="" autocomplete="off" onblur="validateInput('#_classDuration');"/>
                                        <label for="classduration">Class Duration</label>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating xform-row">
                                        <input type="text" class="form-control input input-text-space" id="_tutorName" required placeholder="Tutor Name" value="" autocomplete="off" onblur="validateInput('#_tutorName');"/>
                                        <label for="tutor name">Tutor Name</label>
                                    </div>
                                </div>
    
                                <div class="col-md-4">
                                    <div class="form-floating xform-row">
                                        <input type="Url" class="form-control input input-url" id="_driveUrl" required placeholder="Drive Url" value="" autocomplete="off" onblur="validateInput('#_driveUrl');"/>
                                        <label for="drive url">Drive Url</label>
                                    </div>
                                </div>

                            </div>

                         </div>

                    </div>
                   
                    <!--Submit button here-->
                    <div class="row">
                        <div class="col-md-9">
                            <div class="form-floating xform-row text-end">
                                <button class="btn btn-warning btn-lg px-4  btn-submit">Submit Form</button>
                            </div>
                        </div>
                    </div>

                    <!-- end you design -->
                    <!-- dont change below code -->
                    </div>
                </div>

            </div>
            
        </div>
    </div>
    <?php include './../resources/footer-resources.php'; ?>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
     
<script>

    function __init_create__(){
     __qs(".btn-submit").addEventListener("click", (_e)=>{
        let form_data=__get_form(".xform");
        // console.log("---FORM DATA----");
        //  console.log(form_data.data);
        if(form_data.isValid==false) return;
        __reqencasync(__SERVER__+"/api/master-menu-api/upload-api.php",form_data.data,(response)=>{
            // console.log("=====SUCCESS======");
            console.log("test data....................",response);
            if(response.status==1){
                __success("Successfully registerd");
               
            }
            else { __err("sorry! not registerd");}
        },
        (error)=>{
            console.log("=====ERROR======");
            // console.log(error);
            __err("Something went wrong");
        });
         
          
      });
     }
     window.onload = function() {
    __init_create__();
    };
    </script>
<?php include './../resources/html-body-end.php';?>




                    
