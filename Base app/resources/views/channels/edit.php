<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5 fw-9"><a href="<?= url('/channels'); ?>" class="breadcrum-anchor"><?= _lang($__language,'channels__breadcrums_main'); ?></a></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="font-weight-bold mr-4"><?= _lang($__language,'channels__breadcrums_edit'); ?></span>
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
                            <form id="channels-form" action="<?php echo url('/channels/update').'/'.$channel['uid'];?>">
                                <?php echo csrf_field(); ?>

                                <div class="row clearfix">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channels__form_input_name'); ?> <strong class="text-danger">*</strong></label>
                                            <input type="text" class="form-control custom-bg-input" name="name" value="<?= $channel['name']; ?>" placeholder="<?= _lang($__language,'channels__form_input_name_placeholder'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4 pointer-none">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channels__form_input_client'); ?> <strong class="text-danger">*</strong></label>
                                            <select class="chosen-select form-control customSelect" name="account" readonly>
                                                <option value=""><?= _lang($__language,'channels__form_input_client_placeholder'); ?></option>
                                                <?php foreach($customers as $customer):?>
                                                <option <?php if($channel['account'] == $customer['uid']){echo "selected=''selected";} ?> value="<?php echo $customer['uid']; ?>"><?php echo $customer['account']." (".customer_name($customer['uid']).")"; ?></option>
                                            <?php endforeach;?>
                                            </select>
                                        </div>
                                    </div>
                                    <?php
                                        $sh_numbers = [];
                                        if(!empty($channel['hawala_1']))
                                        {
                                            $sh_numbers = json_decode($channel['hawala_1'],true);
                                        }
                                        
                                    ?>
                                    <?php foreach($currencies as $row){
                                        $sh_number = array_key_exists($row['uid'],$sh_numbers) ? $sh_numbers[$row['uid']] : 1;
                                    ?>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'channels__form_input_hawala_num_1').' '.$row['name']; ?> <strong class="text-danger">*</strong></label>
                                                <input type="text" class="form-control custom-bg-input" name="hawala_1_<?= $row['uid']; ?>" placeholder="<?= _lang($__language,'channels__form_input_hawala_num_1_placeholder'); ?>" value="<?= $sh_number; ?>">
                                            </div>
                                        </div>
                                    <?php } ?>

                                    <?php
                                        $rh_numbers = [];
                                        if(!empty($channel['hawala_2']))
                                        {
                                            $rh_numbers = json_decode($channel['hawala_2'],true);
                                        }
                                    ?>
                                    <?php foreach($currencies as $row){
                                        $rh_number = array_key_exists($row['uid'],$rh_numbers) ? $rh_numbers[$row['uid']] : 1;
                                    ?>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label><?= _lang($__language,'channels__form_input_hawala_num_2').' '.$row['name']; ?> <strong class="text-danger">*</strong></label>
                                                <input type="text" class="form-control custom-bg-input" name="hawala_2_<?= $row['uid']; ?>" placeholder="<?= _lang($__language,'channels__form_input_hawala_num_2_placeholder'); ?>" value="<?= $rh_number; ?>">
                                            </div>
                                        </div>
                                    <?php } ?>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channels__form_input_username'); ?> <strong class="text-danger">*</strong></label>
                                            <input type="text" class="form-control custom-bg-input" name="username" value="<?= $channel['username']; ?>" placeholder="<?= _lang($__language,'channels__form_input_username_placeholder'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channels__form_input_password'); ?> <strong class="text-danger">*</strong></label>
                                            <input type="password" class="form-control custom-bg-input" name="update_password" placeholder="<?= _lang($__language,'channels__form_input_password_placeholder'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channels__form_input_contact'); ?></label>
                                            <input type="text" class="form-control custom-bg-input" name="contact" value="<?= $channel['contact']; ?>" placeholder="<?= _lang($__language,'channels__form_input_contact_placeholder'); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= _lang($__language,'channels__form_input_banner'); ?></label>
                                            <div class="body">
                                                <input type="file" class="dropify" name="banner">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row clearfix mt-7">
                                    <div class="col-md-12">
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
                                                <?= _lang($__language,'channels__form_input_update_button'); ?>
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