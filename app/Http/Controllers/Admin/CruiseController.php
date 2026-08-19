<?php

namespace App\Http\Controllers\Admin;

use App\Models\Cruise;

class CruiseController extends ContentEntityController
{
    protected string $model = Cruise::class;
    protected string $table = 'cruises';
    protected string $routeName = 'admin.cruises';
    protected string $title = 'Cruises';
    protected string $singular = 'Cruise';
    protected string $uploadFolder = 'cruises';
}
