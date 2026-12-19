
<!-- begin::Content--> 
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    

    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::breadcrums-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a href="<?= url('/languages'); ?>" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= _lang($__language,'languages__breadcrums_main'); ?></a>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="text-muted font-weight-bold mr-4"><?= $edit_data['name']; ?></span>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <span class="text-muted font-weight-bold mr-4"><?= _lang($__language,'languages__breadcrums_edit_phrase'); ?></span>
            </div>
            <!--end::breadcrums-->
        </div>
    </div>
    <!--end::Subheader-->


    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Dashboard-->
            <!--begin::Row-->
            <div class="row custom-styling-main-wrapper">
                <div class="col-md-12">
                    <div class="card card-custom">
                        <div class="card-header flex-wrap border-0 pt-2 pb-0">
                            <div class="card-title">
                                <h4 class="card-label"><?= _lang($__language,'languages__edit_phrase_heading'); ?></h4>
                            </div>
                        </div>
                        <div class="card-body -lep-wrap">
                            <form role="form" id="language-phrase-form" action="<?= url('/languages/update-phrase').'/'.$edit_data['uid']; ?>">
                                
                                <?php
                                $accordian_count = 0;
                                foreach($language_details as $group => $group_details){
                                    $accordian_count++;
                                ?>
                                    <div class="accordion accordion-toggle-arrow mb-10" id="accordion-<?= $accordian_count; ?>">
                                        <div class="card">
                                            <div class="card-header bg-success">
                                                <div class="-font-size-13 card-title text-white <?php if($accordian_count > 1){ echo 'collapsed'; } ?>" data-toggle="collapse" data-target="#collapse-<?= $accordian_count; ?>">
                                                    <?= ucwords( str_replace('_', ' ', $group) ); ?>
                                                </div>
                                            </div>
                                            <div id="collapse-<?= $accordian_count; ?>" class="collapse <?php if($accordian_count == 1){ echo 'show'; } ?>" data-parent="#accordion-<?= $accordian_count; ?>">
                                                <div class="card-body">
                                                    
                                                    <div class="row">
                                                        <?php
                                                        foreach($group_details as $key => $value){
                                                        ?>
                                                            <div class="col-md-4 mt-3">
                                                                <div class="form-group">
                                                                    <label><?= ucwords( str_replace('_',' ',explode('__',$key)[1]) ); ?></label>
                                                                    <input type="text" class="form-control form-control-solid custom-bg-input" name="<?= $key; ?>" value="<?= $value; ?>" placeholder="<?= _lang($__language,'languages__edit_phrase_input_placeholder'); ?>">
                                                                </div>
                                                            </div>
                                                        <?php } ?>

                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>

                                <div class="row">
                                    <div class="col-md-12 text-right">
                                        <a class="btn btn-danger btn-sm" href="<?php echo url('/languages'); ?>">
                                            <span class="svg-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <path d="M12.6572352,10 L12.6572352,5.67013288 C12.6572352,5.25591932 12.3214488,4.92013288 11.9072352,4.92013288 C11.7235496,4.92013288 11.5462507,4.98754181 11.4089624,5.10957589 L4.25173515,11.4715556 C3.94214808,11.7467441 3.91426253,12.2207984 4.18945104,12.5303855 C4.19921056,12.541365 4.20929054,12.5520553 4.21967795,12.5624427 L11.3769052,19.7196699 C11.6697984,20.0125631 12.1446721,20.0125631 12.4375653,19.7196699 C12.5782176,19.5790176 12.6572352,19.3882522 12.6572352,19.1893398 L12.6572352,15 C14.0044226,14.9188289 16.8348635,14.9157978 21.1485581,14.9909069 L21.1485586,14.9908794 C21.424644,14.9956866 21.6523523,14.7757721 21.6571595,14.4996868 C21.65721,14.4967857 21.6572352,14.4938842 21.6572352,14.4909827 L21.6572888,10.5050185 C21.6572888,10.2288465 21.4334072,10.0049649 21.1572352,10.0049649 C21.1556184,10.0049649 21.1540016,10.0049728 21.1523849,10.0049884 C16.0216074,10.0547574 13.1898909,10.0530946 12.6572352,10 Z" fill="#000000" fill-rule="nonzero"/>
                                                    </g>
                                                </svg>
                                            </span>
                                            <?= _lang($__language,'languages__edit_phrase_button_back'); ?>
                                        </a>
                                        <button class="btn btn-success btn-sm ml-2" type="submit">
                                            <span class="svg-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <path d="M3,13.5 L19,12 L3,10.5 L3,3.7732928 C3,3.70255344 3.01501031,3.63261921 3.04403925,3.56811047 C3.15735832,3.3162903 3.45336217,3.20401298 3.70518234,3.31733205 L21.9867539,11.5440392 C22.098181,11.5941815 22.1873901,11.6833905 22.2375323,11.7948177 C22.3508514,12.0466378 22.2385741,12.3426417 21.9867539,12.4559608 L3.70518234,20.6826679 C3.64067359,20.7116969 3.57073936,20.7267072 3.5,20.7267072 C3.22385763,20.7267072 3,20.5028496 3,20.2267072 L3,13.5 Z" fill="#000000"/>
                                                    </g>
                                                </svg>
                                            </span>
                                            <?= _lang($__language,'languages__edit_phrase_button_update'); ?>
                                        </button>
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
<!--end::Content-->