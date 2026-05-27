  
<?php include './../resources/php-resources.php' ?>
    <!--Container Main start-->
    <div class="xcontainer">
        <div class="page-title"><i></i>List Classroom</div>
        <div class="page-container page-border bg-white">
            <div class="row">
                <div class="col-md-12">
                    <div class="xform py-3"> 
                    <!-- dont change above code -->
                    <!-- you design -->

                    <div class="xgrid">
                        <h5 class="text-center">No items to display</h5>
                    </div>

                    <!-- end you design -->
                    <!-- dont change below code -->
                    </div>
                </div>

            </div>
        </div>
    </div>
    <?php include './../resources/footer-resources.php'; ?>
    <script>

function __lprintall() {
    const param = {
        date: new Date().getTime(),
        token: ___cookie("__sp__"),
        v: " "
    };

    __reqencasync(__SERVER__ + "/api/master-menu-api/list-upload-api.php", param,
        (response) => {
            console.log("API Response:", response); // Debugging

            const container = __qs(".xgrid");
            if (!container) {
                console.error("Error: .xgrid element not found.");
                return;
            }

            if (response.status == 1 && response.data.length > 0) {
                let body = `
                    <table class="table table-bordered">
                        <thead class="table-primary">
                            <tr>
                                <th>Id</th>
                                <th>class</th>
                                <th>subject</th>
                                <th>chapterNo</th>
                                <th>chapterName</th>
                                <th>classDate</th>
                                <th>classTime</th>
                                <th>classDuration</th>
                                <th>tutor</th>
                                <th>driveURL</th>

                            </tr>
                        </thead>
                        <tbody>
                `;

                response.data.forEach(data => {
                    body += `
                        <tr>
                            <td>${data.id || 'N/A'}</td>
                            <td>${data._class || ''}</td>
                            <td>${data._subject || ''}</td>
                            <td>${data._chapterNo || ''}</td>
                            <td>${data._chapterName || ''}</td>
                            <td>${data._classDate || ''}</td>
                            <td>${data._classTime || ''}</td>
                            <td>${data._classDuration || ''}</td>
                            <td>${data._tutorName || ''}</td>
                            <td>${data._driveUrl || ''}</td>

                        </tr>
                    `;
                });

                body += `
                        </tbody>
                    </table>
                `;

                container.innerHTML = body;
            } else {
                container.innerHTML = "<p class='text-danger'>No class found.</p>";
            }
        },
        (error) => {
            console.error("API Error:", error);
            const container = __qs(".xgrid");
            if (container) {
                container.innerHTML = "<p class='text-danger'>Error fetching data.</p>";
            }
        }
    );
}

window.onload = function() {
    __lprintall();  // Load agencies on page load
    __init_create__();
};
</script>
<?php include './../resources/html-body-end.php';?>
