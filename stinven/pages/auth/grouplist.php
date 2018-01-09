<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<style>
.pink {
  background-color: pink !important;
}
</style>

    <!-- Main content -->
    <section class="content"> 
    <div class="box">
      <div class="box-header with-border">
        <h3 class="box-title">List of System Group</h3>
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
            <button type="button" onclick="create_grp()" class=" btn btn-primary">Create Group</button>
	        </div>
        </div>


      </div>

      <div class="box-body">
         <table class="table table-bordered table-striped nowrap" id="sysgrplist"  cellspacing="0" width="100%">
          <thead>
              <tr>
                <th width="1%">No</th>
              	<th>Group Name</th>
                <th>Descriptions</th>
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




<div class="modal fade" id="modal_form_creategrp" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">
        <div class="modal-content">


            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">New System Group</h3>
            </div>

            <div class="modal-body">
                <form action="#" id="fCreateGrp">
                    <div class="form-group">
                      <label for="txtgrpname">Group Name</label>
                      <input type="text" class="form-control" id="txtgrpname" name="txtgrpname" placeholder="Group Name">
                    </div>

                    <div class="form-group">
                      <label for="txtgrpdesc">Group Descriptions</label>
                      <input type="text" class="form-control" id="txtgrpdesc" name="txtgrpdesc" placeholder="Group Descriptions">
                    </div>
                </form>
            </div>
                

            <div class="modal-footer">
                <button type="button" id="btnSave" onclick="save_grp()" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>




<div class="modal fade" id="modal_form_editgrp" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">
        <div class="modal-content">


            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">Edit System Group</h3>
            </div>

            <div class="modal-body">
                <form action="#" id="fEditGrp">
                    <input type="hidden" id="pID" name="pID">
                    <div class="form-group">
                      <label for="txtgrpname">Group Name</label>
                      <input type="text" class="form-control" id="txtgrpname" name="txtgrpname" placeholder="Group Name">
                    </div>

                    <div class="form-group">
                      <label for="txtgrpdesc">Group Descriptions</label>
                      <input type="text" class="form-control" id="txtgrpdesc" name="txtgrpdesc" placeholder="Group Descriptions">
                    </div>
                </form>
            </div>
                

            <div class="modal-footer">
                <button type="button" id="btnSave" onclick="save_grp()" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>





