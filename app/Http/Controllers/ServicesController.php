<?php

namespace App\Http\Controllers;

use App\Http\Resources\Api\ServiceResource;
use App\Models\Service;

class ServicesController extends Controller
{
    public function index()
    {
        $services = Service::enabled()->get();

        return ServiceResource::collection($services);
    }
}
