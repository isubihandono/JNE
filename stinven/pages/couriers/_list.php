<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>


    <!-- Main content -->
    <section class="content"> 
    <div class="box">
      <div class="box-header with-border">
        <h3 class="box-title">List of Courier</h3>
        <div class="box-tools pull-right">
          <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
            <i class="fa fa-minus"></i></button>
          <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
            <i class="fa fa-times"></i></button>
        </div>
      </div>

      <div class="row" style="margin-bottom: 10px padding-top:10px">
        <div class="col-md-12 text-center" style="width: 99%; padding-top: 10px;">
            <div id="the-message"></div>
        </div>
        <div class="col-md-7">

        </div>

        <div class="col-md-5">
          <div class="col-md-12 text-right" style="width: 99%; padding-top: 10px;">
            <button type="button" onclick="create_courier()" class=" btn btn-primary">Create Courier</button>
          </div>
        </div>


      </div>

      <div class="box-body">
         <table class="table table-bordered table-striped" id="syscourierlist">
          <thead>
              <tr>
                <th width="1%">No#</th>
                <th>Courier ID</th>
                <th>Courier Name</th>
                <th>Location</th>
                <th>Status</th>                
                <th>Action</th>
              </tr>
          </thead>      
         </table>
      </div>

      <div class="box-footer">
      </div>
    </div>
    </section>
    <!-- /.content -->

<?php include('_form.php');?>