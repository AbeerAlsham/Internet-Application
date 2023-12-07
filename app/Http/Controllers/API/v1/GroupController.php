<?php

namespace App\Http\Controllers\API\v1;

use App\Aspects\SyncUser;
use App\Aspects\Transactional;
use App\Http\Controllers\Controller;
use App\Http\Requests\v1\GroupDestroyRequest;
use App\Http\Requests\v1\GroupStoreRequest;
use App\Http\Requests\v1\GroupUpdateRequest;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function __construct()
    {
       
    }

    public function index(Request $request): \Illuminate\Http\JsonResponse
    {
        return $this->okResponse($groups, 'Groups data retrieved successfully');
    }

    public function show(Request $request, Group $group): \Illuminate\Http\JsonResponse
    {
       
        return $this->okResponse($group, 'group data retrieved successfully');
    }

    #[SyncUser, Transactional]
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
 
        return $this->createdResponse($group, 'group object saved successfully');
    }

    public function update(Request $request, Group $group): \Illuminate\Http\JsonResponse
    {
      
        return $this->okResponse($group, 'group object updated successfully');
    }

    public function destroy(Request $request, Group $group): \Illuminate\Http\JsonResponse
    {
     
        return $this->noContentResponse('group object deleted successfully');
    }
}
