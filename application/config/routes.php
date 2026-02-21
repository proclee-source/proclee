<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'Welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;
$route['legal'] = 'Welcome/legal';
$route['legal/ed-list'] = 'Welcome/ed_list';
$route['legal/act-laws'] = 'Welcome/act_laws';
$route['legal/legalformat'] = 'Welcome/legalformat';
$route['legal/publicnotice'] = 'Welcome/publicnotice';
$route['notice/(:any)'] = 'Welcome/notice_detail/$1';

$route['legal/advocate'] = 'Welcome/advocate';
$route['legal/rera-approved-projects'] = 'Welcome/rera_approved_projects';
$route['legal/tncp-approved-projects'] = 'Welcome/T_CP_approved_projects';
$route['legal/tncp-update-form'] = 'Welcome/tncp_update_form';
$route['legal/auction-notices'] = 'Welcome/auction_notices';
$route['legal/rera-approved-update-form'] = 'Welcome/rera_approved_update_form';
$route['legal/tncp-approved-add-form'] = 'Welcome/tncp_approved_add_form';
$route['legal/loan-consultant'] = 'Welcome/loan_consultant';
$route['legal/loan-consultant-update-form'] = 'Welcome/loan_consultant_update_form';
$route['legal/rera-litigation'] = 'Welcome/rera_litigation';
$route['legal/rera-litigation-update-form'] = 'Welcome/rera_litigation_update_form';
$route['admin/Auction/delete'] = 'admin/Auction/delete';
$route['admin/Propertycourt/delete'] = 'admin/Propertycourt/delete';
$route['verify-public-notices-in-newspapers'] = 'Welcome/publicnotice';
$route['welcome/property-attached-by-govt'] = 'Welcome/ed_list';
$route['project-master-files'] = 'builders';




$route['legal/advocate_advisor_search'] = 'Welcome/advocate_advisor_search';
$route['legal/real-estate'] = 'Welcome/real_estate';
$route['legal/real-estate-update-form'] = 'Welcome/real_estate_update_form';
$route['legal/property_consultant_input_form'] = 'Welcome/property_consultant_input_form';
$route['legal/save_rera_approved_project'] = 'Welcome/save_rera_approved_project';
$route['legal/auction-notice-update-form'] = 'Welcome/auction_notice_update_form';
$route['legal/save_auction_notices'] = 'Welcome/save_auction_notices';
$route['legal/property-court-cases'] = 'Welcome/property_court_notices';
$route['legalformat/(:any)'] = 'Welcome/legalformate_category/$1';
$route['notice/(:any)'] = 'Welcome/noticeform/$1';

$route['legal/public-notice-update-form'] = 'Welcome/public_notice_update_form';
$route['property/(:any)'] = 'Welcome/property/$1';
$route['download_form'] = 'Welcome/download_form';
$route['advocate_form'] = 'Welcome/advocate_form';
$route['property_consultant_form'] = 'Welcome/property_consultant_form';
$route['download_cat'] = 'Welcome/download_cat';
$route['certificates'] = 'Welcome/serchcertificate';
$route['certificate'] = 'Admin_logins/certificatedownload';
$route['get_serchcertificate'] = 'Welcome/get_serchcertificate';
$route['certificate-contact'] = 'Welcome/certificate_contact';
$route['certificate-success'] = 'Welcome/certificate_success';
$route['propertyservice/property-portfolio-management'] = 'Welcome/property_portfolio_management';
$route['propertyservice/property-management'] = 'Welcome/property_management';
$route['propertyservice/real-estate-investment-group'] = 'Welcome/property_investment';
$route['property_enquiry'] = 'Welcome/property_enquiry';
$route['property_enquiry_pi'] = 'Welcome/property_enquiry';
$route['get_more'] = 'Welcome/get_more';
$route['property-news/(:any)'] = 'Welcome/propertynews/$1'; 
$route['instant-property-check'] = 'Welcome/instant_property_check';
$route['get_serchcertificate_instant_property'] = 'Welcome/get_serchcertificate_instant_property';

$route['legal/property-court-update-form'] = 'Welcome/property_court_update_form';
$route['legal/loanconsultant_update'] = 'Welcome/loanconsultant_update';
$route['legal/realestate_update'] = 'Welcome/realestate_update';
$route['legal/propertylegal_update'] = 'Welcome/propertylegal_update';
$route['feedback-form'] = 'Welcome/feedback_form';
$route['legal/property-verification-report-update-form'] = 'Welcome/property_verification_report_update_form';
$route['all-property-news'] = 'Welcome/allpropertynews';



