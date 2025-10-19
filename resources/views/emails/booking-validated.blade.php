<!DOCTYPE html>
<html lang="{{ $booking->language }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if($booking->language === 'fr')
            Confirmation de Réservation - Hôpital Al Shifa
        @elseif($booking->language === 'ar')
            تأكيد الحجز - مستشفى الشفاء
        @elseif($booking->language === 'zh')
            预约确认 - Al Shifa 医院
        @else
            Booking Confirmation - Al Shifa Hospital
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
        .confirmation-box {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 2px solid #28a745;
            border-radius: 10px;
            padding: 25px;
            margin: 25px 0;
            text-align: center;
        }
        .confirmation-box h2 {
            color: #28a745;
            margin: 0 0 15px 0;
            font-size: 24px;
        }
        .appointment-date {
            font-size: 28px;
            font-weight: bold;
            color: #8B4513;
            margin: 10px 0;
        }
        .appointment-time {
            font-size: 22px;
            color: #555;
            font-weight: 600;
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
        .important-box {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            margin: 25px 0;
            border-radius: 5px;
        }
        .important-box h3 {
            margin-top: 0;
            color: #856404;
        }
        .important-box ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        .important-box li {
            margin: 8px 0;
            color: #856404;
        }
        .action-button {
            display: inline-block;
            background-color: #8B4513;
            color: white;
            padding: 15px 35px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 20px 0;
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
                    <span class="status-badge">✓ Réservation confirmée</span>
                @elseif($booking->language === 'ar')
                    <span class="status-badge">✓ تم تأكيد الحجز</span>
                @elseif($booking->language === 'zh')
                    <span class="status-badge">✓ 预约已确认</span>
                @else
                    <span class="status-badge">✓ Booking Confirmed</span>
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
                    Nous avons le plaisir de vous confirmer votre visite à l'<strong>Hôpital Al Shifa</strong>.
                    Nous vous attendons à la date et l'heure indiquées ci-dessous.
                @elseif($booking->language === 'ar')
                    يسعدنا تأكيد زيارتك إلى <strong>مستشفى الشفاء</strong>.
                    نحن في انتظارك في التاريخ والوقت المحددين أدناه.
                @elseif($booking->language === 'zh')
                    我们很高兴确认您对<strong>Al Shifa 医院</strong>的参观。
                    我们期待您在以下指定的日期和时间到访。
                @else
                    We are pleased to confirm your visit to <strong>Al Shifa Hospital</strong>.
                    We are expecting you at the date and time indicated below.
                @endif
            </p>

            <div class="confirmation-box">
                <h2>
                    @if($booking->language === 'fr')
                        📅 Votre rendez-vous
                    @elseif($booking->language === 'ar')
                        📅 موعدك
                    @elseif($booking->language === 'zh')
                        📅 您的预约
                    @else
                        📅 Your Appointment
                    @endif
                </h2>
                <div class="appointment-date">{{ \Carbon\Carbon::parse($booking->visit_date)->translatedFormat('l d F Y') }}</div>
                <div class="appointment-time">🕐 {{ substr($booking->timeSlot->start_time, 0, 5) }} - {{ substr($booking->timeSlot->end_time, 0, 5) }}</div>
            </div>

            <!-- QR Code Section -->
            <div style="background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%); border-radius: 15px; padding: 30px; margin: 30px 0; text-align: center; box-shadow: 0 8px 20px rgba(139, 69, 19, 0.3);">
                <h3 style="color: white; margin: 0 0 15px 0; font-size: 20px;">
                    @if($booking->language === 'fr')
                        🎫 Votre QR Code de Visite
                    @elseif($booking->language === 'ar')
                        🎫 رمز QR للزيارة
                    @elseif($booking->language === 'zh')
                        🎫 您的访问二维码
                    @else
                        🎫 Your Visit QR Code
                    @endif
                </h3>
                <p style="color: rgba(255,255,255,0.9); margin: 0 0 20px 0; font-size: 14px;">
                    @if($booking->language === 'fr')
                        Présentez ce code à l'entrée de l'hôpital
                    @elseif($booking->language === 'ar')
                        قدم هذا الرمز عند مدخل المستشفى
                    @elseif($booking->language === 'zh')
                        在医院入口处出示此代码
                    @else
                        Present this code at the hospital entrance
                    @endif
                </p>
                <div style="background: white; padding: 20px; border-radius: 10px; display: inline-block; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                    <img src="{{ $message->embed($qrCodePath) }}" alt="QR Code de visite" style="width: 250px; height: 250px; display: block; margin: 0 auto;">
                </div>
                <p style="color: white; margin: 20px 0 0 0; font-weight: bold; font-size: 16px;">
                    {{ $booking->confirmation_code }}
                </p>
            </div>

            <div class="info-box">
                <h3 style="margin-top: 0; color: #8B4513;">
                    @if($booking->language === 'fr')
                        📋 Détails de votre visite
                    @elseif($booking->language === 'ar')
                        📋 تفاصيل زيارتك
                    @elseif($booking->language === 'zh')
                        📋 您的访问详情
                    @else
                        📋 Your Visit Details
                    @endif
                </h3>
                <div class="info-row">
                    <span class="info-label">
                        @if($booking->language === 'fr')
                            Numéro de confirmation :
                        @elseif($booking->language === 'ar')
                            رقم التأكيد :
                        @elseif($booking->language === 'zh')
                            确认号码：
                        @else
                            Confirmation Number:
                        @endif
                    </span>
                    <span class="info-value">{{ $booking->confirmation_code }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">
                        @if($booking->language === 'fr')
                            Nom :
                        @elseif($booking->language === 'ar')
                            الاسم :
                        @elseif($booking->language === 'zh')
                            姓名：
                        @else
                            Name:
                        @endif
                    </span>
                    <span class="info-value">{{ $booking->visitor_name }}</span>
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
                <div class="info-row">
                    <span class="info-label">
                        @if($booking->language === 'fr')
                            Créneau :
                        @elseif($booking->language === 'ar')
                            الفترة :
                        @elseif($booking->language === 'zh')
                            时间段：
                        @else
                            Time Slot:
                        @endif
                    </span>
                    <span class="info-value">{{ $booking->timeSlot->name }}</span>
                </div>
            </div>

            <div class="important-box">
                <h3>
                    @if($booking->language === 'fr')
                        ⚠️ Informations importantes
                    @elseif($booking->language === 'ar')
                        ⚠️ معلومات مهمة
                    @elseif($booking->language === 'zh')
                        ⚠️ 重要信息
                    @else
                        ⚠️ Important Information
                    @endif
                </h3>
                <ul>
                    @if($booking->language === 'fr')
                        <li>Veuillez arriver <strong>15 minutes avant</strong> l'heure de votre visite</li>
                        <li>N'oubliez pas d'apporter votre <strong>pièce d'identité</strong></li>
                        <li>Ce code de confirmation vous sera demandé à l'entrée : <strong>{{ $booking->confirmation_code }}</strong></li>
                        <li>En cas d'empêchement, merci de nous prévenir au moins <strong>24h à l'avance</strong></li>
                    @elseif($booking->language === 'ar')
                        <li>يرجى الحضور قبل <strong>15 دقيقة</strong> من موعد زيارتك</li>
                        <li>لا تنس إحضار <strong>بطاقة الهوية</strong> الخاصة بك</li>
                        <li>سيُطلب منك رمز التأكيد هذا عند المدخل: <strong>{{ $booking->confirmation_code }}</strong></li>
                        <li>في حالة عدم التمكن من الحضور، يرجى إخطارنا قبل <strong>24 ساعة على الأقل</strong></li>
                    @elseif($booking->language === 'zh')
                        <li>请提前<strong>15分钟</strong>到达您的访问时间</li>
                        <li>请务必携带您的<strong>身份证</strong></li>
                        <li>入口处将要求此确认码：<strong>{{ $booking->confirmation_code }}</strong></li>
                        <li>如无法参加，请至少提前<strong>24小时</strong>通知我们</li>
                    @else
                        <li>Please arrive <strong>15 minutes before</strong> your visit time</li>
                        <li>Don't forget to bring your <strong>ID card</strong></li>
                        <li>This confirmation code will be requested at the entrance: <strong>{{ $booking->confirmation_code }}</strong></li>
                        <li>If unable to attend, please notify us at least <strong>24 hours in advance</strong></li>
                    @endif
                </ul>
            </div>

            <div class="divider"></div>


            <p>
                @if($booking->language === 'fr')
                    Notre équipe se tient à votre disposition pour vous accueillir et vous faire découvrir les installations de notre nouvel hôpital.
                    Nous vous remercions de votre confiance.
                @elseif($booking->language === 'ar')
                    فريقنا تحت تصرفك لاستقبالك وتعريفك بمرافق مستشفانا الجديد.
                    نشكرك على ثقتك.
                @elseif($booking->language === 'zh')
                    我们的团队随时为您服务，欢迎您并向您展示我们新医院的设施。
                    感谢您的信任。
                @else
                    Our team is at your disposal to welcome you and show you the facilities of our new hospital.
                    We thank you for your trust.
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
                    📍 Adresse : Djibouti, République de Djibouti
                @elseif($booking->language === 'ar')
                    📍 العنوان : جيبوتي، جمهورية جيبوتي
                @elseif($booking->language === 'zh')
                    📍 地址：吉布提，吉布提共和国
                @else
                    📍 Address: Djibouti, Republic of Djibouti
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
