<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Routes — yesminegharbi.com
 *
 * @var RouteCollection $routes
 */

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

//--------------------------------------------------------------------
// PAGES PUBLIQUES
//--------------------------------------------------------------------
$routes->get('/',                        'Home::index',                    ['as' => 'home']);
$routes->get('/formations',              'Formations::index',               ['as' => 'formations']);
$routes->get('/formations/(:segment)',   'Formations::detail/$1',           ['as' => 'formation-detail']);
$routes->get('/actualites',               'News::index',                      ['as' => 'news']);
$routes->get('/actualites/(:segment)',    'News::detail/$1',                  ['as' => 'news-detail']);
$routes->get('/guides',                   'Guides::index',                    ['as' => 'guides']);
$routes->get('/guides/(:segment)',        'Guides::detail/$1',                ['as' => 'guide-detail']);
$routes->get('/recherche',                 'Search::index',                     ['as' => 'search']);
$routes->get('/ressources',              'Ressources::index',               ['as' => 'ressources']);
$routes->get('/ressources-gratuites',    'Ressources::gratuites',           ['as' => 'ressources-gratuites']);
$routes->get('/ressources-premium',      'Ressources::premium',             ['as' => 'ressources-premium']);
$routes->get('/ressources/acheter/(:segment)', 'Ressources::checkout/$1',   ['as' => 'ressource-checkout']);
$routes->post('/ressources/acheter/(:segment)', 'Ressources::checkoutSubmit/$1', ['as' => 'ressource-checkout-submit']);
$routes->get('/ressources/download/request-code/(:segment)', 'Ressources::requestDownloadCode/$1', ['as' => 'ressource-download-request-code']);
$routes->get('/ressources/download/verification/(:segment)', 'Ressources::downloadVerificationForm/$1', ['as' => 'ressource-download-verification']);
$routes->post('/ressources/download/verification/(:segment)', 'Ressources::verifyDownloadCode/$1', ['as' => 'ressource-download-verification-submit']);
$routes->get('/ressources/download/(:segment)', 'Ressources::download/$1', ['as' => 'ressource-download']);
$routes->get('/ressources/(:segment)',   'Ressources::detail/$1',           ['as' => 'ressource-detail']);
$routes->get('/a-propos',                'Pages::apropos',                  ['as' => 'apropos']);
$routes->get('/entreprises',             'Pages::entreprises',              ['as' => 'entreprises']);
$routes->get('/mentions-legales',        'Pages::legal/notice',             ['as' => 'legal']);
$routes->get('/confidentialite',         'Pages::legal/privacy',            ['as' => 'privacy']);
$routes->get('/contact',                 'Pages::contact',                  ['as' => 'contact']);
$routes->get('/confirmation',            'Pages::confirmation',             ['as' => 'confirmation']);
$routes->get('/activation/(:num)/(:segment)', 'Activation::activate/$1/$2', ['as' => 'activation']);

//--------------------------------------------------------------------
// API / FORMULAIRES (POST)
//--------------------------------------------------------------------
$routes->post('/api/newsletter',         'Api\Newsletter::subscribe',       ['as' => 'api-newsletter']);
$routes->post('/api/ressource-download', 'Api\Download::request',           ['as' => 'api-download']);
$routes->post('/api/ressource-access',   'Api\RessourceAccess::claim',     ['as' => 'api-resource-access']);
$routes->post('/api/account/resend-activation', 'Api\AccountActivation::resend', ['as' => 'api-account-resend']);
$routes->post('/api/contact',            'Api\Contact::send',               ['as' => 'api-contact']);

//--------------------------------------------------------------------
// ESPACE CLIENT
//--------------------------------------------------------------------
$routes->get('/mon-compte',              'Client\Dashboard::index',         ['as' => 'dashboard']);
$routes->get('/mon-compte/commandes',    'Client\Dashboard::commandes',     ['as' => 'commandes']);
$routes->post('/mon-compte/profil',      'Client\Dashboard::updateProfile', ['as' => 'dashboard-profile-update']);
$routes->post('/mon-compte/mot-de-passe','Client\Dashboard::updatePassword',['as' => 'dashboard-password-update']);

