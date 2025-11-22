<?php

namespace App\Mail;

use App\Models\Reservation;
use App\Models\HotelSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public Reservation $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function build()
    {
        $hotelName     = HotelSetting::get('hotel_name', 'Hotel');
        $hotelAddress  = HotelSetting::get('hotel_address', '');
        $hotelPhone    = HotelSetting::get('hotel_phone', '');
        $hotelEmail    = HotelSetting::get('hotel_email_reservation', '');
        $taxPercent    = (float) HotelSetting::get('tax_percent', 0);
        $servicePercent= (float) HotelSetting::get('service_charge_percent', 0);
        $logoPath      = HotelSetting::get('hotel_logo_path', null);

        // Generate PDF sebagai lampiran
        $pdf = Pdf::loadView('booking.reservation_pdf', [
            'reservation'    => $this->reservation,
            'hotelName'      => $hotelName,
            'hotelAddress'   => $hotelAddress,
            'hotelPhone'     => $hotelPhone,
            'hotelEmail'     => $hotelEmail,
            'taxPercent'     => $taxPercent,
            'servicePercent' => $servicePercent,
            'logoPath'       => $logoPath,
        ]);

        $fileName = 'Reservation-' . $this->reservation->reservation_code . '.pdf';

        return $this->subject('Konfirmasi Reservasi - ' . $hotelName . ' (' . $this->reservation->reservation_code . ')')
            ->markdown('emails.reservations.confirmed', [
                'reservation' => $this->reservation,
                'hotelName'   => $hotelName,
                'hotelAddress'=> $hotelAddress,
                'hotelPhone'  => $hotelPhone,
                'hotelEmail'  => $hotelEmail,
            ])
            ->attachData($pdf->output(), $fileName, [
                'mime' => 'application/pdf',
            ]);
    }
}
