<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Consultation time slots
    |--------------------------------------------------------------------------
    |
    | The daily consultation slots offered on the Book a Consultation page.
    | The availability endpoint reports which of these are still free for a
    | requested date, and new bookings are validated against this list so the
    | frontend never has to hardcode a schedule.
    |
    */

    'slots' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('BOOKING_SLOTS', '10:00 AM,11:00 AM,12:00 PM,1:00 PM,2:00 PM,3:00 PM,4:00 PM')),
    ))),

];
