<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>


<div class="modal fade" id="modal_form_courier" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">

    <div class="modal-dialog" role="document">
        <div class="modal-content">


            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">New Courier</h3>
            </div>

            <div class="modal-body">
                <form action="#" id="fCourier">
                	<input type="hidden" name="pID" id="pID">
                    <div class="form-group">
                      <label for="txtcourierid">Courier ID</label>
                      <input type="text" class="form-control" id="txtcourierid" name="txtcourierid" placeholder="Courier ID">
                    </div>

                    <div class="form-group">
                      <label for="txtcouriername">Courier Name</label>
                      <input type="text" class="form-control" id="txtcouriername" name="txtcouriername" placeholder="Courier Name">
                    </div>

                    <div class="form-group">
                      <label for="cmbloc">Working Location</label>
                      <?= bw_dropdown2('cmbloc','toloc', 'iLoc', 'sLoc', NULL, NULL,'-- Select Location --', array('class'=>'form-control select2', 'style'=>'width:100%'));?>
                    </div>

                    <div class="form-group">
                      <label for="cmbactive">Activation</label>
                      <select name="cmbactive" id="cmbactive" class="form-control select2 " style="width: 100%;">
                        <option value="">-- Select Activation --</option>
                        <option value="0">Inactive</option>
                        <option value="1">Active</option>
                      </select>
                    </div>
                </form>
            </div>
                

            <div class="modal-footer">
                <button type="button" id="btnSave" onclick="save_courier()" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

