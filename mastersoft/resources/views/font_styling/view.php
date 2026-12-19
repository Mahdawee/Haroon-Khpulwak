<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/font-styling'); ?>" class="breadcrum-anchor"><?= _lang($__language,'font_styling__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'font_styling__breadcrums_edit'); ?></span>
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
            <div class="row custom-styling-main-wrapper">
                <div class="col-md-12">
                    <div class="card card-custom">
                        
                        <div class="card-body">
                            <form id="font-styling-form" action="<?php echo url('/font-styling/save');?>">
                                <?php echo csrf_field(); ?>
                                <div class="row">

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'font_styling__input_sidebar_font_size'); ?> <span class="text-danger">( 10 - 50 )</span></label>
                                            <input type="text" name="sidebar_font_size" class="form-control custom-bg-input" value="<?= $edit_data['sidebar_font_size']; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'font_styling__input_sidebar_font_weight'); ?> <span class="text-danger">( 100 - 900 )</span></label>
                                            <input type="text" name="sidebar_font_weight" class="form-control custom-bg-input" value="<?= $edit_data['sidebar_font_weight']; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'font_styling__input_tablehead_font_size'); ?> <span class="text-danger">( 10 - 50 )</span></label>
                                            <input type="text" name="table_head_font_size" class="form-control custom-bg-input" value="<?= $edit_data['table_head_font_size']; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'font_styling__input_tablehead_font_weight'); ?> <span class="text-danger">( 100 - 900 )</span></label>
                                            <input type="text" name="table_head_font_weight" class="form-control custom-bg-input" value="<?= $edit_data['table_head_font_weight']; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'font_styling__input_tablebody_font_size'); ?> <span class="text-danger">( 10 - 50 )</span></label>
                                            <input type="text" name="table_body_font_size" class="form-control custom-bg-input" value="<?= $edit_data['table_body_font_size']; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'font_styling__input_tablebody_font_weight'); ?> <span class="text-danger">( 100 - 900 )</span></label>
                                            <input type="text" name="table_body_font_weight" class="form-control custom-bg-input" value="<?= $edit_data['table_body_font_weight']; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'font_styling__input_debit_text_color'); ?></label>
                                            <input type="color" name="debit_text_color" class="form-control custom-bg-input" value="<?= $edit_data['debit_text_color']; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'font_styling__input_credit_text_color'); ?></label>
                                            <input type="color" name="credit_text_color" class="form-control custom-bg-input" value="<?= $edit_data['credit_text_color']; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'font_styling__input_balance_text_color'); ?></label>
                                            <input type="color" name="balance_color" class="form-control custom-bg-input" value="<?= $edit_data['balance_color']; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'font_styling__input_negative_balance_text_color'); ?></label>
                                            <input type="color" name="negative_balance_color" class="form-control custom-bg-input" value="<?= $edit_data['negative_balance_color']; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'font_styling__input_positive_balance_text_color'); ?></label>
                                            <input type="color" name="positive_balance_color" class="form-control custom-bg-input" value="<?= $edit_data['positive_balance_color']; ?>">
                                        </div>
                                    </div>
                                    
                                </div>

                                <div class="row">
                                    <div class="col-md-12 text-right">
                                        <div class="form-group">                             
                                            <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                                <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                        <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                                    </g>
                                                </svg><!--end::Svg Icon--></span>
                                                <?= _lang($__language,'font_styling__input_update'); ?>
                                            </button>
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