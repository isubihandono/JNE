<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>


<div class="modal fade bd-example-modal-lg" id="mf_ClosingCase" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">Closing Case</h3>
            </div>

            <div class="modal-body">
                <form action="#" id="fClosingCase" class="form-vertical">
                	
                    <div class="container-fluid">
                        <div class="form-group">
                          <input type="hidden" name="txtconnoteclose" id="txtconnoteclose">
                            <div class="form-group col-md-12">
                              <label for="rdocategory" class="col-form-label" style="display: block;">Problem Category</label>
                              <input type="radio" name="rdocategory" id="rdocategory1" class="form-group flat-green MYradio" value="1">Internal
                              <input type="radio" name="rdocategory" id="rdocategory" class="form-group flat-green MYradio" value="0">External
                            </div>                        
                        </div>
                        <div class="form-group">
                            <div class="form-group col-md-12">
                              <label for="cmb_problem" class="col-form-label">Problem</label>
                              <div id="divproblem">
                              <?= 
                              bw_dropdown2('cmb_problem','statresp','iStatResp','sStatResp',array('iStatResp'=>'10000'),NULL,'-- Select Problem --',array('class'=>'form-control select2', 'style'=>'width:100%')); 
                              ?>
                              </div>
                            </div>                        
                        </div>
                        <div class="form-group">
                          <input type="hidden" name="txtactconnote" id="txtactconnote">
                            <div class="form-group col-md-12">
                              <label for="txtclosingnotes" class="col-form-label">Notes</label>                              
                              <textarea class="form-control" rows="5" id="txtclosingnotes" name="txtclosingnotes" placeholder="Notes"></textarea>
                            </div>                        
                        </div>
                    </div>
    
                </form>
            </div>
                

            <div class="modal-footer">
                <button type="button" id="btnSave" onclick="svclosing_case()" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>
