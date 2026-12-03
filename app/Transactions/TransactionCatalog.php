<?php

declare(strict_types=1);

namespace MyMEEDO\Transactions;

final class TransactionCatalog
{
    /**
     * Strictly ONLY the 6 approved MyMEEDO transactions.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            'office_workspace_rental' => [
                'code' => 'office_workspace_rental',
                'alias' => 'office_rental',
                'slug' => 'office-rental',
                'name' => 'Office & Workspace Rental',
                'short_title' => 'Office & Workspace Rental',
                'icon' => '🏢',
                'accent_bg' => 'bg-blue-100',
                'cta_label' => 'Inquire Now',
                'description' => 'Submit a rental inquiry for office spaces and workstations intended for businesses and government agencies.',
                'table' => 'tx_office_workspace_rentals',
                'view' => 'transactions/office-rental',
                'rules' => [
                    'applicant_name' => ['label' => 'Full Name / Authorized Person', 'required' => true, 'min_len' => 2, 'max_len' => 150],
                    'applicant_contact' => ['label' => 'Contact Number', 'required' => true, 'type' => 'phone', 'max_len' => 40],
                    'company_agency_name' => ['label' => 'Company / Agency Name', 'required' => true, 'min_len' => 2, 'max_len' => 160],
                    'workspace_type' => [
                        'label' => 'Workspace Type',
                        'required' => true,
                        'in' => [
                            'Private Office Suite',
                            'Co-Working Workstation',
                            'Government Satellite Office',
                            'Small Business Unit',
                        ],
                    ],
                    'rental_duration' => [
                        'label' => 'Intended Rental Duration',
                        'required' => true,
                        'in' => [
                            'Short-term (Daily / Weekly)',
                            'Monthly Lease (1–11 Months)',
                            'Long-term (Annual Lease)',
                        ],
                    ],
                    'preferred_start_date' => ['label' => 'Preferred Start Date', 'required' => true, 'type' => 'date', 'min_today' => true],
                    'estimated_occupants' => ['label' => 'Estimated Occupants', 'required' => true, 'type' => 'int', 'min' => 1, 'max' => 200],
                    'special_requirements' => ['label' => 'Special Requirements / Notes', 'required' => false, 'max_len' => 800],
                ],
                'field_labels' => [
                    'company_agency_name' => 'Company / Agency Name',
                    'workspace_type' => 'Workspace Type',
                    'rental_duration' => 'Intended Rental Duration',
                    'preferred_start_date' => 'Preferred Start Date',
                    'estimated_occupants' => 'Estimated Occupants',
                    'special_requirements' => 'Special Requirements / Notes',
                ],
            ],

            'conference_room_booking' => [
                'code' => 'conference_room_booking',
                'alias' => 'conference_rooms',
                'slug' => 'conference-rooms',
                'name' => 'Conference & Meeting Rooms',
                'short_title' => 'Conference & Meeting Rooms',
                'icon' => '🏛️',
                'accent_bg' => 'bg-sky-100',
                'cta_label' => 'Book a Room',
                'description' => 'Submit a room booking request for seminars, trainings, and official meetings.',
                'table' => 'tx_conference_room_bookings',
                'view' => 'transactions/conference-rooms',
                'rules' => [
                    'applicant_name' => ['label' => 'Requesting Representative', 'required' => true, 'min_len' => 2, 'max_len' => 150],
                    'applicant_contact' => ['label' => 'Contact Number', 'required' => true, 'type' => 'phone', 'max_len' => 40],
                    'organization_name' => ['label' => 'Requesting Party / Organization', 'required' => true, 'min_len' => 2, 'max_len' => 160],
                    'meeting_purpose' => ['label' => 'Purpose of Meeting', 'required' => true, 'min_len' => 3, 'max_len' => 200],
                    'room_preference' => [
                        'label' => 'Preferred Room',
                        'required' => true,
                        'in' => [
                            'Executive Boardroom (Up to 20 pax)',
                            'Main Conference Room (Up to 60 pax)',
                            'Training & Seminar Room (Up to 120 pax)',
                        ],
                    ],
                    'booking_date' => ['label' => 'Preferred Date', 'required' => true, 'type' => 'date', 'min_today' => true],
                    'start_time' => ['label' => 'Start Time', 'required' => true, 'type' => 'time'],
                    'end_time' => ['label' => 'End Time', 'required' => true, 'type' => 'time'],
                    'number_of_attendees' => ['label' => 'Number of Attendees', 'required' => true, 'type' => 'int', 'min' => 1, 'max' => 300],
                    'equipment_needed' => ['label' => 'Equipment Needed', 'required' => false, 'max_len' => 300],
                    'additional_notes' => ['label' => 'Additional Notes', 'required' => false, 'max_len' => 800],
                ],
                'field_labels' => [
                    'organization_name' => 'Requesting Party / Organization',
                    'meeting_purpose' => 'Purpose of Meeting',
                    'room_preference' => 'Preferred Room',
                    'booking_date' => 'Preferred Date',
                    'start_time' => 'Start Time',
                    'end_time' => 'End Time',
                    'number_of_attendees' => 'Number of Attendees',
                    'equipment_needed' => 'Equipment Needed',
                    'additional_notes' => 'Additional Notes',
                ],
            ],

            'atrium_hall_reservation' => [
                'code' => 'atrium_hall_reservation',
                'alias' => 'atrium',
                'slug' => 'atrium-hall',
                'name' => 'Atrium Hall Rental',
                'short_title' => 'Atrium Hall Rental',
                'icon' => '🎉',
                'accent_bg' => 'bg-blue-100',
                'cta_label' => 'Reserve the Hall',
                'description' => 'Submit a reservation request for weddings, graduations, trade fairs, and other events.',
                'table' => 'tx_atrium_hall_reservations',
                'view' => 'transactions/atrium-hall',
                'rules' => [
                    'applicant_name' => ['label' => 'Authorized Representative', 'required' => true, 'min_len' => 2, 'max_len' => 150],
                    'applicant_contact' => ['label' => 'Contact Number', 'required' => true, 'type' => 'phone', 'max_len' => 40],
                    'organizer_name' => ['label' => 'Organizer / Host Name', 'required' => true, 'min_len' => 2, 'max_len' => 160],
                    'event_name' => ['label' => 'Event Name', 'required' => true, 'min_len' => 3, 'max_len' => 160],
                    'event_type' => [
                        'label' => 'Event Type',
                        'required' => true,
                        'in' => [
                            'Wedding / Reception',
                            'Graduation / Recognition',
                            'Seminar / Convention',
                            'Trade Fair / Exhibit',
                            'Community / LGU Program',
                            'Concert / Cultural Show',
                            'Other Celebration',
                        ],
                    ],
                    'requested_hall' => [
                        'label' => 'Requested Hall',
                        'required' => true,
                        'in' => [
                            'Main Atrium Hall (Up to 500 pax)',
                            'Atrium Grand Pavilion (Up to 1,000 pax)',
                            'Atrium Mezzanine Function Area (Up to 200 pax)',
                        ],
                    ],
                    'event_date' => ['label' => 'Event Date', 'required' => true, 'type' => 'date', 'min_today' => true],
                    'start_time' => ['label' => 'Start Time', 'required' => true, 'type' => 'time'],
                    'end_time' => ['label' => 'End Time', 'required' => true, 'type' => 'time'],
                    'expected_guests' => ['label' => 'Expected Number of Guests', 'required' => true, 'type' => 'int', 'min' => 1, 'max' => 2000],
                    'equipment_addons' => ['label' => 'Equipment / Facility Add-ons', 'required' => false, 'max_len' => 400],
                    'event_description' => ['label' => 'Event Description', 'required' => true, 'min_len' => 10, 'max_len' => 800],
                ],
                'field_labels' => [
                    'organizer_name' => 'Organizer / Host Name',
                    'event_name' => 'Event Name',
                    'event_type' => 'Event Type',
                    'requested_hall' => 'Requested Hall',
                    'event_date' => 'Event Date',
                    'start_time' => 'Start Time',
                    'end_time' => 'End Time',
                    'expected_guests' => 'Expected Guests',
                    'equipment_addons' => 'Equipment / Facility Add-ons',
                    'event_description' => 'Event Description',
                ],
            ],

            'tradetown_market_stall' => [
                'code' => 'tradetown_market_stall',
                'alias' => 'market',
                'slug' => 'tradetown-market',
                'name' => 'Tradetown Dalipe Market',
                'short_title' => 'Tradetown Dalipe Market',
                'icon' => '🛍️',
                'accent_bg' => 'bg-amber-100',
                'cta_label' => 'Apply for a Stall',
                'description' => 'Apply for a market stall or submit a rental, registration, renewal, or transfer request.',
                'table' => 'tx_tradetown_market_stalls',
                'view' => 'transactions/trademarket',
                'rules' => [
                    'applicant_name' => ['label' => 'Applicant Name', 'required' => true, 'min_len' => 2, 'max_len' => 150],
                    'applicant_contact' => ['label' => 'Contact Number', 'required' => true, 'type' => 'phone', 'max_len' => 40],
                    'request_subtype' => [
                        'label' => 'Market Request Type',
                        'required' => true,
                        'in' => [
                            'Stall Application',
                            'Stall Rental Inquiry',
                            'Tenant Registration',
                            'Stall Lease Renewal',
                            'Stall Transfer Request',
                        ],
                    ],
                    'business_name' => ['label' => 'Business Name', 'required' => true, 'min_len' => 2, 'max_len' => 160],
                    'business_commodity_type' => ['label' => 'Products / Commodities to Sell', 'required' => true, 'min_len' => 2, 'max_len' => 150],
                    'stall_type_preference' => [
                        'label' => 'Stall Type Preference',
                        'required' => true,
                        'in' => [
                            'Fixed Indoor Stall (Monthly / Annual)',
                            'Open-Air Market Booth (Daily)',
                            'Mobile Vendor Slot',
                        ],
                    ],
                    'preferred_location' => [
                        'label' => 'Preferred Market Section',
                        'required' => true,
                        'in' => [
                            'Tradetown Dalipe Dry Goods Section',
                            'Vegetable & Fruit Section',
                            'Fish & Seafood Section',
                            'Meat & Poultry Section',
                            'Fastfood & Eatery Section',
                            'Rice & Corn Section',
                            'Pasalubong Center',
                        ],
                    ],
                    'preferred_stall_number' => ['label' => 'Preferred / Current Stall Number', 'required' => false, 'max_len' => 80],
                    'government_id_number' => ['label' => 'Valid Government ID Number', 'required' => true, 'min_len' => 4, 'max_len' => 100],
                    'additional_details' => ['label' => 'Additional Details', 'required' => false, 'max_len' => 800],
                ],
                'field_labels' => [
                    'request_subtype' => 'Market Request Type',
                    'business_name' => 'Business Name',
                    'business_commodity_type' => 'Products / Commodities',
                    'stall_type_preference' => 'Stall Type Preference',
                    'preferred_location' => 'Preferred Market Section',
                    'preferred_stall_number' => 'Preferred / Current Stall No.',
                    'government_id_number' => 'Government ID Number',
                    'additional_details' => 'Additional Details',
                ],
            ],

            'business_permit_assistance' => [
                'code' => 'business_permit_assistance',
                'alias' => 'business_permit',
                'slug' => 'business-permit',
                'name' => 'Business Permit Assistance',
                'short_title' => 'Business Permit Assistance',
                'icon' => '📋',
                'accent_bg' => 'bg-blue-100',
                'cta_label' => 'Get Assistance',
                'description' => 'Request assistance with a new business permit, annual renewal, amendment, or closure.',
                'table' => 'tx_business_permit_assistance',
                'view' => 'transactions/business-permit',
                'rules' => [
                    'applicant_name' => ['label' => 'Authorized Contact Person', 'required' => true, 'min_len' => 2, 'max_len' => 150],
                    'applicant_contact' => ['label' => 'Contact Number', 'required' => true, 'type' => 'phone', 'max_len' => 40],
                    'business_name' => ['label' => 'Business Name', 'required' => true, 'min_len' => 2, 'max_len' => 160],
                    'owner_full_name' => ['label' => "Owner's Full Name", 'required' => true, 'min_len' => 2, 'max_len' => 150],
                    'application_type' => [
                        'label' => 'Application Type',
                        'required' => true,
                        'in' => [
                            'New Application',
                            'Annual Renewal',
                            'Business Amendment',
                            'Business Closure',
                        ],
                    ],
                    'business_type' => [
                        'label' => 'Business Organization Type',
                        'required' => true,
                        'in' => [
                            'Sole Proprietorship',
                            'Partnership',
                            'Corporation',
                            'Cooperative',
                            'Micro-Enterprise / Home-Based',
                        ],
                    ],
                    'dti_sec_registration_no' => ['label' => 'DTI / SEC / CDA Registration Number', 'required' => false, 'max_len' => 100],
                    'barangay' => ['label' => 'Barangay', 'required' => true, 'min_len' => 2, 'max_len' => 120],
                    'business_address' => ['label' => 'Complete Business Address', 'required' => true, 'min_len' => 5, 'max_len' => 255],
                    'additional_notes' => ['label' => 'Additional Notes / Assistance Needed', 'required' => false, 'max_len' => 800],
                ],
                'field_labels' => [
                    'business_name' => 'Business Name',
                    'owner_full_name' => "Owner's Full Name",
                    'application_type' => 'Application Type',
                    'business_type' => 'Business Organization Type',
                    'dti_sec_registration_no' => 'DTI / SEC / CDA Registration No.',
                    'barangay' => 'Barangay',
                    'business_address' => 'Complete Business Address',
                    'additional_notes' => 'Additional Notes',
                ],
            ],

            'economic_program_registration' => [
                'code' => 'economic_program_registration',
                'alias' => 'economic_programs',
                'slug' => 'economic-programs',
                'name' => 'Economic Programs & Events',
                'short_title' => 'Economic Programs & Events',
                'icon' => '📢',
                'accent_bg' => 'bg-sky-100',
                'cta_label' => 'Join a Program',
                'description' => 'Register interest in livelihood training, entrepreneurship seminars, trade fairs, and job or livelihood fairs.',
                'table' => 'tx_economic_program_registrations',
                'view' => 'transactions/economic-programs',
                'rules' => [
                    'applicant_name' => ['label' => 'Registrant Full Name', 'required' => true, 'min_len' => 2, 'max_len' => 150],
                    'applicant_contact' => ['label' => 'Contact Number', 'required' => true, 'type' => 'phone', 'max_len' => 40],
                    'participant_name' => ['label' => 'Participant Full Name', 'required' => true, 'min_len' => 2, 'max_len' => 150],
                    'barangay' => ['label' => 'Barangay', 'required' => true, 'min_len' => 2, 'max_len' => 120],
                    'program_type' => [
                        'label' => 'Program of Interest',
                        'required' => true,
                        'in' => [
                            'Livelihood & Skills Training',
                            'Entrepreneurship Seminars',
                            'Trade Fairs & Market Expo',
                            'Job & Livelihood Fairs',
                        ],
                    ],
                    'preferred_schedule' => [
                        'label' => 'Preferred Schedule',
                        'required' => true,
                        'in' => [
                            'Weekday Morning (8:00 AM – 12:00 PM)',
                            'Weekday Afternoon (1:00 PM – 5:00 PM)',
                            'Weekend Session',
                            'Any Available Schedule',
                        ],
                    ],
                    'employment_status' => [
                        'label' => 'Current Sector / Status',
                        'required' => true,
                        'in' => [
                            'MSME Owner / Local Vendor',
                            'Aspiring Entrepreneur',
                            'Employed',
                            'Unemployed / Job Seeker',
                            'Student / Youth',
                            'Cooperative / Association Member',
                        ],
                    ],
                    'business_interest' => ['label' => 'Specific Livelihood or Business Interest', 'required' => false, 'max_len' => 200],
                    'special_notes' => ['label' => 'Additional Notes', 'required' => false, 'max_len' => 800],
                ],
                'field_labels' => [
                    'participant_name' => 'Participant Full Name',
                    'barangay' => 'Barangay',
                    'program_type' => 'Program of Interest',
                    'preferred_schedule' => 'Preferred Schedule',
                    'employment_status' => 'Current Sector / Status',
                    'business_interest' => 'Livelihood / Business Interest',
                    'special_notes' => 'Additional Notes',
                ],
            ],
        ];
    }

    /**
     * Resolve by canonical code, alias, or URL slug.
     *
     * @return array<string, mixed>|null
     */
    public static function find(string $key): ?array
    {
        $normalized = strtolower(trim($key));
        foreach (self::all() as $code => $item) {
            if ($code === $normalized || $item['alias'] === $normalized || $item['slug'] === $normalized) {
                return $item;
            }
        }
        return null;
    }
}
