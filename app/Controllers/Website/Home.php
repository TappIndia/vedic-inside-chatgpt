<?php

namespace App\Controllers\Website;

use App\Controllers\BaseController;
use App\Libraries\VisitorAnalytics;
use Throwable;

class Home extends BaseController
{
    private const VISITOR_COOKIE = 'vi_visitor_id';
    private const FIRST_VISIT_COOKIE = 'vi_first_visit';
    private const SESSION_COOKIE = 'vi_session_id';
    private const SESSION_STARTED_COOKIE = 'vi_session_started';

    private const VISITOR_COOKIE_LIFETIME = 31536000;

    public function index(): string
    {
        $themeConfig = config('WebsiteThemes');

        $data = [
            'pageTitle' => lang('Website.home_page_title'),
            'metaDescription' => lang('Website.home_meta_description'),
            'activeTheme' => $themeConfig->defaultTheme,
        ];

        $this->trackHomepageVisit();

        return view('website/pages/home', $data);
    }

    /**
     * Record visitor interactions with Services and Pricing CTAs.
     */
    public function recordEvent()
    {
        $serviceId = $this->request->getPost('service_id');
        $planId = $this->request->getPost('plan_id');

        /*
         * Existing Services analytics.
         */
        if (is_string($serviceId) && $serviceId !== '') {
            $allowedServices = [
                'birth_chart',
                'kundli_matching',
                'career_business',
                'relationship',
                'financial_astrology',
                'horoscope',
                'partner_insights',
                'rival_insights',
                'shatru_shanti',
            ];

            if (! in_array($serviceId, $allowedServices, true)) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'message' => 'Invalid service selection.',
                ]);
            }

            $eventType = 'service_consultation_click';

            $eventData = [
                'service_id' => $serviceId,
                'language' => $this->request->getPost('language'),
                'page' => $this->request->getPost('page'),
                'button' => 'explore_service',
            ];
        }

        /*
         * New Pricing analytics.
         */
        elseif (is_string($planId) && $planId !== '') {
            $allowedPlans = [
                'kundali_essentials' => [
                    'price' => '499',
                    'button_id' => 'pricing_plan_1_cta',
                ],
                'complete_life_analysis' => [
                    'price' => '999',
                    'button_id' => 'pricing_plan_2_cta',
                ],
                'premium_personal_guidance' => [
                    'price' => '1499',
                    'button_id' => 'pricing_plan_3_cta',
                ],
            ];

            $planPrice = $this->request->getPost('plan_price');
            $buttonId = $this->request->getPost('button_id');

            if (
                ! isset($allowedPlans[$planId])
                || ! is_string($planPrice)
                || $planPrice !== $allowedPlans[$planId]['price']
                || ! is_string($buttonId)
                || $buttonId !== $allowedPlans[$planId]['button_id']
            ) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'message' => 'Invalid pricing selection.',
                ]);
            }

            $eventType = 'pricing_plan_consultation_click';

            $eventData = [
                'event_group' => 'pricing',
                'plan_id' => $planId,
                'plan_price' => $planPrice,
                'button_id' => $buttonId,
                'button' => 'choose_pricing_plan',
                'language' => $this->request->getPost('language'),
                'page' => $this->request->getPost('page'),
            ];
        }

        else {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => 'Invalid analytics event.',
            ]);
        }

        /*
         * Validate visitor and session identifiers.
         */
        $visitorId = $this->request->getCookie(self::VISITOR_COOKIE);
        $sessionId = $this->request->getCookie(self::SESSION_COOKIE);

        if (
            ! is_string($visitorId)
            || ! preg_match('/^[a-f0-9]{32}$/i', $visitorId)
            || ! is_string($sessionId)
            || ! preg_match('/^[a-f0-9]{32}$/i', $sessionId)
        ) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Visitor session is unavailable.',
            ]);
        }

        /*
         * Validate language and homepage path.
         */
        $language = $this->request->getUri()->getSegment(1);

        if (! in_array($language, ['en', 'hi'], true)) {
            $language = 'en';
        }

        $page = $this->request->getPost('page');

        if (
            ! is_string($page)
            || ! preg_match('#^/(en|hi)/?$#', $page)
        ) {
            $page = '/' . $language . '/';
        }

        $eventData['language'] = $language;
        $eventData['page'] = $page;

        /*
         * Record analytics event.
         */
        try {
            $analytics = new VisitorAnalytics();

            $analytics->recordEvent(
                $visitorId,
                $sessionId,
                $eventType,
                $eventData
            );

            return $this->response->setJSON([
                'status' => 'success',
                'csrfHash' => csrf_hash(),
            ]);
        } catch (Throwable $exception) {
            log_message(
                'error',
                'Website interaction analytics error: '
                . $exception->getMessage()
            );

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Unable to record analytics event.',
            ]);
        }
    }

    /**
     * Identify visitor and collect technical analytics.
     */
    private function trackHomepageVisit(): void
    {
        try {
            $analytics = new VisitorAnalytics();

            $now = date(DATE_ATOM);
            $isSecure = $this->request->isSecure();

            $visitorId = $this->request->getCookie(
                self::VISITOR_COOKIE
            );

            $firstVisitAt = $this->request->getCookie(
                self::FIRST_VISIT_COOKIE
            );

            $sessionId = $this->request->getCookie(
                self::SESSION_COOKIE
            );

            $sessionStartedAt = $this->request->getCookie(
                self::SESSION_STARTED_COOKIE
            );

            // -------------------------------------------------
            // Visitor identification
            // -------------------------------------------------

            if (
                ! is_string($visitorId)
                || ! preg_match('/^[a-f0-9]{32}$/i', $visitorId)
            ) {
                $visitorId = $analytics->generateVisitorId();
                $firstVisitAt = $now;

                $this->response->setCookie(
                    self::VISITOR_COOKIE,
                    $visitorId,
                    self::VISITOR_COOKIE_LIFETIME,
                    '',
                    '/',
                    '',
                    $isSecure,
                    true,
                    'Lax'
                );

                $this->response->setCookie(
                    self::FIRST_VISIT_COOKIE,
                    $firstVisitAt,
                    self::VISITOR_COOKIE_LIFETIME,
                    '',
                    '/',
                    '',
                    $isSecure,
                    true,
                    'Lax'
                );
            }

            // -------------------------------------------------
            // Session identification
            // -------------------------------------------------

            if (
                ! is_string($sessionId)
                || ! preg_match('/^[a-f0-9]{32}$/i', $sessionId)
            ) {
                $sessionId = $analytics->generateSessionId();
                $sessionStartedAt = $now;

                $this->response->setCookie(
                    self::SESSION_COOKIE,
                    $sessionId,
                    0,
                    '',
                    '/',
                    '',
                    $isSecure,
                    true,
                    'Lax'
                );

                $this->response->setCookie(
                    self::SESSION_STARTED_COOKIE,
                    $sessionStartedAt,
                    0,
                    '',
                    '/',
                    '',
                    $isSecure,
                    true,
                    'Lax'
                );
            }

            if (
                ! is_string($firstVisitAt)
                || trim($firstVisitAt) === ''
            ) {
                $firstVisitAt = $now;
            }

            if (
                ! is_string($sessionStartedAt)
                || trim($sessionStartedAt) === ''
            ) {
                $sessionStartedAt = $now;
            }

            // -------------------------------------------------
            // User agent identification
            // -------------------------------------------------

            $agent = $this->request->getUserAgent();

            $userAgent = $agent->getAgentString();

            $browser = $agent->getBrowser();
            $browserVersion = $agent->getVersion();

            $operatingSystem = $agent->getPlatform();

            $deviceName = $agent->getMobile();

            $isBot = $agent->isRobot();
            $botName = $agent->getRobot();

            // Classify mobile, tablet and desktop devices.
            if (
                preg_match(
                    '/ipad|tablet|kindle|silk|playbook/i',
                    $userAgent
                )
            ) {
                $deviceType = 'tablet';
            } elseif (
                $agent->isMobile()
                || preg_match('/android.*mobile|iphone|ipod/i', $userAgent)
            ) {
                $deviceType = 'mobile';
            } else {
                $deviceType = 'desktop';
            }

            // Extract OS version where the user agent provides it.
            $operatingSystemVersion = '';

            $osPatterns = [
                '/Android\s+([0-9.]+)/i',
                '/(?:iPhone OS|CPU OS)\s+([0-9_]+)/i',
                '/Windows NT\s+([0-9.]+)/i',
                '/Mac OS X\s+([0-9_]+)/i',
            ];

            foreach ($osPatterns as $pattern) {
                if (preg_match($pattern, $userAgent, $matches)) {
                    $operatingSystemVersion = str_replace(
                        '_',
                        '.',
                        $matches[1]
                    );

                    break;
                }
            }

            // -------------------------------------------------
            // IP address and network details
            // -------------------------------------------------

            $ipAddress = $this->request->getIPAddress();

            if (
                ! is_string($ipAddress)
                || filter_var($ipAddress, FILTER_VALIDATE_IP) === false
            ) {
                $ipAddress = '';
            }

            $ipVersion = '';

            if ($ipAddress !== '') {
                $ipVersion = filter_var(
                    $ipAddress,
                    FILTER_VALIDATE_IP,
                    FILTER_FLAG_IPV6
                ) ? 'IPv6' : 'IPv4';
            }

            // -------------------------------------------------
            // Browser language
            // -------------------------------------------------

            $acceptLanguage = $this->request->getServer(
                'HTTP_ACCEPT_LANGUAGE'
            );

            $acceptLanguage = is_string($acceptLanguage)
                ? $acceptLanguage
                : '';

            $language = $this->request->getUri()->getSegment(1);

            // -------------------------------------------------
            // Traffic source
            // -------------------------------------------------

            $getTrackingValue = static function ($value): string {
                return is_scalar($value)
                    ? trim((string) $value)
                    : '';
            };

            $utmSource = $getTrackingValue(
                $this->request->getGet('utm_source')
            );

            $utmMedium = $getTrackingValue(
                $this->request->getGet('utm_medium')
            );

            $utmCampaign = $getTrackingValue(
                $this->request->getGet('utm_campaign')
            );

            $utmContent = $getTrackingValue(
                $this->request->getGet('utm_content')
            );

            $utmTerm = $getTrackingValue(
                $this->request->getGet('utm_term')
            );

            $referrer = $this->request->getServer('HTTP_REFERER');

            $referrerHost = '';

            if (is_string($referrer) && $referrer !== '') {
                $parsedHost = parse_url(
                    $referrer,
                    PHP_URL_HOST
                );

                $currentHost = $this->request->getUri()->getHost();

                if (
                    is_string($parsedHost)
                    && $parsedHost !== ''
                    && strcasecmp($parsedHost, $currentHost) !== 0
                ) {
                    $referrerHost = strtolower($parsedHost);
                }
            }

            $source = [
                'type' => 'direct',
                'source' => '',
                'medium' => '',
                'campaign' => '',
                'content' => '',
                'term' => '',
                'referrer_host' => $referrerHost,
            ];

            if ($utmSource !== '') {
                $source = [
                    'type' => 'campaign',
                    'source' => $utmSource,
                    'medium' => $utmMedium,
                    'campaign' => $utmCampaign,
                    'content' => $utmContent,
                    'term' => $utmTerm,
                    'referrer_host' => $referrerHost,
                ];
            } elseif ($referrerHost !== '') {
                $source['type'] = 'referral';
                $source['source'] = $referrerHost;
                $source['medium'] = 'referral';
            }

            // -------------------------------------------------
            // Visitor attributes
            // -------------------------------------------------

            $visitorData = [
                'first_visit_at' => $firstVisitAt,
                'ip_address' => $ipAddress,
                'ip_version' => $ipVersion,
                'user_agent' => $userAgent,
                'device_type' => $deviceType,
                'device_name' => $deviceName ?: '',
                'browser' => $browser ?: '',
                'browser_version' => $browserVersion ?: '',
                'operating_system' => $operatingSystem ?: '',
                'operating_system_version' => $operatingSystemVersion,
                'is_bot' => $isBot,
                'bot_name' => $botName ?: '',
                'language' => $language,
                'accept_language' => $acceptLanguage,
            ];

            // Country, region and city will be populated
            // after reliable IP geolocation is integrated.

            // -------------------------------------------------
            // HTTP request metadata
            // -------------------------------------------------

            $uri = $this->request->getUri();

            $requestData = [
                'method' => $this->request->getMethod(),
                'scheme' => $uri->getScheme(),
                'host' => $uri->getHost(),
                'port' => $uri->getPort(),
                'is_https' => $isSecure,
                'protocol' => $this->request->getServer(
                    'SERVER_PROTOCOL'
                ),
                'content_type' => $this->request->getHeaderLine(
                    'Content-Type'
                ),
                'accept' => $this->request->getServer(
                    'HTTP_ACCEPT'
                ),
                'accept_language' => $acceptLanguage,
            ];

            // -------------------------------------------------
            // Record pageview
            // -------------------------------------------------

            $page = $uri->getPath();

            $sessionData = [
                'started_at' => $sessionStartedAt,
                'landing_page' => $page,
                'source' => $source,
            ];

            $analytics->recordPageView(
                $visitorId,
                $sessionId,
                $page,
                $visitorData,
                $sessionData,
                null,
                $requestData
            );

        } catch (Throwable $exception) {
            log_message(
                'error',
                'Visitor analytics error: ' . $exception->getMessage()
            );
        }
    }
}
