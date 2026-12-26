<?php

namespace App\Http\Controller;

use App\Models\SpecialistRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminRequestController extends Controller
{
    public function show(SpecialistRequest $specialistRequest)
    {
        $data = $request->validate([
            'status' =>['required', 'string'],
            'assigned_to' =>['nullable','required_if:status,assigned','string','max:100'],
        ]);

        DB::transaction(function()
        use ($data, $request,$specialistRequest) {
            $item = SpecialistRequest::lockForUpdate()->findOrFail($specialistRequest->);

            if(! in-array($data['status'],
            SpecialistRequest::TRANSITIONS[$item->status], true)){
                throw ValidationException::withMessages([
                    'status' => 'That status change is not allowed.'
                ]);
            }

            $from = $item->status;
            $item->update([
                'status' => $data['status'],
                'assigned_to' => ($data ['assigned_to'] ?? null) ?:$item->assigned_to,
            ]);

            $item->histories()->create([
                'from_status' => $from,
                'to_status' => $item->status,
                'assigned_to' =>$item->assigned_to,
                'changed_by'  =>$request->user()->email,
            ]);
        });

        return back();
    }
}