<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style type="text/css">
/* CUSTOMIZE THE CAROUSEL
-------------------------------------------------- */
/* Carousel base class */
.carousel {
  height: 30px;
  margin-bottom: 60px;
}
/* Since positioning the image, we need to help out the caption */
.carousel-caption {
  z-index: 10;
}

/* Declare heights because of positioning of img element */
.carousel .item {
  height: auto;
  /*background-color: #777;*/
}
@media (min-width: 768px) {

  /* Bump up size of carousel content */
  .carousel-caption p {
    margin-bottom: 20px;
    font-size: 21px;
    line-height: 1.4;
  }
}
.carousel-control .glyphicon{
  color: blue;
}
table.dataTable thead .sorting:after {
    opacity: 0.5;
    content: "\e150";
}
</style>
    <!-- Main content -->
    <section class="content">
    <div class="box box-default">
        <div class="box-header with-border">
            <h3 class="box-title"><?=strtoupper($user->first_name.' '.$user->last_name).'     you are login as '.strtoupper($group->description);?></h3>

            <div class="box-tools pull-right">
              <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse">
                <i class="fa fa-minus"></i></button>
            </div>
        </div>

        <div class="box-body">
          <!-- (Start corousel) -->
          <div class="row">
            <div class="col-lg-12">
              <!-- Carousel
              ================================================== -->
              <div id="myCarousel" class="carousel slide" data-ride="carousel">
                <!-- Indicators -->
                <ol class="carousel-indicators">
                  <?php
                  $q=$this->db->query("select*from dbtoloc order by sLoc asc");
                  $numrows=$q->num_rows();
                  if(!empty($numrows)){
                    $a=0;
                    foreach ($q->result() as $row) {
                      if($a==0)
                        $b='active';
                      else
                        $b='';
                      echo'<li data-target="#myCarousel" data-slide-to="'.$a.'" class="'.$b.'"></li>';
                      $a++;
                    }
                  }
                  ?>
                </ol>
                <div class="carousel-inner" role="listbox">
                  <?php
                  $q=$this->db->query("select*from dbtoloc order by sLoc asc");
                  $numrows=$q->num_rows();
                  if(!empty($numrows)){
                    $a=0;
                    foreach ($q->result() as $row) {
                      if($a==0){
                        $b='active';
                        $corouselval=$row->iLoc;
                      }
                      else
                        $b='';
                      echo'
                  <div class="item '.$b.'">
                    <h1 style="text-align: center;">'.$row->sLoc.'</h1>
                    <input type="hidden" class="txtareaid" value="'.$row->iLoc.'">
                  </div>
                      ';
                      $a++;
                    }
                  }
                  ?>
                </div>
                <a class="left carousel-control" href="#myCarousel" role="button" data-slide="prev">
                  <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                  <span class="sr-only">Previous</span>
                </a>
                <a class="right carousel-control" href="#myCarousel" role="button" data-slide="next">
                  <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                  <span class="sr-only">Next</span>
                </a>
              </div><!-- /.carousel -->
              <input type="hidden" name="txtareaid" id="txtareaid" value="<?=$corouselval?>">
                    <table class="table table-bordered table-striped nowrap" id="tdashboardlist"  cellspacing="0" width="100%">
                      <thead style="background: #2980b9; color: white;">
                          <tr>
                            <th>Service</th>
                            <th>Scan Out</th>
                            <th>Receiving</th>
                            <th>Total</th>
                          </tr>
                      </thead>      
                    </table>  
            </div>
          </div>
      <!-- /.row -->
        </div>
    </div>

    </div>
    </section>
    <!-- /.content -->





