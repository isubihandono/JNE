var jbase_url = mybaseurl();
var save_method;
var vactid;



Dropzone.autoDiscover = false;
var myupload= new Dropzone("#myeddropzone",
{
    url: jbase_url+'cstracequeue/upload_file',
    maxFilesize: 20480,
    parallelUploads:10,
    method:'post',
    allowedFileExtensions : ['jpg','png','gif','wma','mp4','mp3','pdf','docx','xlsx','doc'],
    paramName:'userfile',
    addRemoveLinks:true,
    autoProcessQueue: false,
});


$(document).ready(function() 
{
$('input[type="checkbox"].MYcheckbox, input[type="radio"].MYradio').iCheck({
      checkboxClass: 'icheckbox_flat-green',
      radioClass   : 'iradio_flat-green'
    })

    $(".select2").select2({
        selectOnClose: true
    });

  $('#cstraceqtxtdate').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' });
  
  $('#txtinbdate').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' });

  $('#txtdateclaim').inputmask('dd/mm/yyyy', { 'placeholder': 'dd/mm/yyyy' });


  $('#cstraceqtxtdate').datepicker({
        format  :'dd/mm/yyyy',
      autoclose: true
    });

 $('#txtdateclaim').datepicker({
        format  :'dd/mm/yyyy',
      autoclose: true
    })

 $('#txtinbdate').datepicker({
        format  :'dd/mm/yyyy',
      autoclose: true
    })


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


    t = $("#cstraceshpinstruction").DataTable({
        initComplete: function() {
            var api = this.api();
            $('#cstraceshpinstruction_filter input')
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
        scrollY:        200,
        scrollX:        true,
        scrollCollapse: true,
        scroller:       true,

        ajax:   ({
                "url" : jbase_url+'cstracequeue/getactionlist/', 
                "type": "POST",
                "data": function (data)
                    {
                        data.pConnote = $('#txtconnote').val();
                    }                
                }),
        columns: [
            {
                "data": "iActionID",
                "orderable": false
            },
            {"data": "sAction"},
            {"data": "dAction"},
            {"data": "sUser"},
            {"data": "iGroup"},
            {"data": "iHub"},
            {
                "data": "files",
                "orderable": false
            }
        ],
        order: [[2, 'desc']],
        rowCallback: function(row, data, iDisplayIndex) {
            var info = this.fnPagingInfo();
            var page = info.iPage;
            var length = info.iLength;
            var index = page * length + (iDisplayIndex + 1);
            var $node = this.api().row(row).nodes().to$();
            $('td:eq(0)', row).html(index);
        }
    });




});


$('.MYradio').on('ifClicked', function(event){
  var param=$(this).val();
  console.log(param);
    if(param !== ''){
        $.ajax({
            url:jbase_url+'cstracequeue/getyourproblem',
            type:"POST",
            dataType:"html",
            data:{param:param},
            success:function(data){
                // $('#cmb_problem').empty();
                // for(index=0; index < data.iStatResp; ++index){
                //     console.log(data.iStatResp);
                //     $('#cmb_problem').append('<option value="'+data.iStatResp+'">'+data.sStatResp+'</option>');
                // }
                // $( "li" ).each(function() {
                //     $( this ).addClass( "foo" );
                // });
                $('#divproblem').empty();
                $('#divproblem').html(data);
                $("#divproblem .select2").select2({selectOnClose: true});
                // console.log(data);
            },error: function (jqXHR, textStatus, errorThrown){
            alert('Error adding / update data'); 
            }
        })
    }
});

function save_detail()
{
    var url;
    url = jbase_url+"cstracequeue/edit_action";

    $.ajax({
        url : url,
        type: "POST",
        data: $('#fEditShippment').serialize(),
        dataType: "JSON",
        success: function(data)
        {
 
            if(data.success) //if success close modal and reload ajax table
            {
                // $('#cstracequeuetable').DataTable().ajax.reload(null, false);
                close_win();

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
            } 
        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            alert('Error adding / update data'); 
        }

    });
}


function create_action()
{
    $('#fCreateaction')[0].reset(); // reset form on modals
    $('.form-group').removeClass('has-error')
                    .removeClass('has-success');
    $('.text-danger').remove();
    $('.text-danger').remove();
    $('.help-block').empty(); // clear error string
    $('#modal_form').modal('show'); // show bootstrap modal
    $('.modal-title').text('Create Action'); // Set Title to Bootstrap modal title
    $('#txtactconnote').val($('#txtconnote').val());
    myupload.removeAllFiles(); 
    $('#btnSave').text('save'); //change button text
    $('#btnSave').attr('disabled',false); //set button enable 
}

function close_win()
{
    var mywindow = window.self;
    mywindow.opener = window.self;
    mywindow.close(); 
}

function save_insaction()
{
    var url;
    url = jbase_url+"cstracequeue/save_create_act";

    $.ajax({
        url : url,
        type: "POST",
        data: $('#fCreateaction').serialize(),
        dataType: "JSON",
        success: function(data)
        {
 
            if(data.success) //if success close modal and reload ajax table
            {
                //alert('success');
                $('.form-group').removeClass('has-error')
                                .removeClass('has-success');
                $('.text-danger').remove();
                vactid = data.iactid;                    
                myupload.processQueue();
                $('#modal_form').modal('hide');
                $('#cstraceshpinstruction').DataTable().ajax.reload(null, false);            }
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
            } 
        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            alert('Error adding / update data'); 
        }

    });
}

function show_mdlfiles(iact)
{
    $.ajax({
        url: jbase_url+'cstracequeue/getactionfilelist',
        type: 'POST',
        data: {
            iact:iact
        },
    })
    .done(function(respond) {
        $(".imagescontents").html(respond);
    });

    $('#modal_files').modal('show'); // show bootstrap modal
    $('.modal-title').text('Files of Action'); // Set Title to Bootstrap modal title
}


myupload.on('sending', function(file, xhr, formData){
    formData.append('vactid', vactid);
});




function close_case()
{
    $('#fClosingCase')[0].reset(); // reset form on modals
    $('.form-group').removeClass('has-error')
                    .removeClass('has-success');
    $('.text-danger').remove();
    $('.text-danger').remove();
    $('.help-block').empty(); // clear error string
    $('#txtconnoteclose').val($('#txtconnote').val());
    $('#mf_ClosingCase').modal('show'); // show bootstrap modal
    $('.modal-title').text('Closing Case'); // Set Title to Bootstrap modal title
    // $("#cmb_problem").val(null).trigger("change");
    $('#btnSave').text('save'); //change button text
    $('#btnSave').attr('disabled',false); //set button enable 
}


function svclosing_case()
{

    $.ajax({
        url : jbase_url+'cstracequeue/svclosing_case',
        type: "POST",
        data: $('#fClosingCase').serialize(),
        dataType: "JSON",
        success: function(data)
        {
 
            if(data.success) //if success close modal and reload ajax table
            {
                //alert('success');
                $('.form-group').removeClass('has-error')
                                .removeClass('has-success');
                $('.text-danger').remove();
                $('#mf_ClosingCase').modal('hide');
                // $('#btnSavedetail').attr('disabled',true);
                // $('#btnCloseCase').attr('disabled',true);
                // $('#btnCreateAction').attr('disabled',true);
                $('#cstracequeuetable').DataTable().ajax.reload(null, false);
                close_win();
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
            } 
        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            alert('Error adding / update data'); 
        }

    });

}