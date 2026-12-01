<?php

namespace App\Http\Requests;

use App\Models\AcademicProfile;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends ApiFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:filter', 'max:255'],
            'phone' => ['required', 'string', 'max:32'],
            'interested_country' => ['required', 'string', 'max:100'],
            'study_level' => ['required', 'string', 'max:50'],
            'preferred_field' => ['required', 'string', 'max:255'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', 'string', 'max:20', 'in:'.implode(',', config('booking.slots', []))],
            'consultation_type' => ['required', 'string', 'max:30', 'in:In-person,Online,Phone call'],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * A consultation can only be requested after the student has submitted their
     * academic requirement form, and only when its required details are filled
     * in. The slot check runs afterwards so the student fixes one thing at a time.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $message = $this->academicProfileError();

            if ($message !== null) {
                $validator->errors()->add('academic_profile', $message);
            }
        });

        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $date = Carbon::parse($this->string('preferred_date')->toString())->toDateString();
            $time = $this->string('preferred_time')->toString();

            $taken = Booking::query()
                ->where('preferred_date', $date)
                ->where('preferred_time', $time)
                ->where('status', '!=', Booking::STATUS_CANCELLED)
                ->exists();

            if ($taken) {
                $validator->errors()->add(
                    'preferred_time',
                    'That time slot has already been booked. Please choose another available time.',
                );
            }
        });
    }

    /**
     * Explain why the signed-in student cannot book yet, or null when their
     * requirement form is ready.
     */
    private function academicProfileError(): ?string
    {
        /** @var User|null $user */
        $user = $this->user('sanctum');

        $profile = $user ? AcademicProfile::query()->forUser($user->id)->first() : null;

        if (! $profile instanceof AcademicProfile) {
            return 'Complete your academic requirement form before booking a consultation.';
        }

        $missing = $profile->missingRequiredFields();

        if ($missing !== []) {
            return 'Your academic requirement form is missing required details: '
                .implode(', ', array_column($missing, 'label'))
                .'. Please complete them before booking a consultation.';
        }

        return null;
    }

    /**
     * Get the validated data.
     *
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        $data = parent::validated();

        $data['preferred_date'] = Carbon::parse($this->string('preferred_date')->toString())->toDateString();

        return $data;
    }
}
