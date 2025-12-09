    
<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SyllabusController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\QuestionBankController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\SubjectController; 
use App\Http\Controllers\FacultyController; 
use App\Http\Controllers\AdController; 
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\AdvertiseController;
use App\Http\Controllers\EntranceController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\NotesController;
use App\Http\Controllers\PrivacyPolicyController;
use App\Http\Controllers\NewsletterController;


// Public Routes
Route::get('/',[HomeController::class,'login'])->name('login');
Route::post('/login',[HomeController::class,'processLogin'])->name('login.submit');
Route::get('/register',[HomeController::class,'register'])->name('register');
Route::post('/register',[HomeController::class,'processRegistration'])->name('register.submit');

// Footer Routes
Route::get('/privacy-policy', [PrivacyPolicyController::class, 'show'])->name('privacy-policy');
// Public routes for advertisement
Route::get('/advertise', [AdvertiseController::class, 'frontendindex'])->name('advertise.form');
Route::post('/advertise/submit', [AdvertiseController::class, 'submit'])->name('advertise.submit');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'store'])->name('newsletter.subscribe');

// Protected Frontend Routes
Route::group(['middleware' => 'web'], function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');
    Route::get('/notices/{notice}', [NoticeController::class, 'details'])->name('notices.show');

    Route::get('/syllabus', [SyllabusController::class, 'index'])->name('syllabus.index');
    Route::get('/syllabus/{syllabus}', [SyllabusController::class, 'show'])->name('syllabus.show');
    Route::get('/syllabus/{syllabus}/details', [SyllabusController::class, 'details'])->name('syllabus.details');

    Route::get('/question-bank', [QuestionBankController::class, 'index'])->name('question-bank.index');
    Route::get('/question-bank/{questionBank:slug}/details', [QuestionBankController::class, 'details'])->name('question-bank.details');

    Route::get('/results', [ResultController::class, 'index'])->name('results.index');
    Route::get('/results/{result}', [ResultController::class, 'index'])->name('results.show');
    Route::get('/results/{result}/details', [ResultController::class, 'details'])->name('results.details');

    Route::get('/admissions', [AdmissionController::class, 'index'])->name('admission.index');
    Route::get('/admissions/{admission}', [AdmissionController::class, 'index'])->name('admission.show');
    Route::get('/admissions/{admission}/details', [AdmissionController::class, 'details'])->name('admission.details');

    Route::get('/entrance', [EntranceController::class, 'index'])->name('entrance.index');
    Route::get('/entrance/{entrance}', [EntranceController::class, 'index'])->name('entrance.show');
    Route::get('/entrance/{entrance}/details', [EntranceController::class, 'details'])->name('entrance.details');

    Route::get('/notes', [NotesController::class, 'index'])->name('notes.index');
    Route::get('/notes/{note}/details', [NotesController::class, 'details'])->name('notes.details');
    
    // API Routes that should be protected
    Route::get('/api/subjects/{facultySlug}', [SubjectController::class, 'getSubjectsByFaculty']);
    
    // Ajax routes for dynamic loading
    Route::get('/get-subjects-by-faculty/{facultySlug}', [App\Http\Controllers\SyllabusController::class, 'getSubjectsByFaculty'])->name('get.subjects.by.faculty');
    Route::get('/get-syllabi-by-faculty/{facultySlug}', [App\Http\Controllers\SyllabusController::class, 'getSyllabiByFaculty'])->name('get.syllabi.by.faculty');
});

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    
    // API Routes for authenticated and non-authenticated users
    Route::get('get-subjects/{facultySlug}', [SubjectController::class, 'getSubjectsByFacultyId'])->name('get.subjects');
    Route::get('get-faculty/{facultySlug}', [FacultyController::class, 'getFacultyById'])->name('get.faculty');
    Route::get('syllabus/get-subjects-by-faculty/{facultySlug}', [SyllabusController::class, 'getSubjectsByFaculty'])->name('syllabus.get-subjects');
    Route::get('syllabus/get-syllabi-by-faculty/{facultySlug}', [SyllabusController::class, 'getSyllabiByFaculty'])->name('syllabus.get-syllabi');
});

// Protected Admin Routes
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');
    
    // Syllabus Select Faculty
    Route::get('syllabus/select-faculty', [SyllabusController::class, 'selectfaculty'])->name('syllabus.select-faculty');
    
    // Profile
    Route::get('profile', [AdminController::class, 'showProfile'])->name('profile.show');
    Route::put('profile', [AdminController::class, 'updateProfile'])->name('profile.update');

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::get('/create', [SettingController::class, 'create'])->name('create');
        Route::post('/', [SettingController::class, 'store'])->name('store');
        Route::get('/{setting}/edit', [SettingController::class, 'edit'])->name('edit');
        Route::put('/{setting}', [SettingController::class, 'update'])->name('update');
        Route::delete('/{setting}', [SettingController::class, 'destroy'])->name('destroy');
        Route::post('batch', [SettingController::class, 'updateBatch'])->name('updateBatch');
        Route::get('general/all', [SettingController::class, 'getGeneralSettings'])->name('general');
        Route::get('social/all', [SettingController::class, 'getSocialSettings'])->name('social');
        Route::get('meta/all', [SettingController::class, 'getMetaSettings'])->name('meta');
        Route::post('maintenance/toggle', [SettingController::class, 'toggleMaintenanceMode'])->name('maintenance.toggle');
    });
    
    // Resource Routes
    Route::resources([
        'pages' => PageController::class,
        'subjects' => SubjectController::class,
        'notices' => NoticeController::class,
        'faculties' => FacultyController::class,
        'question-bank' => QuestionBankController::class,
        'results' => ResultController::class,
        'ads' => AdController::class,
        'entrances' => EntranceController::class,
        'admission' => AdmissionController::class,
        'notes' => NotesController::class,
        'advertise' => AdvertiseController::class,
        'newsletter-subscribers' => NewsletterController::class,
        'syllabus' => SyllabusController::class, 
    ]);

    // Admin Faculty Routes
    Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
        // Faculty routes
        Route::resource('faculty', FacultyController::class);
        Route::get('/faculty/{faculty}', [FacultyController::class, 'show'])->name('faculty.detail');
        
        // Syllabus routes
        Route::resource('syllabus', SyllabusController::class);
        Route::get('syllabus/select-faculty', [SyllabusController::class, 'selectfaculty'])->name('syllabus.select-faculty');
        Route::get('syllabus/get-subjects-by-faculty/{facultySlug}', [SyllabusController::class, 'getSubjectsByFaculty'])->name('syllabus.get-subjects');
        Route::get('syllabus/get-syllabi-by-faculty/{facultySlug}', [SyllabusController::class, 'getSyllabiByFaculty'])->name('syllabus.get-syllabi');
        Route::get('syllabus/{slug}/details', [SyllabusController::class, 'details'])->name('syllabus.details');
    });
});