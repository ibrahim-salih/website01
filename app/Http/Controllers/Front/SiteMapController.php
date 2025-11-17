<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Http\Response;

class SiteMapController extends Controller
{
    public function index(): Response
    {
        $services = Service::latest()->get();
        return response()->view('website.sitemap',['services' => $services])->header('Content-Type','text/xml');
    }
}
