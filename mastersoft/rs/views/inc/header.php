<!DOCTYPE html>
<?php 

$font_styling = branch_styling();
if($app_direction == 'rtl')
{
	$rtl_infor = 'direction="rtl" dir="rtl" style="direction: rtl"';
	$rtl_body = 'rtls';
}
else
{
	$rtl_infor = '';
	$rtl_body = '';
}

$active_page_value = isset($active_page) ? $active_page : NULL;
?>
<html lang="en" <?= $rtl_infor; ?>>
	<!--begin::Head-->
	<head><base href="">
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
		<meta name="csrf-token" content="<?= csrf_token(); ?>">
		<title>SarafMaster - <?= $title; ?></title>
		<meta name="description" content="Metronic admin dashboard live demo. Check out all the features of the admin panel. A large number of settings, additional services and widgets." />
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
		<!-- <link rel="canonical" href="https://keenthemes.com/metronic" /> -->
		<!--begin::Fonts-->
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
		<!--end::Fonts-->
		<?php if($app_direction == 'ltr'){?>
		<!--begin::Page Vendors Styles(used by this page)-->
			<link href="<?= url('/'); ?>/assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
			<link href="<?= url('/'); ?>/assets/plugins/custom/fullcalendar/fullcalendar.bundle.css" rel="stylesheet" type="text/css" />
			<!--end::Page Vendors Styles-->
			<!--begin::Global Theme Styles(used by all pages)-->
			<link href="<?= url('/'); ?>/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
			<link href="<?= url('/'); ?>/assets/plugins/custom/prismjs/prismjs.bundle.css" rel="stylesheet" type="text/css" />
			<link href="<?= url('/'); ?>/assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
			<!--end::Global Theme Styles-->
			<!--begin::Layout Themes(used by all pages)-->
			<link href="<?= url('/'); ?>/assets/css/themes/layout/header/base/light.css" rel="stylesheet" type="text/css" />
			<link href="<?= url('/'); ?>/assets/css/themes/layout/header/menu/light.css" rel="stylesheet" type="text/css" />
			<link href="<?= url('/'); ?>/assets/css/themes/layout/brand/dark.css" rel="stylesheet" type="text/css" />
			<link href="<?= url('/'); ?>/assets/css/themes/layout/aside/dark.css" rel="stylesheet" type="text/css" />
		<?php }else{?>
			<!--begin::Page Vendors Styles(used by this page)-->
			<link href="<?= url('/'); ?>/assets/plugins/custom/datatables/datatables.bundle.rtl.css" rel="stylesheet" type="text/css" />
			<link href="<?= url('/'); ?>/assets/plugins/custom/fullcalendar/fullcalendar.bundle.rtl.css" rel="stylesheet" type="text/css" />
			<!--end::Page Vendors Styles-->
			<!--begin::Global Theme Styles(used by all pages)-->
			<link href="<?= url('/'); ?>/assets/plugins/global/plugins.bundle.rtl.css" rel="stylesheet" type="text/css" />
			<link href="<?= url('/'); ?>/assets/plugins/custom/prismjs/prismjs.bundle.rtl.css" rel="stylesheet" type="text/css" />
			<link href="<?= url('/'); ?>/assets/css/style.bundle.rtl.css" rel="stylesheet" type="text/css" />
			<!--end::Global Theme Styles-->
			<!--begin::Layout Themes(used by all pages)-->
			<link href="<?= url('/'); ?>/assets/css/themes/layout/header/base/light.rtl.css" rel="stylesheet" type="text/css" />
			<link href="<?= url('/'); ?>/assets/css/themes/layout/header/menu/light.rtl.css" rel="stylesheet" type="text/css" />
			<link href="<?= url('/'); ?>/assets/css/themes/layout/brand/dark.rtl.css" rel="stylesheet" type="text/css" />
			<link href="<?= url('/'); ?>/assets/css/themes/layout/aside/dark.rtl.css" rel="stylesheet" type="text/css" />
		<?php } ?>

		<!-- persianDatepicker -->
		<link rel="stylesheet" href="<?php echo url('/'); ?>/assets/persianDatepicker-master/css/persianDatepicker-default.css">
		<!--end::Layout Themes-->
		<link rel="shortcut icon" href="<?= url('/'); ?>/assets/media/logos/logo-letter-1.png" />
		<link href="<?= url('/'); ?>/assets/css/custom.css" rel="stylesheet" type="text/css" />

		<!--begin::Global Theme Bundle(used by all pages)-->
		<script src="<?= url('/'); ?>/assets/plugins/global/plugins.bundle.js"></script>
		<script src="<?= url('/'); ?>/assets/plugins/custom/prismjs/prismjs.bundle.js"></script>
		<script src="<?= url('/'); ?>/assets/js/scripts.bundle.js"></script>
		<!--end::Global Theme Bundle-->

		<?php 
		// echo theme_settings('mini_sidebar');exit;
		$calendar = calendar_type();
		$user_list_type = user_list_type();
		$currency_table_data = fetch_table('currencies');
		$branch_id = user_branch_id();
		$sync_host = Config::get('constants.sync_host');
		?>
	</head>
	<!--end::Head-->
	<style type="text/css">
		<?php if($app_direction == 'rtl'){?>
			.pagination{float: left;}
		<?php }else{ ?>
			.pagination{float: right;}
		<?php } ?>


		.aside-menu .menu-nav > .menu-item > .menu-heading .menu-text, .aside-menu .menu-nav > .menu-item > .menu-link .menu-text
		{
			font-size: <?= $font_styling['sidebar_font_size'].'px !important;'; ?>
			font-weight: <?= $font_styling['sidebar_font_weight'].' !important;'; ?>
		}
		.custom-menu-text-style-class{
			font-size: <?= $font_styling['sidebar_font_size'].'px !important;'; ?>
			font-weight: <?= $font_styling['sidebar_font_weight'].' !important;'; ?>
		}

		.table.table-head-custom thead tr, .table.table-head-custom thead th
		{
			font-size: <?= $font_styling['table_head_font_size'].'px !important;'; ?>
			font-weight: <?= $font_styling['table_head_font_weight'].' !important;'; ?>
		}

		thead tr, thead th
		{
			font-size: <?= $font_styling['table_head_font_size'].'px !important;'; ?>
			font-weight: <?= $font_styling['table_head_font_weight'].' !important;'; ?>
		}

		.table.table-head-custom tbody tr, .table.table-head-custom tbody td
		{
			font-size: <?= $font_styling['table_body_font_size'].'px !important;'; ?>
			font-weight: <?= $font_styling['table_body_font_weight'].' !important;'; ?>
		}

		tbody tr, tbody td
		{
			font-size: <?= $font_styling['table_body_font_size'].'px !important;'; ?>
			font-weight: <?= $font_styling['table_body_font_weight'].' !important;'; ?>
		}

	</style>




	<!--begin::Body-->
	<body id="kt_body" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading print-content-only <?= $rtl_body; ?>">
		<!--begin::Main-->
		<!--begin::Header Mobile-->
		<div id="kt_header_mobile" class="header-mobile align-items-center header-mobile-fixed">
			<!--begin::Logo-->
			<a href="index.html">
				<img alt="Logo" src="<?php echo url('/');?>/assets/images/nlogo.png" width="120"/>
			</a>
			<!--end::Logo-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Aside Mobile Toggle-->
				<button class="btn p-0 burger-icon burger-icon-left" id="kt_aside_mobile_toggle">
					<span></span>
				</button>
				<!--end::Aside Mobile Toggle-->
				<!--begin::Header Menu Mobile Toggle-->
				<button class="btn p-0 burger-icon ml-4" id="kt_header_mobile_toggle">
					<span></span>
				</button>

				<button class="btn btn-hover-text-primary p-0 ml-2" id="kt_header_mobile_topbar_toggle">
					<span class="svg-icon svg-icon-xl">
						<!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
						<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
							<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
								<polygon points="0 0 24 0 24 24 0 24" />
								<path d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
								<path d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z" fill="#000000" fill-rule="nonzero" />
							</g>
						</svg>
						<!--end::Svg Icon-->
					</span>
				</button>
				<!--end::Header Menu Mobile Toggle-->
				<!--begin::Topbar Mobile Toggle-->
				<a href="<?= url('/logout'); ?>" class="btn btn-hover-text-primary p-0 ml-2" id="">
					<span class="svg-icon svg-icon-primary svg-icon-xl"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Thunder-circle.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
					    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
					        <rect x="0" y="0" width="24" height="24"/>
					        <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
					        <path d="M12.4208204,17.1583592 L15.4572949,11.0854102 C15.6425368,10.7149263 15.4923686,10.2644215 15.1218847,10.0791796 C15.0177431,10.0271088 14.9029083,10 14.7864745,10 L12,10 L12,7.17705098 C12,6.76283742 11.6642136,6.42705098 11.25,6.42705098 C10.965921,6.42705098 10.7062236,6.58755277 10.5791796,6.84164079 L7.5427051,12.9145898 C7.35746316,13.2850737 7.50763142,13.7355785 7.87811529,13.9208204 C7.98225687,13.9728912 8.09709167,14 8.21352549,14 L11,14 L11,16.822949 C11,17.2371626 11.3357864,17.572949 11.75,17.572949 C12.034079,17.572949 12.2937764,17.4124472 12.4208204,17.1583592 Z" fill="#000000"/>
					    </g>
					</svg><!--end::Svg Icon--></span>
				</a>
				<!--end::Topbar Mobile Toggle-->
			</div>
			<!--end::Toolbar-->
		</div>
		<!--end::Header Mobile-->
		<div class="d-flex flex-column flex-root">
			<!--begin::Page-->
			<div class="d-flex flex-row flex-column-fluid page">