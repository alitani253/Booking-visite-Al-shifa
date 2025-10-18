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
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 3px solid #0066cc;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #0066cc;
            margin: 0;
            font-size: 28px;
        }
        .header p {
            color: #666;
            margin: 10px 0 0 0;
            font-size: 16px;
        }
        .confirmation-box {
            background-color: #e8f4f8;
            border-left: 4px solid #0066cc;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .confirmation-code {
            font-size: 24px;
            font-weight: bold;
            color: #0066cc;
            text-align: center;
            padding: 15px;
            background-color: #fff;
            border-radius: 5px;
            margin: 15px 0;
            letter-spacing: 2px;
        }
        .details {
            margin: 20px 0;
        }
        .detail-row {
            display: flex;
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: bold;
            color: #555;
            width: 40%;
        }
        .detail-value {
            color: #333;
            width: 60%;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #0066cc;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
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

        <div class="confirmation-box">
            @if($booking->language === 'fr')
                <p>Bonjour <strong>{{ $booking->visitor_name }}</strong>,</p>
                <p>Votre réservation pour la visite de l'Hôpital Al Shifa a été confirmée avec succès!</p>
            @elseif($booking->language === 'ar')
                <p>مرحباً <strong>{{ $booking->visitor_name }}</strong>،</p>
                <p>تم تأكيد حجزك لزيارة مستشفى الشفاء بنجاح!</p>
            @elseif($booking->language === 'zh')
                <p>您好 <strong>{{ $booking->visitor_name }}</strong>，</p>
                <p>您对 Al Shifa 医院的参观预约已成功确认！</p>
            @else
                <p>Hello <strong>{{ $booking->visitor_name }}</strong>,</p>
                <p>Your booking for the visit to Al Shifa Hospital has been successfully confirmed!</p>
            @endif

            @if($booking->language === 'fr')
                <p style="text-align: center; font-weight: bold; margin-top: 15px;">Code de confirmation:</p>
            @elseif($booking->language === 'ar')
                <p style="text-align: center; font-weight: bold; margin-top: 15px;">رمز التأكيد:</p>
            @elseif($booking->language === 'zh')
                <p style="text-align: center; font-weight: bold; margin-top: 15px;">确认码：</p>
            @else
                <p style="text-align: center; font-weight: bold; margin-top: 15px;">Confirmation Code:</p>
            @endif
            <div class="confirmation-code">{{ $booking->confirmation_code }}</div>
        </div>

        <div class="details">
            @if($booking->language === 'fr')
                <h3>📋 Détails de la réservation</h3>
                <div class="detail-row">
                    <span class="detail-label">Nom:</span>
                    <span class="detail-value">{{ $booking->visitor_name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value">{{ $booking->visitor_email }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date de visite:</span>
                    <span class="detail-value">{{ \Carbon\Carbon::parse($timeSlot->date)->translatedFormat('l d F Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Heure:</span>
                    <span class="detail-value">{{ substr($timeSlot->start_time, 0, 5) }} - {{ substr($timeSlot->end_time, 0, 5) }}</span>
                </div>
            @elseif($booking->language === 'ar')
                <h3>📋 تفاصيل الحجز</h3>
                <div class="detail-row">
                    <span class="detail-label">الاسم:</span>
                    <span class="detail-value">{{ $booking->visitor_name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">البريد الإلكتروني:</span>
                    <span class="detail-value">{{ $booking->visitor_email }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">تاريخ الزيارة:</span>
                    <span class="detail-value">{{ \Carbon\Carbon::parse($timeSlot->date)->translatedFormat('l d F Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">الوقت:</span>
                    <span class="detail-value">{{ substr($timeSlot->start_time, 0, 5) }} - {{ substr($timeSlot->end_time, 0, 5) }}</span>
                </div>
            @elseif($booking->language === 'zh')
                <h3>📋 预约详情</h3>
                <div class="detail-row">
                    <span class="detail-label">姓名：</span>
                    <span class="detail-value">{{ $booking->visitor_name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">电子邮箱：</span>
                    <span class="detail-value">{{ $booking->visitor_email }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">参观日期：</span>
                    <span class="detail-value">{{ \Carbon\Carbon::parse($timeSlot->date)->translatedFormat('Y年m月d日') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">时间：</span>
                    <span class="detail-value">{{ substr($timeSlot->start_time, 0, 5) }} - {{ substr($timeSlot->end_time, 0, 5) }}</span>
                </div>
            @else
                <h3>📋 Booking Details</h3>
                <div class="detail-row">
                    <span class="detail-label">Name:</span>
                    <span class="detail-value">{{ $booking->visitor_name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value">{{ $booking->visitor_email }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Visit Date:</span>
                    <span class="detail-value">{{ \Carbon\Carbon::parse($timeSlot->date)->translatedFormat('l, F d, Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Time:</span>
                    <span class="detail-value">{{ substr($timeSlot->start_time, 0, 5) }} - {{ substr($timeSlot->end_time, 0, 5) }}</span>
                </div>
            @endif
        </div>

        @if($booking->language === 'fr')
            <p><strong>⚠️ Important:</strong></p>
            <ul>
                <li>Veuillez arriver 10 minutes avant l'heure prévue</li>
                <li>Apportez une pièce d'identité valide</li>
                <li>Conservez ce code de confirmation</li>
            </ul>
            <p>Si vous devez annuler votre réservation, veuillez nous contacter avec votre code de confirmation.</p>
        @elseif($booking->language === 'ar')
            <p><strong>⚠️ هام:</strong></p>
            <ul>
                <li>يرجى الحضور قبل 10 دقائق من الموعد المحدد</li>
                <li>أحضر بطاقة هوية صالحة</li>
                <li>احتفظ برمز التأكيد هذا</li>
            </ul>
            <p>إذا كنت بحاجة إلى إلغاء حجزك، يرجى الاتصال بنا مع رمز التأكيد الخاص بك.</p>
        @elseif($booking->language === 'zh')
            <p><strong>⚠️ 重要提示：</strong></p>
            <ul>
                <li>请提前10分钟到达</li>
                <li>请携带有效身份证件</li>
                <li>请保留此确认码</li>
            </ul>
            <p>如果您需要取消预约，请携带确认码联系我们。</p>
        @else
            <p><strong>⚠️ Important:</strong></p>
            <ul>
                <li>Please arrive 10 minutes before scheduled time</li>
                <li>Bring a valid ID</li>
                <li>Keep this confirmation code</li>
            </ul>
            <p>If you need to cancel your booking, please contact us with your confirmation code.</p>
        @endif

        <div class="footer">
            @if($booking->language === 'fr')
                <p>Merci d'avoir choisi l'Hôpital Al Shifa</p>
                <p>Djibouti</p>
                <p style="color: #999; font-size: 12px; margin-top: 10px;">
                    Ceci est un email automatique, merci de ne pas y répondre.
                </p>
            @elseif($booking->language === 'ar')
                <p>شكراً لاختيارك مستشفى الشفاء</p>
                <p>جيبوتي</p>
                <p style="color: #999; font-size: 12px; margin-top: 10px;">
                    هذا بريد إلكتروني تلقائي، يرجى عدم الرد عليه.
                </p>
            @elseif($booking->language === 'zh')
                <p>感谢您选择 Al Shifa 医院</p>
                <p>吉布提</p>
                <p style="color: #999; font-size: 12px; margin-top: 10px;">
                    这是一封自动邮件，请勿回复。
                </p>
            @else
                <p>Thank you for choosing Al Shifa Hospital</p>
                <p>Djibouti</p>
                <p style="color: #999; font-size: 12px; margin-top: 10px;">
                    This is an automated email, please do not reply.
                </p>
            @endif
        </div>
    </div>
</body>
</html>
