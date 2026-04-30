<?php

namespace App\Http\Controllers;

use App\Models\Training;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TrainingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'classification' => ['required', 'in:Managerial,Supervisory,Technical,Mandatory'],
            'registration_type' => ['required', 'in:In-House,Registration'],
            'registration_fee' => ['nullable', 'numeric', 'min:0'],
            'conducted_by' => ['required', 'string', 'max:255'],
            'hours' => ['required', 'integer', 'min:0'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'with_cert' => ['required', 'in:yes,no'],
            'certificate_image' => ['nullable', 'image', 'max:15360'],
        ]);

        $user = User::first();

        if (!$user) {
            return redirect()->route('user.dashboard')->withErrors('No user found to attach training.');
        }

        $certificatePath = null;
        if ($request->hasFile('certificate_image')) {
            $certDir = public_path('certificates');
            if (!is_dir($certDir)) {
                mkdir($certDir, 0755, true);
            }

            $file = $request->file('certificate_image');
            $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
            $file->move($certDir, $filename);
            $certificatePath = 'certificates/' . $filename;
        }

        Training::create([
            'user_id' => $user->id,
            'title' => $validated['title'],
            'classification' => $validated['classification'],
            'registration_type' => $validated['registration_type'],
            'registration_fee' => $validated['registration_fee'] ?? null,
            'conducted_by' => $validated['conducted_by'],
            'hours' => $validated['hours'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'with_cert' => $validated['with_cert'] === 'yes',
            'certificate_path' => $certificatePath,
        ]);

        return redirect()->route('user.dashboard')->setStatusCode(303);
    }
}
