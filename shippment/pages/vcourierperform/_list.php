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
        <h3 class="box-title">List of Courier Performance</h3>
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

  			<div class="col-md-12" style="text-align: left;">
          <form action="#" name="myformku" id="myformku" class="form-inline" role="form">
            <div class="col-md-3">
              <div class="form-group">
                <label for="mydaterange" style="margin-right: 10px; ">Periode</label>
                <input type="text" name="mydaterange" class="form-control pull-right" id="mydaterange" onkeypress="return false;"  required="required" />
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label for="myloc">Location</label>
                <?=bw_dropdown2('myloc','toloc', 'iLoc', 'sLoc', NULL, 'sLoc', '-- Select All --', array('class'=>'form-control select2'));?>
              </div>
            </div>
          </form>
          <button type="button" id="btn-filter" class="btn btn-primary">GET</button>
        </div>
      </div>
        <div id="exbutton" style="position: relative !important;text-align: right;">
          <div class="exbutton">
            
          </div>
        </div>
         <table class="table table-bordered table-striped" id="vcouperformtable">
          <thead>
              <tr>
                <th width="2px" rowspan="2">No#</th>
              	<th colspan="2">Courier</th>
              	<th rowspan="2">Open Case</th>
              	<th colspan="2">Problem</th>
              	<th rowspan="2">Total</th>
              </tr>
              <tr>
                <th>Courier ID</th>
                <th>Courier Name</th>
                <th>Internal</th>
                <th>External</th>
              </tr>
          </thead>      
         </table>
      </div>

      <div class="box-footer">
        <div id="testings"></div>
      </div>
    </div>
    <?php 
    include_once('_view_detail.php'); 
    include_once('_messages.php');
    ?>
    </section>
    <!-- /.content -->

<!-- cstracequeuetable -->




