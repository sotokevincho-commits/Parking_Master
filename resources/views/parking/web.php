use App\Http\Controllers\OperadorController;

Route::middleware(['auth'])->prefix('parking')->name('parking.')->group(function () {
    Route::resource('operadores', OperadorController::class)
        ->parameters(['operadores' => 'operador'])
        ->except(['show']);
});