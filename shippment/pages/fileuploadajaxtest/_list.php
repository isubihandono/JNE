<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>


<!-- Main content -->
    <section class="content"> 
    <div class="box">
      <div class="box-header with-border">
        <h3 class="box-title">List of Actions</h3>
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

        <div class="col-md-2">
	        <div class="col-md-12 text-left">
            	<button type="button" onclick="create_data()" class=" btn btn-primary">Create</button>
            	<!-- <button type="button" data-toggle="modal" data-target="#modal_form">Create</button> -->
	        </div>
        </div>
      </div>


      <table class="table table-bordered table-striped" id="actiongrid">
          <thead>
              <tr>
 				<th width="2px">No</th>
              	<th width="45%">Instructions / Actions</th>
              	<th>Date Time</th>
              	<th>Users</th>
              	<th>Group Member</th>
              	<th>Station</th>
              	<th>Files</th>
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




    <div class="modal fade bd-example-modal-lg" id="modal_form" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">


            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">Create Actions</h3>
            </div>

            <div class="modal-body">
                <!-- <form action="fileuploadajaxtest/simpen" type="POST" id="fCreateaction" class="form-vertical" enctype="multipart/form-data" accept-charset="utf-8"> -->
                	<form action="fileuploadajaxtest/simpen" id="fCreateaction" class="form-vertical" enctype="multipart/form-data" method="post" accept-charset="utf-8">                	
                    <div class="container-fluid">
                        <div class="form-group">
                        	<input type="hidden" name="txtactconnote" id="txtactconnote">
                            <div class="form-group col-md-12">
                              <label for="txtinstruction" class="col-form-label">Instructions</label>                              
                              <textarea class="form-control" rows="5" id="txtinstruction" name="txtinstruction" placeholder="Instructions"></textarea>
                            </div>                        
                        </div>
                    </div>

                    <div class="row" style="margin=:0px; padding=20px 0px; padding-bottom: 10px;">
                      <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <button type="button" class="btn btn-danger" id="addfiles">Add Files</button>
                      </div>
                    </div>


                    <div class="row" style="margin=:0px; padding=20px 0px;">
                      <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div id="UploadFileContainer"></div>
                      </div>
                    </div>

<!-- 					<button type="submit"  name="submit"  id="submit" value="Submit" class="btn btn-primary">Save</button>
 					<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
 -->
                </form>



            </div>
                

            <div class="modal-footer">
<!--                 <button type="button" id="btnSave" onclick="save_insaction()" class="btn btn-primary">Save</button>
 -->                <button type="button" id="btnSave" onclick="debuging()" class="btn btn-primary">Save</button>
 					<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>