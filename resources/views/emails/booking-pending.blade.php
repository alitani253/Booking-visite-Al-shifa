<!DOCTYPE html>
<html lang="{{ $booking->language }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if($booking->language === 'fr')
            Demande de Réservation Reçue - Hôpital Al Shifa
        @elseif($booking->language === 'ar')
            تم استلام طلب الحجز - مستشفى الشفاء
        @elseif($booking->language === 'zh')
            预约请求已收到 - Al Shifa 医院
        @else
            Booking Request Received - Al Shifa Hospital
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
        .logo-image {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
            border-radius: 10px 10px 0 0;
        }
        .content {
            padding: 40px 30px;
            color: #333;
            line-height: 1.8;
        }
        .status-badge {
            display: inline-block;
            background-color: #FFA500;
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
        .info-box {
            background-color: #f9f9f9;
            border-left: 4px solid #8B4513;
            padding: 20px;
            margin: 25px 0;
            border-radius: 5px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #8B4513;
        }
        .info-value {
            color: #555;
            text-align: right;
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
                    <span class="status-badge">⏳ Demande en cours de traitement</span>
                @elseif($booking->language === 'ar')
                    <span class="status-badge">⏳ الطلب قيد المعالجة</span>
                @elseif($booking->language === 'zh')
                    <span class="status-badge">⏳ 请求处理中</span>
                @else
                    <span class="status-badge">⏳ Request Being Processed</span>
                @endif
            </div>

            <div class="greeting">
                @if($booking->language === 'fr')
                    Cher(e) {{ $booking->visitor_name }},
                @elseif($booking->language === 'ar')
                    عزيزي/عزيزتي {{ $booking->visitor_name }}،
                @elseif($booking->language === 'zh')
                    尊敬的 {{ $booking->visitor_name }}，
                @else
                    Dear {{ $booking->visitor_name }},
                @endif
            </div>

            <p>
                @if($booking->language === 'fr')
                    Nous avons bien reçu votre demande de réservation de visite à l'<strong>Hôpital Al Shifa</strong>.
                    Votre demande est actuellement en cours de traitement par notre équipe administrative.
                @elseif($booking->language === 'ar')
                    لقد استلمنا طلب حجز زيارتك إلى <strong>مستشفى الشفاء</strong>.
                    طلبك قيد المعالجة حالياً من قبل فريقنا الإداري.
                @elseif($booking->language === 'zh')
                    我们已收到您对<strong>Al Shifa 医院</strong>的参观预约请求。
                    您的请求目前正在由我们的行政团队处理中。
                @else
                    We have received your visit booking request to <strong>Al Shifa Hospital</strong>.
                    Your request is currently being processed by our administrative team.
                @endif
            </p>

            <div class="info-box">
                <h3 style="margin-top: 0; color: #8B4513;">
                    @if($booking->language === 'fr')
                        📋 Détails de votre demande
                    @elseif($booking->language === 'ar')
                        📋 تفاصيل طلبك
                    @elseif($booking->language === 'zh')
                        📋 您的请求详情
                    @else
                        📋 Your Request Details
                    @endif
                </h3>
                <div class="info-row">
                    <span class="info-label">
                        @if($booking->language === 'fr')
                            Numéro de référence :
                        @elseif($booking->language === 'ar')
                            رقم المرجع :
                        @elseif($booking->language === 'zh')
                            参考编号：
                        @else
                            Reference Number:
                        @endif
                    </span>
                    <span class="info-value">{{ $booking->confirmation_code }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">
                        @if($booking->language === 'fr')
                            Date de la demande :
                        @elseif($booking->language === 'ar')
                            تاريخ الطلب :
                        @elseif($booking->language === 'zh')
                            请求日期：
                        @else
                            Request Date:
                        @endif
                    </span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($booking->created_at)->translatedFormat('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">
                        @if($booking->language === 'fr')
                            Date souhaitée :
                        @elseif($booking->language === 'ar')
                            التاريخ المرغوب :
                        @elseif($booking->language === 'zh')
                            期望日期：
                        @else
                            Desired Date:
                        @endif
                    </span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($booking->visit_date)->translatedFormat('d/m/Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">
                        @if($booking->language === 'fr')
                            Créneau horaire :
                        @elseif($booking->language === 'ar')
                            الفترة الزمنية :
                        @elseif($booking->language === 'zh')
                            时间段：
                        @else
                            Time Slot:
                        @endif
                    </span>
                    <span class="info-value">{{ $booking->timeSlot->name }} ({{ substr($booking->timeSlot->start_time, 0, 5) }} - {{ substr($booking->timeSlot->end_time, 0, 5) }})</span>
                </div>
                <div class="info-row">
                    <span class="info-label">
                        @if($booking->language === 'fr')
                            Fonction :
                        @elseif($booking->language === 'ar')
                            الوظيفة :
                        @elseif($booking->language === 'zh')
                            职能：
                        @else
                            Job Function:
                        @endif
                    </span>
                    <span class="info-value">{{ $booking->job_function }}</span>
                </div>
            </div>

            <div class="divider"></div>

            <p>
                @if($booking->language === 'fr')
                    <strong>⏱ Délai de traitement :</strong> Vous recevrez une confirmation par email dans les
                    <strong>24 à 48 heures</strong> ouvrables.
                @elseif($booking->language === 'ar')
                    <strong>⏱ مدة المعالجة:</strong> ستتلقى تأكيداً عبر البريد الإلكتروني خلال
                    <strong>24 إلى 48 ساعة</strong> عمل.
                @elseif($booking->language === 'zh')
                    <strong>⏱ 处理时间：</strong>您将在<strong>24至48小时</strong>工作日内通过电子邮件收到确认。
                @else
                    <strong>⏱ Processing Time:</strong> You will receive confirmation by email within
                    <strong>24 to 48 hours</strong> business days.
                @endif
            </p>

            <p>
                @if($booking->language === 'fr')
                    Si vous avez des questions ou si vous souhaitez modifier votre demande, n'hésitez pas à nous contacter en utilisant votre numéro de référence.
                @elseif($booking->language === 'ar')
                    إذا كان لديك أي أسئلة أو ترغب في تعديل طلبك، لا تتردد في الاتصال بنا باستخدام رقم المرجع الخاص بك.
                @elseif($booking->language === 'zh')
                    如果您有任何问题或希望修改您的请求，请随时使用您的参考编号与我们联系。
                @else
                    If you have any questions or wish to modify your request, please feel free to contact us using your reference number.
                @endif
            </p>

            <p style="margin-top: 30px;">
                @if($booking->language === 'fr')
                    Cordialement,<br>
                    <strong style="color: #8B4513;">L'équipe de l'Hôpital Al Shifa</strong>
                @elseif($booking->language === 'ar')
                    مع أطيب التحيات،<br>
                    <strong style="color: #8B4513;">فريق مستشفى الشفاء</strong>
                @elseif($booking->language === 'zh')
                    此致，<br>
                    <strong style="color: #8B4513;">Al Shifa 医院团队</strong>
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
                @elseif($booking->language === 'zh')
                    AL SHIFA 医院 - 吉布提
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
                @elseif($booking->language === 'zh')
                    📍 地址：吉布提，吉布提共和国<br>
                    📞 电话：+253 21 XX XX XX<br>
                    📧 电子邮件：contact@alshifa.dj<br>
                    🌐 网站：www.alshifa.dj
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
                @elseif($booking->language === 'zh')
                    此电子邮件为自动发送，请勿直接回复。
                @else
                    This email was sent automatically, please do not reply directly.
                @endif
            </div>
        </div>
    </div>
</body>
</html>
