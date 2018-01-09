var save_method;
var jbase_url = mybaseurl();




$("#addfiles").on('click', function(event){
    event.preventDefault();
    addfileinputlayer();
});

function addfileinputlayer()
{
    var h='';
    h+='<div class="alert alert-danger alert-dismissible">';
    h+='<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>';
    h+='<strong> upload file </strong>';
    h+='<input type="file" name="multipleFiles[] multiple">';
    h+='</div>';

    $('div#UploadFileContainer').append(h);
}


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


    t = $("#actiongrid").DataTable({
        initComplete: function() {
            var api = this.api();
            $('#actiongrid_filter input')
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
                "url" : jbase_url+'fileuploadajaxtest/getlist/', 
                "type": "POST",                
                }),
        columnDefs: [
            { width: 80, targets: 2 }           
        ],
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
            {"data": "aFiles"},            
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




});

function create_data()
{
    save_method = 'add';
    $('#fCreateaction')[0].reset(); // reset form on modals
    $('.form-group').removeClass('has-error')
                    .removeClass('has-success');
    $('.text-danger').remove();
    $('.alert').remove();
    $('.help-block').empty(); // clear error string
    $('#modal_form').modal('show'); // show bootstrap modal
    $('.modal-title').text('New Action'); // Set Title to Bootstrap modal title
    $('#btnSave').text('save'); //change button text
    $('#btnSave').attr('disabled',false); //set button enable 

}

function debuging()
{
	var inp = $('input[name=multipleFiles]');
	var fto = inp[0].files[0];
	console.log(fto);
	$.ajax({
		url: jbase_url+"fileuploadajaxtest/simpen",
		type: 'POST',
		dataType: 'JSON',
		data:  $('#fCreateaction').serialize(),
		success:function(data) {
		console.log(data);}
	});	

}


function save_insaction()
{
    var url;
    url = jbase_url+"fileuploadajaxtest/save_create_act";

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