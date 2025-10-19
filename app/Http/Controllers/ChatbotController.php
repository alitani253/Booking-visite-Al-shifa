<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ChatbotController extends Controller
{
    /**
     * Store a new chatbot message
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'visitor_email' => 'required|email|max:255',
            'message' => 'required|string|max:2000',
            'language' => 'nullable|string|in:fr,ar,en,zh',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $language = $request->language ?? 'fr';

            DB::table('chatbot_messages')->insert([
                'visitor_email' => $request->visitor_email,
                'language' => $language,
                'message' => $request->message,
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Retourner le message de succès dans la langue appropriée
            $successMessages = [
                'fr' => 'Message envoyé avec succès!',
                'ar' => 'تم إرسال الرسالة بنجاح!',
                'en' => 'Message sent successfully!',
                'zh' => '消息发送成功！'
            ];

            return response()->json([
                'success' => true,
                'message' => $successMessages[$language] ?? $successMessages['fr']
            ]);
        } catch (\Exception $e) {
            // Messages d'erreur multilingues
            $errorMessages = [
                'fr' => 'Erreur lors de l\'envoi du message',
                'ar' => 'خطأ في إرسال الرسالة',
                'en' => 'Error sending message',
                'zh' => '发送消息时出错'
            ];

            $language = $request->language ?? 'fr';

            return response()->json([
                'success' => false,
                'message' => $errorMessages[$language] ?? $errorMessages['fr']
            ], 500);
        }
    }

    /**
     * Get all chatbot messages for admin
     */
    public function index()
    {
        $messages = DB::table('chatbot_messages')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('admin.chatbot.index', compact('messages'));
    }

    /**
     * Mark a message as read
     */
    public function markAsRead($id)
    {
        DB::table('chatbot_messages')
            ->where('id', $id)
            ->update([
                'is_read' => true,
                'read_at' => now(),
                'updated_at' => now()
            ]);

        return response()->json([
            'success' => true
        ]);
    }
}
