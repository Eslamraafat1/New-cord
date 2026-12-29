<?php

namespace App\Http\Controllers;

use App\Support\SiteParts;
use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function index(): Response
    {
        return response(SiteParts::robots(), 200)->header('Content-Type', 'text/plain');
    }
}