$route[ADMIN_URL.'/ed-list'] = 'admin/ed_list/index';
$route[ADMIN_URL.'/ed-list/add'] = 'admin/ed_list/add';
$route[ADMIN_URL.'/ed-list/add_post'] = 'admin/ed_list/add_post';
$route[ADMIN_URL.'/ed-list/edit/(:num)'] = 'admin/ed_list/edit/$1';
$route[ADMIN_URL.'/ed-list/edit_post/(:num)'] = 'admin/ed_list/edit_post/$1';
$route[ADMIN_URL.'/ed-list/delete/(:num)'] = 'admin/ed_list/delete/$1';
$route[ADMIN_URL.'/ed-list/download-template'] = 'admin/ed_list/download_template';
$route[ADMIN_URL.'/ed-list/export'] = 'admin/ed_list/export';
$route[ADMIN_URL.'/ed-list/import'] = 'admin/ed_list/import';

$route[ADMIN_URL.'/propertyact']='admin/Propertyact';
$route[ADMIN_URL.'/propertyact/(:any)']='admin/Propertyact/$1';
$route[ADMIN_URL.'/propertyact/(:any)/(:any)']='admin/Propertyact/$1/$2';

$route[ADMIN_URL.'/advocates']='admin/advocates';
$route[ADMIN_URL.'/advocates/(:any)']='admin/advocates/$1';
$route[ADMIN_URL.'/advocates/(:any)/(:any)']='admin/advocates/$1/$2';
$route[ADMIN_URL.'/advocates/activateStatus']='admin/advocates/activateStatus';

$route[ADMIN_URL.'/notice']='admin/notice';
$route[ADMIN_URL.'/notice/(:any)']='admin/notice/$1';
$route[ADMIN_URL.'/notice/(:any)/(:any)']='admin/notice/$1/$2';

$route[ADMIN_URL.'/location']='admin/location';
$route[ADMIN_URL.'/location/(:any)']='admin/location/$1';
$route[ADMIN_URL.'/location/(:any)/(:any)']='admin/location/$1/$2';

$route[ADMIN_URL.'/legalformat']='admin/legalformat';
$route[ADMIN_URL.'/legalformat/(:any)']='admin/legalformat/$1'; 
$route[ADMIN_URL.'/legalformat/(:any)/(:any)']='admin/legalformat/$1/$2';

$route[ADMIN_URL.'/rera']='admin/rera';
$route[ADMIN_URL.'/rera/(:any)']='admin/rera/$1';
$route[ADMIN_URL.'/rera/(:any)/(:any)']='admin/rera/$1/$2';

$route[ADMIN_URL.'/tcp']='admin/tcp';
$route[ADMIN_URL.'/tcp/(:any)']='admin/tcp/$1';
$route[ADMIN_URL.'/tcp/(:any)/(:any)']='admin/tcp/$1/$2';
$route[ADMIN_URL.'/tcp/deleteRecord/(:any)/(:any)'] = 'admin/tcp/deleteRecord/$1/$2';

$route[ADMIN_URL.'/auction']='admin/auction';
$route[ADMIN_URL.'/auction/(:any)']='admin/auction/$1';
$route[ADMIN_URL.'/auction/(:any)/(:any)']='admin/auction/$1/$2';

$route[ADMIN_URL.'/propertycourt']='admin/propertycourt';
$route[ADMIN_URL.'/propertycourt/(:any)']='admin/propertycourt/$1';
$route[ADMIN_URL.'/propertycourt/(:any)/(:any)']='admin/propertycourt/$1/$2';

$route[ADMIN_URL.'/propertyportfolio']='admin/propertyportfolio';
$route[ADMIN_URL.'/propertyportfolio/(:any)']='admin/propertyportfolio/$1';
$route[ADMIN_URL.'/propertyportfolio/(:any)/(:any)']='admin/propertyportfolio/$1/$2';

$route[ADMIN_URL.'/propertymanagement']='admin/propertymanagement';
$route[ADMIN_URL.'/propertymanagement/(:any)']='admin/propertymanagement/$1';
$route[ADMIN_URL.'/propertymanagement/(:any)/(:any)']='admin/propertymanagement/$1/$2';

$route[ADMIN_URL.'/user']='admin/user';
$route[ADMIN_URL.'/user/(:any)']='admin/user/$1';
$route[ADMIN_URL.'/user/(:any)/(:any)']='admin/user/$1/$2';

$route[ADMIN_URL]='Admin_logins';
$route[ADMIN_URL.'/(:any)']='Admin_logins/$1';
$route[ADMIN_URL.'/(:any)/(:any)']='Admin_logins/$1/$2';

$route['admin_logins/delete_auction'] = 'admin_logins/delete_auction';

