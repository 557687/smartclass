  
<?php include './../resources/php-resources.php' ?>
    <!--Container Main start-->
    <style>
        
    </style>
    <div class="xcontainer">
        <div class="page-title">
             <button class="btn btn-primary btn-submit"> Connect to White Board</button>
    </div>
        <div class="page-container page-border bg-white">
            <div class="row">
                <div class="col-md-12">
                    <div class="xform py-3"> 
                    <!-- dont change above code -->
                    <!-- you design -->

                   <div class="row">
    <iframe id="excalidrawFrame"
        width="100%"
        height="800"
        frameborder="0"> 
    </iframe>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
function __init_create__() {
    document.querySelector(".btn-submit").addEventListener("click", () => {

        if (confirm("Are you sure you want to connect to the Whiteboard?")) {

            
            let iframe = document.getElementById("excalidrawFrame");
            
            
            iframe.src = "https://excalidraw.com/#room=" + generateRoomId() + "," + generateRoomKey();
        }
    });
}

function generateRoomId() {
    return Math.random().toString(36).substring(2, 15);
}


function generateRoomKey() {
    return Math.random().toString(36).substring(2, 15);
}

__init_create__();
</script>


    //  $.ajax({
    //         url: "https://miro.com/online-whiteboard",
    //         method: "GET",
    //         success: function (data) {
    //             $("#miroFrame").attr(
    //                 "src",
    //                 "https://miro.com/app/live-embed/" + data.board_id + "/"
    //             );
    //         },
    //         error: function (err) {
    //             console.log("Error:", err);
    //         }
    //     });
    // }
  });
}

     window.onload = function() {
    __init_create__();
    };
    
    </script>
<?php include './../resources/html-body-end.php';?>




                    
