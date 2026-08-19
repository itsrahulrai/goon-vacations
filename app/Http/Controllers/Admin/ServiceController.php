<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;

class ServiceController extends ContentEntityController
{
    protected string $model = Service::class;
    protected string $table = 'services';
    protected string $routeName = 'admin.services';
    protected string $title = 'Services';
    protected string $singular = 'Service';
    protected string $uploadFolder = 'services';
}
