var save_method;
var t, sqdate, susrd;
var jbase_url = mybaseurl();
var today = moment().format('dd/mm/yyyy');
var cur_date = new Date();

$(document).ready(function() {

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


    t = $("#oprtracequeuetable").DataTable({
        initComplete: function() {
            var api = this.api();
            $('#oprtracequeuetable_filter input')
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
                "url" : jbase_url+'oprtracequeue/getlist/', 
                "type": "POST",
                "data": function (data)
                    {
                        data.phub = $('#cmbhub').val();
                    }                
                }),
        columnDefs: [
            { width: 90, targets: 2 }           
        ],
        columns: [
            {
                "data": "pID",
                "orderable": false,
                "searchable":false
            },
            {
                "data": "sConnote",
                render:function(data,type,row){
                    return '<a href="#" onclick="window.open(\''+jbase_url+'oprtracequeue/edit/'+data+'\',\'_blank\', \'width=800,height=600,scrollbars=yes,menubar=no,status=yes,resizable=yes,screenx=0,screeny=0\'); return false;" fullscreen="yes">'+data+'</a>';
                }
            },
            {
                "data": "dDate",
                "searchable":false
            },
            {
                "data": "aging",
                "searchable":false
            },
            {
                "data": "sSource"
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
            {"data": "sCourier"},
            {"data": "sLoc"},
            {
                "data": "iCase",
                "searchable":false
            },
            {"data": "sLastUpdate"},
            {"data": "iGroup"},
        ],
        order: [[2, 'asc']],
        rowCallback: function(row, data, iDisplayIndex) {
            var info = this.fnPagingInfo();
            var page = info.iPage;
            var length = info.iLength;
            var index = page * length + (iDisplayIndex + 1);
            var $node = this.api().row(row).nodes().to$();
            $('td:eq(0)', row).html(index);

            // if (data.iGroup != $('#pargroup').val())
            if (data.iGroup != 'OPR')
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


function table_reload()
{
    $('#oprtracequeuetable').DataTable().ajax.reload(null, false);
}


$('#btn-filter').click(function(e){ //button filter event click
    e.preventDefault();
    table_reload();
});


setInterval(table_reload, 10000 );
