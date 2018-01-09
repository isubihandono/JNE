var jbase_url = mybaseurl();

$(document).ready(function() 
{

    $(".select2").select2({
        selectOnClose: true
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


    t = $("#sysusrlist").DataTable({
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
                "url" : jbase_url+'userlist/getlist', 
                "type": "POST",
                }),
        columns: [
            {
                "data": "id",
                "orderable": false
            },
            {"data": "username"},
            {"data": "userflname"},
            {"data": "group_name"},
            {"data": "slocation"},
            {
                "class":"center",
                "data": "active",
                "render":function (data, type, row)
                {
                    if ( type === 'display' || type === 'filter' ) {
                        // Filtering and display get the rendered string
                        return data == 0 ? "Inactive" : "Active";
                    }
                    return data;
                }
            },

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


function create_usr()
{
    save_method = 'add';
    $('#fCreateUsr')[0].reset(); // reset form on modals
    $('[name=cmbgrp]').val('').trigger('change');
    $('[name=cmbloc]').val('').trigger('change');
    $('.form-group').removeClass('has-error')
                    .removeClass('has-success');
    $('.text-danger').remove();
    $('.help-block').empty(); // clear error string
    $('#modal_form_createusr').modal('show'); // show bootstrap modal
    $('.modal-title').text('Create User'); // Set Title to Bootstrap modal title
    $('#btnSave').text('save'); //change button text
    $('#btnSave').attr('disabled',false); //set button enable     
}


function edit_usr(id)
{
    save_method = 'edit';
    $('#fEditUsr')[0].reset(); // reset form on modals
    $('.form-group').removeClass('has-error')
                    .removeClass('has-success');
    $('.text-danger').remove();
    $('.help-block').empty(); // clear error string
    $('#btnSave').text('save'); //change button text
    $('#btnSave').attr('disabled',false); //set button enable  

    //Ajax Load data from ajax
    $.ajax({
        url : jbase_url+"userlist/getdetail",
        type: "POST",
        dataType: "JSON",
        data:{pID:id},
        success: function(data)
        {
            $('[name="pID"]').val(id);
            $('[name="txtusrid"]').val(data.username);
            $('[name="txtusrname"]').val(data.first_name);
            $('[name=cmbgrp]').val(data.group_id).trigger('change');
            $('[name=cmbloc]').val(data.iLoc).trigger('change');
            $('#modal_form_editusr').modal('show'); // show bootstrap modal
            $('.modal-title').text('Edit User'); // Set Title to Bootstrap modal title
        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            alert('Error get data from server');
        }
    });
}

function save_usr()
{

    $('#btnSave').text('saving...'); //change button text
    $('#btnSave').attr('disabled',true); //set button disable 
    var url;
    var amessages;
    var fserial;
 
    if(save_method == 'add') {
        url = jbase_url+"userlist/create_action";
        amessages = "     Data has been created";
        fserial = $('#fCreateUsr').serialize();
    } else {
        url = jbase_url+"userlist/edit_action";
        amessages = "     Data has been updated";
        fserial = $('#fEditUsr').serialize();
        console.log(fserial);
    }

    $.ajax({
        url : url,
        type: "POST",
        data: fserial,
        dataType: "JSON",
        success: function(data)
        {
 
            if(data.success) //if success close modal and reload ajax table
            {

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
                    $('#modal_form_createusr').modal('hide');
                }
                else
                {
                    $('#modal_form_editusr').modal('hide');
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


function reset_password(id)
{
    $.ajax({
        url : jbase_url+"userlist/getdetail",
        type: "POST",
        dataType: "JSON",
        data:{pID:id},

        success: function(data)
        {
            $('[name="iuserid"]').val(data.id);
            $('[name="susername"]').val(data.username);
            $('.idreset').text(data.username);
            $('#confirm-Reset').modal('show');
        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            alert('Error get data from server');
        }
    });
}



function res_save()
{
    //pas_res
    var amessages = "     Password has been reset";
    $.ajax({
        url : jbase_url+"userlist/pas_res",
        type: "POST",
        data: $('#formreset').serialize(),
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
                    
                $('#confirm-Reset').modal('hide');
            }
        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            alert('Error adding / update data');
            $('#btnSave').text('save'); //change button text
            $('#btnSave').attr('disabled',false); //set button enable 
 
        }

    });


    console.log('res_save');

}

function reload_table()
{
    $('#sysusrlist').DataTable().ajax.reload(null, false)
}