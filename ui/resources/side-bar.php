<div class="l-navbar show-menu" id="nav-bar" >
        <div class="position-absolute top-0 start-0  w-100 vh-100 xbg-glass-image" style="z-index:-1;"></div>
        <nav class="nav" style="overflow-y:scroll">
            <div> 
                <a href="#" class="nav_logo"> 
                    <i class='bx bx-border-outer nav_logo-icon'></i> <span class="nav_logo-name"><?php echo $__TITLE__;?></span> 
                </a>
                <a href="./../dashboard/index.php?token=<?php echo $__SESSION_PREFIX__;?>" class="nav_link"> 
                    <i class='bx bx-grid nav_icon'></i> <span class="nav_name">Dashboard</span> 
                </a>
                <div class=""> 
                    <a href="#" class="nav_link xaccordion d-flex ">  <!--can remove 'xaccordion' class -->
                    <i class='bx bx-cog nav_icon'></i><span class="flex-fill nav_name">Master Menu</span>
                    <i class='bx bx-chevron-down nav_icon'></i>
                    </a>
                    <div class="xaccordion-panel">  <!-- can remove 'xaccordion-panel' class -->
                        <a href="./../master-menu/upload.php?token=<?php echo $__SESSION_PREFIX__;?>" class="nav_link xaction-xtooltip" tip-text="Add Classroom"> 
                                <i class='bx bx-chevron-right nav_icon'></i> <span class="nav_name">Add Classroom</span> 
                        </a>
                         <a href="./../master-menu/list-upload.php?token=<?php echo $__SESSION_PREFIX__;?>" class="nav_link xaction-xtooltip" tip-text="List"> 
                                <i class='bx bx-chevron-right nav_icon'></i> <span class="nav_name">List</span> 
                        </a>
                         <a href="./../master-menu/connection.php?token=<?php echo $__SESSION_PREFIX__;?>" class="nav_link xaction-xtooltip" tip-text="Connection"> 
                                <i class='bx bx-chevron-right nav_icon'></i> <span class="nav_name">Connection</span> 
                        </a>

                           
                    </div>
                </div>
                
                
                
                <!-- <div class=""> 
                    <a href="#" class="nav_link d-flex xaccordion" >
                    <i class='bx bx-layer nav_icon'></i><span class="flex-fill nav_name">Fuel Allowance</span>
                    <i class='bx bx-chevron-down nav_icon'></i>
                    </a>
                    <div class="xaccordion-panel">
                        <a href="./../fuel-allowance/create-chalaan?token=<?php echo $__SESSION_PREFIX__;?>" class="nav_link xaction-xtooltip" tip-text="Allow vehicle to take fuel from tanker"> 
                                <i class='bx bx-chevron-right nav_icon'></i> <span class="nav_name">Create Fuel Allowance Challan</span> 
                        </a>
                        <a href="./../fuel-allowance/fuel-distributed?token=<?php echo $__SESSION_PREFIX__;?>" class="nav_link xaction-xtooltip" tip-text="Allow vehicle to take fuel from tanker"> 
                                <i class='bx bx-chevron-right nav_icon'></i> <span class="nav_name">Fuel Distributed</span> 
                        </a>
                    </div>
                </div> -->
            </div> 
            <div>
                <a href="#"  class="nav_link logout"> 
                        <i class='bx bx-log-out nav_icon'></i> <span class="nav_name">SignOut</span> 
                </a>
                <a href="https://vritaventures.com/" target="_blank"  class="nav_link text-center"> 
                        <span style="font-size:0.85rem;color:#d795f2;padding-left:1rem;">Developed by vvpltd.in</span> 
                </a>
            </div>
        </nav>
</div>