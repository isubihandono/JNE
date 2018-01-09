<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>


<div class="modal fade bd-example-modal-lg" id="modal_form" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">


            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">New Shippment Trace</h3>
            </div>

            <div class="modal-body">
                <form action="#" id="fCreateShippment" class="form-vertical" enctype="multipart/form-data" accept-charset="utf-8">
                    <div class="container-fluid">
                        <div class="form-row">
                            <div class="form-group col-md-4">
                              <label for="txtconnote" class="col-form-label">Connote</label>
                              <input type="text" class="form-control" id="txtconnote" name="txtconnote" placeholder="Connote" autofocus="true">

                            </div>

                            <div class="form-group col-md-4">
                              <label for="txtdateclaim" class="col-form-label">Date Claim</label>
                              <input type="text" class="form-control" data-inputmask="'alias': 'dd/mm/yyyy'" data-mask="" id="txtdateclaim" name="txtdateclaim" placeholder="dd/mm/yyyy">
                            </div>

                            <div class="form-group col-md-4">
                              <label for="cmbdatasource" class="col-form-label">Data Source</label>
                                <?= bw_dropdown('cmbdatasource','infosource', 'iSource', 'sSource', NULL, NULL,'-- Select Datasource --');?>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-4">
                              <label for="txttriggername" class="col-form-label">Trigger Name</label>
                              <input type="text" class="form-control" id="txttriggername" name="txttriggername" placeholder="Trigger Name">
                            </div>

                            <div class="form-group col-md-4">
                              <label for="cmbtriggerfrom" class="col-form-label">Trigger From</label>
                              <?= bw_dropdown('cmbtriggerfrom','totrigger', 'iTrigger', 'sTrigger', NULL, NULL,'-- Select Trigger --');?>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="form-group col-md-12">
                              <label for="txtaddress" class="col-form-label">Address</label>
                              <textarea class="form-control" rows="3" id="txtaddress" name="txtaddress" placeholder="Address"></textarea>
                            </div>                        
                        </div>




                        <div class="form-row">

                            <div class="form-group col-md-2">
                              <label for="txtinbdate" class="col-form-label">Inbound Date</label>
                              <input type="text" class="form-control" data-inputmask="'alias': 'dd/mm/yyyy'" data-mask="" id="txtinbdate" name="txtinbdate" placeholder="dd/mm/yyyy">
                            </div>

                            <div class="form-group col-md-2">
                              <label for="txtorigin" class="col-form-label">Origin</label>
                              <input type="text" class="form-control" id="txtorigin" name="txtorigin" placeholder="Origin">
                            </div>

                            <div class="form-group col-md-4">
                                <label for="cmbservice" class="col-form-label">Service</label>
                                <?= bw_dropdown('cmbservice','tosrv', 'iSrv', 'sSrv', NULL, NULL,'-- Select Service --');?>
                            </div>

                            <div class="form-group col-md-2">
                              <label for="txtwg" class="col-form-label">Weight</label>
                              <input type="number" step= "1" class="form-control" id="txtwg" name="txtwg" placeholder="Kg">
                            </div>

                            <div class="form-group col-md-2">
                              <label for="txtqty" class="col-form-label">Qty</label>
                              <input type="number" step="1" class="form-control" id="txtqty" name="txtqty" placeholder="Qty">
                            </div>
                        </div>


                        <div class="form-row">

                            <div class="form-group col-md-4">
                              <input type="text" class="form-control hidden" id="frhidden1" >
                            </div>

                            <div class="form-group col-md-4">
                              <label for="cmbpodstat" class="col-form-label">POD Status</label>
                              <?= bw_dropdown('cmbpodstat','torec', 'iRec', 'sRec', NULL, NULL,'-- Select POD Status --');?>
                            </div>


                            <div class="form-group col-md-8">
                              <label for="txtrecname" class="col-form-label">Receiver Name</label>
                              <input type="text" class="form-control" id="txtrecname" name="txtrecname" placeholder="Receiver Name">
                            </div>
 



                        </div>


                        <div class="form-group">
                            <div class="form-group col-md-12">
                              <label for="txtcontens" class="col-form-label">Contents</label>
                              <input type="text" class="form-control" id="txtcontens" name="txtcontens" placeholder="Contents">
                            </div>                        
                        </div>
                        


                          <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="cmbhub" class="col-form-label">Hub</label>
                                <?= bw_dropdown2('cmbhub','toloc', 'iLoc', 'sLoc', NULL, NULL,'-- Select HUB --',array('class'=>'form-control select2', 'style'=>'width:100%', 'onchange'=>'getcmbcourier()'));?>
                            </div>

                            <div class="form-group col-md-4">
                              <label for="cmbcourier" class="col-form-label">Courier</label>
                              <div id="divcourier">
                              </div>
                            </div>


                            <div class="form-group col-md-4">

                              <label for="txtcase" class="col-form-label">Case</label>
                              <input type="text" class="form-control" id="txtcaseview" name="txtcaseview" placeholder="Case" value="CU" disabled="True">
                              <input type="hidden" id="txtcase" name="txtcase" value="CU">
                            </div>
                        </div>


                        <div class="form-group">
                            <div class="form-group col-md-12">
                              <label for="txtinstruction" class="col-form-label">Instruction</label>                              
                              <textarea class="form-control" rows="3" id="txtinstruction" name="txtinstruction" placeholder="Instruction"></textarea>
                            </div>                        
                        </div>
                    </div>

                    <div class="dropzone" id='mydropzone'>
                        <h3 align="center">Click Or Drop File Here </h3>
                    </div>

                </form>
            </div>
                

            <div class="modal-footer">
                <button type="button" id="btnSave" onclick="save()" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>
