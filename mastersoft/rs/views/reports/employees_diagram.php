<style type="text/css">

    body{background: #fff !important;}

</style>

<?php if($app_direction == 'ltr'){?>
    <link href="<?= url('/'); ?>/assets/css/employee_diagram.css" rel="stylesheet" type="text/css" />
<?php }else{?>
    <link href="<?= url('/'); ?>/assets/css/employee_diagram_rtl.css" rel="stylesheet" type="text/css" />
<?php } ?>

<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid p-0" id="kt_content">
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Dashboard-->
            <!--begin::Row-->

            <div class="organizational-chart text-center">
               
               <ol class="level-m-wrap">
               <?php
               $sub_level_count = 1;
               if(count($pageData) > 0){
                  foreach($pageData as $parent_row){ ?>
                        <li>
                            <h5 class="shadow">
                                <span>
                                    <a href="#" class="card card-custom bg-success-o-30 card-stretch gutter-b employee_diagram_widget" <?php if($parent_row['parent'] == 'main'){echo 'style="margin-bottom: 16px !important; border: 1px solid #1BC5BD !important;"';}?>>
                                        <!--begin::Body-->
                                        <div class="card-body" style="padding: 1rem !important;">
                                            <span class="svg-icon svg-icon-success svg-icon-3x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\User.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <polygon points="0 0 24 0 24 24 0 24"/>
                                                    <path d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                    <path d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z" fill="#000000" fill-rule="nonzero"/>
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                            <div class="text-inverse-white font-weight-bolder font-size-sm mb-4"><?= $parent_row['name'].' '.$parent_row['last_name']; ?></div>
                                            <div class="font-weight-bold text-inverse-white font-size-sm mt-2" style="position: relative; bottom: 23px;"><?= $parent_row['position']; ?></div>
                                        </div>
                                        <!--end::Body-->
                                    </a>
                                </span>
                            </h5>
                           
                           <!-- Start:: if there are some childs -->
                           <?php
                           function display_child($child_array,$sub_level_count){
                           ?>

                              <ol class="level-n-wrap sb-lvl-<?= $sub_level_count++; ?>">
                              <?php foreach($child_array as $child_row){ ?>
                                 <li>
                                    <h5 class="shadow">
                                        <span>
                                            <a href="#" class="card card-custom bg-danger-o-30 card-stretch gutter-b employee_diagram_widget shadow">
                                                <!--begin::Body-->
                                                <div class="card-body" style="padding: 1rem !important;">
                                                    <i class="flaticon2-user-1 text-danger icon-2x"></i>
                                                    <div class="text-inverse-white font-weight-bolder font-size-sm mt-3"><?= $child_row['name'].' '.$child_row['last_name']; ?></div>
                                                    <div class="font-weight-bold text-inverse-white font-size-sm mt-3"><?= $child_row['position']; ?></div>
                                                </div>
                                                <!--end::Body-->
                                            </a>
                                        </span>
                                    </h5>
                                    <?php if(isset($child_row['children']) AND count($child_row['children']) > 0){ display_child($child_row['children'],$sub_level_count); } ?>
                                 </li>
                              <?php } ?>
                              </ol>

                           <?php } ?>
                           <!-- End:: if there are some childs -->

                           <?php if(isset($parent_row['children']) AND count($parent_row['children']) > 0){ display_child($parent_row['children'],$sub_level_count); } ?>

                        </li>
                  <?php } ?>
               <?php } ?>
               </ol>
            </div>

            <div class="organizational-chart display-none">
               <ol class="level-m-wrap">

                  <li>
                    <h5>
                        <span>
                             <a href="#" class="card card-custom card-stretch gutter-b employee_diagram_widget">
                                 <!--begin::Body-->
                                 <div class="card-body">
                                     <span class="svg-icon svg-icon-info svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\User.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                         <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                             <polygon points="0 0 24 0 24 24 0 24"/>
                                             <path d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                             <path d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z" fill="#000000" fill-rule="nonzero"/>
                                         </g>
                                     </svg><!--end::Svg Icon--></span>
                                     <div class="text-inverse-white font-weight-bolder font-size-sm">Employee Name</div>
                                     <div class="font-weight-bold text-inverse-white font-size-sm">Employee Position</div>
                                 </div>
                                 <!--end::Body-->
                             </a>
                        </span>
                    </h5>
                     <ol class="level-n-wrap sb-lvl-1">

                        <li>
                           <h5>
                               <span>
                                    <a href="#" class="card card-custom card-stretch gutter-b employee_diagram_widget">
                                        <!--begin::Body-->
                                        <div class="card-body">
                                            <i class="flaticon2-user-1 text-info icon-2x"></i>
                                            <div class="text-inverse-white font-weight-bolder font-size-sm  mt-4 mb-4">Employee Name</div>
                                            <div class="font-weight-bold text-inverse-white font-size-sm">Employee Position</div>
                                        </div>
                                        <!--end::Body-->
                                    </a>
                               </span>
                           </h5>
                           <ol class="level-n-wrap sb-lvl-2">
                              <li>
                                 <h5>
                                     <span>
                                          <a href="#" class="card card-custom card-stretch gutter-b employee_diagram_widget">
                                              <!--begin::Body-->
                                              <div class="card-body">
                                                  <i class="flaticon2-user-1 text-info icon-2x"></i>
                                                  <div class="text-inverse-white font-weight-bolder font-size-sm  mt-4 mb-4">Employee Name</div>
                                                  <div class="font-weight-bold text-inverse-white font-size-sm">Employee Position</div>
                                              </div>
                                              <!--end::Body-->
                                          </a>
                                     </span>
                                 </h5>
                              </li>
                           </ol>
                        </li>
                        <li>
                            <h5>
                                <span>
                                     <a href="#" class="card card-custom card-stretch gutter-b employee_diagram_widget">
                                         <!--begin::Body-->
                                         <div class="card-body">
                                             <i class="flaticon2-user-1 text-info icon-2x"></i>
                                             <div class="text-inverse-white font-weight-bolder font-size-sm mt-4 mb-4">Employee Name</div>
                                             <div class="font-weight-bold text-inverse-white font-size-sm">Employee Position</div>
                                         </div>
                                         <!--end::Body-->
                                     </a>
                                </span>
                            </h5>
                        </li>
                     </ol>
                     
                  </li>

               </ol>
            </div>
            <!--end::Row-->
            
            <!--end::Dashboard-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
</div>
<!--end::Content-->
