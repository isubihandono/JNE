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

   var t = $("#viewtransmontable").DataTable({
        dom: 'Bfrltip',
        buttons: [
        { "extend": 'excel', "text":'<span class="fa fa-fw fa-file-excel-o"></span>',"className": 'btn btn-default btn-xs'},
        { "text":'<span title="export all to excel">Export All</span>',"className": 'btn btn-default btn-xs',
            action:function ( e, dt, node, config ) {
                    var c=replaceDATE($('#mydaterange').val());
                    var ww = window.open(jbase_url+'viewtransmon/getexcel/'+c+'/'+$('#cmbstatus').val(), '_blank'); if(ww) ww.focus();

                }
        }
        ],
        initComplete: function() {
            var api = this.api();
            $('#viewtransmontable_filter input')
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
        lengthMenu: [[10, 25, 50, -1], ["10 rows", "25 rows", "50 rows", "All"]],
        processing: true,
        serverSide: true,
        responsive: true,
        scrollY:        "400px",
        scrollX:        true,
        scrollCollapse: true,
        scroller:       true,


        ajax:   ({
                "url" : jbase_url+'viewtransmon/getlist/', 
                "type": "POST",
                "data": function(Data){
                  Data.mydaterange = $('#mydaterange').val();
                  Data.cmbstatus = $('#cmbstatus').val();
                }
                }),
        columnDefs: [
            { width: 80, targets: 2 }           
        ],
        columns: [
            {
                "data": "pID",
                "orderable": false,
                "searchable": false,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                "data": "sConnote",
                "searchable": true
                ,
                render:function(data,type,row){
                    return '<a href="#" onclick="window.open(\''+jbase_url+'viewtransmon/view/'+data+'\',\'_blank\', \'width=800,height=600,scrollbars=yes,menubar=no,status=yes,resizable=yes,screenx=0,screeny=0\'); return false;" fullscreen="yes">'+data+'</a>';
                }

            },
            {
                "data": "dDate",
                "searchable": false
            },
            {
                "data": "aging",
                "searchable":false,
            },
            {
                "data": "sSource",
                "searchable":false
            },
            {"data": "sName"},
            {"data": "sTrigger"},
            {
                "data": "dInbound",
                "searchable":false
            },
            {"data": "sRec"},
            {"data": "sRecName"},
            {"data": "sOrigin"},
            {"data": "sSrv"},
            {   "data": "iWg",
                "searchable":false
            },
            {   
                "data": "iPcs",
                "searchable":false
            },
            {
                "data": "sContents",
                "searchable":false
            },
            {"data": "sCourier"},
            {"data": "sLoc"},
            {
                "data": "iCase",
                "searchable":false
            },
            {"data": "sLastUpdate"},
            {"data": "iGroup"},
            {"data": "sTrStat"},
            {
                "data": "dClosing",
                "searchable":false
            },            
            {"data": "sStatResp"},                        
        ],
        order: [[1, 'asc']]
    });
 });

function create_data()
{
    var divviewval = $('#pardiv').val();
    save_method = 'add';
    $('#fCreateShippment')[0].reset(); // reset form on modals
    $('.form-group').removeClass('has-error')
                    .removeClass('has-success');
    $('.text-danger').remove();
    $('.help-block').empty(); // clear error string
    $('#modal_form').modal('show'); // show bootstrap modal
    $('.modal-title').text('New Shippment Trace'); // Set Title to Bootstrap modal title
    $('#txtdateclaim').val(formatDateDMY(cur_date));
    $(".select2").val(null).trigger("change");
    $('#btnSave').text('save'); //change button text
    $('#btnSave').attr('disabled',false); //set button enable 

}

function save()
{
    $('#btnSave').text('saving...'); //change button text
    $('#btnSave').attr('disabled',true); //set button disable 
    var url;
    var amessages;
 
    if(save_method == 'add') {
        url = jbase_url+"cstracequeue/create_action";
        amessages = "     Data has been created";
    } else {
        url = jbase_url+"cstracequeue/edit_action";
        amessages = "     Data has been updated";
    }

    $.ajax({
        url : url,
        type: "POST",
        data: $('#fCreateShippment').serialize(),
        dataType: "JSON",
        success: function(data)
        {
 
            if(data.success) //if success close modal and reload ajax table
            {
                //alert('success');
                $('#the-message').append('<div class = "alert alert-success">' +
                    '<span class="glyphicon glyphicon-ok"></span>' +
                    amessages +
                    '</div>');

                $('.form-group').removeClass('has-error')
                                .removeClass('has-success');
                $('.text-danger').remove();
                $('.alert-success').delay(300).show(10, function(){
                    $(this).delay(3000).hide(10, function(){
                        $(this).remove();
                    })
                });
                    
                $('#modal_form').modal('hide');
                $('#cstracequeuetable').DataTable().ajax.reload(null, false);
            }
            else
            {
               $.each(data.message, function(key, value){
                    var element = $('#'+key);
                    element.closest('div.form-group')
                    .removeClass('has-error')
                    .addClass(value.length > 0 ? 'has-error' : '')
                    .find('.text-danger').remove();
                    element.after(value);
               });
                $('#btnSave').text('save'); //change button text
                $('#btnSave').attr('disabled',false); //set button enable 

            } 
        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            alert('Error adding / update data');
            $('#btnSave').text('save'); //change button text
            $('#btnSave').attr('disabled',false); //set button enable 
 
        }

    });
}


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



$('#btn-filter').click(function(e){
    e.preventDefault();
     $('#viewtransmontable').DataTable().ajax.reload(null, false);
});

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