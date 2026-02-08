<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use Illuminate\Http\Request;


class TaskStatusController extends Controller
{

    public static function index(): array
    {
        return TaskStatus::toArray();
    }

}
