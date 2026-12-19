<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/purchases'); ?>" class="breadcrum-anchor"><?= _lang($__language,'purchases__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'purchases__breadcrums_new'); ?></span>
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
                            <form id="purchases-form" action="<?php echo url('/purchases/save');?>">
                                <?php echo csrf_field(); ?>
                                <div class="row clearfix">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'purchases__form_input_customer'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="customer">
                                                <option value=""><?= _lang($__language,'purchases__form_input_customer_placeholder'); ?></option>
                                                <?php foreach($customers as $customer):?>
                                                <option value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'purchases__form_input_agent'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="agent">
                                                <option value=""><?= _lang($__language,'purchases__form_input_agent_placeholder'); ?></option>
                                                <?php foreach($agents as $agent):?>
                                                <option value="<?php echo $agent['uid']; ?>"><?php echo $agent['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <?php
                                        if($calendar == 'english'){ ?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'purchases__form_input_date'); ?></label>
                                                <input type="date" name="purchase_date" placeholder="<?= _lang($__language,'purchases__form_input_date_placeholder'); ?>" class="form-control custom-bg-input">
                                            </div>
                                        <?php } else{?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'purchases__form_input_date'); ?></label>
                                                <input type="text" name="purchase_date" placeholder="<?= _lang($__language,'purchases__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date">
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'purchases__form_input_purchase_from'); ?></label>
                                            <input type="text" name="purchase_from" placeholder="<?= _lang($__language,'purchases__form_input_purchase_from_placeholder'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'purchases__form_input_account_number'); ?></label>
                                            <input type="text" name="account" placeholder="<?= _lang($__language,'purchases__form_input_account_number_placeholder'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'purchases__form_input_amount_toman'); ?></label>
                                            <input type="text" name="amount_toman" placeholder="<?= _lang($__language,'purchases__form_input_amount_toman_placeholder'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'purchases__form_input_rate_by_usd'); ?></label>
                                            <input type="text" name="rate" placeholder="<?= _lang($__language,'purchases__form_input_rate_by_usd_placeholder'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'purchases__form_input_amount_by_usd'); ?></label>
                                            <input type="text" name="amount_usd" placeholder="<?= _lang($__language,'purchases__form_input_amount_by_usd_placeholder'); ?>" class="form-control custom-bg-input" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'purchases__form_input_toman_commission'); ?></label>
                                            <input type="text" name="toman_com" placeholder="<?= _lang($__language,'purchases__form_input_toman_commission_placeholder'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'purchases__form_input_usd_commission'); ?></label>
                                            <input type="text" name="usd_com" placeholder="<?= _lang($__language,'purchases__form_input_usd_commission_placeholder'); ?>" class="form-control custom-bg-input" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="row clearfix">
                                    <div class="col-md-12 custom-col text-right">
                                        <div class="form-group">                             
                                            <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                                <span class="svg-icon svg-icon-white svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                        <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                                    </g>
                                                </svg><!--end::Svg Icon--></span>
                                                <?= _lang($__language,'purchases__form_input_save_button'); ?>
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