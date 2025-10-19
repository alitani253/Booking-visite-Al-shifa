<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class BookingValidated extends Mailable
{
    use Queueable, SerializesModels;

    public $qrCodePath;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Booking $booking
    ) {
        // Générer l'URL de scan du QR code
        $scanUrl = url('/admin/scan-visit/' . $this->booking->confirmation_code);

        // Créer le répertoire temporaire s'il n'existe pas
        $tempDir = storage_path('app/public/qrcodes');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        // Nom du fichier QR code
        $qrCodeFileName = 'qr_' . $this->booking->confirmation_code . '.png';
        $this->qrCodePath = $tempDir . '/' . $qrCodeFileName;

        // Configuration pour générer un QR code PNG avec GD
        $options = new QROptions([
            'version'    => 7,
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'eccLevel'   => QRCode::ECC_H,
            'scale'      => 10,
            'imageBase64' => false,
        ]);

        // Générer le QR code et le sauvegarder
        $qrcode = new QRCode($options);
        $qrcode->render($scanUrl, $this->qrCodePath);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subjects = [
            'fr' => 'Réservation confirmée - Hôpital Al Shifa',
            'ar' => 'تم تأكيد الحجز - مستشفى الشفاء',
            'en' => 'Booking Confirmed - Al Shifa Hospital',
            'zh' => '预约已确认 - Al Shifa 医院',
        ];

        return new Envelope(
            subject: $subjects[$this->booking->language] ?? $subjects['fr'],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-validated',
            with: [
                'booking' => $this->booking,
                'qrCodePath' => $this->qrCodePath,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
