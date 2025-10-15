<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function checkin(Request $request)
    {
        $rfid = $request->input('rfid_uid');
        $deviceId = $request->input('device_id');
    
        $student = Student::where('rfid_uid', $rfid)->first();
        if (!$student) {
            return response()->json(['status' => 'error', 'message' => 'Kartu tidak terdaftar'], 404);
        }
    
        $attendance = Attendance::create([
            'student_id' => $student->id,
            'device_id' => $deviceId,
            'checkin_time' => now(),
            'status' => 'Hadir'
        ]);
    
        // Panggil service untuk kirim WhatsApp
        app('App\Services\WhatsappService')->sendMessage($student);
    
        return response()->json(['status' => 'success', 'data' => $attendance]);
    }
}
