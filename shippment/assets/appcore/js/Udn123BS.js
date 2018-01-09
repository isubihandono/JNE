var save_method;
var t, sqdate, susrd;
var jbase_url = mybaseurl();
var today = moment().format('dd/mm/yyyy');
var cur_date = new Date();

$(document).ready(function() {

     $(".select2").select2({
        selectOnClose: true
     });

  $('#cstraceqtxtdate').datepicker({
      	format	:'dd/mm/yyyy',
      autoclose: true
    });

 $('#txtdateclaim').datepicker({
        format  :'dd/mm/yyyy',
      autoclose: true
    });

 $('#txtinbdate').datepicker({
        format  :'dd/mm/yyyy',
      autoclose: true
    });

 $('#mydaterange').daterangepicker(
        {
        format: 'DD/MM/YYYY'
        });
$('#modal_form').on('shown.bs.modal', function () {
    $('#txtconnote').focus();
});

    $("#pills-tab").tab('show');

  $.fn.dataTableExt.oApi.fnPagingInfo = function(oSettings)
    {
        return {
            "iStart": oSettings._iDisplayStart,
            "iEnd": oSettings.fnDisplayEnd(),
            "iLength": oSettings._iDisplayLength,
            "iTotal": oSettings.fnRecordsTotal(),
            "iFilteredTotal": oSettings.fnRecordsDisplay(),
            "iPage": Math.ceil(oSettings._iDisplayStart / oSettings._iDisplayLength),
            "iTotalPages": Math.ceil(oSettings.fnRecordsDisplay() / oSettings._iDisplayLength)
        };
    };

   var t = $("#vlocperformtable").DataTable({
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: 'Bfrltip',
        buttons: [
        { "extend": 'excel', "text":'<span class="fa fa-fw fa-file-excel-o"></span>',"className": 'btn btn-default btn-xs' },
        { "text":'<span title="export all to excel">Export All</span>',"className": 'btn btn-default btn-xs',
            action:function ( e, dt, node, config ) {
                    var c=replaceDATE($('#mydaterange').val());
                    var ww = window.open(jbase_url+'vlocperform/getexcel/'+c, '_blank'); if(ww) ww.focus();

                }
        }
        ],
        initComplete: function() {
            var api = this.api();
            $('#vlocperformtable_filter input')
                    .off('.DT')
                    .on('keyup.DT', function(e) {
                        if (e.keyCode == 13) {
                            api.search(this.value).draw();
                }
            });
        },
        oLanguage: {
            sProcessing: "loading..."
        },
        processing: true,
        serverSide: true,
        responsive: true,
        scrollY:        "400px",
        scrollX:        true,
        scrollCollapse: true,
        scroller:       true,


        ajax:   ({
                "url" : jbase_url+'vlocperform/getlist/', 
                "type": "POST",
                "data": function(Data)
                {
                  Data.mydaterange = $('#mydaterange').val();
                }
                }),
        columns: [
            {
                "data": "iLoc",
                "orderable": false,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
              "data": "sLoc",
              render:function(data,type,row){
                return '<a href="#" title="View location '+data+'" onclick="view_detail(\''+row['iLoc']+'\',\''+data+'\')" data-toggle="tooltip">'+data+'</a>';
              }
            },
            {"data": "Opencase"},
            {"data": "InternalCase"},
            {"data": "ExternalCase"},
            {"data": "TotalByHub"},
        ],
        order: [[2, 'asc']]
    });
// view open case
   $("#topencase").DataTable({
        dom: 'Blfrtip',
        buttons: [
        { "extend": 'excel', "text":'<span class="fa fa-fw fa-file-excel-o"></span>',"className": 'btn btn-default btn-xs' },
        { "text":'<span title="export all to excel">Export All</span>',"className": 'btn btn-default btn-xs',
            action:function ( e, dt, node, config ) {
                    var c=replaceDATE($('#ffildaterange').val());
                    var ww = window.open(jbase_url+'vlocperform/getexcel2/'+c+'/'+$('#ffilloc').val(), '_blank'); if(ww) ww.focus();

                }
        }
        ],
        initComplete: function() {
            var api = this.api();
            $('#topencase_filter input')
                    .off('.DT')
                    .on('keyup.DT', function(e) {
                        if (e.keyCode == 13) {
                            api.search(this.value).draw();
                }
            });
        },
        oLanguage: {
            sProcessing: "loading..."
        },
        processing: true,
        serverSide: true,
        responsive: true,
        // scrollY:        "400px",
        // scrollX:        true,
        // scrollCollapse: true,
        // scroller:       true,


        ajax:   ({
                "url" : jbase_url+'vlocperform/getviewopencase/', 
                "type": "POST",
                "data": function(Data){
                  Data.ffildaterange=$('#ffildaterange').val();
                  Data.ffilloc=$('#ffilloc').val();
                }
                }),
        columns: [
            {
                "data": null,
                "orderable": false,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {"data": "sConnote"},
            {"data": "sCr_ID"},
            {"data": "sCr_Name"},
        ],
        order: [[2, 'asc']],
        rowCallback: function(row, data, iDisplayIndex) {
            var info = this.fnPagingInfo();
            var page = info.iPage;
            var length = info.iLength;
            var index = page * length + (iDisplayIndex + 1);
            var $node = this.api().row(row).nodes().to$();
            $('td:eq(0)', row).html(index);
        }
    });

// inconclusion
   $("#tinconclusion").DataTable({
        bFilter: false, 
        bInfo: false,
        oLanguage: {
            sProcessing: "loading..."
        },
        processing: true,
        serverSide: true,
        responsive: true,

        ajax:   ({
                "url" : jbase_url+'vlocperform/gettinconclusion/', 
                "type": "POST",
                "data": function(Data){
                  Data.ffildaterange=$('#ffildaterange').val();
                  Data.ffilloc=$('#ffilloc').val();
                  Data.ffilcategory=$('#ffilcategory').val();
                }
                }),
        columns: [
            {
                "data": "iStatResp",
                "orderable": false,
                "searchable": false
            },
            {"data": "sStatResp",
              "orderable":false,
              "searchable":false,
              render:function(data,type,row){
                return '<a href="#" onclick="view_conclusion(\''+row['iStatResp']+'\',\''+data+'\')" >'+data+'</a>';
              }
            },
            {"data": "countof",
              "searchable":false,
              "orderable":false
            },
        ],
        order: [[2, 'asc']],
        rowCallback: function(row, data, iDisplayIndex) {
            var info = this.fnPagingInfo();
            var page = info.iPage;
            var length = info.iLength;
            var index = page * length + (iDisplayIndex + 1);
            var $node = this.api().row(row).nodes().to$();
            $('td:eq(0)', row).html(index);
        }
    });
// internal problem
   $("#tinternal").DataTable({
        initComplete: function() {
            var api = this.api();
            $('#tinternal_filter input')
                    .off('.DT')
                    .on('keyup.DT', function(e) {
                        if (e.keyCode == 13) {
                            api.search(this.value).draw();
                }
            });
        },
        oLanguage: {
            sProcessing: "loading..."
        },
        processing: true,
        serverSide: true,
        responsive: true,
        ajax:   ({
                "url" : jbase_url+'vlocperform/gettinternal/', 
                "type": "POST",
                "data": function(Data){
                  Data.ffildaterange=$('#ffildaterange').val();
                  Data.ffilloc=$('#ffilloc').val();
                  // Data.ffilcategory=$('#ffilcategory').val();
                  Data.ffilproblem=$('#ffilproblem').val();
                }
                }),
        columns: [
            {
                "data": null,
                "orderable": false,
                "searchable":false
            },
            {"data": "sConnote"},
            {"data": "sCr_ID"},
            {"data": "sCr_Name"},
        ],
        order: [[2, 'asc']],
        rowCallback: function(row, data, iDisplayIndex) {
            var info = this.fnPagingInfo();
            var page = info.iPage;
            var length = info.iLength;
            var index = page * length + (iDisplayIndex + 1);
            var $node = this.api().row(row).nodes().to$();
            $('td:eq(0)', row).html(index);
        }
    });
// exconclusion
   $("#texconclusion").DataTable({
        bFilter: false, 
        bInfo: false,
        oLanguage: {
            sProcessing: "loading..."
        },
        processing: true,
        serverSide: true,
        responsive: true,
        ajax:   ({
                "url" : jbase_url+'vlocperform/gettinconclusion/', 
                "type": "POST",
                "data": function(Data){
                  Data.ffildaterange=$('#ffildaterange').val();
                  Data.ffilloc=$('#ffilloc').val();
                  Data.ffilcategory=$('#ffilcategory').val();
                }
                }),
        columns: [
            {
                "data": "iStatResp",
                "orderable": false,
                "searchable":false
            },
            {
              "data": "sStatResp",
                "orderable": false,
                "searchable":false,
              render:function(data,type,row){
                return '<a href="#" onclick="view_conclusion(\''+row['iStatResp']+'\',\''+data+'\')" >'+data+'</a>';
              }
            },
            {"data": "countof",
                "orderable": false,
                "searchable":false
                },
        ],
        order: [[2, 'asc']],
        rowCallback: function(row, data, iDisplayIndex) {
            var info = this.fnPagingInfo();
            var page = info.iPage;
            var length = info.iLength;
            var index = page * length + (iDisplayIndex + 1);
            var $node = this.api().row(row).nodes().to$();
            $('td:eq(0)', row).html(index);
        }
    });
// external problem
   $("#texternal").DataTable({
        initComplete: function() {
            var api = this.api();
            $('#texternal_filter input')
                    .off('.DT')
                    .on('keyup.DT', function(e) {
                        if (e.keyCode == 13) {
                            api.search(this.value).draw();
                }
            });
        },
        oLanguage: {
            sProcessing: "loading..."
        },
        processing: true,
        serverSide: true,
        responsive: true,

        ajax:   ({
                "url" : jbase_url+'vlocperform/gettinternal/', 
                "type": "POST",
                "data": function(Data){
                  Data.ffildaterange=$('#ffildaterange').val();
                  Data.ffilloc=$('#ffilloc').val();
                  Data.ffilproblem=$('#ffilproblem').val();
                }
                }),
        columns: [
            {
                "data": null,
                "orderable": false,
                "searchable":false
            },
            {"data": "sConnote"},
            {"data": "sCr_ID"},
            {"data": "sCr_Name"},
        ],
        order: [[2, 'asc']],
        rowCallback: function(row, data, iDisplayIndex) {
            var info = this.fnPagingInfo();
            var page = info.iPage;
            var length = info.iLength;
            var index = page * length + (iDisplayIndex + 1);
            var $node = this.api().row(row).nodes().to$();
            $('td:eq(0)', row).html(index);
        }
    });
   $('.dt-buttons a.dt-button div').addClass('btn');
 });



function formatDateYMD(date) {
    var d = new Date(date),
        month = '' + (d.getMonth() + 1),
        day = '' + d.getDate(),
        year = d.getFullYear();

    if (month.length < 2) month = '0' + month;
    if (day.length < 2) day = '0' + day;

    return [year, month, day].join('-');
}


function formatDateDMY(date) {
    var d = new Date(date),
        month = '' + (d.getMonth() + 1),
        day = '' + d.getDate(),
        year = d.getFullYear();

    if (month.length < 2) month = '0' + month;
    if (day.length < 2) day = '0' + day;

    return [day, month, year].join('/');
}



$('#btn-filter').click(function(e){ //button filter event click
    e.preventDefault();
     $('#vlocperformtable').DataTable().ajax.reload(null, false);
});

function view_detail(id,param){
  var myDATE=$('#mydaterange').val();
  if(myDATE !== ''){
    $('#txtfildaterange').prop('disabled',false); // enable file
    $('#txtfilloc').prop('disabled',false); // enable file
    $('#ffilviewdetail')[0].reset();
    // reset field
    $('#ffilcategory').val('');
    $('#ffilproblem').val('');
    $('#inpreview').val('');
    $('#expreview').val('');
    $('#ffilloc').val('');
    // hidden file
    $('#ffilloc').val(id);
    $('#ffildaterange').val($('#mydaterange').val());
    // enable and get value file
    $('#txtfildaterange').prop('disabled',false); // enable file
    $('#txtfildaterange').val($('#mydaterange').val());
    $('#txtfilloc').prop('disabled',false); // enable file
    $('#txtfilloc').val(param);
    // disable file
    $('#txtfildaterange').prop('disabled',true);
    $('#txtfilloc').prop('disabled',true);
    $('.modal-title').text('Performance');
    $('#tinternal').DataTable().ajax.reload(null, false);
    $('#texternal').DataTable().ajax.reload(null, false);
    $('#topencase').DataTable().ajax.reload(null, false);
    $('#tinconclusion').DataTable().ajax.reload(null, false);
    $('#texconclusion').DataTable().ajax.reload(null, false);
    $('#modal_view_detail').modal('show');
  }
  else{
    $('.modal-title').text('Messages');
    $('.modal-messages-text').text('Periode cannot be empty');
    $('#modal-messages').modal('show');
    return false;
  }
}

function view_conclusion(param, naming){
  $('#ffilproblem').val(param);
  var MYcondition=$('#ffilcategory').val();
  if(MYcondition === '1'){
    $('#inpreview').prop('disabled',false);
    $('#inpreview').val(naming);
    $('#inpreview').prop('disabled',true);
    $('#tinternal').DataTable().ajax.reload(null, false);
  }
  else if(MYcondition === '0'){
    $('#expreview').prop('disabled',false);
    $('#expreview').val(naming);
    $('#expreview').prop('disabled',true);
    $('#texternal').DataTable().ajax.reload(null, false);
  }
}

function reload_view_opencase(){
  $('#topencase').DataTable().ajax.reload(null, false);
}

function reload_view_tinconclusion(param){
  $('#ffilcategory').val(param);
  $('#ffilproblem').val('');
  $('#inpreview').val('');
  $('#expreview').val('');
  if(param === '1'){
    $('#inpreview').prop('disabled',true);
    $('#tinconclusion').DataTable().ajax.reload(null, false);
    $('#tinternal').DataTable().ajax.reload(null, false);
  }
  else if(param === '0'){
    $('#expreview').prop('disabled',true);
    $('#texconclusion').DataTable().ajax.reload(null, false);
    $('#texternal').DataTable().ajax.reload(null, false);
  }
}

function replaceDATE(param){
    var str = param;
    var res = str.replace("-", "AND");
    var res2 = res.replace("/","-");
    for(i=0; i<4; i++){
        var res2 = res2.replace(" ","");
        var res2 = res2.replace("/","-");
    }
    return res2;
}