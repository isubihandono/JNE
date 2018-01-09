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
        <h3 class="box-title">List of Users</h3>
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
            <button type="button" onclick="create_usr()" class=" btn btn-primary">Create User</button>
	        </div>
        </div>

      </div>

      <div class="box-body">
         <table class="table table-bordered table-striped nowrap" id="sysusrlist" cellspacing="0" width="100%">
          <thead>
              <tr>
                <th width="1%">No</th>
              	<th>User ID</th>
                <th>User Name</th>
                <th>Group</th>
                <th>Location</th>
                <th>Is Active</th>                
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




<div class="modal fade" id="modal_form_createusr" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">
        <div class="modal-content">


            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">New User</h3>
            </div>

            <div class="modal-body">
                <form action="#" id="fCreateUsr">
                    <div class="form-group">
                      <label for="txtusrid">User ID</label>
                      <input type="text" class="form-control" id="txtusrid" name="txtusrid" placeholder="User ID">
                    </div>

                    <div class="form-group">
                      <label for="txtusrname">User Name</label>
                      <input type="text" class="form-control" id="txtusrname" name="txtusrname" placeholder="User Name">
                    </div>

                    <div class="form-group">
                      <label for="cmbgrp">Group</label>
                      <?= bw_dropdown('cmbgrp','groups', 'id', 'name', NULL, NULL,'-- Select Group --');?>
                    </div>

                    <div class="form-group">
                      <label for="cmbloc">Working Location</label>
                      <?= bw_dropdown('cmbloc','toloc', 'iLoc', 'sLoc', NULL, NULL,'-- Select Working Location --');?>
                    </div>
                </form>
            </div>
                

            <div class="modal-footer">
                <button type="button" id="btnSave" onclick="save_usr()" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>




<div class="modal fade" id="modal_form_editusr" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">
        <div class="modal-content">


            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">Edit User</h3>
            </div>

            <div class="modal-body">
                <form action="#" id="fEditUsr">
                    <input type="hidden" id="pID" name="pID">
                    <div class="form-group">
                      <label for="txtusrid">User ID</label>
                      <input type="text" class="form-control" id="txtusrid" name="txtusrid" placeholder="User ID">
                    </div>

                    <div class="form-group">
                      <label for="txtusrname">User Name</label>
                      <input type="text" class="form-control" id="txtusrname" name="txtusrname" placeholder="User Name">
                    </div>

                    <div class="form-group">
                      <label for="cmbgrp">Group</label>
                      <?= bw_dropdown('cmbgrp','groups', 'id', 'name', NULL, NULL,'-- Select Group --');?>
                    </div>

                    <div class="form-group">
                      <label for="cmbloc">Working Location</label>
                        <?= bw_dropdown('cmbloc','toloc', 'iLoc', 'sLoc', NULL, NULL,'-- Select Working Location --');?>
                    </div>
                </form>
            </div>
                

            <div class="modal-footer">
                <button type="button" id="btnSave" onclick="save_usr()" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>



<div class="modal fade" id="confirm-Reset" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
        <h4 class="modal-title" id="myModalLabel">Confirm Reset</h4>
      </div>

      <div class="modal-body">
        <p>You are about to Reset the password of <b><i class="idreset"></i></b>.</p>
        <p>Do you want to proceed?</p>
      </div>
      <form action="#" id="formreset" class="form-horizontal">
        <input type="hidden" id="iuserid" name="iuserid" value=""/> 
        <input type="hidden" id="susername" name="susername" value=""/> 
      </form>

      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger btn-ok" onclick="res_save()">Reset</button>
      </div>

    </div>
  </div>
</div>

