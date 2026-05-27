/* searching */
let __srecs__=[];
const __search_project_panel=(call_on_select=null)=>{
    __qs("#project_search").addEventListener("keyup",(_e)=>{
        __srecs__=[];
        const val=__qs("#project_search").value;
        __qs(".searchedtable").innerHTML="";
        if(val.length<2) return;
    
        const data={val:val,token:___cookie("__sp__")};
        __reqencasync(__SERVER__+"/api/project/search-list",data,(res)=>{
            if(res.status==1){
                __srecs__=res.data;
                __pt(".searchedtable",res.data);
            }
        },
        (err)=>{
            __qs(".searchedtable").innerHTML="";
        });
    });
    const __pt=(panel,recs)=>{
    let h=`<table class="table table-sm table-borderless table-hover mouse-normal" style="width:100%;font-size:0.85rem;">
            <thead>
                <tr>
                    <td><span></span></td>
                    <td><span></span></td>
                    <td><span class="fw-bold">isMulti</span></td>
                    <td><span class="fw-bold">Project No</span></td>
                    <td><span class="fw-bold">Subcode</span></td>
                    <td><span class="fw-bold">Project Name</span></td>
                    <td><span class="fw-bold">Client</span></td>
                    <td><span class="fw-bold">Lead Km</span></td>
                    <td><span class="fw-bold">Total<br/>Vehicles</span></td>
                    <td><span class="fw-bold">Total<br/>QTY</span></td>
                    <td><span class="fw-bold">UOM</span></td>
                    <td><span class="fw-bold">Validity<br/>From</span></td>
                    <td><span class="fw-bold">Validity<br/>To</span></td>
                    <td><span class="fw-bold">Source</span></td>
                    <td><span class="fw-bold">Destination</span></td>
                </tr>
            </thead>
            <tbody>`;
        for(let i=0;i<recs.length;i++){
                h=h+`<tr>
                    <td><span>${i+1}</span></td>
                    <td>
                        <div class="d-flex">
                            <div class="badge bg-success mouse-pointer xselect-code" key="${recs[i].code}" subkey="${recs[i].subcode}">SELECT</div>
                        </div>
                    </td>
                    <td><span>${recs[i].ismultitype}</span></td>
                    <td><span>${recs[i].code}</span></td>
                    <td><span>${recs[i].subcode}</span></td>
                    <td><span>${recs[i].name}</span></td>
                    <td><span>${recs[i].client_code}8</span></td>
                    <td><span>${recs[i].lead_km}Km</span></td>
                    <td><span>${recs[i].total_vehicles}</span></td>
                    <td><span>${recs[i].total_qty}</span></td>
                    <td><span>${recs[i].rate_type}</span></td>
                    <td><span>${recs[i].valid_from}</span></td>
                    <td><span>${recs[i].valid_to}</span></td>
                    <td><span>${recs[i].location_from}</span></td>
                    <td><span>${recs[i].destination}</span></td>
                </tr>`;
        }    
        h=h+`    </tbody>
        </table>`;

        __qs(panel).innerHTML=h;
        $(".xselect-code").click((e)=>{
            if(call_on_select!=null) call_on_select(e);
        })
    }
}//end search project panel

