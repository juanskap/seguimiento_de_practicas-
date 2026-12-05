<?php

/*
|--------------------------------------------------------------------------
| Rutas web del sistema de prácticas preprofesionales
|--------------------------------------------------------------------------
| Aquí se define cada URL del sistema y el controlador que la atiende.
| El orden general es: rutas públicas, autenticación, área autenticada,
| módulos (prácticas, avances, documentos, certificados) y administración.
*/

use App\Http\Controllers\AcademicPeriodController;
use App\Http\Controllers\AdvanceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\GeneratedDocumentController;
use App\Http\Controllers\OnlyofficeController;
use App\Http\Controllers\PracticeController;
use App\Http\Controllers\PracticeRequirementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas públicas (sin iniciar sesión)
|--------------------------------------------------------------------------
*/

// Página de bienvenida del sistema.
Route::get('/', fn () => view('welcome'));

// Verificación pública de un certificado mediante su código y descarga del PDF.
Route::get('/verificar/{code}', [CertificateController::class, 'verify'])->name('certificates.verify');
Route::get('/certificado/{certificate}/descargar', [CertificateController::class, 'download'])->name('certificates.download');

// ONLYOFFICE descarga y guarda el Word directamente; los enlaces van firmados.
// El callback es la URL a la que ONLYOFFICE avisa cuando el documento cambia.
Route::get('/onlyoffice/archivo/{practice}/{type}', [OnlyofficeController::class, 'file'])->name('onlyoffice.file');
Route::post('/onlyoffice/callback/{practice}/{type}', [OnlyofficeController::class, 'callback'])->name('onlyoffice.callback');

/*
|--------------------------------------------------------------------------
| Autenticación
|--------------------------------------------------------------------------
| Login, cierre de sesión y registro público de estudiantes (/registro).
| La ruta /register de Laravel no se usa (devuelve 404).
*/

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/registro', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/registro', [RegisterController::class, 'register']);

/*
|--------------------------------------------------------------------------
| Recuperación de contraseña
|--------------------------------------------------------------------------
| Envía el enlace por correo (SMTP) y permite definir una nueva contraseña.
*/

