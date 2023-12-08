<?php

namespace App\Http\Controllers\API\v1;

use App\Aspects\AtomicLock;
use App\Aspects\Transactional;
use App\Enums\FileStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\v1\FileCheckRequest;
use App\Http\Requests\v1\FileFreeRequest;
use App\Http\Requests\v1\FileCommitRequest;
use App\Models\File;
use App\Models\Group;
use Illuminate\Support\Facades\Storage;

#[AtomicLock, Transactional]
class FileOperationController extends Controller
{
    public function check(FileCheckRequest $request, Group $group): \Illuminate\Http\JsonResponse
    {
        // Get the validated file ids from the request
        $fileIds = $request->validated()['file_ids'];

        // Find the files by ids with a shared lock
        $files = File::whereIn('id', $fileIds)->sharedLock()->get();

        // Loop through the files and check the policy for each file
        foreach ($files as $file) {
            // Check if the user can access the file
           $this->authorize('access', $file);
        }

        // Update the status of the files to locked
        $files->update(['status' => FileStatusEnum::LOCKED()]);

        return $this->okResponse('files checked successfully');
    }

    public function free(FileFreeRequest $request, Group $group): \Illuminate\Http\JsonResponse
    {
        // Get the validated file ids from the request
        $fileIds = $request->validated()['file_ids'];

        // Find the files by ids with a shared lock
        $files = File::whereIn('id', $fileIds)->sharedLock()->get();

        // Loop through the files and check the policy for each file
        foreach ($files as $file) {
            // Check if the user can access the file
            $this->authorize('access', $file);
        }

        // Update the status of the files to locked
        $files->update(['status' => FileStatusEnum::FREE()]);

        return $this->okResponse('files unlocked successfully');
    }

    public function commit(FileCommitRequest $request, Group $group, File $file): \Illuminate\Http\JsonResponse
    {
        // Check if the user can access the file
        $this->authorize('access', $file);

        // Delete the old file from the disk
        Storage::disk('local')->delete($file->path);

        // store the file in the local disk under the files directory and return the path
        $data['path'] = $request->file('file')->store('files', 'local');

        // Update the file record in the database
        $file->update($data);

        return $this->okResponse('files committed successfully');
    }
}
