<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9">Direction</h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <!-- <a href="#" class="btn btn-light-warning font-weight-bolder btn-sm">Add New</a> -->
                <!--end::Actions-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Subheader-->
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Dashboard-->
            <!--begin::Row-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-custom">
                        
                        <div class="card-body">
                            <form action="<?php echo url('/settings/direction-update/').'/'.$direction['id'];?>" id="direction-form">
                                <div class="row">
                                    <div class="col-md-12">
                                         <h5><strong>Software Direction</strong></h5>
                                         <hr>
                                         <div class="radio-inline">
                                             <label class="radio radio-dark">
                                             <input type="radio" name="direction" value="ltr" <?php if($direction['name'] == 'ltr'){echo "checked";}?>>
                                             <span></span>LTR</label>
                                             <label class="radio radio-dark">
                                             <input type="radio" name="direction" value="rtl" <?php if($direction['name'] == 'rtl'){echo "checked";}?>>
                                             <span></span>RTL</label>
                                         </div>
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 10px;">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <input type="submit" name="Update" value="ثبت کړه" class="btn btn-dark">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Row-->
            
            <!--end::Dashboard-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
</div>
<!--end::Content