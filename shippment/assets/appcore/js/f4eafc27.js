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


    t = $("#syscourierlist").DataTable({
        initComplete: function() {
            var api = this.api();
            $('#syscourierlist_filter input')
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
                "url" : jbase_url+'couriers/getlist', 
                "type": "POST",
                }),
        columns: [
            {
                "data": "pID",
                "orderable": false
            },
            {"data": "sCr_ID"},
            {"data": "sCr_Name"},
            {"data": "sLoc"},
            {
                "class":"center",
                "data": "iAct",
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


function create_courier()
{
    save_method = 'add';
    $('#fCourier')[0].reset(); // reset form on modals
    $('#txtcourierid').prop('disabled', false);  
    $('#cmbactive').val('1').trigger('change');
    $('#cmbloc').val('').trigger('change');
    $('#pID').val('');
    $('.form-group').removeClass('has-error')
                    .removeClass('has-success');
    $('.text-danger').remove();
    $('.help-block').empty(); // clear error string
    $('.modal-title').text('Create Courier'); // Set Title to Bootstrap modal title
    $('#modal_form_courier').modal('show'); // show bootstrap modal
    $('#btnSave').text('save'); //change button text
    $('#btnSave').prop('disabled',false); //set button enable     
}


function edit_courier(id)
{
    save_method = 'edit';
    $('#fCourier')[0].reset(); // reset form on modals
    $('.form-group').removeClass('has-error')
                    .removeClass('has-success');
    $('.text-danger').remove();
    $('.help-block').empty(); // clear error string

    //Ajax Load data from ajax
    $.ajax({
        url : jbase_url+"couriers/getdetail",
        type: "POST",
        dataType: "JSON",
        data:{pID:id},
        success: function(data)
        {
            $('#txtcourierid').val(data.sCr_ID);
            $('#txtcouriername').val(data.sCr_Name);            
            $('#cmbloc').val(data.iLoc).trigger('change');
            $('#cmbactive').val(data.iAct).trigger('change');
            $('#pID').val(id);
            $('#btnSave').text('update'); //change button text
            $('#btnSave').prop('disabled',false); //set button enable
            $('#txtcourierid').prop('disabled', true);  
            $('.modal-title').text('Edit Courier'); // Set Title to Bootstrap modal title
            $('#modal_form_courier').modal('show'); // show bootstrap modal
        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            alert('Error get data from server');
        }
    });
}

function save_courier()
{

    $('#btnSave').text('saving...'); //change button text
    $('#btnSave').prop('disabled',true); //set button disable 
    var aurl;
    var amessages;
 
    if(save_method == 'add') {
        aurl = jbase_url+"couriers/create_action";
        amessages = "     Data has been created";
    } else if(save_method == 'edit') {
        aurl = jbase_url+"couriers/edit_action";
        amessages = "     Data has been updated";
    }

    $.ajax({
        url : aurl,
        type: "POST",
        data: $('#fCourier').serialize(),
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

                $('#modal_form_courier').modal('hide');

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
                if(save_method == 'add') //change button text 
                {
                    $('#btnSave').text('save');
                }
                else
                {
                    $('#btnSave').text('update');
                }
                $('#btnSave').prop('disabled',false); //set button enable 
            } 
        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            alert('Error adding / update data');
            if(save_method == 'add') //change button text 
            {
                $('#btnSave').text('save');
            }
            else
            {
                $('#btnSave').text('update');
            }
            $('#btnSave').prop('disabled',false); //set button enable  
        }

    });
}


// selesai
function reload_table()
{
    $('#syscourierlist').DataTable().ajax.reload(null, false)
}