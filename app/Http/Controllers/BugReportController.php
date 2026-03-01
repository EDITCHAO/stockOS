<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class BugReportController extends Controller
{
    public function report(Request $request)
    {
        try {
            $bugData = [
                'error_message' => $request->input('error_message'),
                'error_stack' => $request->input('error_stack'),
                'url' => $request->input('url'),
                'user_agent' => $request->input('user_agent'),
                'timestamp' => $request->input('timestamp'),
                'user_id' => auth()->id() ?? 'Non connecté',
                'user_name' => auth()->user()->name ?? 'Visiteur',
                'user_email' => auth()->user()->email ?? 'N/A',
            ];

            // Log l'erreur
            Log::error('Bug Report', $bugData);

            // Envoyer l'email
            Mail::send('emails.bug-report', $bugData, function ($message) {
                $message->to('editchaosam@gmail.com')
                    ->subject('🐛 Bug Report - StockOS');
            });

            return response()->json(['success' => true, 'message' => 'Rapport envoyé']);
        } catch (\Exception $e) {
            Log::error('Erreur envoi bug report: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erreur'], 500);
        }
    }
}
