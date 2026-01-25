<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Paciente\CitaController;
use App\Http\Controllers\Paciente\RecetaController;
use App\Http\Controllers\Paciente\HistorialController;
use App\Http\Controllers\Admin\MedicoController;
use App\Http\Controllers\Admin\PacienteController;
use App\Http\Controllers\Medico\MedicoCitaController;
use App\Http\Controllers\DashboardController;

/**Página principal sin inicar sesión */
Route::get('/', function () {
    return view('welcome');
})->name('Bienvenidos');

Route::get('/noticias', function(){
    return view('noticias');
})->name('noticias');

Route::get('/servicios', function(){
    return view('servicios');
})->name('servicios');

Route::get('/nosotros',function(){
    return view('nosotros');
})->name('nosotros');

/**login */
Route::get('/login',[AuthController::class, 'showlogin'])->name('login');
Route::post('/login',[AuthController::class,'login']);

/**registrarse */
Route::get('/registrarse', [AuthController::class , 'mostrarRegistro'])->name('registro-formulario');
Route::post('/registrarse', [AuthController::class , 'registro'])->name('registro');

/**Dashboard */
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

});


/**Paciente */
/**Ruta de paciente para que no se mezclen con el médico ni el admin */
Route::middleware(['auth'])->group(function () {

    Route::get('/paciente/cita/crear', [CitaController::class, 'create'])
        ->name('paciente.cita.crear');

    Route::post('/paciente/cita/guardar', [CitaController::class, 'guardar_cita'])
        ->name('paciente.cita.guardar');

});

/**Ver citas */

Route::get('/paciente/citas', [CitaController::class, 'ver_citas'])->name('paciente.citas');

Route::get('/paciente/citas-hoy', [CitaController::class, 'citasHoy'])->name('paciente.citas.hoy');

Route::get('/paciente/proximas-citas', [CitaController::class, 'proximasCitas'])->name('paciente.citas.proximas');

Route::get('/paciente/todas-citas', [CitaController::class, 'todasLasCitas'])->name('paciente.citas.todas');

/**Cancelar cita id este es de la cita*/
Route::post('/paciente/cita/{id}/cancelar', [CitaController::class, 'cancelar'])->name('paciente.cita.cancelar')
           ->middleware('auth');    

/**Modificar cita*/ 
Route::get('/paciente/cita/{id}/modificar', [CitaController::class , 'modificar_cita'])->name('paciente.cita.modificar')
           ->middleware('auth');
           
Route::post('/paciente/cita/{id}/actualizar',[CitaController::class, 'actualizar_cita'])->name('paciente.cita.actualizar')
            ->middleware('auth');

/**Recetas del paciente */
Route::get('/paciente/recetas', [RecetaController::class, 'ver_recetas'])
    ->name('paciente.recetas')
    ->middleware('auth');

Route::get('/paciente/receta/{id}', [RecetaController::class, 'ver_receta'])
    ->name('paciente.receta.detalle')
    ->middleware('auth');

/**Historiales del paciente */
Route::get('/paciente/historiales', [HistorialController::class, 'ver_historiales'])
    ->name('paciente.historiales')
    ->middleware('auth');

Route::get('/paciente/historial/{id}', [HistorialController::class, 'ver_historial'])
    ->name('paciente.historial.detalle')
    ->middleware('auth');

/**Admin - Ver historiales de un paciente específico */
Route::get('/admin/paciente/{id}/historiales', [HistorialController::class, 'ver_historiales_paciente'])
    ->name('admin.paciente.historiales')
    ->middleware('auth');

/**Admin - Ver recetas de un paciente específico */
Route::get('/admin/paciente/{id}/recetas', [RecetaController::class, 'ver_recetas_paciente'])
    ->name('admin.paciente.recetas')
    ->middleware('auth');


/**administrdor */
/**Rutas para el administrador de médicos */
Route::get('/admin/medicos/crear',[MedicoController::class, 'create'])->name('medico.create');

Route::post('/admin/medicos/guardar',[MedicoController::class, 'guardar'])->name('guardar_medico');

/**Ruta para mostrar los médicos */
Route::get('/admin/medicos' , [MedicoController::class, 'ver_medicos'])->name('medicos.ver');

/**Ruta para mostrar los pacientes */
Route::get('/admin/pacientes',[PacienteController::class, 'ver_pacientes'])->name('pacientes.ver');

