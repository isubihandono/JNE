var jbase_url = mybaseurl();
var save_method;

$(document).ready(function() 
{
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


    t = $("#viewtransmontable2").DataTable({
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
                "url" : jbase_url+'viewtransmon/getactionlist/', 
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

   // disable //
   $("#cmbdatasource").prop("disabled", true);
   $("#txttriggername").prop("disabled", true);
   $("#cmbtriggerfrom").prop("disabled", true);
   $("#cmbservice").prop("disabled", true);
   $("#cmbpodstat").prop("disabled", true);
   $("#cmbhub").prop("disabled", true);
   // end disable

function show_mdlfiles(iact)
{
    $.ajax({
        url: jbase_url+'viewtransmon/getactionfilelist',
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


function close_win()
{
    var mywindow = window.self;
    mywindow.opener = window.self;
    mywindow.close(); 
}