/* end searching */
/* searching challan--- */
const __search_chalaan_view_panel=(call_on_view=null)=>{
    __qs("#input_search").addEventListener("keyup",(_e)=>{
        __srecs__=[];
        const val=__qs("#input_search").value;
        __qs(".searchedtable").innerHTML="";
        if(val.length<2) return;
    
        const data={val:val,token:___cookie("__sp__")};
        __reqencasync(__SERVER__+"/api/chalaan-fuel/search-list",data,(res)=>{
            if(res.status==1){
                __srecs__=res.data;
                __pt(".searchedtable",res.data);
            }
        },
        (err)=>{
            __qs(".searchedtable").innerHTML="";
        });
    });
    const __pt=(panel,recs)=>{
    let h=`<table class="table table-sm table-borderless table-hover mouse-normal" style="width:100%;font-size:0.85rem;">
            <thead>
                <tr>
                    <td><span></span></td>
                    <td><span></span></td>
                    <td><span class="fw-bold">Date</span></td>
                    <td><span class="fw-bold">Chalaan</span></td>
                    <td><span class="fw-bold">Tanker No</span></td>
                    <td><span class="fw-bold">QTY.Ltrs</span></td>
                    <td><span class="fw-bold">Fuel Pump</span></td>
                    <td><span class="fw-bold">Remarks</span></td>
                </tr>
            </thead>
            <tbody>`;
        for(let i=0;i<recs.length;i++){
                h+=`<tr>
                    <td><span>${i+1}</span></td>
                    <td>`;
                if(call_on_view!=null)   
                    {h+=`
                        <div class="d-flex">
                            <div class="badge bg-success mouse-pointer xselect-code" key="${recs[i].code}">Print</div>
                        </div>
                    `;
                    }
                h+=`</td><td><span>${recs[i].edate}</span></td>
                    <td><span>${recs[i].code}</span></td>
                    <td><span>${recs[i].vreg_no}</span></td>
                    <td><span>${recs[i].fuel_qty}</span></td>
                    <td><span>${recs[i].fuel_pump}</span></td>
                    <td><span>${recs[i].remarks}</span></td>
                    
                </tr>`;
        }    
        h=h+`    </tbody>
        </table>`;

        __qs(panel).innerHTML=h;
        $(".xselect-code").click((e)=>{
            if(call_on_view!=null) call_on_view(e);
        })
    }
}//end search panel
/* end searching */
/* end searching challan--- */
/* searching fuelpump--- */
const __search_fuelpump_view_panel=(call_on_view=null)=>{
    __qs("#input_search").addEventListener("keyup",(_e)=>{
        __srecs__=[];
        const val=__qs("#input_search").value;
        __qs(".searchedtable").innerHTML="";
        if(val.length<2) return;
    
        const data={val:val,token:___cookie("__sp__")};
        __reqencasync(__SERVER__+"/api/fuelpump/search-list",data,(res)=>{
            if(res.status==1){
                __srecs__=res.data;
                __pt(".searchedtable",res.data);
            }
        },
        (err)=>{
            __qs(".searchedtable").innerHTML="";
        });
    });
    const __pt=(panel,recs)=>{
    let h=`<table class="table table-sm table-borderless table-hover mouse-normal" style="width:100%;font-size:0.85rem;">
            <thead>
                <tr>
                    <td><span></span></td>
                    <td><span></span></td>
                    <td><span class="fw-bold">Code</span></td>
                    <td><span class="fw-bold">Pump Name</span></td>
                    <td><span class="fw-bold">Contact No</span></td>
                    <td><span class="fw-bold">Contact No.2</span></td>
                    <td><span class="fw-bold">Entry Date</span></td>
                    
                </tr>
            </thead>
            <tbody>`;
        for(let i=0;i<recs.length;i++){
                h+=`<tr>
                    <td><span>${i+1}</span></td>
                    <td>`;
                if(call_on_view!=null)   
                    {h+=`
                        <div class="d-flex">
                            <div class="badge bg-success mouse-pointer xselect-code" key="${recs[i].code}">Print</div>
                        </div>
                    `;
                    }
                h+=`</td><td><span>${recs[i].code}</span></td>
                    <td><span>${recs[i].name}</span></td>
                    <td><span>${recs[i].phone1}</span></td>
                    <td><span>${recs[i].phone2}</span></td>
                    <td><span>${recs[i].edate}</span></td>
                </tr>`;
        }    
        h=h+`    </tbody>
        </table>`;

        __qs(panel).innerHTML=h;
        $(".xselect-code").click((e)=>{
            if(call_on_view!=null) call_on_view(e);
        })
    }
}//end search panel
/* end searching */
/* end searching fuelpump--- */