/**Modificar médico */
Route::get('/admin/medico/{id}/modificar' , [MedicoController::class, 'modificar_medico'])->name('medico.modificar');

Route::post('/admin/medico/{id}',[MedicoController::class, 'actualizar_medico'])->name('medico.actualizar');

/**Eliminar médico */
Route::post('/admin/medico/{id}/eliminar',[MedicoController::class , 'eliminar_medico'])->name('medico.eliminar');

/**Ver médicos eliminados */
Route::get('/admin/medicos/eliminados', [MedicoController::class, 'ver_medicos_eliminados'])->name('medicos.eliminados');

/**Restaurar médico */
Route::post('/admin/medicos/{id}/restaurar', [MedicoController::class, 'restaurar_medico'])->name('medico.restaurar');

/**Modificar paciente */
Route::get('/admin/paciente/{id}/modificar' , [PacienteController::class , 'modificar_paciente'])->name('paciente.modificar');

Route::post('/admin/paciente/{id}', [PacienteController::class , 'actualizar_paciente'])->name('paciente.actualizar');

/**Eliminar paciente */
Route::post('/admin/paciente/{id}/eliminar',[PacienteController::class, 'eliminar_paciente'])->name('paciente.eliminar');


/**Ver paciente eliminados */
Route::get('/admin/pacientes/eliminados', [PacienteController::class, 'ver_pacientes_eliminados'])->name('pacientes.eliminados');

/**Restaurar paciente */
Route::post('/admin/pacientes/{id}/restaurar', [PacienteController::class, 'restaurar_paciente'])->name('paciente.restaurar');


/**Panel de Médico */

Route::middleware(['auth'])->group(function(){

    //Todas la citas del médico autenticado
    Route::get('/medico/citas', [MedicoCitaController::class, 'ver_citas'])->name('medico.ver_citas_medico');

    //Agenda de hoy (citas del día actual)
    Route::get('/medico/agenda-hoy',[MedicoCitaController::class, 'agenda_Hoy'])->name('medico.agenda_hoy');

    //Proximas citas del médico
    Route::get('/medico/proximas-citas',[MedicoCitaController::class, 'proximas_citas'])->name('medico.proximas_citas');

    //Pacientes del médico
    Route::get('/medico/pacientes', [MedicoCitaController::class, 'ver_pacientes'])->name('medico.pacientes');
    
    //Historiales de paciente (médico)
    Route::get('/medico/paciente/{paciente_id}/historiales', [MedicoCitaController::class, 'ver_historiales_paciente'])->name('medico.paciente.historiales');
    Route::get('/medico/historial/{historial_id}/detalle', [MedicoCitaController::class, 'ver_detalle_historial_paciente'])->name('medico.historial.detalle');
    
    //Recetas de paciente (médico)
    Route::get('/medico/paciente/{paciente_id}/recetas', [MedicoCitaController::class, 'ver_recetas_paciente'])->name('medico.paciente.recetas');
    Route::get('/medico/receta/{receta_id}/detalle', [MedicoCitaController::class, 'ver_detalle_receta_paciente'])->name('medico.receta.detalle');
    Route::get('/medico/paciente/{paciente_id}/receta/crear', [MedicoCitaController::class, 'crear_receta'])->name('medico.receta.crear');
    Route::post('/medico/paciente/{paciente_id}/receta/guardar', [MedicoCitaController::class, 'guardar_receta'])->name('medico.receta.guardar');

    //Modificar cita (médico)
    Route::get('/medico/cita/{id}/modificar', [MedicoCitaController::class, 'modificar_cita'])->name('medico.cita.modificar');
    
    Route::post('/medico/cita/{id}/actualizar', [MedicoCitaController::class, 'actualizar_cita'])->name('medico.cita.actualizar');

    //Botones de Acciones en las vistas de médico
    Route::get('/medico/cita/{id}/realizar', [MedicoCitaController::class, 'realizar_cita'])->name('medico.cita_realizada');

    Route::post('/medico/cita/{id}/historial/guardar', [MedicoCitaController::class, 'guardar_historial'])->name('medico.historial.guardar');

    Route::post('/medico/cita/{id}/cancelar', [MedicoCitaController::class, 'cancelar_cita'])->name('medico.cita_cancelada');

});


/**logout */
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');
