@php
    $imagePath = public_path('assets/alshifa.png');
    $base64 = base64_encode(file_get_contents($imagePath));
    $type = pathinfo($imagePath, PATHINFO_EXTENSION);
    $imageSrc = 'data:image/' . $type . ';base64,' . $base64;
@endphp
<!DOCTYPE html>
<html lang="{{ $booking->language }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if($booking->language === 'fr')
            Merci pour votre visite - Hôpital Al Shifa
        @elseif($booking->language === 'ar')
            شكراً لزيارتك - مستشفى الشفاء
        @else
            Thank You for Your Visit - Al Shifa Hospital
        @endif
    </title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: #ffffff;
            padding: 0;
            text-align: center;
            border-radius: 10px 10px 0 0;
            overflow: hidden;
        }
        .content {
            padding: 40px 30px;
            color: #333;
            line-height: 1.8;
        }
        .status-badge {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: bold;
            margin: 20px 0;
            font-size: 14px;
            text-transform: uppercase;
        }
        .greeting {
            font-size: 18px;
            color: #8B4513;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .feedback-box {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 2px solid #28a745;
            border-radius: 10px;
            padding: 30px;
            margin: 30px 0;
            text-align: center;
        }
        .feedback-box h2 {
            color: #8B4513;
            margin: 0 0 15px 0;
            font-size: 24px;
        }
        .feedback-button {
            display: inline-block;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 18px 45px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 16px;
            margin: 20px 0;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
            transition: transform 0.2s;
        }
        .feedback-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }
        .info-box {
            background-color: #f9f9f9;
            border-left: 4px solid #8B4513;
            padding: 20px;
            margin: 25px 0;
            border-radius: 5px;
        }
        .footer {
            background-color: #f9f9f9;
            padding: 30px;
            text-align: center;
            font-size: 13px;
            color: #666;
            border-top: 3px solid #8B4513;
        }
        .contact-info {
            margin-top: 15px;
            line-height: 1.6;
        }
        .divider {
            height: 2px;
            background: linear-gradient(to right, transparent, #8B4513, transparent);
            margin: 20px 0;
        }
        .arabic {
            direction: rtl;
            text-align: right;
        }
    </style>
</head>
<body class="{{ $booking->language === 'ar' ? 'arabic' : '' }}">
    <div class="email-container">
        <div class="header">
            <img src="{{ $message->embed(public_path('assets/alshifa.png')) }}" alt="Al Shifa Hospital" style="width: 100%; height: auto; display: block; border-radius: 10px 10px 0 0;">
        </div>

        <div class="content">
            <div style="text-align: center;">
                @if($booking->language === 'fr')
                    <span class="status-badge">✓ Visite complétée</span>
                @elseif($booking->language === 'ar')
                    <span class="status-badge">✓ تمت الزيارة</span>
                @else
                    <span class="status-badge">✓ Visit Completed</span>
                @endif
            </div>

            <div class="greeting">
                @if($booking->language === 'fr')
                    Cher(e) {{ $booking->visitor_name }},
                @elseif($booking->language === 'ar')
                    عزيزي/عزيزتي {{ $booking->visitor_name }}،
                @else
                    Dear {{ $booking->visitor_name }},
                @endif
            </div>

            <p>
                @if($booking->language === 'fr')
                    Nous vous remercions d'avoir visité l'<strong>Hôpital Al Shifa</strong>.
                    Nous espérons que votre visite s'est bien déroulée et que vous avez apprécié nos installations.
                @elseif($booking->language === 'ar')
                    نشكرك على زيارة <strong>مستشفى الشفاء</strong>.
                    نأمل أن تكون زيارتك قد سارت على ما يرام وأن تكون قد استمتعت بمرافقنا.
                @else
                    Thank you for visiting <strong>Al Shifa Hospital</strong>.
                    We hope your visit went well and that you enjoyed our facilities.
                @endif
            </p>

            <div class="divider"></div>

            <div class="feedback-box">
                <h2>
                    @if($booking->language === 'fr')
                        💬 Votre avis nous intéresse !
                    @elseif($booking->language === 'ar')
                        💬 رأيك يهمنا !
                    @else
                        💬 We Value Your Opinion!
                    @endif
                </h2>
                <p style="color: #555; font-size: 16px; margin: 20px 0;">
                    @if($booking->language === 'fr')
                        Aidez-nous à améliorer nos services en répondant à notre bref questionnaire de satisfaction.
                        Cela ne prendra que <strong>2 minutes</strong> de votre temps.
                    @elseif($booking->language === 'ar')
                        ساعدنا في تحسين خدماتنا من خلال الإجابة على استبيان الرضا القصير.
                        لن يستغرق الأمر سوى <strong>دقيقتين</strong> من وقتك.
                    @else
                        Help us improve our services by answering our brief satisfaction survey.
                        It will only take <strong>2 minutes</strong> of your time.
                    @endif
                </p>
                <a href="{{ url('/feedback?code=' . $booking->confirmation_code) }}" class="feedback-button" style="color: white;">
                    @if($booking->language === 'fr')
                        📋 Répondre au questionnaire
                    @elseif($booking->language === 'ar')
                        📋 الإجابة على الاستبيان
                    @else
                        📋 Take the Survey
                    @endif
                </a>
                <p style="color: #666; font-size: 13px; margin-top: 20px;">
                    @if($booking->language === 'fr')
                        Votre opinion est précieuse pour nous et nous aide à offrir un meilleur service.
                    @elseif($booking->language === 'ar')
                        رأيك ثمين بالنسبة لنا ويساعدنا على تقديم خدمة أفضل.
                    @else
                        Your opinion is valuable to us and helps us provide better service.
                    @endif
                </p>
            </div>

            <div class="divider"></div>

            <div class="info-box">
                <p style="margin: 0; color: #555;">
                    @if($booking->language === 'fr')
                        <strong>📅 Détails de votre visite :</strong><br>
                        Date : {{ \Carbon\Carbon::parse($booking->visit_date)->translatedFormat('d/m/Y') }}<br>
                        Créneau : {{ $booking->timeSlot->name }}<br>
                        Code : {{ $booking->confirmation_code }}
                    @elseif($booking->language === 'ar')
                        <strong>📅 تفاصيل زيارتك :</strong><br>
                        التاريخ : {{ \Carbon\Carbon::parse($booking->visit_date)->translatedFormat('d/m/Y') }}<br>
                        الفترة : {{ $booking->timeSlot->name }}<br>
                        الرمز : {{ $booking->confirmation_code }}
                    @else
                        <strong>📅 Your Visit Details:</strong><br>
                        Date: {{ \Carbon\Carbon::parse($booking->visit_date)->format('m/d/Y') }}<br>
                        Slot: {{ $booking->timeSlot->name }}<br>
                        Code: {{ $booking->confirmation_code }}
                    @endif
                </p>
            </div>

            <p style="margin-top: 30px;">
                @if($booking->language === 'fr')
                    Nous vous remercions encore une fois de votre confiance et espérons vous revoir bientôt.
                @elseif($booking->language === 'ar')
                    نشكرك مرة أخرى على ثقتك ونأمل أن نراك قريباً.
                @else
                    Thank you once again for your trust and we hope to see you soon.
                @endif
            </p>

            <p style="margin-top: 20px;">
                @if($booking->language === 'fr')
                    Cordialement,<br>
                    <strong style="color: #8B4513;">L'équipe de l'Hôpital Al Shifa</strong>
                @elseif($booking->language === 'ar')
                    مع أطيب التحيات،<br>
                    <strong style="color: #8B4513;">فريق مستشفى الشفاء</strong>
                @else
                    Sincerely,<br>
                    <strong style="color: #8B4513;">Al Shifa Hospital Team</strong>
                @endif
            </p>
        </div>

        <div class="footer">
            <div style="font-weight: bold; color: #8B4513; font-size: 16px; margin-bottom: 10px;">
                @if($booking->language === 'fr')
                    HÔPITAL AL SHIFA - DJIBOUTI
                @elseif($booking->language === 'ar')
                    مستشفى الشفاء - جيبوتي
                @else
                    AL SHIFA HOSPITAL - DJIBOUTI
                @endif
            </div>
            <div class="contact-info">
                @if($booking->language === 'fr')
                    📍 Adresse : Djibouti, République de Djibouti<br>
                    📞 Téléphone : +253 21 XX XX XX<br>
                    📧 Email : contact@alshifa.dj<br>
                    🌐 Site web : www.alshifa.dj
                @elseif($booking->language === 'ar')
                    📍 العنوان : جيبوتي، جمهورية جيبوتي<br>
                    📞 الهاتف : +253 21 XX XX XX<br>
                    📧 البريد الإلكتروني : contact@alshifa.dj<br>
                    🌐 الموقع الإلكتروني : www.alshifa.dj
                @else
                    📍 Address: Djibouti, Republic of Djibouti<br>
                    📞 Phone: +253 21 XX XX XX<br>
                    📧 Email: contact@alshifa.dj<br>
                    🌐 Website: www.alshifa.dj
                @endif
            </div>
            <div style="margin-top: 20px; font-size: 11px; color: #999;">
                @if($booking->language === 'fr')
                    Cet email a été envoyé automatiquement, merci de ne pas y répondre directement.
                @elseif($booking->language === 'ar')
                    تم إرسال هذا البريد الإلكتروني تلقائياً، يرجى عدم الرد عليه مباشرة.
                @else
                    This email was sent automatically, please do not reply directly.
                @endif
            </div>
        </div>
    </div>
</body>
</html>
