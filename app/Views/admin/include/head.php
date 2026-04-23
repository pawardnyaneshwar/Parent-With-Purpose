<!--  Title -->
    <title><?php echo $metatitle ?> | Parent Purpose</title>
    <!--  Required Meta Tag -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="handheldfriendly" content="true" />
    <meta name="MobileOptimized" content="width" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <meta name="keywords" content="hostels near me" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!--  Favicon -->
<link rel="icon" type="image/png" href="<?= base_url('public/front/images/favicon.png') ?>">
    <!-- Core Css -->
    <link  id="themeColors"  rel="stylesheet" href="<?php echo base_url('back/dist/css/style.min.css') ?>" />
    <link rel="stylesheet" href="<?php echo base_url('back/dist/libs/owl.carousel/dist/assets/owl.carousel.min.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?php echo base_url('back/dist/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css') ?>" />
    <link rel="stylesheet" href="<?php echo base_url('back/dist/libs/select2/dist/css/select2.min.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" integrity="sha384-4LISF5TTJX/fLmGSxO53rV4miRxdg84mZsxmO8Rx5jGtp/LbrixFETvWa5a6sESd" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo base_url('front/assets/css/default.css') ?>" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
/* Hide CKEditor security warning */
.cke_notification_warning,
.cke_notification {
    display: none !important;
}
.text-primary {
    color: #4b0082 !important;
}
.blog-title {
    width: 300px;          /* IMPORTANT */
    min-width: 260px;      /* prevent shrinking */
    max-width: 350px;

    white-space: normal;   /* allow wrapping */
    word-break: normal;   /* ⛔ STOP breaking every word */
    overflow-wrap: break-word;

    line-height: 1.5;
}
.radial-gradient::before {
    background: radial-gradient(#e3bcff, #e3bcff, #e3bcff) 0 0 / 400% 400% !important;
}
.nav-link:focus, .nav-link:hover {
    color: #4b0082 !important;
}

.btn-check:checked+.btn, .btn.active, .btn.show, .btn:first-child:active, :not(.btn-check)+.btn:active {
    border-color: #7003bf !important;
}

.btn:hover {
    background-color: #7003bf !important;
}

.text-right
{
    text-align:right !important;
}
.filtercolmn {
background: #49beff17 !important;
padding: 15px;
box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
margin-bottom: 30px;
}

.fw600 {
	font-weight: 600 !important;
}
.bg-light-info {
  background-color: #e3bcff !important;   /* Purple */
}
.sidebar-nav ul .sidebar-item .sidebar-link:hover {
    background-color: #e3bcff !important;
    color: #3b2c47 !important;
}
.nav-icon-hover:hover::before {
    
    background-color: #e3bcff !important;
}
link:hover {
    color: #4b0082 !important;
}
.table-responsive .dataTables_wrapper .dataTables_paginate .paginate_button.current {
    color: #fff;
    background-color: #4b0082 !important;
    border-color: #4b0082 !important;
}

.bg-warning-soft {
	background: #ffc10710 !important;
}

.body-wrapper>.container-fluid {
    max-width: 100%;
}
/*.table-responsive {*/
    /*overflow-x: clip !important;*/
/*    overflow-y: clip !important;*/
/*    -webkit-overflow-scrolling: touch;*/
/*}*/
div.dataTables_wrapper div.dataTables_paginate {
	margin-bottom: 22px;
}

.brand-logo {
	border-bottom: 1px solid #ebeaea;
	margin-bottom: 5px;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
	background-color: #ebf3fe;
	color: black;
}

.select2-container--default.select2-container--focus .select2-selection--multiple {
	border: solid #e4e9f2 1px;
	outline: 0;
}

.fw600 {
	font-weight: 600;
}

.sidebar-nav ul .sidebar-item .sidebar-link {
	color: #000000;
}

table {
	white-space: nowrap;
}
.pagination {
	display: flex;
	list-style: none;
	padding: 0;
	align-content: flex-start;
	flex-wrap: wrap;
}

li.pagination-item {
	height: 40px;
}

.pagination a {
	text-decoration: none;
	color: #2C5C83;
	background: #fff;
	padding: 8px 12px;
	margin: 2px;
	border: 1px solid #2C5C83;
	border-radius: 4px;
	transition: background-color 0.3s;
}

.pagination a:hover {
	background-color: #2C5C83;
	color: #fff;
	border: 1px solid #2C5C83;
}

.pagination .active a {
	background-color: #2c5c83;
	color: #f9f9f9;
}

.pagination .disabled {
	color: #ccc;
	pointer-events: none;
}

.pagination-container {
	display: flex;
	justify-content: center;
}
 /* Basic Pagination Styles End*/
.table {
	--bs-table-color-type: initial;
	--bs-table-bg-type: initial;
	--bs-table-color-state: initial;
	--bs-table-bg-state: initial;
	--bs-table-color: #000000;
	--bs-table-bg: var(--bs-body-bg);
	--bs-table-border-color: #ebf1f6;
	--bs-table-accent-bg: transparent;
	--bs-table-striped-color: var(--bs-body-color);
	--bs-table-striped-bg: #EAEFF4;
	--bs-table-active-color: var(--bs-body-color);
	--bs-table-active-bg: rgba(0, 0, 0, 0.1);
	--bs-table-hover-color: var(--bs-body-color);
	--bs-table-hover-bg: #F6F9FC;
	width: 100%;
	margin-bottom: 1rem;
	vertical-align: top;
	border-color: var(--bs-table-border-color);
}

.sidebar-nav ul .sidebar-item.selected>.sidebar-link, .sidebar-nav ul .sidebar-item.selected>.sidebar-link.active, .sidebar-nav ul .sidebar-item>.sidebar-link.active {
	background-color: #4b0082;
	color: #fff;
}

.btn-primary {
	background-color: #4b0082;
	border-color: #4b0082;
}

.table-responsive .dataTables_wrapper .dataTables_paginate .paginate_button {
	cursor: pointer;
}

tr.sticky-head {
	background-color: #ecf2ff !important;
	position: sticky;
	top: 0;
	z-index: 2;
}

.sticky-head th {
	background-color: #ecf2ff !important;
}

.sticky-name {
	position: sticky;
	left: 0;
	z-index: 1;
}

th.sticky-name {
	z-index: 3;
}

td.sticky-name {
	background-color: #ecf2ff !important;
}

.table-container {
	width: 100%;
	overflow: scroll;
	max-height: 500px;
	position: relative;
}
.btn-danger {
    --bs-btn-color: #fff;
    --bs-btn-bg: #ff2b2b;
    --bs-btn-border-color: #ff2b2b;
    --bs-btn-hover-color: #fff;
    --bs-btn-hover-bg: #c93333;
    --bs-btn-hover-border-color: #c86e56;
    --bs-btn-focus-shadow-rgb: 251,155,129;
    --bs-btn-active-color: #fff;
    --bs-btn-active-bg: #c93333;
    --bs-btn-active-border-color: #bc6750;
    --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
    --bs-btn-disabled-color: #fff;
    --bs-btn-disabled-bg: #ff2b2b;
    --bs-btn-disabled-border-color: #ff2b2b;
}

.select2-container--default .select2-selection--single {
    height: 38px !important;
    padding: 6px 12px;
    border: 1px solid #ced4da;
    border-radius: 4px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 37px;
    position: absolute;
    top: 1px;
    right: 1px;
    width: 20px;
}
</style>