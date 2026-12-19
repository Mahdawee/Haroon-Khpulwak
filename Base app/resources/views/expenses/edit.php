<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/expenses'); ?>" class="breadcrum-anchor"><?= _lang($__language,'expenses__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'expenses__breadcrums_edit'); ?></span>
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
                            <form id="expense-form" action="<?php echo url('/expenses/update/').'/'.$expense['uid']; ?>">
                                <?php echo csrf_field(); ?>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'expenses__form_type'); ?></label>  
                                            <select class="chosen-select form-control customSelect form-custom-select" name="expense_type">
                                                <option <?php if($expense['expense_type'] == 'simple_expense'){echo "selected='selected'";}?> value="simple_expense"><?= _lang($__language,'expenses__form_type_simple'); ?></option>
                                                <option <?php if($expense['expense_type'] == 'exchange_expense'){echo "selected='selected'";}?> value="exchange_expense"><?= _lang($__language,'expenses__form_type_exchange'); ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <?php
                                        if($calendar == 'english'){ ?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'expenses__form_input_date'); ?></label>
                                                <input type="date" name="expense_date" placeholder="<?= _lang($__language,'expenses__form_input_date_placeholder'); ?>" class="form-control custom-bg-input" value="<?php echo $expense['expense_date']; ?>">
                                            </div>
                                        <?php } else{?>
                                            <div class="form-group">
                                                <label><?= _lang($__language,'expenses__form_input_date'); ?></label>
                                                <input type="text" name="expense_date" placeholder="<?= _lang($__language,'expenses__form_input_date_placeholder'); ?>" class="form-control custom-bg-input persian-date" value="<?php echo display_true_date($expense['expense_date']); ?>">
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'expenses__form_input_name'); ?></label>                           
                                            <input type="text" name="expense_title" placeholder="<?= _lang($__language,'expenses__form_input_name_placeholder'); ?>" class="form-control custom-bg-input" value="<?php echo $expense['expense_title']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'expenses__form_input_category'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="expense_category">
                                                <option value=""><?= _lang($__language,'expenses__form_input_category_placeholder'); ?></option>
                                                <?php foreach($categories as $category):?>
                                                <option <?php if($expense['expense_category'] == $category['uid']){echo "selected='selected'";}?> value="<?php echo $category['uid']; ?>"><?php echo $category['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'expenses__form_input_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="expense_currency_1">
                                                <option value=""><?= _lang($__language,'expenses__form_input_currency_placeholder'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option <?php if($expense['expense_currency_1'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'expenses__form_input_amount'); ?></label>
                                            <input type="text" name="expense_amount_1" placeholder="<?= _lang($__language,'expenses__form_input_amount_placeholder'); ?>" class="form-control custom-bg-input" value="<?= $expense['expense_amount_1']; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-4 expense_exchange_row" style="<?php if($expense['expense_type'] == 'simple_expense'){echo "display: none;";}else{echo "display: block;";}?>">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'expenses__form_input_exchange_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="expense_currency_2">
                                                <option value=""><?= _lang($__language,'expenses__form_input_exchange_currency_placeholder'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option <?php if($expense['expense_currency_2'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4 expense_exchange_row" style="<?php if($expense['expense_type'] == 'simple_expense'){echo "display: none;";}else{echo "display: block;";}?>">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'expenses__form_input_exchange_amount'); ?></label>
                                            <input type="text" name="expense_amount_2" placeholder="<?= _lang($__language,'expenses__form_input_exchange_amount_placeholder'); ?>" class="form-control custom-bg-input" value="<?= $expense['expense_amount_2']; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <label><?= _lang($__language,'expenses__form_input_details'); ?></label>
                                        <input type="text" class="form-control custom-bg-input" name="description" placeholder="<?= _lang($__language,'expenses__form_input_details_placeholder'); ?>" value="<?= $expense['description']; ?>">
                                    </div>

                                    <div class="col-md-12">
                                        <div class="row alert alert-custom alert-light-warning fade show p-3 m-0 mt-6">

                                            <div class="col-md-12">
                                                <div class="alert-icon">
                                                    <i class="flaticon-warning"></i>&nbsp;&nbsp;
                                                    <span class="text-warning"><?= _lang($__language,'expenses__form_alert_info_title'); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-md-12 custom-col text-right">
                                        <div class="form-group">                             
                                            <button class="btn btn-success btn-shadow font-weight-bold" type="submit">
                                                <span class="svg-icon">
                                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M3,13.5 L19,12 L3,10.5 L3,3.7732928 C3,3.70255344 3.01501031,3.63261921 3.04403925,3.56811047 C3.15735832,3.3162903 3.45336217,3.20401298 3.70518234,3.31733205 L21.9867539,11.5440392 C22.098181,11.5941815 22.1873901,11.6833905 22.2375323,11.7948177 C22.3508514,12.0466378 22.2385741,12.3426417 21.9867539,12.4559608 L3.70518234,20.6826679 C3.64067359,20.7116969 3.57073936,20.7267072 3.5,20.7267072 C3.22385763,20.7267072 3,20.5028496 3,20.2267072 L3,13.5 Z" fill="#000000"/>
                                                        </g>
                                                    </svg>
                                                </span>
                                                <?= _lang($__language,'expenses__form_input_update_button'); ?>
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