/* list challan--- */
const __list_chalaan_view_panel=(call_on_view=null)=>{
    __qs("#input_search").addEventListener("keyup",(_e)=>{
        __call_list();
    });
    const __call_list=()=>{
        
        __srecs__=[];
        const val=__qs("#input_search").value;
        __qs(".searchedtable").innerHTML=""; 
        //if(val.length==0 || val.length>=2) return;
        const data={val:val,si:0,sl:10,token:___cookie("__sp__")};
        __reqencasync(__SERVER__+"/api/chalaan-fuel/list",data,(res)=>{
            if(res.status==1){
                __srecs__=res.data.recs;
                __pt(".searchedtable",__srecs__);
            }
        },
        (err)=>{
            __qs(".searchedtable").innerHTML="";
        });     
    }
    const __pt=(panel,recs)=>{
    let h=`<table class="table table-sm table-borderless table-hover mouse-normal" style="width:100%;font-size:0.85rem;">
            <thead>
                <tr>
                    <td><span></span></td>
                    <td><span></span></td>
                    <td><span class="fw-bold">Date</span></td>
                    <td><span class="fw-bold">Chalaan</span></td>
                    <td><span class="fw-bold">Vehicle No</span></td>
                    <td><span class="fw-bold">For</span></td>
                    <td><span class="fw-bold">QTY.Ltrs</span></td>
                    <td><span class="fw-bold">Status</span></td>
                    <td><span class="fw-bold">Fuel Pump</span></td>
                    <td><span class="fw-bold">Remarks</span></td>
                </tr>
            </thead>
            <tbody>`;
        for(let i=0;i<recs.length;i++){
                h+=`<tr>
                    <td><span>${i+1}</span></td>
                    <td>`;
                if(call_on_view!=null)   
                    {h+=`
                        <div class="d-flex">
                            <div class="badge xbg-primary mouse-pointer xselect-code px-4" key="${recs[i].code}">Print</div>
                        </div>
                    `;
                    }
                h+=`</td><td><span>${recs[i].edate}</span></td>
                    <td><span>${recs[i].code}</span></td>
                    <td><span>${recs[i].vreg_no}</span></td>
                    <td><span>${recs[i].challan_type}</span></td>
                    <td><span>${recs[i].fuel_qty}</span></td>
                    <td><span class="${recs[i].status==2?"badge badge-success bg-success":"badge bg-warning"}">${recs[i].status==1?"Not Filled":recs[i].status==2?"Purchased":"-"}</span></td>
                    <td><span>${recs[i].name}</span></td>
                    <td><span>${recs[i].remarks}</span></td>
                    
                </tr>`;
        }    
        h=h+`    </tbody>
        </table>`;

        __qs(panel).innerHTML=h;
        $(".xselect-code").click((e)=>{
            if(call_on_view!=null) call_on_view(e);
        })
    }
    __call_list();
}//end list  panel
/* end list */
/* end list challan--- */
/* list challan checkout--- */
const __list_chalaancheckout_view_panel=(call_on_view=null)=>{
    __qs("#input_search").addEventListener("keyup",(_e)=>{
        __call_list();
    });
    const __call_list=()=>{
        
        __srecs__=[];
        const val=__qs("#input_search").value;
        __qs(".searchedtable").innerHTML=""; 
        //if(val.length==0 || val.length>=2) return;
        const data={val:val,si:0,sl:10,token:___cookie("__sp__")};
        __reqencasync(__SERVER__+"/api/chalaan-fuel/list",data,(res)=>{
            if(res.status==1){
                __srecs__=res.data.recs;
                __pt(".searchedtable",__srecs__);
            }
        },
        (err)=>{
            __qs(".searchedtable").innerHTML="";
        });     
    }
    const __pt=(panel,recs)=>{
    let h=`<table class="table table-sm table-borderless table-hover mouse-normal" style="width:100%;font-size:0.85rem;">
            <thead>
                <tr>
                    <td><span></span></td>
                    <td><span></span></td>
                    <td><span class="fw-bold">Date</span></td>
                    <td><span class="fw-bold">Chalaan</span></td>
                    <td><span class="fw-bold">Vehicle No</span></td>
                    <td><span class="fw-bold">For</span></td>
                    <td><span class="fw-bold">QTY.Ltrs</span></td>
                    <td><span class="fw-bold">Status</span></td>
                    <td><span class="fw-bold">Fuel Pump</span></td>
                    <td><span class="fw-bold">Remarks</span></td>
                </tr>
            </thead>
            <tbody>`;
        for(let i=0;i<recs.length;i++){
                h+=`<tr>
                    <td><span>${i+1}</span></td>
                    <td>`;
                if(call_on_view!=null && recs[i].status==1)   
                    {h+=`
                        <div class="d-flex">
                            <div class="badge xbg-primary mouse-pointer xselect-code px-4" key="${recs[i].code}" data="${recs[i].fuel_qty}">Checkout</div>
                        </div>
                    `;
                    }
                h+=`</td><td><span>${recs[i].edate}</span></td>
                    <td><span>${recs[i].code}</span></td>
                    <td><span>${recs[i].vreg_no}</span></td>
                    <td><span>${recs[i].challan_type}</span></td>
                    <td><span>${recs[i].fuel_qty}</span></td>
                    <td><span class="${recs[i].status==2?"badge badge-success bg-success":"badge bg-warning"}">${recs[i].status==1?"Not Filled":recs[i].status==2?"Purchased":"-"}</span></td>
                    <td><span>${recs[i].name}</span></td>
                    <td><span>${recs[i].remarks}</span></td>
                    
                </tr>`;
        }    
        h=h+`    </tbody>
        </table>`;

        __qs(panel).innerHTML=h;
        $(".xselect-code").click((e)=>{
            if(call_on_view!=null) call_on_view(e);
        })
    }
    __call_list();
}//end list  panel
/* end list */
/* end list challan checkout--- */
/* list challan checkout--- */
const __list_purchasedfuellist_view_panel=(call_on_view=null)=>{
    __qs("#input_search").addEventListener("keyup",(_e)=>{
        __call_list();
    });
    const __call_list=()=>{
        
        __srecs__=[];
        const val=__qs("#input_search").value;
        __qs(".searchedtable").innerHTML=""; 
        //if(val.length==0 || val.length>=2) return;
        const data={val:val,si:0,sl:10,token:___cookie("__sp__")};
        __reqencasync(__SERVER__+"/api/purchase-fuel/list",data,(res)=>{
            if(res.status==1){
                __srecs__=res.data.recs;
                __pt(".searchedtable",__srecs__);
            }
        },
        (err)=>{
            __qs(".searchedtable").innerHTML="";
        });     
    }
    const __pt=(panel,recs)=>{
    let h=`<table class="table table-sm table-borderless table-hover mouse-normal" style="width:100%;font-size:0.85rem;">
            <thead>
                <tr>
                    <td><span></span></td>
                    <td><span></span></td>
                    <td><span class="fw-bold">Date</span></td>
                    <td><span class="fw-bold">Chalaan</span></td>
                    <td><span class="fw-bold">Vehicle No</span></td>
                    <td><span class="fw-bold">For</span></td>
                    <td><span class="fw-bold">Challan<br/>QTY.Ltrs</span></td>
                    <td><span class="fw-bold">Purchased<br/>QTY.Ltrs</span></td>
                    <td><span class="fw-bold">Price</span></td>
                    <td><span class="fw-bold">Amount</span></td>
                    <td><span class="fw-bold">Fuel Pump</span></td>
                    <td><span class="fw-bold">Remarks</span></td>
                </tr>
            </thead>
            <tbody>`;
        for(let i=0;i<recs.length;i++){
                h+=`<tr>
                    <td><span>${i+1}</span></td>
                    <td>`;
                if(call_on_view!=null && recs[i].status==1)   
                    {h+=`
                        <div class="d-flex">
                            <div class="badge xbg-primary mouse-pointer xselect-code px-4" key="${recs[i].code}" data="${recs[i].fuel_qty}">Checkout</div>
                        </div>
                    `;
                    }
                h+=`</td><td><span>${recs[i].pedate}</span></td>
                    <td><span>${recs[i].code}</span></td>
                    <td><span>${recs[i].vreg_no}</span></td>
                    <td><span>${recs[i].challan_type}</span></td>
                    <td align='right'><span>${parseFloat(recs[i].fuel_qty).toFixed(2)}</span></td>
                    <td align='right'><span>${parseFloat(recs[i].fuel_pqty).toFixed(2)}</span></td>
                    <td align='right'><span class='fw-bold'>${parseFloat(recs[i].fuel_price).toFixed(2)}</span></td>
                    <td align='right'><span class='fw-bold'>${(parseFloat(recs[i].fuel_price)*parseFloat(recs[i].fuel_pqty)).toFixed(2)}</span></td>
                    <td><span>${recs[i].name}</span></td>
                    <td><span>${recs[i].premarks}</span></td>
                    
                </tr>`;
        }    
        h=h+`    </tbody>
        </table>`;

        __qs(panel).innerHTML=h;
        $(".xselect-code").click((e)=>{
            if(call_on_view!=null) call_on_view(e);
        })
    }
    __call_list();
}//end list  panel
/* end list */
/* end list puchasefuel --- */