$route['video'] = 'Welcome/video';
$route['blog'] = 'Welcome/blog';
$route['blog/(:any)'] = 'Welcome/single_blog/$1'; 
$route['blog/(:num)/contact'] = 'welcome/blog_contact/$1';
$route['faq'] = 'Welcome/faq';
$route['contact-us'] = 'Welcome/contact';
$route['user-login'] = 'Welcome/user_login_form';
$route['reset-password'] = 'Welcome/reset_password';
$route['forgot-password'] = 'Welcome/forgot_password';
$route['verify-otp'] = 'Welcome/verify_otp';
$route['verify-otp-signup'] = 'Welcome/verify_otp_signup';
$route['user-signup'] = 'Welcome/user_signup_form';
$route['terms-and-conditions'] = 'Welcome/terms_condition';
$route['refund-policy'] = 'Welcome/refund_policy';
$route['privacy-policy'] = 'Welcome/privacy_policy';
$route['shipping'] = 'Welcome/shipping_policy';
$route['disclaimer'] = 'Welcome/disclaimer';
$route['career'] = 'Welcome/career';
$route['about-us'] = 'Welcome/about_us';
$route['sitemap'] = 'Welcome/sitemap';
$route['coming_soon'] = 'Welcome/coming_soon';
$route['feedback-form'] = 'Welcome/feedback_form';
$route['subscription'] = 'welcome/subscription_view';
$route['profile'] = 'subscription/profile';
$route['certificate_form'] = 'welcome/certificate_form';
$route['index.php/admin_logins/certificates'] = 'admin_logins/certificates';
$route['index.php/admin_logins/certificate_details/(:num)'] = 'admin_logins/certificate_details/$1';
$route['login/google_login'] = 'login/google_login';
$route['login/google-pre-signup'] = 'login/google_pre_signup';
$route['login/google-verify-otp'] = 'login/google_verify_otp';
// $route['login/google_callback'] = 'login/google_callback';
$route['google_callback'] = 'login/google_callback';
$route['logout'] = 'login/logout';


$route['admin/litigation_list'] = 'admin_logins/litigation_list';
$route['admin/litigation_add'] = 'admin_logins/litigation_add';
$route['admin/litigation_edit'] = 'admin_logins/litigation_edit';
$route['admin/litigation_delete'] = 'admin_logins/litigation_delete';
$route['admin/litigation_import'] = 'admin_logins/litigation_import';
$route['api/Authentication/generate_certificate'] = 'api/Authentication/generate_certificate';
$route['sampda638255'] = 'welcome/property_registration_verification';
$route['title-check'] = 'welcome/title_check_view';
$route['admin/toggleRightClick'] = 'admin_logins/toggleRightClick';
$route['get-address-suggestions'] = 'welcome/get_address_suggestions';

//auction alert
$route['auction-alert'] = 'AuctionAlertController/showForm';
$route['auction-alert/send-otp'] = 'AuctionAlertController/sendOtp';
$route['auction-alert/verify-otp'] = 'AuctionAlertController/verifyOtp';
$route['auction-alert/districts'] = 'AuctionAlertController/getDistricts';
$route['auction-alert/submit'] = 'AuctionAlertController/submitForm';
$route['auction-alert/AlertRazorPayOrder'] = 'AuctionAlertController/AlertRazorPayOrder';
$route['auction-alert/paymentSuccess'] = 'AuctionAlertController/paymentSuccess';
$route['auction-alert/check_free_auction_payment_limit'] = 'AuctionAlertController/check_free_auction_payment_limit';
$route['auction-alert/resend-otp'] = 'AuctionAlertController/resendOtp';




// Main auction page
$route['bank-auction'] = 'BankAuctionController/index';
$route['bank-auction/send_otp'] = 'BankAuctionController/send_otp';
$route['bank-auction/verify_otp'] = 'BankAuctionController/verify_otp';
$route['bank-auction/submit_auction'] = 'BankAuctionController/submit_auction';

// Admin bank auction
$route['admin/auction_list'] = 'BankAuctionController/auction_list';


// Route for Google login
$route['api/google_login']['post'] = 'api/GoogleAuth/google_login_post';
$route['api/google_login']['get']  = 'api/GoogleAuth/google_login_post';


$route['live-auction-subscription'] = 'LiveAuctionSubscriptionController/index';
$route['live-auction-subscribe'] = 'LiveAuctionSubscriptionController/subscribe';
$route['live-auction-use-unlock'] = 'LiveAuctionSubscriptionController/use_unlock';


// Live Auction Subscription Admin Routes
$route['superadmin/live_auction_subscription'] = 'admin/LiveAuctionSubscriptionController/index';
$route['superadmin/live_auction_subscription/(:num)'] = 'admin/LiveAuctionSubscriptionController/index/$1';

$route['index-new'] = 'Welcome/index_new';

$route['index-home'] = 'Welcome/index_home';