// CV builder + test ATS
$routes->get('/cv-ats',                          'Client\Cv::landing',       ['as' => 'cv-ats']);
$routes->get('/mon-compte/cv',                   'Client\Cv::index',         ['as' => 'cv-index']);
$routes->post('/mon-compte/cv',                  'Client\Cv::create',        ['as' => 'cv-create']);
$routes->post('/mon-compte/cv/importer',         'Client\Cv::import',        ['as' => 'cv-import']);
$routes->get('/mon-compte/cv/test/(:num)',       'Client\Cv::atsResult/$1',  ['as' => 'cv-ats-result']);
$routes->get('/mon-compte/cv/(:num)',            'Client\Cv::edit/$1',       ['as' => 'cv-edit']);
$routes->post('/mon-compte/cv/(:num)',           'Client\Cv::save/$1',       ['as' => 'cv-save']);
$routes->post('/mon-compte/cv/(:num)/supprimer', 'Client\Cv::delete/$1',     ['as' => 'cv-delete']);
$routes->get('/mon-compte/cv/(:num)/apercu',     'Client\Cv::preview/$1',    ['as' => 'cv-preview']);
$routes->get('/mon-compte/cv/(:num)/word',       'Client\Cv::docx/$1',       ['as' => 'cv-docx']);
$routes->get('/mon-compte/cv/(:num)/test-ats',   'Client\Cv::atsForm/$1',    ['as' => 'cv-ats-form']);
$routes->post('/mon-compte/cv/(:num)/test-ats',  'Client\Cv::atsRun/$1',     ['as' => 'cv-ats-run']);

// Profil Carrière (/mon-compte/cv/test/N/adapter : adaptation d'un CV à une offre)
$routes->get('/profil-carriere',                              'Client\Career::landing',      ['as' => 'career']);
$routes->get('/mon-compte/profil-carriere',                   'Client\Career::index',        ['as' => 'career-profile']);
$routes->post('/mon-compte/profil-carriere',                  'Client\Career::save',         ['as' => 'career-save']);
$routes->post('/mon-compte/profil-carriere/questionnaire',    'Client\Career::start',        ['as' => 'career-start']);
$routes->get('/mon-compte/profil-carriere/questions/(:num)',  'Client\Career::question/$1',  ['as' => 'career-question']);
$routes->post('/mon-compte/profil-carriere/questions/(:num)', 'Client\Career::answer/$1',    ['as' => 'career-answer']);
$routes->post('/mon-compte/profil-carriere/transcrire',       'Client\Career::transcribe',   ['as' => 'career-voice']);
$routes->get('/mon-compte/profil-carriere/version/(:num)',    'Client\Career::version/$1',   ['as' => 'career-version']);
$routes->post('/mon-compte/profil-carriere/supprimer',        'Client\Career::delete',       ['as' => 'career-delete']);
$routes->post('/mon-compte/profil-carriere/envoyer',          'Client\Career::submit',       ['as' => 'career-submit']);
$routes->get('/mon-compte/cv/test/(:num)/adapter',            'Client\Career::adaptForm/$1', ['as' => 'cv-adapt']);
$routes->post('/mon-compte/cv/test/(:num)/adapter',           'Client\Career::adapt/$1',     ['as' => 'cv-adapt-run']);

$routes->get('/connexion',               'Auth::loginForm',                 ['as' => 'login']);
$routes->post('/connexion',              'Auth::login');
$routes->get('/auth/google',             'Auth::googleRedirect',            ['as' => 'google-login']);
$routes->get('/auth/google/callback',    'Auth::googleCallback',            ['as' => 'google-callback']);
$routes->get('/compte-en-attente',       'Auth::pendingActivation',        ['as' => 'pending-activation']);
$routes->get('/verification-compte',     'Auth::verificationForm',         ['as' => 'account-verification']);
$routes->post('/verification-compte',    'Auth::verifyCode',               ['as' => 'account-verification-submit']);
$routes->get('/finaliser-compte',        'Auth::completeRegistrationForm', ['as' => 'account-complete']);
$routes->post('/finaliser-compte',       'Auth::completeRegistration',     ['as' => 'account-complete-submit']);
$routes->get('/mot-de-passe-oublie',     'Auth::forgotPassword',           ['as' => 'forgot-password']);
$routes->post('/mot-de-passe-oublie',    'Auth::sendResetLink',            ['as' => 'forgot-password-submit']);
$routes->get('/reinitialiser-mot-de-passe/(:num)/(:segment)', 'Auth::resetPasswordForm/$1/$2', ['as' => 'reset-password-form']);
$routes->post('/reinitialiser-mot-de-passe/(:num)/(:segment)', 'Auth::resetPassword/$1/$2', ['as' => 'reset-password-submit']);
$routes->get('/deconnexion',             'Auth::logout',                    ['as' => 'logout']);
$routes->get('/inscription',             'Auth::registerForm',              ['as' => 'register']);
$routes->post('/inscription',            'Auth::register');

