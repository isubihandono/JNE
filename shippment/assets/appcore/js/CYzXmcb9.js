var jbase_url = mybaseurl();

$(document).ready(function() 
{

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


    t = $("#sysgrplist").DataTable({
        initComplete: function() {
            var api = this.api();
            $('#sysgrplist_filter input')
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
                "url" : jbase_url+'grouplist/getlist', 
                "type": "POST",
                }),
        columns: [
            {
                "data": "id",
                "orderable": false
            },
            {"data": "name"},
            {"data": "description"},
            {
                "data": "action",
                "orderable" : false
            },
        ],
        order: [[1, 'asc']],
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


function create_grp()
{
    save_method = 'add';
    $('#fCreateGrp')[0].reset(); // reset form on modals
    $('.form-group').removeClass('has-error')
                    .removeClass('has-success');
    $('.text-danger').remove();
    $('.help-block').empty(); // clear error string
    $('#modal_form_creategrp').modal('show'); // show bootstrap modal
    $('.modal-title').text('Create Group'); // Set Title to Bootstrap modal title
    $('#btnSave').text('save'); //change button text
    $('#btnSave').attr('disabled',false); //set button enable     
}


function edit_grp(id)
{
    save_method = 'edit';
    $('#fEditGrp')[0].reset(); // reset form on modals
    $('.form-group').removeClass('has-error')
                    .removeClass('has-success');
    $('.text-danger').remove();
    $('.help-block').empty(); // clear error string
    $('#btnSave').text('save'); //change button text
    $('#btnSave').attr('disabled',false); //set button enable  

    //Ajax Load data from ajax
    $.ajax({
        url : jbase_url+"grouplist/getdetail",
        type: "POST",
        dataType: "JSON",
        data:{pID:id},
        success: function(data)
        {
            $('[name="pID"]').val(id);
            $('[name="txtgrpname"]').val(data.name);
            $('[name="txtgrpdesc"]').val(data.description);
            $('#modal_form_editgrp').modal('show'); // show bootstrap modal
            $('.modal-title').text('Edit Group'); // Set Title to Bootstrap modal title
        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            alert('Error get data from server');
        }
    });
}

function save_grp()
{

    $('#btnSave').text('saving...'); //change button text
    $('#btnSave').attr('disabled',true); //set button disable 
    var url;
    var amessages;
    var fserial;
 
    if(save_method == 'add') {
        url = jbase_url+"grouplist/create_action";
        amessages = "     Data has been created";
        fserial = $('#fCreateGrp').serialize();
    } else {
        url = jbase_url+"grouplist/edit_action";
        amessages = "     Data has been updated";
        fserial = $('#fEditGrp').serialize();
        console.log(fserial);
    }

    console.log(url);

    $.ajax({
        url : url,
        type: "POST",
        data: fserial,
        dataType: "JSON",
        success: function(data)
        {
 
            if(data.success) //if success close modal and reload ajax table
            {
                console.log(save_method);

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

                if(save_method == 'add'){                    
                    $('#modal_form_creategrp').modal('hide');
                }
                else
                {
                    $('#modal_form_editgrp').modal('hide');
                }
                reload_table();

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


function reload_table()
{
    $('#sysgrplist').DataTable().ajax.reload(null, false)
}