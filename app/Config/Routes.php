<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
 
//  frontend  
// $routes->get('/', 'Home::comming');
$routes->get('/', 'Home::index');
$routes->get('kids-names', 'Names::index');
// Student Authentication Routes
$routes->get('login', 'Student\Auth::login');
$routes->get('student-register', 'Student\Auth::register');

$routes->post('student/login-save', 'Student\Auth::loginSave');
$routes->post('student/register-save', 'Student\Auth::registerSave');
$routes->get('student/logout', 'Student\Auth::logout');

// Student Wishlist Routes
$routes->get('student/wishlist', 'Student\Wishlist::index', ['filter' => 'isStudentLoggedIn']);
$routes->post('student/wishlist/toggle', 'Student\Wishlist::toggle', ['filter' => 'isStudentLoggedIn']);

// Frontend Course Listing Routes
$routes->get('courses', 'Course::index');
$routes->get('courses/(:any)', 'Course::category/$1');


$routes->get('about-us','AboutUs::index');
// $routes->get('author/(:any)', 'Author::author/$1');
// $routes->get('author/(:any)/page/(:num)', 'Author::author/$1/$2');
$routes->get('author/(:segment)/page/(:num)', 'Author::author/$1/$2');
$routes->get('author/(:segment)', 'Author::author/$1');
$routes->get('contact-us','ContactUs::index');
$routes->post('contact/save', 'ContactUs::save');
$routes->post('newsletter/subscribe', 'Home::subscribe');
$routes->get('email','TestEmail::index');

// frontEnd login  path
$routes->get('authors-login','Login::login');
$routes->get('register','Login::register');
$routes->post('register-save', 'Login::registerSave');
$routes->post('login-save', 'Login::loginSave');
$routes->get('logout', 'Login::logout');

$routes->post('forgot-password', 'Login::forgotPassword');
$routes->post('verify-otp', 'Login::verifyOtp');
$routes->post('reset-password', 'Login::resetPassword');

$routes->get('profile','Login::myProfile',['filter' => 'isAuthorLoggedIn']);
$routes->post('profile-update','Login::updateProfile',['filter' => 'isAuthorLoggedIn']);
$routes->post(
    'request-author-approval',
    'Login::requestReApproval'
);


/* Admin Panel */
$routes->get('search-blog', 'Home::searchBlogs');

// ADMIN ROUTING
$routes->get('admin', 'Admin\Admin::login');
$routes->post('admin/login', 'Admin\Admin::adminLogin');
$routes->get('admin/logout', 'Admin\Admin::logout');

// Shopping ROUTES
$routes->get('shop', 'Shop::index');
$routes->post('shop/enquiry', 'Shop::submitEnquiry');

// Ask Parent / Ask Child
$routes->get('ask-ruchira', 'AskRequest::index');

$routes->post('ask/parent', 'AskRequest::submitParent');
$routes->post('ask/child', 'AskRequest::submitChild');

