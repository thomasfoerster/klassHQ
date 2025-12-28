<?php

namespace App\Http\Controllers;

use App\Models\StudentTeachingAgreement;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TimetableController extends Controller
{
    /**
     * Display the timetable with weekly slot grid.
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $company = $user->company;

        if (!$company) {
            abort(403, 'No company associated with your account.');
        }

        $weekOffset = (int) $request->input('week_offset', 0);

        $today = Carbon::today();
        $startOfWeek = $today->copy()->addDays($weekOffset * 7)->startOfWeek();
        $endOfWeek = $startOfWeek->copy()->endOfWeek();

        // Define time slots (8:00 - 20:00)
        $startHour = 8;
        $endHour = 20;
        $timeSlots = [];
        for ($hour = $startHour; $hour <= $endHour; $hour++) {
            $timeSlots[] = sprintf('%02d:00', $hour);
        }

        // Get days of the week
        $days = [];
        $weekdayNames = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        for ($i = 0; $i < 7; $i++) {
            $day = $startOfWeek->copy()->addDays($i);
            $days[] = [
                'date' => $day,
                'weekday' => $i, // 0 = Monday, 6 = Sunday
                'name' => $weekdayNames[$i],
                'isToday' => $day->isToday(),
            ];
        }

        // Get active teaching agreements
        $agreements = StudentTeachingAgreement::where('company_id', $company->id)
                ->where('start_date', '<=', $endOfWeek->toDateString())
                ->where('end_date', '>=', $startOfWeek->toDateString())
                ->with('student')
            ->get();

        // Map agreements to grid positions
        $slots = [];
        foreach ($agreements as $agreement) {
            $weekday = $agreement->weekday; // 0 = Monday, 6 = Sunday
            $hour = (int) $agreement->time->format('H');
            $minute = (int) $agreement->time->format('i');
            
            // Only show if within our time range
            if ($hour >= $startHour && $hour <= $endHour) {
                $slotKey = $weekday . '-' . $hour;
                if (!isset($slots[$slotKey])) {
                    $slots[$slotKey] = [];
                }
                $slots[$slotKey][] = [
                    'agreement' => $agreement,
                    'student' => $agreement->student,
                    'time' => $agreement->time->format('H:i'),
                    'duration' => $agreement->duration,
                    'title' => $agreement->title,
                ];
            }
        }

        return view('timetable', [
            'days' => $days,
            'timeSlots' => $timeSlots,
            'slots' => $slots,
            'startHour' => $startHour,
            'endHour' => $endHour,
            'weekOffset' => $weekOffset,
            'currentWeek' => $weekOffset === 0,
            'startOfWeek' => $startOfWeek,
            'endOfWeek' => $endOfWeek,
        ]);
    }
}

