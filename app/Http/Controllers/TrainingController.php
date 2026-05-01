<?php

namespace App\Http\Controllers;

use App\Models\Training;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

class TrainingController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTraining($request);

        $user = $request->user();

        abort_unless($user, 403);

        try {
            Training::create([
                'user_id' => $user->id,
                ...$this->trainingPayload($validated, $request),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'training' => 'The training could not be saved right now. Please try again.',
                ]);
        }

        return redirect()
            ->route('user.trainings')
            ->with('status', 'Training added successfully.');
    }

    public function update(Request $request, Training $training): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $user && ($user->account_type === 'admin' || (int) $training->user_id === (int) $user->id),
            403,
        );

        $validated = $this->validateTraining($request);

        try {
            $training->update(
                $this->trainingPayload($validated, $request, $training),
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->withErrors([
                    'training' => 'The training could not be updated right now. Please try again.',
                ]);
        }

        $redirectRoute = $user->account_type === 'admin'
            ? 'trainings'
            : 'user.trainings';

        return redirect()
            ->route($redirectRoute)
            ->with('status', 'Training updated successfully.');
    }

    public function destroy(Request $request, Training $training): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $user && ($user->account_type === 'admin' || (int) $training->user_id === (int) $user->id),
            403,
        );

        try {
            $training->delete();
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('training_error', 'The training could not be deleted right now. Please try again.');
        }

        $redirectRoute = $user->account_type === 'admin'
            ? 'trainings'
            : 'user.trainings';

        return redirect()
            ->route($redirectRoute)
            ->with('status', 'Training deleted successfully.');
    }

    private function validateTraining(Request $request): array
    {
        return $request->validate(
            [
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
            ],
            [
                'title.required' => 'Please enter the training title.',
                'classification.required' => 'Please choose the training classification.',
                'registration_type.required' => 'Please choose whether the training is in-house or registration.',
                'registration_fee.numeric' => 'The registration fee must be a valid number.',
                'conducted_by.required' => 'Please enter who conducted the training.',
                'hours.required' => 'Please enter the number of hours.',
                'start_date.required' => 'Please choose the training start date.',
                'end_date.required' => 'Please choose the training end date.',
                'end_date.after_or_equal' => 'The end date must be the same as or later than the start date.',
                'with_cert.required' => 'Please choose whether the training has a certificate.',
                'certificate_image.image' => 'The certificate must be an image file.',
            ],
        );
    }

    private function trainingPayload(array $validated, Request $request, ?Training $training = null): array
    {
        $certificatePath = $validated['with_cert'] === 'yes'
            ? $training?->certificate_path
            : null;

        if ($request->hasFile('certificate_image')) {
            $certificateDirectory = public_path('certificates');

            if (! is_dir($certificateDirectory)) {
                mkdir($certificateDirectory, 0755, true);
            }

            $file = $request->file('certificate_image');
            $filename = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
            $file->move($certificateDirectory, $filename);
            $certificatePath = 'certificates/'.$filename;
        }

        return [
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
        ];
    }
}
