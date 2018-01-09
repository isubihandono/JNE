<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>


<div class="modal fade bd-example-modal-lg" id="modal_form" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">Create Actions</h3>
            </div>

            <div class="modal-body">
                <form action="#" id="fCreateaction" class="form-vertical">
                	
                    <div class="container-fluid">
                        <div class="form-group">
                        	<input type="hidden" name="txtactconnote" id="txtactconnote">
                            <div class="form-group col-md-12">
                              <label for="txtinstruction" class="col-form-label">Instructions</label>                              
                              <textarea class="form-control" rows="5" id="txtinstruction" name="txtinstruction" placeholder="Instructions"></textarea>
                            </div>                        
                        </div>
                    </div>

                    <div class="dropzone" id='myeddropzone'>
                        <h3 align="center">Click Or Drop File Here </h3>
                    </div>
    
                </form>
            </div>
                

            <div class="modal-footer">
                <button type="button" id="btnSave" onclick="save_insaction()" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>
