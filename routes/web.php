<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;


Route::get('/', function () {
    return view('welcome');
});

// Register the Volt component at /tasks
Volt::route('/tasks', 'tasks');
