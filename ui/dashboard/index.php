<?php include './../resources/php-resources.php' ?>
<div class="xcontainer">
    <div class="d-flex justify-content-center w-100">
        <div class="d-flex flex-column flex-fill  xcard grd" >
            <div class="d-flex">
                <div class="d-flex  px-2 py-2 xblack"><i class="bi bi-file-earmark-text pe-2 fs-3"></i> <span class="base-title align-self-center">Grievances</span></div>
            </div>
            <div class="d-flex">
              <div class="flex-fill px-2 pb-2 xblack fs-4 xcgrv">1245</div>
              <div class="px-2 pb-2 xgray fs-4"></div>
            </div>
            <div class="mt-auto d-flex justify-content-end px-2 pb-2">
                <span class='tool-icon-black xaction-xtooltip' tip-text='display records'><i class="bx bx-grid fs-6 pe-2"></i></span>
                <span class='tool-icon-black xaction-xtooltip' tip-text='display bar-chart'><i class='bx bx-bar-chart fs-6 pe-2'></i></span>
                <span class='tool-icon-black xaction-xtooltip' tip-text='download in csv format'><i class='bx bxs-download fs-6 pe-2'></i></span>
            </div>    
        </div>
        <div class="d-flex flex-column  flex-fill  xcard grd">
            <div class="d-flex">
                <div class="d-flex  px-2 py-2 xblack"><i class="bi bi-file-earmark-minus pe-2 fs-3"></i> <span class="base-title align-self-center">Unseen</span></div>
            </div>
            <div class="d-flex">
              <div class="flex-fill px-2 pb-2 xblack fs-4 xcunseen">45</div>
              <div class="px-2 pb-2 xgray fs-4"></div>
            </div>
            <div class="mt-auto d-flex justify-content-end px-2 pb-2">
                <span class='tool-icon-black xaction-xtooltip' tip-text='display records'><i class="bx bx-grid fs-6 pe-2"></i></span>
                <span class='tool-icon-black xaction-xtooltip' tip-text='display bar-chart'><i class='bx bx-bar-chart fs-6 pe-2'></i></span>
                <span class='tool-icon-black xaction-xtooltip' tip-text='download in csv format'><i class='bx bxs-download fs-6 pe-2'></i></span>
            </div>    
        </div>
        <div class="d-flex flex-column  flex-fill  xcard grd">
            <div class="d-flex">
                <div class="d-flex  px-2 py-2 xblack"><i class="bi bi-file-earmark-plus pe-2 fs-3"></i> <span class="base-title align-self-center">Seen</span></div>
            </div>
            <div class="d-flex">
              <div class="flex-fill px-2 pb-2 xblack fs-4 xcseen">45</div>
              <div class="px-2 pb-2 xgray fs-4"></div>
            </div>
            <div class="mt-auto d-flex justify-content-end px-2 pb-2">
                <span class='tool-icon-black xaction-xtooltip' tip-text='display records'><i class="bx bx-grid fs-6 pe-2"></i></span>
                <span class='tool-icon-black xaction-xtooltip' tip-text='display bar-chart'><i class='bx bx-bar-chart fs-6 pe-2'></i></span>
                <span class='tool-icon-black xaction-xtooltip' tip-text='download in csv format'><i class='bx bxs-download fs-6 pe-2'></i></span>
            </div>    
        </div>
        <div class="d-flex flex-column flex-fill  xcard grd">
            <div class="d-flex">
                <div class="d-flex  px-2 py-2 xblack"><i class="bi bi-file-earmark-check pe-2 fs-3"></i> <span class="base-title align-self-center">Accepted</span></div>
            </div>
            <div class="d-flex">
              <div class="flex-fill px-2 pb-2 xblack fs-4 xcaccepted">780</div>
              <div class="px-2 pb-2 xgray fs-4"><span class="px-2">me</span><span class="xcacceptedme">0</span></div>
            </div>
            <div class="mt-auto d-flex justify-content-end px-2 pb-2">
                <span class='tool-icon-black xaction-xtooltip' tip-text='display records'><i class="bx bx-grid fs-6 pe-2"></i></span>
                <span class='tool-icon-black xaction-xtooltip' tip-text='display bar-chart'><i class='bx bx-bar-chart fs-6 pe-2'></i></span>
                <span class='tool-icon-black xaction-xtooltip' tip-text='download in csv format'><i class='bx bxs-download fs-6 pe-2'></i></span>
            </div>    
        </div>
        <div class="d-flex flex-column flex-fill  xcard grd ">
            <div class="d-flex">
                <div class="d-flex  px-2 py-2 xblack"><i class="bi bi-file-medical pe-2 fs-3"></i> <span class="base-title align-self-center">Resolved</span></div>
            </div>
            <div class="d-flex">
              <div class="flex-fill px-2 pb-2 xblack fs-4 xcresolved">435</div>
              <div class="px-2 pb-2 xgray fs-4"><span class="px-2">me</span><span class="xcresolveddme">0</span></div>
            </div>
            <div class="mt-auto d-flex justify-content-end px-2 pb-2">
                <span class='tool-icon-black xaction-xtooltip' tip-text='display records'><i class="bx bx-grid fs-6 pe-2"></i></span>
                <span class='tool-icon-black xaction-xtooltip' tip-text='display bar-chart'><i class='bx bx-bar-chart fs-6 pe-2'></i></span>
                <span class='tool-icon-black xaction-xtooltip' tip-text='download in csv format'><i class='bx bxs-download fs-6 pe-2'></i></span>
            </div>    
        </div>
    </div>
    <div class="row gx-0 mt-2">
        <div class="col-md-6 col-xl-4 xcard" >
            <div class="p-2 xbg-white" id="chartinfo" ></div>
        </div>
        <div class="col-md-6 col-xl-4 xcard">
            <div class="p-2" id="chartpassive"></div>
        </div>
        <div class="col-md-6 col-xl-4 xcard">
            <div class="p-2" id="chartresolved"></div>
        </div>
    </div>
