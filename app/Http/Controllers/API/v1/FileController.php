<?php

namespace App\Http\Controllers\API\v1;

use App\Aspects\SyncUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\v1\FileDestroyRequest;
use App\Http\Requests\v1\FileStoreRequest;
use App\Http\Requests\v1\FileUpdateRequest;
use App\Models\File;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function __construct()
    {

    }

    public function index(Request $request, Group $group): \Illuminate\Http\JsonResponse
    {
        $files = $group->files()->paginate(10);
        return $this->okResponse($files, 'Group Files retrieved successfully');
    }

    public function show(Request $request, Group $group, File $file): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return response()->file(storage_path($file->path));
    }

    #[SyncUser]
    public function store(Request $request, Group $group): \Illuminate\Http\JsonResponse
    {
        $data = $request->validated();

        // store the file in the local disk under the files directory and return the path
        $data['path'] = $request->file('file')->store('files', 'local');

        $group->files()->create($data);

        return $this->createdResponse($group, 'file created successfully in the group');
    }

    public function update(Request $request, File $file): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validated();
        $file->fill($validated)->save();
        return $this->noContentResponse('file info updated successfully');
    }

    public function destroy(Request $request, File $file): \Illuminate\Http\JsonResponse
    {
        Storage::delete($file->path);
        $file->delete();
        return $this->noContentResponse('file deleted successfully from the group');
    }
}
