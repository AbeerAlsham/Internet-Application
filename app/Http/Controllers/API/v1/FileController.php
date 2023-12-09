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
use App\Http\Requests\v1\FileStoreRequest;
use App\Models\File;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;

class FileController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(File::class,'file');
    }

    public function index(Request $request, Group $group): JsonResponse
    {
        $files = $group->files()->paginate(10);

        return $this->okResponse($files, 'Group Files retrieved successfully');
    }

    public function show(Request $request, Group $group, File $file): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return response()->file(storage_path($file->path));
    }

    #[SyncUser]
    public function store(FileStoreRequest $request, Group $group): JsonResponse
    {
        $data = $request->validated();

        $data['path'] = $request->file('file')->store('files', 'local');

        $group->files()->create($data);

        return $this->createdResponse($group, 'file created successfully in the group');
    }

    #[AtomicLock, Transactional]
    public function destroy(Request $request, $id): JsonResponse
    {
        $file = File::find($id)->sharedLock();

        Storage::drive('local')->delete($file->path);

        $file->delete();

        return $this->noContentResponse('file deleted successfully from the group');
    }

    #[AtomicLock, Transactional]
    public function check(FileCheckRequest $request, Group $group): JsonResponse
    {
        $fileIds = $request->validated()['file_ids'];

        $files = File::whereIn('id', $fileIds)->sharedLock()->get();

        $files->update(['status' => FileStatusEnum::LOCKED()]);

        return $this->noContentResponse('files checked successfully');
    }

    #[AtomicLock, Transactional]
    public function free(FileFreeRequest $request, Group $group): JsonResponse
    {
        $fileIds = $request->validated()['file_ids'];

        $files = File::whereIn('id', $fileIds)->sharedLock()->get();

        $files->update(['status' => FileStatusEnum::FREE()]);

        return $this->noContentResponse('files unlocked successfully');
    }

    #[AtomicLock, Transactional]
    public function commit(FileCommitRequest $request, Group $group, File $file): JsonResponse
    {
        Storage::disk('local')->delete($file->path);

        $data['path'] = $request->file('file')->store('files', 'local');

        $file->update($data);

        return $this->noContentResponse('files committed successfully');
    }

    public function reportUserChange(Request $request, Group $group, File $file): JsonResponse
    {
        return $this->okResponse($file->getFileUserChangeReport(), 'report prepared successfully');
    }
}
