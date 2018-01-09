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
        <div class="col-md-12" style="width: 99%; padding-top: 10px;">
            <div id="the-message"></div>
        </div>

  			<div class="col-md-12">
          <form action="#" name="myformku" id="myformku" class="form-inline" role="form">
            <div class="col-md-4">
              <div class="form-group">
                <label for="mydaterange" style="margin-right: 10px; ">Periode</label>
                <input type="text" name="mydaterange" class="form-control pull-right" id="mydaterange" onkeypress="return false;"  required="required" />
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label for="cmbstatus">Status</label>
                <?= //bw_dropdown('cmbstatus','tracestat', 'iTrStat', 'sTrStat', NULL, Null,'-- All --');
                bw_dropdown2('cmbstatus','tracestat', 'iTrStat', 'sTrStat', NULL, 'iTrStat', '-- All --', array('class'=>'form-control select2'));
                ?>
                <button type="button" id="btn-filter" class="btn btn-primary">GET</button>
              </div>
            </div>
          </form>
        </div>
      </div>
        <div id="exbutton" style="position: relative !important;text-align: right;">
          <div class="exbutton">
            
          </div>
        </div>
         <table class="table table-bordered table-striped" id="viewtransmontable">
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
                <th>Status</th>
                <th>Closing Date</th>                
                <th>Problem</th>
              </tr>
          </thead>      
         </table>
      </div>

      <div class="box-footer">
        <div id="testings"></div>
      </div>
    </div>
    </section>
    <!-- /.content -->

<!-- cstracequeuetable -->




