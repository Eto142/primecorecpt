<?php

namespace App\Http\Controllers;

use App\Mail\AdminSendMail;
use App\Models\SentEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SendEmailController extends Controller
{
    /**
     * Show the compose email form.
     * Accepts an optional ?to= query param to pre-fill the recipient.
     */
    public function index(Request $request)
    {
        $to = $request->query('to');
        return view('manager.send_email', compact('to'));
    }

    /**
     * Look up a user by ID and open the compose page with their email pre-filled.
     */
    public function composeForUser($id)
    {
        $user = \DB::table('users')->where('id', $id)->first();

        if (! $user) {
            abort(404);
        }

        return redirect()->route('admin.send-email', ['to' => $user->email]);
    }

    /**
     * Send the email and log it to the database.
     */
    public function send(Request $request)
    {
        $request->validate([
            'to'         => 'required|email',
            'subject'    => 'required|string|max:255',
            'message'    => 'required|string',
            'attachment' => 'nullable|file|max:10240',
        ]);

        try {
            Mail::to($request->to)->send(new AdminSendMail(
                $request->subject,
                $request->message,
                $request->file('attachment')
            ));

            SentEmail::create([
                'to'      => $request->to,
                'subject' => $request->subject,
                'message' => $request->message,
            ]);

            return back()->with('status', 'Email sent successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send email: ' . $e->getMessage());
        }
    }

    /**
     * List all sent emails (paginated).
     */
    public function sentEmails()
    {
        $emails = SentEmail::latest()->paginate(20);
        return view('manager.sent_emails', compact('emails'));
    }

    /**
     * Delete a single sent-email record.
     */
    public function destroy(SentEmail $email)
    {
        $email->delete();
        return back()->with('status', 'Sent email deleted successfully!');
    }

    /**
     * Clear all sent-email records.
     */
    public function clearAll()
    {
        SentEmail::query()->delete();
        return back()->with('status', 'All sent emails cleared successfully!');
    }
}
