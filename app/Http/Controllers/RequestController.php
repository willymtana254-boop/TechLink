<?php

namespace App\Http\Controllers;

use App\Models\SpecialistRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RequestController extends Controller
{
    private const ROLES = [
        'Software developer' => 'Websites, mobile apps and business systems.',
        'Cyber security officer' => 'Security audits, incident response and staff training.',
        'Data scientist' => 'Reports, dashboards and forecasts from your data.',
        'Network engineer' => 'Office networks, Wi-Fi and connectivity.',
        'Cloud and DevOps engineer' => 'Hosting, deployment and backups.',
        'IT support technician' => 'Fixes for computers, printers and software.',
    ];

    public function home()
    {
        return view('home', ['roles' => self::ROLES]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
            'name' => ['required', 'string', 'max:100'],
            'contact' => ['required', 'string', 'max:150'],
            'need' => ['required', 'string', 'max:2000'],
            'idempotency_key' => ['required', 'uuid'],
        ]);

        DB::transaction(function () use ($data) {
            $item = SpecialistRequest::firstOrCreate(
                ['idempotency_key' => $data['idempotency_key']],
                $data,
            );

            if ($item->wasRecentlyCreated) {
                $item->histories()->create(['to_status' => 'new']);
            }
        });

        return redirect()->to(route('home').'#request')->with('status', 'Request sent. We will contact you.');
    }

    public function index()
    {
        return view('requests', ['requests' => SpecialistRequest::latest()->paginate(20)]);
    }
}
