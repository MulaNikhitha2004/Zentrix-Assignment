<?php

use Illuminate\Support\Facades\Route;
use App\Models\Event;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect('/calendar');
});

Route::get('/calendar', function () {
    $events = Event::all();
    return view('calendar', compact('events'));
});

Route::post('/events', function (Request $request) {

    Event::create([
        'title' => $request->title,
        'event_date' => $request->event_date,
    ]);

    return redirect('/calendar');

})->name('events.store');
