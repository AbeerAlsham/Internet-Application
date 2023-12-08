<?php

namespace App\Http\Controllers\API\v1;

use App\Aspects\AtomicLock;
use App\Aspects\SyncUser;

use App\Aspects\Transactional;
use App\Enums\FileStatusEnum;
use App\Http\Controllers\Controller;

use App\Http\Requests\v1\FileCheckRequest;
use App\Http\Requests\v1\FileCommitRequest;

use App\Http\Requests\v1\FileFreeRequest;

use App\Models\File;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function __construct()
    {
        $this->authourizeResource(File::class,'file');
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

    #[AtomicLock, Transactional]
    public function check(FileCheckRequest $request, Group $group): \Illuminate\Http\JsonResponse
    {
        $fileIds = $request->validated()['file_ids'];

      
        $files = File::whereIn('id', $fileIds)->sharedLock()->get();

        $files->update(['status' => FileStatusEnum::LOCKED()]);

        return $this->okResponse('files checked successfully');
    }

    #[AtomicLock, Transactional]
    public function free(FileFreeRequest $request, Group $group): \Illuminate\Http\JsonResponse
    {

        $fileIds = $request->validated()['file_ids'];

        $files = File::whereIn('id', $fileIds)->sharedLock()->get();

        $files->update(['status' => FileStatusEnum::FREE()]);

        return $this->okResponse('files unlocked successfully');
    }


    #[AtomicLock, Transactional]
    public function commit(FileCommitRequest $request, Group $group, File $file): \Illuminate\Http\JsonResponse
    {

        Storage::disk('local')->delete($file->path);

        $data['path'] = $request->file('file')->store('files', 'local');

        $file->update($data);

        return $this->okResponse('files committed successfully');
    }
}
