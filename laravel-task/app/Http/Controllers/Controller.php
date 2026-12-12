<?php

namespace App\Http\Controllers;

use App\Services\MessageService;

class StudentController extends Controller
{
    public function show(MessageService $message)
    {
        return $message->getMessage();
    }
}
