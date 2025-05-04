<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentTeachingAgreement;
use App\Models\StudentTeachingAppointment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with weekly calendar.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $company = $user->company ?? null;
        
        $weekOffset = (int) $request->input('week_offset', 0);
        
        $today = Carbon::today();
        $startOfWeek = $today->copy()->addDays($weekOffset * 7)->startOfWeek();
        $endOfWeek = $startOfWeek->copy()->endOfWeek();
        
        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $startOfWeek->copy()->addDays($i);
            $days[] = [
                'date' => $day,
                'appointments' => []
            ];
        }
        
        $appointments = collect();
        
        if ($company) {
            $appointments = StudentTeachingAppointment::where('company_id', $company->id)
                ->whereBetween('date', [$startOfWeek->toDateString(), $endOfWeek->toDateString()])
                ->with(['student', 'teachingAgreement'])
                ->get();
        }
        
        foreach ($appointments as $appointment) {
            $dayOfWeek = $appointment->date->dayOfWeek;
            $dayIndex = ($dayOfWeek + 6) % 7; // Adjust for week starting on Monday
            
            if (isset($days[$dayIndex])) {
                $days[$dayIndex]['appointments'][] = $appointment;
            }
        }
        
        foreach ($days as &$day) {
            usort($day['appointments'], function ($a, $b) {
                return $a->time->format('H:i') <=> $b->time->format('H:i');
            });
        }
        
        return view('dashboard', [
            'days' => $days,
            'weekOffset' => $weekOffset,
            'currentWeek' => $weekOffset === 0,
        ]);
    }
    
    /**
     * Update an appointment.
     */
    public function updateAppointment(Request $request, string $uuid)
    {
        $request->validate([
            'date' => 'required|date',
            'hour' => 'required|integer|min:0|max:23',
            'minute' => 'required|integer|min:0|max:59',
            'duration' => 'required|integer|min:15',
        ]);
        
        $appointment = StudentTeachingAppointment::where('uuid', $uuid)->firstOrFail();
        
        $user = Auth::user();
        $company = $user->company ?? null;
        
        if (!$company || $appointment->company_id !== $company->id) {
            abort(403, 'Unauthorized action.');
        }
        
        $time = sprintf('%02d:%02d:00', $request->hour, $request->minute);
        
        $appointment->update([
            'date' => $request->date,
            'time' => $time,
            'duration' => $request->duration,
        ]);
        
        return redirect()->route('dashboard', ['week_offset' => $request->week_offset])
            ->with('success', __('messages.appointment_updated'));
    }
}