//--------------------------------------------------------------------
// ADMIN
//--------------------------------------------------------------------
$routes->get('/admin/login',             'Admin\Auth::loginForm',           ['as' => 'admin-login']);
$routes->post('/admin/login',            'Admin\Auth::login');
$routes->get('/admin/logout',            'Admin\Auth::logout',              ['as' => 'admin-logout']);

$routes->group('admin', ['filter' => 'adminauth', 'namespace' => 'App\Controllers\Admin'], function($routes) {
    $routes->get('/',                    'Dashboard::index',                ['as' => 'admin-dashboard']);

    // Formations
    $routes->get('formations',                        'Formations::index',              ['as' => 'admin-formations']);
    $routes->get('formations/new',                    'Formations::create',             ['as' => 'admin-formation-new']);
    $routes->post('formations/store',                 'Formations::store',              ['as' => 'admin-formation-store']);
    $routes->get('formations/(:num)',                 'Formations::detail/$1',          ['as' => 'admin-formation-detail']);
    $routes->get('formations/(:num)/edit',            'Formations::edit/$1',            ['as' => 'admin-formation-edit']);
    $routes->post('formations/(:num)/update',         'Formations::update/$1',          ['as' => 'admin-formation-update']);
    $routes->post('formations/(:num)/delete',         'Formations::delete/$1',          ['as' => 'admin-formation-delete']);
    // Modules
    $routes->post('formations/(:num)/modules/store',  'Formations::storeModule/$1',     ['as' => 'admin-module-store']);
    $routes->post('modules/(:num)/update',            'Formations::updateModule/$1',    ['as' => 'admin-module-update']);
    $routes->post('modules/(:num)/delete',            'Formations::deleteModule/$1',    ['as' => 'admin-module-delete']);
    // Lecons
    $routes->post('modules/(:num)/lecons/store',      'Formations::storeLecon/$1',      ['as' => 'admin-lecon-store']);
    $routes->post('lecons/(:num)/update',             'Formations::updateLecon/$1',     ['as' => 'admin-lecon-update']);
    $routes->post('lecons/(:num)/delete',             'Formations::deleteLecon/$1',     ['as' => 'admin-lecon-delete']);

    // Ressources
    $routes->get('ressources',           'Ressources::index',               ['as' => 'admin-ressources']);
    $routes->get('ressources/new',       'Ressources::create',              ['as' => 'admin-ressource-new']);
    $routes->post('ressources/store',    'Ressources::store',               ['as' => 'admin-ressource-store']);
    $routes->get('ressources/(:num)/edit','Ressources::edit/$1',            ['as' => 'admin-ressource-edit']);
    $routes->post('ressources/(:num)/update','Ressources::update/$1',       ['as' => 'admin-ressource-update']);
    $routes->post('ressources/(:num)/delete','Ressources::delete/$1',       ['as' => 'admin-ressource-delete']);

    // Articles
    $routes->get('guides',                'Guides::index',                    ['as' => 'admin-guides']);
    $routes->get('guides/new',            'Guides::create',                   ['as' => 'admin-guides-new']);
    $routes->post('guides/store',         'Guides::store',                    ['as' => 'admin-guides-store']);
    $routes->get('guides/(:num)/edit',    'Guides::edit/$1',                  ['as' => 'admin-guides-edit']);
    $routes->post('guides/(:num)/update', 'Guides::update/$1',                ['as' => 'admin-guides-update']);
    $routes->post('guides/(:num)/langue/(:alpha)', 'Guides::addLanguage/$1/$2', ['as' => 'admin-guides-language']);
    $routes->post('guides/(:num)/delete', 'Guides::delete/$1',                ['as' => 'admin-guides-delete']);
    $routes->get('news',                  'News::index',                      ['as' => 'admin-news']);
    $routes->get('news/new',              'News::create',                     ['as' => 'admin-news-new']);
    $routes->post('news/store',           'News::store',                      ['as' => 'admin-news-store']);
    $routes->get('news/(:num)/edit',      'News::edit/$1',                    ['as' => 'admin-news-edit']);
    $routes->post('news/(:num)/update',   'News::update/$1',                  ['as' => 'admin-news-update']);
    $routes->post('news/(:num)/delete',   'News::delete/$1',                  ['as' => 'admin-news-delete']);

    // Partenaires
    $routes->get('partners',              'Partners::index',                   ['as' => 'admin-partners']);
    $routes->get('partners/new',          'Partners::create',                  ['as' => 'admin-partner-new']);
    $routes->post('partners/store',       'Partners::store',                   ['as' => 'admin-partner-store']);
    $routes->get('partners/(:num)/edit',  'Partners::edit/$1',                 ['as' => 'admin-partner-edit']);
    $routes->post('partners/(:num)/update','Partners::update/$1',              ['as' => 'admin-partner-update']);
    $routes->post('partners/(:num)/delete','Partners::delete/$1',              ['as' => 'admin-partner-delete']);

    // Page À propos
    $routes->get('about',                  'About::edit',                     ['as' => 'admin-about']);
    $routes->get('about/(:alpha)',         'About::edit/$1',                  ['as' => 'admin-about-language']);
    $routes->post('about/(:alpha)/update', 'About::update/$1',                ['as' => 'admin-about-update']);
    $routes->post('about/(:alpha)/translate', 'About::translate/$1',          ['as' => 'admin-about-translate']);
    $routes->post('about/(:alpha)/reset',  'About::reset/$1',                 ['as' => 'admin-about-reset']);

    // Newsletter & Messages
    $routes->get('newsletter',           'Newsletter::index',               ['as' => 'admin-newsletter']);
    $routes->post('newsletter/(:num)/delete','Newsletter::delete/$1',       ['as' => 'admin-newsletter-delete']);
    $routes->get('messages',             'Messages::index',                 ['as' => 'admin-messages']);
    $routes->post('messages/(:num)/toggle','Messages::toggleRead/$1',       ['as' => 'admin-message-toggle']);
    $routes->post('messages/(:num)/delete','Messages::delete/$1',           ['as' => 'admin-message-delete']);

    // Paramètres
    $routes->get('parametres',           'Parametres::index',               ['as' => 'admin-parametres']);
    $routes->post('parametres/update',   'Parametres::update',              ['as' => 'admin-parametres-update']);

    // Utilisateurs
    $routes->get('validations',          'CareerReviews::index',            ['as' => 'admin-reviews']);
    $routes->get('validations/(:num)',   'CareerReviews::show/$1',          ['as' => 'admin-review']);
    $routes->post('validations/(:num)',  'CareerReviews::save/$1',          ['as' => 'admin-review-save']);

    $routes->get('users',                'Users::index',                    ['as' => 'admin-users']);
    $routes->post('users/(:num)/toggle', 'Users::toggleStatus/$1',         ['as' => 'admin-user-toggle']);

    // Connexions sociales
    $routes->get('socials',              'Socials::index',                  ['as' => 'admin-socials']);
    $routes->post('socials/update',      'Socials::update',                 ['as' => 'admin-socials-update']);

    // Témoignages
    $routes->get('testimonials',         'Testimonials::index',             ['as' => 'admin-testimonials']);
    $routes->get('testimonials/new',     'Testimonials::create',            ['as' => 'admin-testimonial-new']);
    $routes->post('testimonials/store',  'Testimonials::store',             ['as' => 'admin-testimonial-store']);
    $routes->get('testimonials/(:num)/edit','Testimonials::edit/$1',          ['as' => 'admin-testimonial-edit']);
    $routes->post('testimonials/(:num)/update','Testimonials::update/$1',      ['as' => 'admin-testimonial-update']);
    $routes->post('testimonials/(:num)/delete','Testimonials::delete/$1',      ['as' => 'admin-testimonial-delete']);
});
