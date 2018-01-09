<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>


    <section class="content"> 
    <div class="box">
      <div class="box-header with-border">
        <h3 class="box-title">Shipment Detail</h3>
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
      </div>

      <div class="box-body">
			<form action=<?=$action;?> id="fEditShippment" class="form-vertical">
                    <div class="container-fluid">
                    	<input type="hidden" name="txtid", value="<?=$pID;?>">
                        <div class="form-row">
                            <div class="form-group col-md-4">
                              <label for="txtconnote" class="col-form-label">Connote</label>
                              <input type="text" class="form-control" id="txtconnote" name="txtconnote" placeholder="Connote" value="<?php echo $sConnote; ?>">

                            </div>

                            <div class="form-group col-md-4">
                              <label for="txtdateclaim" class="col-form-label">Date Claim</label>
                              <input type="text" class="form-control" data-inputmask="'alias': 'dd/mm/yyyy'" data-mask="" id="txtdateclaim" name="txtdateclaim" placeholder="dd/mm/yyyy" value="<?=$dDate;?>">
                            </div>

                            <div class="form-group col-md-4">
                              <label for="cmbdatasource" class="col-form-label">Data Source</label>
                              	<?=$iSource;?>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-4">
                              <label for="txttriggername" class="col-form-label">Trigger Name</label>
                              <input type="text" class="form-control" id="txttriggername" name="txttriggername" placeholder="Trigger Name" value="<?=$sName;?>">
                            </div>

                            <div class="form-group col-md-4">
                              <label for="txttriggerfrom" class="col-form-label">Trigger From</label>
                              <?=$iTrigger;?>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="form-group col-md-12">
                              <label for="txtaddress" class="col-form-label">Address</label>
                              <textarea class="form-control" rows="3" id="txtaddress" name="txtaddress" placeholder="Address"><?=$sAddress;?></textarea>
                            </div>                        
                        </div>




                        <div class="form-row">

                            <div class="form-group col-md-2">
                              <label for="txtinbdate" class="col-form-label">Inbound Date</label>
                              <input type="text" class="form-control" data-inputmask="'alias': 'dd/mm/yyyy'" data-mask="" id="txtinbdate" name="txtinbdate" placeholder="dd/mm/yyyy"  value="<?=$dInbound;?>">
                            </div>

                            <div class="form-group col-md-2">
                              <label for="txtorigin" class="col-form-label">Origin</label>
                              <input type="text" class="form-control" id="txtorigin" name="txtorigin" placeholder="Origin" value="<?=$sOrigin;?>">
                            </div>

                            <div class="form-group col-md-4">
                                <label for="cmbservice" class="col-form-label">Service</label>
                                <?=$iSrv;?>
                            </div>

                            <div class="form-group col-md-2">
                              <label for="txtwg" class="col-form-label">Weight</label>
                              <input type="number" step= "1" class="form-control" id="txtwg" name="txtwg" placeholder="Kg" value="<?=$iWg;?>">
                            </div>

                            <div class="form-group col-md-2">
                              <label for="txtqty" class="col-form-label">Qty</label>
                              <input type="number" step="1" class="form-control" id="txtqty" name="txtqty" placeholder="Qty" value="<?=$iPcs;?>">
                            </div>
                        </div>


                        <div class="form-row">

                            <div class="form-group col-md-4">
                              <input type="text" class="form-control hidden" id="frhidden1" >
                            </div>

                            <div class="form-group col-md-4">
                              <label for="cmbpodstat" class="col-form-label">POD Status</label>
                              <?=$iRec;?>
                            </div>


                            <div class="form-group col-md-8">
                              <label for="txtrecname" class="col-form-label">Receiver Name</label>
                              <input type="text" class="form-control" id="txtrecname" name="txtrecname" placeholder="Receiver Name" value="<?=$sRecName;?>">
                            </div>
 



                        </div>


                        <div class="form-group">
                            <div class="form-group col-md-12">
                              <label for="txtcontens" class="col-form-label">Contents</label>
                              <input type="text" class="form-control" id="txtcontens" name="txtcontens" placeholder="Contents" value="<?=$sContents;?>">
                            </div>                        
                        </div>
                        


                        <div class="form-row">
                            <div class="form-group col-md-4">
<!--                               <label for="txtcourier" class="col-form-label">Courier</label>
                              <input type="text" class="form-control" id="txtcourier" name="txtcourier" placeholder="Courier" value="<?=$sCourier;?>"> -->
                                <label for="cmbcourier" class="col-form-label">Courier</label>
                                <?=$sCourier;?> 
                            </div>

                            <div class="form-group col-md-4">
                                <label for="cmbhub" class="col-form-label">Hub</label>
                                <?=$iHub;?>
                            </div>

                            <div class="form-group col-md-4">

                              <label for="txtcase" class="col-form-label">Case</label>
                              <input type="text" class="form-control" id="txtcaseview" name="txtcaseview" placeholder="Case" value="CU" disabled="True">
                              <input type="hidden" id="txtcase" name="txtcase" value="CU">
                            </div>
                        </div>
                    </div>

                    <div class="row" style="margin-bottom: 10px padding-top:10px">
              			<div class="col-md-12 text-right" style="width: 100%; padding-top: 10px; padding-right: 25px ">
                  			<button type="submit"  class=" btn btn-primary">Save</button>
              			</div>
            		</div>
                </form>




      </div>
    </div>


	<div class="box">
		
      <div class="box-header with-border">
        <h3 class="box-title">Action Detail</h3>
        <div class="box-tools pull-right">
          <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
            <i class="fa fa-minus"></i></button>
          <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
            <i class="fa fa-times"></i></button>
        </div>
      </div>
	
	  <div class="box-body">
	  	<div class="row">
        <div class="col-md-12 text-right" style="width: 99%; padding-top: 10px;">
            <button type="button" onclick="create_action()" class=" btn btn-primary">Create Action</button>
        </div>
	  	</div>

	  	<table class="table table-bordered table-striped" id="cstraceshpinstruction">
          <thead>
              <tr>
                <th width="2px">No</th>
              	<th>Action</th>
              	<th>Date Time</th>
              	<th>Users</th>
              	<th>Group Member</th>
              	<th>Station</th>
              	<th>File Attach</th>
              </tr>
          </thead>      
         </table>


	  </div>




	</div>

    </section>
