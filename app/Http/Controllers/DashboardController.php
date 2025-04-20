<?php

namespace App\Http\Controllers;

use App\Models\StudentTeachingAgreement;
use App\Models\Student;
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
        $company = $user->company;
        
        $weekOffset = (int) $request->input('week_offset', 0);
        
        $today = Carbon::today();
        $startOfWeek = $today->copy()->addDays($weekOffset * 7)->startOfWeek();
        
        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $startOfWeek->copy()->addDays($i);
            $days[] = [
                'date' => $day,
                'agreements' => []
            ];
        }
        
        $agreements = StudentTeachingAgreement::where('company_id', $company->id)
            ->whereDate('start_date', '<=', $startOfWeek->copy()->addDays(6))
            ->whereDate('end_date', '>=', $startOfWeek)
            ->with('student')
            ->get();
        
        foreach ($agreements as $agreement) {
            $weekday = $agreement->weekday;
            
            $dayMap = [
                'Monday' => 0,
                'Tuesday' => 1,
                'Wednesday' => 2,
                'Thursday' => 3,
                'Friday' => 4,
                'Saturday' => 5,
                'Sunday' => 6,
            ];
            
            if (isset($dayMap[$weekday]) && isset($days[$dayMap[$weekday]])) {
                $days[$dayMap[$weekday]]['agreements'][] = $agreement;
            }
        }
        
        foreach ($days as &$day) {
            usort($day['agreements'], function ($a, $b) {
                return $a->time->format('H:i') <=> $b->time->format('H:i');
            });
        }
        
        return view('dashboard', [
            'days' => $days,
            'weekOffset' => $weekOffset,
            'currentWeek' => $weekOffset === 0,
        ]);
    }
}
