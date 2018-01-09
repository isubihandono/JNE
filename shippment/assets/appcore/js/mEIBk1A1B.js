var save_method;
var t, sqdate, susrd, vactid;
var jbase_url = mybaseurl();
var today = moment().format('dd/mm/yyyy');
var cur_date = new Date();



Dropzone.autoDiscover = false;
var myupload= new Dropzone("#mydropzone",
{
    url: jbase_url+'Cstracequeue/upload_file',
    maxFilesize: 20480,
    parallelUploads:20,
    method:'post',
    allowedFileExtensions : ['jpg','png','gif','wma','mp4','mp3','pdf','docx','xlsx','doc'],
    paramName:'userfile',
    addRemoveLinks:true,
    autoProcessQueue: false,
});

  myupload.on("error", function(file,response) {
    alert(response);
  });



$(document).ready(function() {

     $(".select2").select2({
        selectOnClose: true
     });

    if ($('#txtdateclaim').val()=='')
    {
        $('#txtdateclaim').val(formatDateDMY(cur_date));
    }


  // $('#cstraceqtxtdate').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' });
  
  $('#txtinbdate').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' });

  $('#txtdateclaim').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' });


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




    t = $("#cstracequeuetable").DataTable({
        initComplete: function() {
            var api = this.api();
            $('#cstracequeuetable_filter input')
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
                "url" : jbase_url+'cstracequeue/getlist/', 
                "type": "POST",
                "data": function (data)
                    {
                        // data.pdate = $('#cstraceqtxtdate').val();
                        data.puser = $('#cmbuser').val();
                    }                
                }),
        columnDefs: [
            { width: 80, targets: 2 }           
        ],
        columns: [
            {
                "data": "pID",
                "orderable": false,
                "searchable":false,
            },
            {
                "data": "sConnote",
                "searchable" : true,
                render:function(data,type,row){
                    return '<a href="#" onclick="window.open(\''+jbase_url+'cstracequeue/edit/'+data+'\',\'_blank\', \'width=800,height=600,scrollbars=yes,menubar=no,status=yes,resizable=yes,screenx=0,screeny=0\'); return false;" fullscreen="yes">'+data+'</a>';
                }
            },
            {
                "data": "dDate",
                "searchable":false,
            },
            {
                "data": "aging",
                "searchable": false,
            },
            {"data": "sSource"},
            {"data": "sName"},
            {"data": "sTrigger"},
            {"data": "dInbound"},
            {"data": "sRec"},
            {"data": "sRecName"},
            {"data": "sOrigin"},
            {"data": "sSrv"},
            {
                "data": "iWg",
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
            {"data": "sCr_Name"},
            {"data": "sLoc"},
            {
                "data": "iCase",
                "searchable":false
            },
            {"data": "sLastUpdate"},
            {"data": "sGroupName"},
        ],
        order: [[2, 'asc']],
        rowCallback: function(row, data, iDisplayIndex) {
            var info = this.fnPagingInfo();
            var page = info.iPage;
            var length = info.iLength;
            var index = page * length + (iDisplayIndex + 1);
            var $node = this.api().row(row).nodes().to$();
            $('td:eq(0)', row).html(index);



//            if (data.sGroupName != $('#pargroup').val())
            if (data.sGroupName != 'CS')

            { 
                $('td', row).css('background-color', '#ffcccc');
            }

            if ( data.aging > 2 ) {
                $('td', row).eq(2).addClass('highlight');
                $('td', row).eq(3).addClass('highlight');

            }



        }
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
    $('#cmbtriggerfrom').val(null).trigger('change');
    $('#cmbservice').val(null).trigger('change');
    $('#cmbpodstat').val(null).trigger('change');
    $('#cmbhub').val(null).trigger('change');
    getcmbcourier();
    $('#btnSave').text('save'); //change button text
    $('#btnSave').attr('disabled',false); //set button enable
    myupload.removeAllFiles(); 

}


function testupload()
{
    //console.log('aaaa');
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

                vactid = data.iactid;

                $('.form-group').removeClass('has-error')
                                .removeClass('has-success');
                $('.text-danger').remove();
                $('.alert-success').delay(300).show(10, function(){
                    $(this).delay(3000).hide(10, function(){
                        $(this).remove();
                    })
                });
                    
                $('#modal_form').modal('hide');
                myupload.processQueue();
                table_reload();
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


function table_reload()
{
    $('#cstracequeuetable').DataTable().ajax.reload(null, false);
}

$('#btn-filter').click(function(e){ //button filter event click
    e.preventDefault();
    table_reload();
});


myupload.on('sending', function(file, xhr, formData){
    formData.append('vactid', vactid);
});

function getcmbcourier()
{
    $.ajax(
    {
        url :jbase_url+'cstracequeue/getcmbcourier',
        type:'POST',
        data:{iLoc: $('#cmbhub').val()},
        success: function(data)
        {
            $("#divcourier").html(data);
                 $(".select2").select2({
                selectOnClose: true
                });
        }
    })
    
}

setInterval(table_reload, 10000 );