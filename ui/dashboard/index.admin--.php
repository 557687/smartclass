  
<?php include './../resources/php-resources.php' ?>
    <!--Container Main start-->
    <style>
        
    </style>
    <div class="xcontainer">
        <div class="page-title"><i></i>Employee List</div>
        <div class="page-container">
            <div class="d-flex w-100">
                <div class="d-flex flex-column d-flex-mw25 d-flex-mh160px  xcard" style="background: linear-gradient(90deg, rgb(134 51 168) 0%, rgb(157 43 204) 35%, rgb(173 0 243) 100%);">
                    <div class="d-flex">
                        <div class="d-flex  px-2 py-2 text-white"><i class="bx bxl-graphql fs-4 pe-2"></i> <span class="base-title align-self-center">Title Alif</span></div>
                    </div>
                    <div class="text-white text-center fs-2"><div class="px-2 py-2">25,775</div></div>
                    <div class="mt-auto d-flex justify-content-end px-2">
                        <span class='tool-icon-white xaction-xtooltip' tip-text='display records'><i class="bx bx-grid fs-4 pe-2"></i></span>
                        <span class='tool-icon-white xaction-xtooltip' tip-text='display bar-chart'><i class='bx bx-bar-chart fs-4 pe-2'></i></span>
                        <span class='tool-icon-white xaction-xtooltip' tip-text='download in csv format'><i class='bx bxs-download fs-4 pe-2'></i></span>
                    </div>    
                </div>
                <div class="d-flex flex-column d-flex-mw25 d-flex-mh160px  xcard">
                    <div class="d-flex">
                        <div class="d-flex  px-2 py-2"><i class="bx bxl-graphql fs-4 pe-2"></i> <span class="base-title align-self-center">Title Alif</span></div>
                    </div>
                    <div class="text-black text-center fs-2"><div class="px-2 py-2">789</div></div>
                    <div class="mt-auto d-flex justify-content-end px-2">
                        <span class='tool-icon-black'><i class="bx bx-grid fs-4 pe-2"></i></span>
                        <span class='tool-icon-black'><i class='bx bx-bar-chart fs-4 pe-2'></i></span>
                        <span class='tool-icon-black'><i class='bx bxs-download fs-4 pe-2'></i></span>
                    </div>    
                </div>
                <div class="d-flex flex-column d-flex-mw25 d-flex-mh160px  xcard">
                    <div class="d-flex">
                        <div class="d-flex  px-2 py-2"><i class="bx bxl-graphql fs-4 pe-2"></i> <span class="base-title align-self-center">Title Alif</span></div>
                    </div>
                    <div class="text-black text-center fs-2"><div class="px-2 py-2">6575859</div></div>
                    <div class="mt-auto d-flex justify-content-end px-2">
                        <span class='tool-icon-black'><i class="bx bx-grid fs-4 pe-2"></i></span>
                        <span class='tool-icon-black'><i class='bx bx-bar-chart fs-4 pe-2'></i></span>
                        <span class='tool-icon-black'><i class='bx bxs-download fs-4 pe-2'></i></span>
                    </div>    
                </div>
                <div class="d-flex flex-column d-flex-mw25 d-flex-mh160px  xcard">
                    <div class="d-flex">
                        <div class="d-flex  px-2 py-2"><i class="bx bxl-graphql fs-4 pe-2"></i> <span class="base-title align-self-center">Title Alif</span></div>
                    </div>
                    <div class="text-black text-center fs-2"><div class="px-2 py-2">5579</div></div>
                    <div class="mt-auto d-flex justify-content-end px-2">
                        <span class='tool-icon-black xaction-xtooltip' tip-text='display records'><i class="bx bx-grid fs-4 pe-2"></i></span>
                        <span class='tool-icon-black xaction-xtooltip' tip-text='display bar-chart'><i class='bx bx-bar-chart fs-4 pe-2'></i></span>
                        <span class='tool-icon-black xaction-xtooltip' tip-text='download in csv format'><i class='bx bxs-download fs-4 pe-2'></i></span>
                    </div>    
                </div>
            </div>
        </div>    
        <div class="page-container page-border bg-white">
            <!-- Table -->
             <table id="tableID" class="display nowrap" style="width:100%;font-size:0.88rem;">
                <thead>
                    <tr>
                        <th width='96px'>StudentID</th>
                        <th>StudentName</th>
                        <th>Paragraph</th>
                        <th>Gender</th>
                        <th>Marks Scored</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 

                    for($i=1;$i<=100;$i++){

                    echo "
                    <tr>
                        <td>ST10</td>
                        <td>aaData: [[:anonymous:, null, 2012-07-29 08:28:21, 0, 85 million, null],…]</td>
                        <td>In addition </td>
                        <td><input type='text' class='xaction-xtooltip' tip-text='Hello Minni'/></td>
                        <td>300</td>
                    </tr>
                    ";
                    }?>
                </tbody>
            </table> 
            <!-- End Table -->   
        </div>
    </div>
    <?php include './../resources/footer-resources.php'; ?>
    <script>
    $(document).ready(function() {
            $('#tableID').DataTable({
                scrollX: true
             });
    });
    </script>
<?php include './../resources/html-body-end.php';?>
