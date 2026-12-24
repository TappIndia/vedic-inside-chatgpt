<?php

namespace App\Controllers\Website;

use App\Controllers\BaseController;
use App\Libraries\VisitorAnalytics;
use Throwable;

class Consultation extends BaseController
{
    /**
     * Approved consultation catalogue.
     * Prices are authoritative on the server; submitted prices are ignored.
     */
    private const SERVICES = [
        'free_enquiry' => ['key' => 'consultation_service_free_enquiry', 'price' => 0, 'group' => 'free'],
        'horoscope_snapshot' => ['key' => 'consultation_service_horoscope_snapshot', 'price' => 0, 'group' => 'free'],
        'annual_rashi' => ['key' => 'consultation_service_annual_rashi', 'price' => 0, 'group' => 'free'],
        'service_guidance' => ['key' => 'consultation_service_recommendation', 'price' => 0, 'group' => 'free'],

        // Popular Astrology Services — approved introductory price: ₹199.
        'birth_chart_analysis' => ['key' => 'consultation_service_birth_chart_analysis', 'price' => 199, 'group' => 'popular'],
        'kundli_matching_199' => ['key' => 'consultation_service_kundli_matching_199', 'price' => 199, 'group' => 'popular'],
        'career_business_guidance' => ['key' => 'consultation_service_career_business_guidance', 'price' => 199, 'group' => 'popular'],
        'marriage_relationship_guidance' => ['key' => 'consultation_service_marriage_relationship_guidance', 'price' => 199, 'group' => 'popular'],
        'financial_astrology_199' => ['key' => 'consultation_service_financial_astrology_199', 'price' => 199, 'group' => 'popular'],
        'horoscope_predictions' => ['key' => 'consultation_service_horoscope_predictions', 'price' => 199, 'group' => 'popular'],
        'partner_secret_insights' => ['key' => 'consultation_service_partner_secret_insights', 'price' => 199, 'group' => 'popular'],
        'rival_opposition_insights' => ['key' => 'consultation_service_rival_opposition_insights', 'price' => 199, 'group' => 'popular'],
        'shatru_shanti_raksha' => ['key' => 'consultation_service_shatru_shanti_raksha', 'price' => 199, 'group' => 'popular'],

        'one_question' => ['key' => 'consultation_service_one_question', 'price' => 199, 'group' => 'quick'],
        'career_insight' => ['key' => 'consultation_service_career_insight', 'price' => 299, 'group' => 'quick'],
        'business_insight' => ['key' => 'consultation_service_business_insight', 'price' => 299, 'group' => 'quick'],
        'marriage_insight' => ['key' => 'consultation_service_marriage_insight', 'price' => 299, 'group' => 'quick'],
        'love_insight' => ['key' => 'consultation_service_love_insight', 'price' => 299, 'group' => 'quick'],
        'education_insight' => ['key' => 'consultation_service_education_insight', 'price' => 299, 'group' => 'quick'],
        'finance_insight' => ['key' => 'consultation_service_finance_insight', 'price' => 299, 'group' => 'quick'],
        'family_insight' => ['key' => 'consultation_service_family_insight', 'price' => 299, 'group' => 'quick'],
        'prashna_basic' => ['key' => 'consultation_service_prashna_basic', 'price' => 399, 'group' => 'quick'],
        'muhurta_basic' => ['key' => 'consultation_service_muhurta_basic', 'price' => 399, 'group' => 'quick'],
        'gemstone_basic' => ['key' => 'consultation_service_gemstone_basic', 'price' => 399, 'group' => 'quick'],

        'career_job' => ['key' => 'consultation_service_career_job', 'price' => 499, 'group' => 'specialised'],
        'business_astrology' => ['key' => 'consultation_service_business', 'price' => 499, 'group' => 'specialised'],
        'marriage_astrology' => ['key' => 'consultation_service_marriage', 'price' => 499, 'group' => 'specialised'],
        'love_relationship' => ['key' => 'consultation_service_love_relationship', 'price' => 499, 'group' => 'specialised'],
        'kundali_matching' => ['key' => 'consultation_service_kundali_matching', 'price' => 499, 'group' => 'specialised'],
        'manglik' => ['key' => 'consultation_service_manglik', 'price' => 499, 'group' => 'specialised'],
        'foreign_settlement' => ['key' => 'consultation_service_foreign', 'price' => 499, 'group' => 'specialised'],
        'education_higher' => ['key' => 'consultation_service_education', 'price' => 499, 'group' => 'specialised'],
        'wealth_finance' => ['key' => 'consultation_service_wealth_finance', 'price' => 499, 'group' => 'specialised'],
        'property_asset' => ['key' => 'consultation_service_property_asset', 'price' => 499, 'group' => 'specialised'],
        'dasha_antardasha' => ['key' => 'consultation_service_dasha', 'price' => 499, 'group' => 'specialised'],
        'sade_sati' => ['key' => 'consultation_service_sade_sati', 'price' => 499, 'group' => 'specialised'],
        'rahu_ketu' => ['key' => 'consultation_service_rahu_ketu', 'price' => 499, 'group' => 'specialised'],
        'saturn_jupiter_transit' => ['key' => 'consultation_service_saturn_jupiter', 'price' => 499, 'group' => 'specialised'],
        'annual_horoscope' => ['key' => 'consultation_service_annual_horoscope', 'price' => 499, 'group' => 'specialised'],
        'childbirth' => ['key' => 'consultation_service_childbirth', 'price' => 499, 'group' => 'specialised'],
        'family_domestic' => ['key' => 'consultation_service_family', 'price' => 499, 'group' => 'specialised'],
        'prashna_kundali' => ['key' => 'consultation_service_prashna', 'price' => 499, 'group' => 'specialised'],
        'muhurta_selection' => ['key' => 'consultation_service_muhurta', 'price' => 499, 'group' => 'specialised'],
        'gemstone_guidance' => ['key' => 'consultation_service_gemstone', 'price' => 499, 'group' => 'specialised'],

        'basic_kundali' => ['key' => 'consultation_service_basic_kundali', 'price' => 499, 'group' => 'personal'],
        'complete_life' => ['key' => 'consultation_service_complete_life', 'price' => 999, 'group' => 'personal'],
        'premium_guidance' => ['key' => 'consultation_service_premium_guidance', 'price' => 1499, 'group' => 'personal'],

        'basic_kundali_pdf' => ['key' => 'consultation_service_basic_kundali_pdf', 'price' => 999, 'group' => 'reports'],
        'marriage_report' => ['key' => 'consultation_service_marriage_report', 'price' => 1499, 'group' => 'reports'],
        'career_report' => ['key' => 'consultation_service_career_report', 'price' => 1499, 'group' => 'reports'],
        'dasha_report' => ['key' => 'consultation_service_dasha_report', 'price' => 1499, 'group' => 'reports'],
        'birth_chart_report' => ['key' => 'consultation_service_birth_chart_report', 'price' => 1999, 'group' => 'reports'],
        'annual_report' => ['key' => 'consultation_service_annual_report', 'price' => 1999, 'group' => 'reports'],
    ];

