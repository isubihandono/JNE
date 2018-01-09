<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="modal fade bd-example-modal-lg" id="modal_view_detail" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">

    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">View Location Performance</h3>
            </div>
            <div class="modal-body">

              <form action="#" id="ffilviewdetail">
                <div class="col-md-12">
                  <div class="col-md-6">                
                      <div class="form-group">
                        <label for="txtfilloc" class="col-form-label">Location</label>
                        <input type="text" name="txtfilloc" id="txtfilloc" class="form-control">
                      </div>
                  </div>
                  <div class="col-md-6">                
                      <div class="form-group">
                        <!-- hidden file -->
                        <input type="hidden" name="ffilloc" id="ffilloc">
                        <input type="hidden" name="ffildaterange" id="ffildaterange">
                        <input type="hidden" name="ffilcategory" id="ffilcategory">
                        <input type="hidden" name="ffilproblem" id="ffilproblem">
                        <label for="txtfildaterange" class="col-form-label">Date Range</label>
                        <input type="text" name="txtfildaterange" id="txtfildaterange" class="form-control">
                      </div>
                  </div>
                </div>
              </form>
<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
  <li class="nav-item">
    <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true" onclick="reload_view_opencase()">Open Case</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false" onclick="reload_view_tinconclusion('1')">Internal</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab" aria-controls="pills-contact" aria-selected="false" onclick="reload_view_tinconclusion('0')">External</a>
  </li>
</ul>
<div class="tab-content" id="pills-tabContent">
  <!-- opencase -->
  <div class="tab-pane fade" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                <div class="col-md-12">&nbsp;</div>
                 <table class="table table-bordered table-striped" id="topencase">
                  <thead>
                      <tr>
                        <th width="2px">No#</th>
                        <th>Connote</th>
                        <th>Courier Id</th>
                        <th>Courier Name</th>
                      </tr>
                  </thead>      
                 </table>
  </div>
  <!-- internal -->
  <div class="tab-pane fade active" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                <div class="col-md-12">&nbsp;</div>
                 <table class="table table-bordered table-striped" id="tinconclusion">
                  <thead>
                      <tr>
                        <th width="2px">No#</th>
                        <th>Conclusion</th>
                        <th>Count Of</th>
                      </tr>
                  </thead>      
                 </table>
                <div class="col-md-12">
                  <div class="col-md-6">                
                      <div class="form-group">
                        <label for="inpreview" class="col-form-label">Conclusion</label>
                        <input type="text" name="inpreview" id="inpreview" class="form-control">
                      </div>
                  </div>
                </div>
                 <table class="table table-bordered table-striped" id="tinternal">
                  <thead>
                      <tr>
                        <th width="2px">No#</th>
                        <th>Connote</th>
                        <th>Courier Id</th>
                        <th>Courier Name</th>
                      </tr>
                  </thead>      
                 </table>
  </div>
  <!-- external -->
  <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                <div class="col-md-12">&nbsp;</div>
                 <table class="table table-bordered table-striped" id="texconclusion">
                  <thead>
                      <tr>
                        <th width="2px">No#</th>
                        <th>Conclusion</th>
                        <th>Count Of</th>
                      </tr>
                  </thead>      
                 </table>
                <div class="col-md-12">
                  <div class="col-md-6">                
                      <div class="form-group">
                        <label for="expreview" class="col-form-label">Conclusion</label>
                        <input type="text" name="expreview" id="expreview" class="form-control">
                      </div>
                  </div>
                </div>
                 <table class="table table-bordered table-striped" id="texternal">
                  <thead>
                      <tr>
                        <th width="2px">No#</th>
                        <th>Connote</th>
                        <th>Courier Id</th>
                        <th>Courier Name</th>
                      </tr>
                  </thead>      
                 </table>
  </div>
</div>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
