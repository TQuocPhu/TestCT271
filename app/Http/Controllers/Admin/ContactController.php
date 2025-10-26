<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::orderBy('is_replied')->orderByDesc('created_at')->get();
        return view('admin.pages.contacts', compact('contacts'));
    }

    public function replyContact(Request $request)
    {
        $request->validate([
            'contact_id' => 'required|integer',
            'email'      => 'required|email',
            'message'    => 'required|string', // 'message' là tên trường gửi từ JS
        ]);

        $contact = Contact::find($request->contact_id);
        $content = $request->message;
        $email = $request->email;

        if (!$contact) {
            return response()->json([
                'status' => false,
                'message' => 'Liên hệ không tồn tại',
            ],404);
        }

        if (is_object($content)) {
            $content = (string) $content;
        }

        try {
            Mail::send('admin.emails.reply-contact', compact('content'), function ($message) use ($email) { // $message ở trong hàm là đối tượng Mailer
                if ($email) {
                    $message->to($email)->subject('Phản hồi liên hệ của khách hàng.');
                }
            });

            $contact->is_replied = 1;
            $contact->save();

            return response()->json([
                'status' => true,
                'message' => 'Phản hồi qua email thành công',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => 'Không thể gửi phản hồi qua email. Vui lòng thử lại sau! Lỗi: ' . $th->getMessage(),
            ]);
        }
    }
}