Route::get('/olvide-contrasena', [PasswordController::class, 'showForgotForm'])->name('password.request');
Route::post('/olvide-contrasena', [PasswordController::class, 'sendResetLink'])->name('password.email');
Route::get('/restablecer/{token}', [PasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/restablecer', [PasswordController::class, 'reset'])->name('password.update');

/*
|--------------------------------------------------------------------------
| Área autenticada (cualquier usuario con sesión iniciada)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Panel principal: cambia el contenido según el rol del usuario.
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Perfil del usuario y cambio de contraseña estando conectado.
    Route::get('/perfil', [ProfileController::class, 'index'])->name('profile');
    Route::post('/perfil/foto', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::get('/cambiar-contrasena', [PasswordController::class, 'showChangeForm'])->name('password.change');
    Route::post('/cambiar-contrasena', [PasswordController::class, 'updatePassword'])->name('password.change.update');

    /*
    |----------------------------------------------------------------------
    | Prácticas / postulaciones
    |----------------------------------------------------------------------
    | El estudiante crea su postulación por semestre; el coordinador y el
    | tutor la revisan, aprueban e inician.
    */
    Route::get('/practicas', [PracticeController::class, 'index'])->name('practices.index');
    Route::get('/practicas/crear', [PracticeController::class, 'create'])->name('practices.create');
    Route::post('/practicas', [PracticeController::class, 'store'])->name('practices.store');
    Route::get('/practicas/{practice}', [PracticeController::class, 'show'])->name('practices.show');
    Route::get('/practicas/{practice}/editar', [PracticeController::class, 'edit'])->name('practices.edit');
    Route::put('/practicas/{practice}', [PracticeController::class, 'update'])->name('practices.update');
    Route::delete('/practicas/{practice}', [PracticeController::class, 'destroy'])->name('practices.destroy');
    Route::post('/practicas/{practice}/aprobar', [PracticeController::class, 'approve'])->name('practices.approve');
    Route::post('/practicas/{practice}/iniciar', [PracticeController::class, 'start'])->name('practices.start');

    /*
    |----------------------------------------------------------------------
    | Avances (horas de práctica)
    |----------------------------------------------------------------------
    | Se registra actividad, fecha y horas de ingreso/salida. Las horas se
    | calculan automáticamente y se guardan como "registrado".
    */
    Route::get('/practicas/{practice}/fases/{stage}/avances/crear', [AdvanceController::class, 'create'])->name('advances.create');
    Route::post('/practicas/{practice}/fases/{stage}/avances', [AdvanceController::class, 'store'])->name('advances.store');
    Route::post('/avances/{advance}/aprobar', [AdvanceController::class, 'approve'])->name('advances.approve');
    Route::post('/avances/{advance}/rechazar', [AdvanceController::class, 'reject'])->name('advances.reject');
    Route::delete('/avances/{advance}', [AdvanceController::class, 'destroy'])->name('advances.destroy');

    /*
    |----------------------------------------------------------------------
    | Documentos generados (los 10 formatos del informe)
    |----------------------------------------------------------------------
    | Incluye vista previa, edición en línea con ONLYOFFICE, guardado,
    | revisión, observaciones, firma y aprobación de impresión.
    */
    Route::get('/practicas/{practice}/documentos-generados', [GeneratedDocumentController::class, 'index'])->name('generated.index');
    Route::post('/practicas/{practice}/documentos-generados/aprobar-impresion', [GeneratedDocumentController::class, 'approvePrint'])->name('generated.approvePrint');
    Route::get('/practicas/{practice}/documentos-generados/{type}/editar-en-linea', [OnlyofficeController::class, 'editor'])->name('generated.editor');
    Route::get('/practicas/{practice}/documentos-generados/{type}/vista-previa', [GeneratedDocumentController::class, 'preview'])->name('generated.preview');
    Route::get('/practicas/{practice}/documentos-generados/{type}/html', [GeneratedDocumentController::class, 'render'])->name('generated.render');
    Route::get('/practicas/{practice}/documentos-generados/{type}', [GeneratedDocumentController::class, 'form'])->name('generated.form');
    Route::post('/practicas/{practice}/documentos-generados/{type}/guardar', [GeneratedDocumentController::class, 'save'])->name('generated.save');
    Route::post('/practicas/{practice}/documentos-generados/{type}/enviar', [GeneratedDocumentController::class, 'submit'])->name('generated.submit');
    Route::post('/practicas/{practice}/documentos-generados/{type}/revisar', [GeneratedDocumentController::class, 'review'])->name('generated.review');
    Route::post('/practicas/{practice}/documentos-generados/{type}/observar', [GeneratedDocumentController::class, 'observe'])->name('generated.observe');

    // Subida del documento ya firmado y descarga del archivo generado.
    Route::post('/practicas/{practice}/documentos-generados/{type}/firmado', [GeneratedDocumentController::class, 'uploadSigned'])->name('generated.uploadSigned');
    Route::post('/practicas/{practice}/documentos-generados/{type}/descargar', [GeneratedDocumentController::class, 'download'])->name('generated.download');

    // Checklist secuencial de requisitos del informe.
    Route::put('/practicas/{practice}/requisitos/{requirement}', [PracticeRequirementController::class, 'update'])->name('requirements.update');

    /*
    |----------------------------------------------------------------------
    | Documentos adjuntos de la práctica
    |----------------------------------------------------------------------
    */
    Route::post('/practicas/{practice}/documentos', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documentos/{document}/descargar', [DocumentController::class, 'download'])->name('documents.download');
    Route::delete('/documentos/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    /*
    |----------------------------------------------------------------------
    | Certificados
    |----------------------------------------------------------------------
    | El estudiante y el tutor pueden ver el certificado; solo admin/coordinador
    | puede crearlo o editarlo.
    */
    Route::get('/certificado/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');

    /*
    |----------------------------------------------------------------------
    | Administración (solo admin y coordinador)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {

        // Crear y editar certificados por fase/semestre.
        Route::get('/practicas/{practice}/fases/{stage}/certificado/crear', [CertificateController::class, 'create'])->name('certificates.create');
        Route::post('/practicas/{practice}/fases/{stage}/certificado', [CertificateController::class, 'store'])->name('certificates.store');
        Route::get('/certificado/{certificate}/editar', [CertificateController::class, 'edit'])->name('certificates.edit');
        Route::put('/certificado/{certificate}', [CertificateController::class, 'update'])->name('certificates.update');

        // Periodo de prácticas (lo configura el coordinador; es referencial).
        Route::get('/periodo', [AcademicPeriodController::class, 'index'])->name('academic-periods.index');
        Route::post('/periodo', [AcademicPeriodController::class, 'store'])->name('academic-periods.store');
        Route::put('/periodo/{academicPeriod}', [AcademicPeriodController::class, 'update'])->name('academic-periods.update');

        // Empresas: crear, listar, editar y eliminar (convenios y cupos).
        Route::resource('empresas', CompanyController::class)->except(['show'])
            ->parameters(['empresas' => 'company'])
            ->names('companies');

        // Usuarios: listar, crear y eliminar. La activación se hace con toggle.
        Route::resource('usuarios', UserController::class)->only(['index', 'create', 'store', 'destroy'])
            ->parameters(['usuarios' => 'user'])
            ->names('users');
        Route::post('/usuarios/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
    });

    // Reportes: coordinador ve todo; tutor académico solo sus prácticas.
    Route::get('/reportes', [ReportController::class, 'index'])
        ->middleware('role:admin,tutor')
        ->name('reports.index');
});
