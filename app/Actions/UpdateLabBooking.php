<?php

namespace App\Actions;

use App\Models\LabTestBooking;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateLabBooking
{
    public function __invoke(LabTestBooking $booking, array $input): string
    {
        $next = LabTestBooking::parseStatus($input['status']);

        return DB::transaction(function () use ($booking, $input, $next) {
            $locked = LabTestBooking::lockForUpdate()->findOrFail($booking->id);

            if (! in_array($next, $locked->allowedStatuses(), true)) {
                throw ValidationException::withMessages(['status' => 'That lab status change is not allowed.']);
            }

            $attributes = ['status' => $next];
            if (array_key_exists('staff_notes', $input)) {
                $attributes['staff_notes'] = $input['staff_notes'];
            }

            $result = $input['result'] ?? null;
            if ($result !== null && ($next !== LabTestBooking::STATUS_COMPLETED || $locked->result !== null)) {
                throw ValidationException::withMessages(['result' => 'A result can only be published once, when completing a test.']);
            }

            if ($next === LabTestBooking::STATUS_COMPLETED) {
                if ($locked->consultation_id && $locked->result === null && $result === null) {
                    throw ValidationException::withMessages(['result' => 'Enter the result before completing this doctor-ordered test.']);
                }

                $attributes['completed_at'] = $locked->completed_at ?? now();
                if ($result !== null) {
                    $attributes['result'] = $result;
                }
            }

            $locked->update($attributes);

            return $next;
        }, 3);
    }
}