</div>
<?php include './../resources/footer-resources.php'; ?>
<script>
  class XChart{
    stackedInfo(_chartId,_series=null,_months=null){
      var options = {
          series: [{
          name: 'Grievance',
          data: _series==null?[]:_series.Grievance
        }, {
          name: 'Unseen',
          data: _series==null?[]:_series.Unseen
        }, {
          name: 'Accepted',
          data: _series==null?[]:_series.Accepted
        }, {
          name: 'Resolved',
          data: _series==null?[]:_series.Resolved
        }],
          chart: {
          type: 'bar',
          height: 350,
          stacked: true,
          toolbar: {
            show: true
          },
          zoom: {
            enabled: true
          }
        },
        title: {
          text: 'Activities',
          align: 'left'
        },
        responsive: [{
          breakpoint: 480,
          options: {
            legend: {
              position: 'bottom',
              offsetX: -10,
              offsetY: 0
            }
          }
        }],
        
        plotOptions: {
          bar: {
            columnWidth:'18px',
            horizontal: false,
            borderRadius: 1,
            borderRadiusApplication: 'end', // 'around', 'end'
            borderRadiusWhenStacked: 'last', // 'all', 'last'
            dataLabels: {
                enabled: false,
                total: {
                    enabled: true,
                    style: {
                    fontSize: '10px',
                    fontWeight: 900
                    }
                },
                formatter: function(val, opt) {
                    console.log(opt.w.globals.labels[opt.dataPointIndex] + ":  " + val);
                    return opt.w.globals.labels[opt.dataPointIndex] + ":  " + val
                   
                },
            }
          },
          
        },
        xaxis: {
          type: 'month',
          categories: _months==null?[]:_months,
        },
        legend: {
          position: 'bottom',
          offsetY: 0
        },
        fill: {
          opacity: 1,
          colors: ['#ccc','#6fa6f8','#12f5bf','#787']
        },
        grid: {
            show: false,
        }
        };

        var chart = new ApexCharts(document.querySelector(_chartId), options);
        chart.render();
      }// stacked
      linePassive(_chartId,_unseen=null,_noremarks=null){
        var options = {
          series: [
          {
            name: "Unseen",
            data: _unseen==null?[]:_unseen
          },
          {
            name: "Last Remarks",
            data: _noremarks==null?[]:_noremarks
          }
        ],
          chart: {
          height: 350,
          type: 'line',
          dropShadow: {
            enabled: true,
            color: '#000',
            top: 4,
            left: 2,
            blur: 2,
            opacity: 0.15
          },
          zoom: {
            enabled: false
          },
          toolbar: {
            show: false
          }
        },
        colors: ['#77B6EA', '#ff5454'],
        dataLabels: {
          enabled: true,
        },
        stroke: {
          curve: 'smooth'
        },
        title: {
          text: 'Not inprogress',
          align: 'left'
        },
        grid: {
          show: false,
          borderColor: '#e7e7e7',
          row: {
            colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
            opacity: 0.5
          },
        },
        markers: {
          size: 1
        },
        xaxis: {
          categories: ['W0','W1', 'W2', 'W3', 'W4', 'W5', 'W6', 'W7'],
          title: {
            text: 'Weeks'
          }
        },
        yaxis: {
          title: {
            text: 'Grievance'
          },
          min: 5,
          max: 5000
        },
        legend: {
          position: 'top',
          horizontalAlign: 'right',
          floating: true,
          offsetY: -25,
          offsetX: -5
        },
        fill: { type:'solid'}
        };

        var chart = new ApexCharts(document.querySelector(_chartId), options);
        chart.render();
      }// line
      piepolarResolved(_chartId,_resolved=[]){
        
        var options = {
          series: _resolved,
          chart: {
          type: 'polarArea',
        },
        stroke: {
          colors: ['#fff']
        },
        title: {
          text: 'Resolving in days',
          align: 'left'
        },
        fill: {
          opacity: 0.8
        },
        legend: {
              show:false,
              position: ''
            },
        responsive: [{
          breakpoint: 480,
          options: {
            
          }
        }],
        tooltip: {
          custom: function({series, seriesIndex, dataPointIndex, w}) {
            
            return '<div class="arrow_box">' +
              '<span>'+"day("+(1+seriesIndex)*10+"), resolved:"+ series[seriesIndex] + '</span>' +
              '</div>'
          }
        }
        };

        var chart = new ApexCharts(document.querySelector(_chartId), options);
        chart.render();
      }//piepolarResolved
  }//class xchart

  const c=new XChart();
  function __lgrvcount(){
    const param={
            date:new Date().getTime(),
            token:___cookie("__sp__"),
          }
          __reqencasync(__SERVER__+"/api/grievance/count.php",param,
                (response)=>{
                  if(response.status==1){
                    __qs(".xcgrv").innerText=response.data.Grievance;
                    __qs(".xcunseen").innerText=response.data.Unseen;
                    __qs(".xcseen").innerText=response.data.Seen;
                    __qs(".xcaccepted").innerText=response.data.Accepted;
                    __qs(".xcresolved").innerText=response.data.Resolved;
                    __qs(".xcacceptedme").innerText=response.data.Accepted_me;
                    __qs(".xcresolveddme").innerText=response.data.Resolved_me;
                  }
                },
                (error)=>{
                }
          );
  }
  function __lgrvpassivecount(){
    const param={
            date:new Date().getTime(),
            token:___cookie("__sp__"),
          }
          __reqencasync(__SERVER__+"/api/grievance/unseen.count.php",param,
                (response)=>{
                  if(response.status==1){
                    c.linePassive("#chartpassive",response.data.unseen,response.data.remarks);
                    c.piepolarResolved("#chartresolved",response.data.resolved);
                  }
                },
                (error)=>{
                }
          );
  }
  function __lgrvcountmonths(){
    const param={
            date:new Date().getTime(),
            token:___cookie("__sp__"),
          }
          __reqencasync(__SERVER__+"/api/grievance/count.months.php",param,
                (response)=>{
                  if(response.status==1){
                    c.stackedInfo("#chartinfo",response.data,response.msg);
                  }
                },
                (error)=>{
                }
          );
  }
  function __init(){
    __lgrvcount();
    __lgrvpassivecount();
    __lgrvcountmonths();
  }
  window.onload=__init; 
</script>
<?php include './../resources/html-body-end.php';?>