$routes->get('admin/dashboard', 'Admin\Admin::dashboard',['filter' => 'isAdminLoggedIn']);
$routes->get('admin/enquiries', 'Admin\Admin::enquiries',['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-enquiry', 'Admin\Admin::deleteEnquiry',['filter' => 'isAdminLoggedIn']);


// System 
$routes->get('admin/system/users', 'Admin\System::users',['filter' => 'isAdminLoggedIn']);
$routes->get('admin/system/add-user', 'Admin\System::addUser',['filter' => 'isAdminLoggedIn']);
$routes->post('admin/system/create-user', 'Admin\System::createUser',['filter' => 'isAdminLoggedIn']);
$routes->get('admin/system/edit-user/(:any)', 'Admin\System::editUser/$1',['filter' => 'isAdminLoggedIn']);
$routes->post('admin/system/update-user', 'Admin\System::updateUser',['filter' => 'isAdminLoggedIn']);


//   Author login 
$routes->get('admin/system/authors', 'Admin\System::author',['filter' => 'isAdminLoggedIn']);
$routes->get('admin/system/add-author', 'Admin\System::addAuthor',['filter' => 'isAdminLoggedIn']);
$routes->post('admin/system/create-author', 'Admin\System::createAuthor',['filter' => 'isAdminLoggedIn']);
$routes->get('admin/system/edit-author/(:any)', 'Admin\System::editAuthor/$1',['filter' => 'isAdminLoggedIn']);
$routes->post('admin/system/update-author', 'Admin\System::updateAuthor',['filter' => 'isAdminLoggedIn']);


// Category Management
$routes->get('admin/categories', 'Admin\Category::index', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/add-category', 'Admin\Category::addCategory', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/create-category', 'Admin\Category::createCategory', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/edit-category/(:any)', 'Admin\Category::editCategory/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-category', 'Admin\Category::updateCategory', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-category', 'Admin\Category::deleteCategory', ['filter' => 'isAdminLoggedIn']);

// ---------------- FEATURED QUESTIONS ROUTES ---------------- //
$routes->get('admin/featured-questions', 'Admin\FeaturedQuestions::index', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/add-featured-question', 'Admin\FeaturedQuestions::add', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/create-featured-question', 'Admin\FeaturedQuestions::create', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/edit-featured-question/(:num)', 'Admin\FeaturedQuestions::edit/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-featured-question', 'Admin\FeaturedQuestions::update', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-featured-question', 'Admin\FeaturedQuestions::delete', ['filter' => 'isAdminLoggedIn']);

//   Blog Management
$routes->get('admin/blogs', 'Admin\Blog::blogs', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/add-blog', 'Admin\Blog::addBlog', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/save-blog', 'Admin\Blog::saveBlog', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/edit-blog/(:any)', 'Admin\Blog::editBlog/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-blog', 'Admin\Blog::updateBlog', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/set-post-of-week', 'Admin\Blog::setPostOfWeek', ['filter' => 'isAdminLoggedIn']);

$routes->post('admin/delete-blog', 'Admin\Blog::deleteBlog', ['filter' => 'isAdminLoggedIn']);

$routes->get('admin/get-categories', 'Admin\Blog::getCategories', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/get-subcategories-by-category', 'Admin\Blog::getSubcategories', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/get-subcategories/(:num)', 'Admin\Blog::getSubcategories/$1', ['filter' => 'isAdminLoggedIn']);

// Subcategory Management
$routes->get('admin/subcategories', 'Admin\Sub_Category::index', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/add-subcategory', 'Admin\Sub_Category::addSubcategory', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/create-subcategory', 'Admin\Sub_Category::createSubcategory', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/edit-subcategory/(:any)', 'Admin\Sub_Category::editSubcategory/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-subcategory', 'Admin\Sub_Category::updateSubcategory', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-subcategory', 'Admin\Sub_Category::deleteSubcategory', ['filter' => 'isAdminLoggedIn']);

// Menu Management
$routes->get('admin/menus', 'Admin\Menus::menus', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/add-menu', 'Admin\Menus::addMenu', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/create-menu', 'Admin\Menus::createMenu', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/edit-menu/(:any)', 'Admin\Menus::editMenu/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-menu', 'Admin\Menus::updateMenu', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-menu', 'Admin\Menus::deleteMenu', ['filter' => 'isAdminLoggedIn']);


// ---------------- PRODUCTS ROUTES ---------------- //

//Product  Category Management
$routes->get('admin/product-categories', 'Admin\ProductCategory::index', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/add-product-category', 'Admin\ProductCategory::addCategory', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/create-product-category', 'Admin\ProductCategory::createCategory', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/edit-product-category/(:any)', 'Admin\ProductCategory::editCategory/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-product-category', 'Admin\ProductCategory::updateCategory', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-product-category', 'Admin\ProductCategory::deleteCategory', ['filter' => 'isAdminLoggedIn']);

// Kids Names Management
$routes->get('admin/kids-names', 'Admin\KidsNames::index', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/add-kids-name', 'Admin\KidsNames::addName', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/create-kids-name', 'Admin\KidsNames::createName', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/edit-kids-name/(:any)', 'Admin\KidsNames::editName/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-kids-name', 'Admin\KidsNames::updateName', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-kids-name', 'Admin\KidsNames::deleteName', ['filter' => 'isAdminLoggedIn']);


$routes->get('admin/products', 'Admin\Products::index', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/add-product', 'Admin\Products::addProduct', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/create-product', 'Admin\Products::createProduct', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/edit-product/(:any)', 'Admin\Products::editProduct/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-product', 'Admin\Products::updateProduct', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-product', 'Admin\Products::deleteProduct', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/delete-product-image/(:num)/(:any)', 'Admin\Products::deleteProductImage/$1/$2', ['filter' => 'isAdminLoggedIn']);

// Course Category Management
$routes->get('admin/course-categories', 'Admin\CourseCategory::index', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/add-course-category', 'Admin\CourseCategory::addCategory', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/create-course-category', 'Admin\CourseCategory::createCategory', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/edit-course-category/(:any)', 'Admin\CourseCategory::editCategory/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-course-category', 'Admin\CourseCategory::updateCategory', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-course-category', 'Admin\CourseCategory::deleteCategory', ['filter' => 'isAdminLoggedIn']);

// Course Level Management
$routes->get('admin/course-levels', 'Admin\CourseLevel::index', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/add-course-level', 'Admin\CourseLevel::addLevel', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/create-course-level', 'Admin\CourseLevel::createLevel', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/edit-course-level/(:any)', 'Admin\CourseLevel::editLevel/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-course-level', 'Admin\CourseLevel::updateLevel', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-course-level', 'Admin\CourseLevel::deleteLevel', ['filter' => 'isAdminLoggedIn']);

// Instructor Management
$routes->get('admin/instructors', 'Admin\Instructor::index', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/add-instructor', 'Admin\Instructor::addInstructor', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/create-instructor', 'Admin\Instructor::createInstructor', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/edit-instructor/(:any)', 'Admin\Instructor::editInstructor/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-instructor', 'Admin\Instructor::updateInstructor', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-instructor', 'Admin\Instructor::deleteInstructor', ['filter' => 'isAdminLoggedIn']);

// Course Language Management
$routes->get('admin/course-languages', 'Admin\CourseLanguage::index', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/add-course-language', 'Admin\CourseLanguage::addLanguage', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/create-course-language', 'Admin\CourseLanguage::createLanguage', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/edit-course-language/(:any)', 'Admin\CourseLanguage::editLanguage/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-course-language', 'Admin\CourseLanguage::updateLanguage', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-course-language', 'Admin\CourseLanguage::deleteLanguage', ['filter' => 'isAdminLoggedIn']);

// Course Management
$routes->get('admin/courses', 'Admin\Course::index', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/add-course', 'Admin\Course::addCourse', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/create-course', 'Admin\Course::createCourse', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/edit-course/(:num)', 'Admin\Course::editCourse/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-course', 'Admin\Course::updateCourse', ['filter' => 'isAdminLoggedIn']);

$routes->get('admin/course-media/(:num)', 'Admin\Course::courseMedia/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-course-media', 'Admin\Course::updateCourseMedia', ['filter' => 'isAdminLoggedIn']);

$routes->get('admin/course-curriculum/(:num)', 'Admin\Course::courseCurriculum/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/add-module', 'Admin\Course::addModule', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-module', 'Admin\Course::updateModule', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-course', 'Admin\Course::deleteCourse', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-module', 'Admin\Course::deleteModule', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-lesson',  'Admin\Course::deleteLesson',  ['filter' => 'isAdminLoggedIn']);



$routes->get('admin/course-lessons/(:num)', 'Admin\Course::lessonList/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/add-lesson', 'Admin\Course::addLesson', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-lesson', 'Admin\Course::updateLesson', ['filter' => 'isAdminLoggedIn']);


$routes->get('admin/course-seo/(:num)', 'Admin\Course::courseSeo/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-course-seo', 'Admin\Course::updateCourseSeo', ['filter' => 'isAdminLoggedIn']);

$routes->get('admin/course-review/(:num)', 'Admin\Course::courseReview/$1', ['filter' => 'isAdminLoggedIn']);

// Course Coupon Management
$routes->get('admin/course-coupons', 'Admin\CourseCoupon::index', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/add-course-coupon', 'Admin\CourseCoupon::addCoupon', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/create-course-coupon', 'Admin\CourseCoupon::createCoupon', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/edit-course-coupon/(:num)', 'Admin\CourseCoupon::editCoupon/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-course-coupon', 'Admin\CourseCoupon::updateCoupon', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/delete-course-coupon', 'Admin\CourseCoupon::deleteCoupon', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/toggle-coupon-status', 'Admin\CourseCoupon::toggleStatus', ['filter' => 'isAdminLoggedIn']);




$routes->get('admin/delete-product-gallery-image/(:num)/(:any)', 'Admin\Products::deleteProductGalleryImage/$1/$2', ['filter' => 'isAdminLoggedIn']);





$routes->post('admin/delete-product-gallery-image', 'Admin\Products::deleteProductGalleryImage', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/product-enquiries', 'Admin\Products::allProductEnquiries',['filter' => 'isAdminLoggedIn']);

$routes->post('admin/delete-product-enquiry', 'Admin\Products::deleteProductEnquiry', ['filter' => 'isAdminLoggedIn']);

// ---------------- HEALTH TIPS ROUTES ---------------- //
$routes->get('admin/health-tips', 'Admin\Health_Tips::index', ['filter' => 'isAdminLoggedIn']);
$routes->get('admin/add-health-tip', 'Admin\Health_Tips::addHealthTip', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/create-health-tip', 'Admin\Health_Tips::createHealthTip', ['filter' => 'isAdminLoggedIn']);

$routes->get('admin/edit-health-tip/(:num)', 'Admin\Health_Tips::editHealthTip/$1', ['filter' => 'isAdminLoggedIn']);
$routes->post('admin/update-health-tip', 'Admin\Health_Tips::updateHealthTip', ['filter' => 'isAdminLoggedIn']);

$routes->post('admin/delete-health-tip', 'Admin\Health_Tips::deleteHealthTip', ['filter' => 'isAdminLoggedIn']);

$routes->get('admin/blog-approvals', 'Admin\Blog::approvalBlogs', ['filter' => 'isAdminLoggedIn']); 
$routes->post('admin/reject-blog', 'Admin\Blog::rejectBlog', ['filter' => 'isAdminLoggedIn']);
    $routes->post('admin/approve-blog', 'Admin\Blog::approveBlog', ['filter' => 'isAdminLoggedIn']);

// routees for  author approval 
$routes->get(
    'admin/login-approval',
    'Admin\AuthorApproval::approvalAuthors', ['filter' => 'isAdminLoggedIn']
);

$routes->post(
    'admin/approve-author',
    'Admin\AuthorApproval::approveAuthor', ['filter' => 'isAdminLoggedIn']
);

$routes->post(
    'admin/reject-author',
    'Admin\AuthorApproval::rejectAuthor', ['filter' => 'isAdminLoggedIn']
);

$routes->get('admin/ask-requests/parent', 'Admin\AskRequests::parentRequests', ['filter' => 'isAdminLoggedIn']);

$routes->post('admin/ask-requests/delete-parent', 'Admin\AskRequests::deleteParentRequest', ['filter' => 'isAdminLoggedIn']);

$routes->get('admin/ask-requests/child', 'Admin\AskRequests::childRequests', ['filter' => 'isAdminLoggedIn']);

$routes->post('admin/ask-requests/delete-child', 'Admin\AskRequests::deleteChildRequest', ['filter' => 'isAdminLoggedIn']);
// Author Login 

$routes->get('author-login', 'AuthorLogin\Admin::login');
$routes->post('author-login/login', 'AuthorLogin\Admin::adminLogin');
$routes->get('author-login/logout', 'AuthorLogin\Admin::logout');
// FINANCE MANAGER ROUTING START
$routes->post('author-login/send-login-otp', 'AuthorLogin\Admin::sendOtp');
$routes->post('author-login/verify-login-otp', 'AuthorLogin\Admin::verifyOtp');


$routes->get('author-login/dashboard', 'AuthorLogin\Admin::dashboard', ['filter' => 'isAuthorLoggedIn']);
$routes->get('author-login/get-subcategories', 'AuthorLogin\Blog::getSubcategories', ['filter' => 'isAuthorLoggedIn']);
//   Blog Management
$routes->get('author-login/blogs', 'AuthorLogin\Blog::blogs', ['filter' => 'isAuthorLoggedIn']);
$routes->get('author-login/add-blog', 'AuthorLogin\Blog::addBlog', ['filter' => 'isAuthorLoggedIn']);
$routes->post('author-login/save-blog', 'AuthorLogin\Blog::saveBlog', ['filter' => 'isAuthorLoggedIn']);
$routes->get('author-login/edit-blog/(:any)', 'AuthorLogin\Blog::editBlog/$1', ['filter' => 'isAuthorLoggedIn']);
$routes->post('author-login/update-blog', 'AuthorLogin\Blog::updateBlog', ['filter' => 'isAuthorLoggedIn']);
$routes->post('author-login/set-post-of-week', 'AuthorLogin\Blog::setPostOfWeek', ['filter' => 'isAuthorLoggedIn']);

$routes->post('author-login/delete-blog', 'AuthorLogin\Blog::deleteBlog', ['filter' => 'isAuthorLoggedIn']);

$routes->get('author-login/get-subcategories-by-category', 'AuthorLogin\Blog::getSubcategories', ['filter' => 'isAuthorLoggedIn']);
$routes->get('author-login/get-subcategories/(:num)', 'AuthorLogin\Blog::getSubcategories/$1', ['filter' => 'isAuthorLoggedIn']);
$routes->get('author-login/rejected-blogs', 'AuthorLogin\Blog::rejectedBlogs', ['filter' => 'isAuthorLoggedIn']);


    $routes->post('request-author-login-reapproval', 'AuthorLogin\Admin::requestReApproval');

$routes->get('author-login/get-categories','AuthorLogin\Blog::getCategories', ['filter' => 'isAuthorLoggedIn']);

// ---------- LEVEL ROUTES MUST COME FIRST ----------

// AUTHOR ROUTES MUST COME FIRST

// then your menu/category/subcategory routes BELOW

// LEVEL 10
$routes->get('blog/(:any)', 'Blogs::blogContent/$1');
$routes->get('all-parent-podcasts','Home::allPopularPodcasts');
$routes->get('all-parenting-reads', 'Home::allPopularReads');

$routes->get('(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)',
    'Blogs::level10/$1/$2/$3/$4/$5/$6/$7/$8/$9/$10/$11');

// LEVEL 9
$routes->get('(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)',
    'Blogs::level9/$1/$2/$3/$4/$5/$6/$7/$8/$9/$10');

// LEVEL 8
$routes->get('(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)',
    'Blogs::level8/$1/$2/$3/$4/$5/$6/$7/$8/$9');

// LEVEL 7
$routes->get('(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)',
    'Blogs::level7/$1/$2/$3/$4/$5/$6/$7/$8');

// LEVEL 6
$routes->get('(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)',
    'Blogs::level6/$1/$2/$3/$4/$5/$6/$7');

// LEVEL 5
$routes->get('(:segment)/(:segment)/(:segment)/(:segment)/(:segment)/(:segment)',
    'Blogs::level5/$1/$2/$3/$4/$5/$6');

// LEVEL 4
$routes->get('(:segment)/(:segment)/(:segment)/(:segment)/(:segment)',
    'Blogs::level4/$1/$2/$3/$4/$5');

// KEEP DYNAMIC BELOW ALL THESE
// LEVEL 3 (4 segments)
$routes->get('(:segment)/(:segment)/(:segment)/(:segment)', 'Blogs::subcategoryLevel3/$1/$2/$3/$4');
// DYNAMIC ROUTE (must be below level routes)
$routes->get('(:segment)/(:segment)/(:any)', 'Blogs::unlimited/$1/$2/$3');

$routes->get('(:segment)/(:segment)/(:any)', 'Blogs::dynamicSubcategory/$1/$2/$3');
// LEVEL 2
$routes->get('(:segment)/(:segment)', 'Blogs::category/$1/$2');



