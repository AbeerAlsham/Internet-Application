<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\File;
use Illuminate\Http\Request;
use OwenIt\Auditing\Models\Audit;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class FileReportController extends Controller
{
    public function report(Request $request): \Illuminate\Http\JsonResponse
    {
       
        return $this->okResponse(['change_log' => $audits, 'statistics' => $statusCounts], 'report generated successfully');
    }
}
