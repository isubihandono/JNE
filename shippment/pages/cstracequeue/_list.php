<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<style>
  td.highlight {
        font-weight: bold;
        color: red;
    }
}
</style>

    <!-- Main content -->
    <section class="content"> 
    <div class="box">
      <div class="box-header with-border">
        <h3 class="box-title">List of Shipment Case</h3>
        <div class="box-tools pull-right">
          <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
            <i class="fa fa-minus"></i></button>
          <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
            <i class="fa fa-times"></i></button>
        </div>
      </div>

      <div class="box-body">

      <div class="row" style="margin-bottom: 10px; padding-top:10px">
        <div class="col-md-12 text-center" style="width: 99%; padding-top: 10px;">
            <div id="the-message"></div>
        </div>

  			<div class="col-md-10">
          <form action="#" id="formsearchtraceque" class="form-inline" role="form">
            <input type="hidden" name="pargroup" id="pargroup" value="<?=$group->name;?>">
            <input type="hidden" name="parusr" id="parusr" value="<?=$user->username;?>">
            <div class="form-group">
                <label for="cmbuser">User</label>
                <?php
                  $attr = array();
                  $attr['class']='form-control select2';
                  if (!($group->id == '1') && !($group->id == '4'))
                  {
                      $attr['disabled']='TRUE';
                  } 
                  echo bw_dropdown2('cmbuser','vrolecs', 'username', 'first_name', NULL, $user->username,'-- Select User --',$attr);
                  //function bw_dropdown2($name,$table, $fld_id, $fld_desc, $where = NULL, $data_value, $null_value, $extra=null)
                ?>            
            </div>
            <button type="button" id="btn-filter" class="btn btn-primary">Refresh</button>

          </form>
        </div>

        <div class="col-md-2">
	        <div class="col-md-12 text-right" style="width: 99%;">
            <button type="button" onclick="create_data()" class=" btn btn-primary">Create</button>
<!-- 	          <?= anchor(site_url('buildings/excel'), ' Excel', 'class="btn btn-primary"'); ?>
	          <?= anchor(site_url('buildings/word'), ' Word', 'class="btn btn-primary"'); ?> -->
	        </div>
        </div>


      </div>

         <table class="table table-bordered table-striped" id="cstracequeuetable">
          <thead>
              <tr>
                <th width="2px">No</th>
              	<th>Connote</th>
              	<th>Date Claim</th>
              	<th>Days</th>
              	<th>Data Source</th>
              	<th>Name</th>
              	<th>Trigger From</th>
              	<th>Date Inbound</th>
              	<th>POD Status</th>
              	<th>Rec.Name</th>
              	<th>Origin</th>
              	<th>Services</th>
              	<th>Weight</th>
              	<th>Qty</th>
              	<th>Contents</th>
              	<th>Courier</th>
              	<th>HUB</th>
              	<th>CASE</th>
              	<th>Last Update</th>
              	<th>Member Of</th>
              </tr>
          </thead>      
         </table>
      </div>

      <div class="box-footer">
        Footer
      </div>
    </div>
    </section>
    <!-- /.content -->


<?php include('_fCreate.php');?>





