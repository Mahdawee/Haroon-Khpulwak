<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/employees'); ?>" class="breadcrum-anchor"><?= _lang($__language,'employees__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'employees__breadcrums_edit'); ?></span>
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
                            <form id="employees-form" action="<?php echo url('/employees/update/').'/'.$employee['uid']; ?>">
                                <?php echo csrf_field(); ?>
                                

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_name'); ?></label>
                                            <input type="text" name="name" value="<?= $employee['name']; ?>" placeholder="<?= _lang($__language,'employees__form_input_name'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_last_name'); ?></label>
                                            <input type="text" name="last_name" value="<?= $employee['last_name']; ?>" placeholder="<?= _lang($__language,'employees__form_input_last_name'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_address'); ?></label>
                                            <input type="text" name="address" value="<?= $employee['address']; ?>" placeholder="<?= _lang($__language,'employees__form_input_address'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_nic'); ?></label>
                                            <input type="text" name="nic" value="<?= $employee['nic']; ?>" placeholder="<?= _lang($__language,'employees__form_input_nic'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_mobile'); ?></label>
                                            <input type="text" name="mobile" value="<?= $employee['mobile']; ?>" placeholder="<?= _lang($__language,'employees__form_input_mobile'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_position'); ?></label>
                                            <input type="text" name="position" value="<?= $employee['position']; ?>" placeholder="<?= _lang($__language,'employees__form_input_position'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_currency'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="currency">
                                                <option value=""><?= _lang($__language,'employees__form_input_currency'); ?></option>
                                                <?php foreach($currencies as $currency):?>
                                                <option <?php if($employee['currency'] == $currency['uid']){echo "selected='selected'";}?> value="<?php echo $currency['uid']; ?>"><?php echo $currency['name']; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_salary'); ?></label>
                                            <input type="text" name="salary" value="<?= $employee['salary']; ?>" placeholder="<?= _lang($__language,'employees__form_input_salary'); ?>" class="form-control custom-bg-input">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_parent'); ?></label>
                                            <select class="chosen-select form-control customSelect" name="parent">
                                                <option value=""><?= _lang($__language,'employees__form_input_parent'); ?></option>
                                                <?php if(empty($main_employee)){?>
                                                    <option  <?php if($employee['parent'] == 'main'){echo "selected='selected'";}?> value="main"><?= _lang($__language,'employees__form_input_parent_main'); ?></option>
                                                <?php } ?>

                                                <?php if($employee['parent'] == 'main'){?>
                                                    <option  <?php if($employee['parent'] == 'main'){echo "selected='selected'";}?> value="main"><?= _lang($__language,'employees__form_input_parent_main'); ?></option>
                                                <?php } ?>
                                                <?php foreach($employees as $row){?>
                                                    <option  <?php if($employee['parent'] == $row['uid']){echo "selected='selected'";}?> value="<?= $row['uid']; ?>"><?= $row['name']; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_image'); ?></label>
                                            <div class="body" style="padding: 0;">
                                                <input type="file" class="dropify" name="image">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'employees__form_input_doc'); ?></label>
                                            <div class="body" style="padding: 0;">
                                                <input type="file" class="dropify" name="document">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12 text-right">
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
                                                <?= _lang($__language,'employees__form_input_update_button'); ?>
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