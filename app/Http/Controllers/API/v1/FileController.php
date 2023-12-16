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
use App\Models\Audit;
use App\Models\File;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{

    public function index(Request $request, Group $group): JsonResponse
    {
        $this->authorize('viewAny', $group);
        $files = $group->files()->paginate(10);
        return $this->okResponse($files, 'Group Files retrieved successfully');
    }
    #[SyncUser, Transactional]
    public function show(Request $request, Group $group, File $file): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $this->authorize('view', $group);
        return response()->file(storage_path('app/' . $file->path));
    }

    #[SyncUser]
    public function store(FileStoreRequest $request, Group $group): JsonResponse
    {
        $this->authorize('create', $group);
        $data = $request->validated();
        $data['user_id'] = auth('sanctum')->user()->id;
        $data['path'] = $request->file('file')->store('files', 'local');
        $group->files()->create($data);

        return $this->createdResponse($group, 'file created successfully in the group');
    }

    #[AtomicLock, Transactional]
    public function destroy(Request $request, File $file): JsonResponse
    {
        $this->authorize('delete', $file);
        $file = File::sharedLock()->find($file)->first();

        Storage::drive('local')->delete('app/' . $file->path);

        $file->delete();

        return $this->noContentResponse();
    }

    #[AtomicLock, Transactional]
    public function check(FileCheckRequest $request, Group $group): JsonResponse
    {
        $fileIds = $request->validated()['file_ids'];

        $files = File::whereIn('id', $fileIds)->sharedLock()->get();

        foreach ($files as $file) {
            $file->update(['status' => FileStatusEnum::LOCKED()->value]);
        }

        return $this->noContentResponse();
    }

    #[AtomicLock, Transactional]
    public function free(FileFreeRequest $request, Group $group): JsonResponse
    {
        $fileIds = $request->validated()['file_ids'];

        $files = File::whereIn('id', $fileIds)->sharedLock()->get();

        foreach ($files as $file) {
            $file->update(['status' => FileStatusEnum::FREE()->value]);
        }

        return $this->noContentResponse();
    }

    #[AtomicLock, Transactional]
    public function commit(FileCommitRequest $request, Group $group, File $file)
    {
        $data = $request->validated();
        Storage::disk('local')->delete($file->path);
        $data['path'] = $request->file('file')->store('files', 'local');
        $file->update($data);
        return $this->noContentResponse();
    }
   
}