    private const RASHIS = [
        'aries' => 'consultation_rashi_aries',
        'taurus' => 'consultation_rashi_taurus',
        'gemini' => 'consultation_rashi_gemini',
        'cancer' => 'consultation_rashi_cancer',
        'leo' => 'consultation_rashi_leo',
        'virgo' => 'consultation_rashi_virgo',
        'libra' => 'consultation_rashi_libra',
        'scorpio' => 'consultation_rashi_scorpio',
        'sagittarius' => 'consultation_rashi_sagittarius',
        'capricorn' => 'consultation_rashi_capricorn',
        'aquarius' => 'consultation_rashi_aquarius',
        'pisces' => 'consultation_rashi_pisces',
    ];

    private const INDIAN_STATES = [
        'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh',
        'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka',
        'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya',
        'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim',
        'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand',
        'West Bengal', 'Andaman and Nicobar Islands', 'Chandigarh',
        'Dadra and Nagar Haveli and Daman and Diu', 'Delhi', 'Jammu and Kashmir',
        'Ladakh', 'Lakshadweep', 'Puducherry',
    ];

    /** Store a consultation request as a private JSON file. */
    public function store()
    {
        $raw = $this->request->getPost();

        // Accept only scalar values; arrays/objects are treated as empty.
        $read = static function (string $key) use ($raw): string {
            $value = $raw[$key] ?? '';

            return is_string($value) || is_numeric($value)
                ? trim((string) $value)
                : '';
        };

        $birthTimeUnknown = $read('birth_time_unknown') === '1';
        $serviceId = $read('service_id');
        $submissionSource = $read('submission_source');
        $rashi = $read('rashi');

        $data = [
            'full_name' => $read('full_name'),
            'country_code' => $read('country_code'),
            'mobile' => $read('mobile'),
            'email' => $read('email'),
            'date_of_birth' => $read('date_of_birth'),
            'birth_time' => $read('birth_time'),
            'birth_city' => $read('birth_city'),
            'birth_area_village' => $read('birth_area_village'),
            'birth_state' => $read('birth_state'),
            'birth_country' => $read('birth_country'),
            'preferred_language' => $read('preferred_language'),
            'additional_message' => $read('additional_message'),
        ];

        $serviceExists = isset(self::SERVICES[$serviceId]);
        $isAnnualRashi = $serviceId === 'annual_rashi';

        $rules = [
            'full_name' => 'required|max_length[100]',
            'country_code' => 'required|in_list[+91]',
            'mobile' => 'required|regex_match[/^[6-9][0-9]{9}$/]',
            'email' => 'permit_empty|valid_email|max_length[150]',
            'date_of_birth' => 'required|valid_date[Y-m-d]',
            'birth_city' => 'required|max_length[100]',
            'birth_area_village' => 'permit_empty|max_length[120]',
            'birth_state' => 'required|in_list[' . implode(',', self::INDIAN_STATES) . ']',
            'birth_country' => 'required|in_list[India]',
            'preferred_language' => 'required|in_list[en,hi]',
            'additional_message' => 'permit_empty|max_length[2000]',
        ];

        $rules['birth_time'] = $birthTimeUnknown
            ? 'permit_empty'
            : 'required|regex_match[/^(?:0[1-9]|1[0-2]):[0-5][0-9] (?:AM|PM)$/]';

        $validation = service('validation');
        $validation->setRules($rules);
        $valid = $validation->run($data);
        $errors = $validation->getErrors();

        if (! $serviceExists) {
            $errors['service_id'] = 'Please select a valid consultation service.';
        }

        if (! in_array($submissionSource, ['website', 'whatsapp'], true)) {
            $errors['submission_source'] = 'Invalid submission source.';
        }

        if ($isAnnualRashi && ! isset(self::RASHIS[$rashi])) {
            $errors['rashi'] = 'Please select your Rashi for the annual horoscope report.';
        }

        if (! $isAnnualRashi && $rashi !== '' && ! isset(self::RASHIS[$rashi])) {
            $errors['rashi'] = 'Please select a valid Rashi.';
        }

        if (! $valid || $errors !== []) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'success' => false,
                    'errors' => $errors,
                    'csrfHash' => csrf_hash(),
                ]);
        }

        // Reject impossible and future dates, including normalized invalid dates.
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $data['date_of_birth']);
        $dateErrors = \DateTimeImmutable::getLastErrors();
        if (
            $date === false
            || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
            || $date->format('Y-m-d') !== $data['date_of_birth']
            || $data['date_of_birth'] > date('Y-m-d')
        ) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'success' => false,
                    'errors' => ['date_of_birth' => lang('Website.consultation_invalid_dob')],
                    'csrfHash' => csrf_hash(),
                ]);
        }

        $locale = service('request')->getLocale();
        if (! in_array($locale, ['en', 'hi'], true)) {
            $locale = 'en';
        }

        $service = self::SERVICES[$serviceId];
        $serviceName = lang('Website.' . $service['key'], [], $locale);
        $rashiName = $rashi !== '' && isset(self::RASHIS[$rashi])
            ? lang('Website.' . self::RASHIS[$rashi], [], $locale)
            : null;
        $submittedAt = gmdate('Y-m-d\TH:i:s\Z');
        $whatsappRequested = $submissionSource === 'whatsapp';

        $record = [
            'consultation_id' => bin2hex(random_bytes(16)),
            'submitted_at' => $submittedAt,
            'website_language' => $locale,
            'submission_source' => $submissionSource,
            'whatsapp_handoff_requested' => $whatsappRequested,
            'whatsapp_redirected' => false,
            'whatsapp_message_sent' => false,
            'personal_details' => [
                'full_name' => $data['full_name'],
                'mobile' => [
                    'country_code' => '+91',
                    'number' => $data['mobile'],
                    'international' => '+91' . $data['mobile'],
                ],
                'email' => $data['email'] !== '' ? $data['email'] : null,
            ],
            'birth_details' => [
                'date_of_birth' => $data['date_of_birth'],
                'birth_time_unknown' => $birthTimeUnknown,
                'birth_time' => $birthTimeUnknown ? null : $data['birth_time'],
                'birth_place' => [
                    'area_village' => $data['birth_area_village'] !== '' ? $data['birth_area_village'] : null,
                    'city' => $data['birth_city'],
                    'state' => $data['birth_state'],
                    'country' => 'India',
                ],
            ],
            'consultation_details' => [
                'service' => [
                    'id' => $serviceId,
                    'name' => $serviceName,
                    'group' => $service['group'],
                    'price_inr' => $service['price'],
                    'price_display' => $service['price'] === 0 ? 'Free' : '₹' . number_format($service['price']),
                ],
                'rashi' => $rashi !== '' ? [
                    'id' => $rashi,
                    'name' => $rashiName,
                ] : null,
                'preferred_language' => $data['preferred_language'],
                'additional_message' => $data['additional_message'] !== '' ? $data['additional_message'] : null,
            ],
        ];

        // Store outside the public directory with restrictive permissions.
        $directory = WRITEPATH . 'consultations' . DIRECTORY_SEPARATOR;
        $filepath = null;
        $handle = null;

        try {
            if (! is_dir($directory) && ! mkdir($directory, 0700, true) && ! is_dir($directory)) {
                throw new \RuntimeException('Consultation storage directory unavailable.');
            }

            $filename = 'consultation_' . $record['consultation_id'] . '.json';
            $filepath = $directory . $filename;
            $json = json_encode(
                $record,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
            );

            $handle = fopen($filepath, 'x');
            if ($handle === false) {
                throw new \RuntimeException('Unable to create consultation file.');
            }

            $written = 0;
            $length = strlen($json);
            while ($written < $length) {
                $result = fwrite($handle, substr($json, $written));
                if ($result === false || $result === 0) {
                    throw new \RuntimeException('Unable to write consultation data.');
                }
                $written += $result;
            }

            if (! fflush($handle)) {
                throw new \RuntimeException('Unable to flush consultation data.');
            }
            fclose($handle);
            $handle = null;
            @chmod($filepath, 0600);
        } catch (Throwable $exception) {
            if (is_resource($handle)) {
                fclose($handle);
            }
            if ($filepath !== null && is_file($filepath)) {
                @unlink($filepath);
            }

            log_message('error', 'Consultation request storage failed: {message}', [
                'message' => $exception->getMessage(),
            ]);

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'success' => false,
                    'message' => lang('Website.consultation_error'),
                    'csrfHash' => csrf_hash(),
                ]);
        }

        // Link the successful enquiry to its anonymous visitor/session.
        // Analytics failures must never undo or invalidate a saved enquiry.
        try {
            $visitorId = $this->request->getCookie('vi_visitor_id');
            $sessionId = $this->request->getCookie('vi_session_id');

            if (
                is_string($visitorId)
                && preg_match('/^[a-f0-9]{32}$/i', $visitorId)
                && is_string($sessionId)
                && preg_match('/^[a-f0-9]{32}$/i', $sessionId)
            ) {
                $analytics = new VisitorAnalytics();

                $firstVisitAt = $this->request->getCookie('vi_first_visit');
                $sessionStartedAt = $this->request->getCookie('vi_session_started');

                $referrer = $this->request->getServer('HTTP_REFERER');
                $landingPage = '/';

                if (is_string($referrer) && $referrer !== '') {
                    $referrerPath = parse_url($referrer, PHP_URL_PATH);
                    if (is_string($referrerPath) && $referrerPath !== '') {
                        $landingPage = $referrerPath;
                    }
                }

                $analytics->recordConversion(
                    $visitorId,
                    $sessionId,
                    'consultation_enquiry',
                    $record['consultation_id'],
                    [
                        'first_visit_at' => is_string($firstVisitAt)
                            ? $firstVisitAt
                            : '',
                    ],
                    [
                        'started_at' => is_string($sessionStartedAt)
                            ? $sessionStartedAt
                            : '',
                        'landing_page' => $landingPage,
                    ]
                );
            }
        } catch (Throwable $exception) {
            log_message(
                'error',
                'Consultation conversion analytics error: {message}',
                ['message' => $exception->getMessage()]
            );
        }

        return $this->response
            ->setStatusCode(201)
            ->setJSON([
                'success' => true,
                'message' => lang('Website.consultation_submission_saved'),
                'csrfHash' => csrf_hash(),
            ]);
    }
}
