<?php

namespace App\Libraries;

use DateTimeImmutable;
use DateTimeZone;
use RuntimeException;
use InvalidArgumentException;
use Throwable;

class VisitorAnalytics
{
    private const TIMEZONE = 'Asia/Kolkata';

    private const STORAGE_DIRECTORY = 'analytics';

    private const VISITOR_FIELDS = [
        'ip_address',
        'ip_version',
        'user_agent',
        'device_type',
        'device_name',
        'browser',
        'browser_version',
        'operating_system',
        'operating_system_version',
        'is_bot',
        'bot_name',
        'country',
        'region',
        'city',
        'language',
        'accept_language',
    ];

    private const REQUEST_FIELDS = [
        'method',
        'scheme',
        'host',
        'port',
        'is_https',
        'protocol',
        'content_type',
        'accept',
        'accept_language',
    ];

    private const SOURCE_FIELDS = [
        'type',
        'source',
        'medium',
        'campaign',
        'content',
        'term',
        'referrer_host',
    ];

    /**
     * Generate a unique visitor identifier.
     */
    public function generateVisitorId(): string
    {
        return bin2hex(random_bytes(16));
    }

    /**
     * Generate a unique session identifier.
     */
    public function generateSessionId(): string
    {
        return bin2hex(random_bytes(16));
    }

    /**
     * Record a page view.
     */
    public function recordPageView(
        string $visitorId,
        string $sessionId,
        string $page,
        array $visitorData = [],
        array $sessionData = [],
        ?DateTimeImmutable $occurredAt = null,
        array $requestData = []
    ): void {
        $this->validateIdentifier($visitorId, 'visitor');
        $this->validateIdentifier($sessionId, 'session');

        $timestamp = $this->normaliseTimestamp($occurredAt);

        $this->mutateDailyFile(
            $timestamp,
            function (array &$document) use (
                $visitorId,
                $sessionId,
                $page,
                $visitorData,
                $sessionData,
                $timestamp,
                $requestData
            ): void {
                $this->updateVisitor(
                    $document,
                    $visitorId,
                    $visitorData,
                    $timestamp
                );

                $this->updateSession(
                    $document,
                    $visitorId,
                    $sessionId,
                    $sessionData,
                    $timestamp
                );

                $document['sessions'][$sessionId]['pageviews'][] = [
                    'page' => $this->normalisePage($page),
                    'visited_at' => $timestamp->format(DATE_ATOM),
                    'request' => $this->filterRequestData($requestData),
                ];

                $this->updateSummary($document);
            }
        );
    }

    /**
     * Record a visitor activity event.
     */
    public function recordEvent(
        string $visitorId,
        string $sessionId,
        string $eventType,
        array $eventData = [],
        array $visitorData = [],
        array $sessionData = [],
        ?DateTimeImmutable $occurredAt = null
    ): void {
        $this->validateIdentifier($visitorId, 'visitor');
        $this->validateIdentifier($sessionId, 'session');

        if (! preg_match('/^[a-z][a-z0-9_]{1,79}$/', $eventType)) {
            throw new InvalidArgumentException('Invalid event type.');
        }

        $timestamp = $this->normaliseTimestamp($occurredAt);

        $this->mutateDailyFile(
            $timestamp,
            function (array &$document) use (
                $visitorId,
                $sessionId,
                $eventType,
                $eventData,
                $visitorData,
                $sessionData,
                $timestamp
            ): void {
                $this->updateVisitor(
                    $document,
                    $visitorId,
                    $visitorData,
                    $timestamp
                );

                $this->updateSession(
                    $document,
                    $visitorId,
                    $sessionId,
                    $sessionData,
                    $timestamp
                );

                $document['sessions'][$sessionId]['events'][] = [
                    'type' => $eventType,
                    'data' => $this->filterEventData($eventData),
                    'timestamp' => $timestamp->format(DATE_ATOM),
                ];

                $this->updateSummary($document);
            }
        );
    }

    /**
     * Record a successful conversion.
     *
     * Personal consultation details are not stored here.
     */
    public function recordConversion(
        string $visitorId,
        string $sessionId,
        string $conversionType,
        string $enquiryReference,
        array $visitorData = [],
        array $sessionData = [],
        ?DateTimeImmutable $occurredAt = null
    ): void {
        $this->validateIdentifier($visitorId, 'visitor');
        $this->validateIdentifier($sessionId, 'session');

        if (! preg_match('/^[a-z][a-z0-9_]{1,79}$/', $conversionType)) {
            throw new InvalidArgumentException('Invalid conversion type.');
        }

        $enquiryReference = $this->normaliseText(
            $enquiryReference,
            100
        );

        if ($enquiryReference === '') {
            throw new InvalidArgumentException(
                'Enquiry reference is required.'
            );
        }

        $timestamp = $this->normaliseTimestamp($occurredAt);

        $this->mutateDailyFile(
            $timestamp,
            function (array &$document) use (
                $visitorId,
                $sessionId,
                $conversionType,
                $enquiryReference,
                $visitorData,
                $sessionData,
                $timestamp
            ): void {
                $this->updateVisitor(
                    $document,
                    $visitorId,
                    $visitorData,
                    $timestamp
                );

                $this->updateSession(
                    $document,
                    $visitorId,
                    $sessionId,
                    $sessionData,
                    $timestamp
                );

                $conversions = &$document['sessions'][$sessionId]['conversions'];

                foreach ($conversions as $conversion) {
                    if (
                        $conversion['enquiry_reference']
                        === $enquiryReference
                    ) {
                        return;
                    }
                }

                $conversions[] = [
                    'type' => $conversionType,
                    'enquiry_reference' => $enquiryReference,
                    'timestamp' => $timestamp->format(DATE_ATOM),
                ];

                $this->updateSummary($document);
            }
        );
    }

    /**
     * Create or update visitor information.
     */
    private function updateVisitor(
        array &$document,
        string $visitorId,
        array $visitorData,
        DateTimeImmutable $timestamp
    ): void {
        $date = $timestamp->format('Y-m-d');
        $existing = $document['visitors'][$visitorId] ?? [];

        $firstVisit = $existing['first_visit_at']
            ?? $this->normaliseFirstVisit(
                $visitorData['first_visit_at'] ?? null,
                $timestamp
            );

        $attributes = array_merge(
            $existing['attributes'] ?? [],
            $this->filterFields(
                $visitorData,
                self::VISITOR_FIELDS
            )
        );

        $document['visitors'][$visitorId] = [
            'visitor_id' => $visitorId,
            'first_visit_at' => $firstVisit,
            'last_visit_at' => $timestamp->format(DATE_ATOM),
            'is_returning' => substr($firstVisit, 0, 10) < $date,
            'attributes' => $attributes,
        ];
    }

    /**
     * Create or update session information.
     */
    private function updateSession(
        array &$document,
        string $visitorId,
        string $sessionId,
        array $sessionData,
        DateTimeImmutable $timestamp
    ): void {
        $existing = $document['sessions'][$sessionId] ?? [];

        $startedAt = $existing['started_at']
            ?? $this->normaliseFirstVisit(
                $sessionData['started_at'] ?? null,
                $timestamp
            );

        $source = $this->filterFields(
            $sessionData['source'] ?? [],
            self::SOURCE_FIELDS
        );

        $document['sessions'][$sessionId] = [
            'session_id' => $sessionId,
            'visitor_id' => $visitorId,
            'started_at' => $startedAt,
            'last_activity_at' => $timestamp->format(DATE_ATOM),
            'landing_page' => $existing['landing_page']
                ?? $this->normalisePage(
                    (string) ($sessionData['landing_page'] ?? '/')
                ),
            'source' => $existing['source'] ?? $source,
            'pageviews' => $existing['pageviews'] ?? [],
            'events' => $existing['events'] ?? [],
            'conversions' => $existing['conversions'] ?? [],
        ];
    }

    /**
     * Update daily statistics.
     */
    private function updateSummary(array &$document): void
    {
        $date = $document['metadata']['date'];

        $totalVisitors = count($document['visitors']);
        $newVisitors = 0;
        $totalPageviews = 0;
        $totalEvents = 0;
        $totalConversions = 0;

        foreach ($document['visitors'] as $visitor) {
            if (substr($visitor['first_visit_at'], 0, 10) === $date) {
                $newVisitors++;
            }
        }

        foreach ($document['sessions'] as $session) {
            $totalPageviews += count($session['pageviews']);
            $totalEvents += count($session['events']);
            $totalConversions += count($session['conversions']);
        }

        $document['daily_summary'] = [
            'total_visitors' => $totalVisitors,
            'new_visitors' => $newVisitors,
            'returning_visitors' => $totalVisitors - $newVisitors,
            'total_sessions' => count($document['sessions']),
            'total_pageviews' => $totalPageviews,
            'total_events' => $totalEvents,
            'total_conversions' => $totalConversions,
        ];
    }

    /**
     * Safely read, modify and write one daily JSON file.
     */
    private function mutateDailyFile(
        DateTimeImmutable $timestamp,
        callable $callback
    ): void {
        $date = $timestamp->format('Y-m-d');

        $directory = WRITEPATH
            . self::STORAGE_DIRECTORY
            . DIRECTORY_SEPARATOR
            . $timestamp->format('Y')
            . DIRECTORY_SEPARATOR
            . $timestamp->format('m')
            . DIRECTORY_SEPARATOR;

        if (
            ! is_dir($directory)
            && ! mkdir($directory, 0700, true)
            && ! is_dir($directory)
        ) {
            throw new RuntimeException(
                'Unable to create analytics storage directory.'
            );
        }

        $filepath = $directory . $timestamp->format('d') . '.json';

        $handle = fopen($filepath, 'c+');

        if ($handle === false) {
            throw new RuntimeException(
                'Unable to open daily analytics file.'
            );
        }

        try {
            if (! flock($handle, LOCK_EX)) {
                throw new RuntimeException(
                    'Unable to lock daily analytics file.'
                );
            }

            rewind($handle);

            $contents = stream_get_contents($handle);

            if ($contents === false) {
                throw new RuntimeException(
                    'Unable to read daily analytics file.'
                );
            }

            if (trim($contents) === '') {
                $document = $this->createDailyDocument($date, $timestamp);
            } else {
                try {
                    $document = json_decode(
                        $contents,
                        true,
                        512,
                        JSON_THROW_ON_ERROR
                    );
                } catch (Throwable $exception) {
                    throw new RuntimeException(
                        'Daily analytics JSON is invalid. '
                        . 'Original file has not been overwritten.',
                        0,
                        $exception
                    );
                }

                if (
                    ! is_array($document)
                    || ! isset(
                        $document['metadata'],
                        $document['visitors'],
                        $document['sessions']
                    )
                    || $document['metadata']['date'] !== $date
                ) {
                    throw new RuntimeException(
                        'Daily analytics document has an invalid structure.'
                    );
                }
            }

            $callback($document);

            $document['metadata']['version'] = max(
                (int) ($document['metadata']['version'] ?? 1),
                2
            );
            $document['metadata']['updated_at'] =
                $timestamp->format(DATE_ATOM);

            $json = json_encode(
                $document,
                JSON_PRETTY_PRINT
                | JSON_UNESCAPED_UNICODE
                | JSON_UNESCAPED_SLASHES
                | JSON_THROW_ON_ERROR
            );

            rewind($handle);

            if (! ftruncate($handle, 0)) {
                throw new RuntimeException(
                    'Unable to prepare analytics file for writing.'
                );
            }

            $written = 0;
            $length = strlen($json);

            while ($written < $length) {
                $result = fwrite(
                    $handle,
                    substr($json, $written)
                );

                if ($result === false || $result === 0) {
                    throw new RuntimeException(
                        'Unable to write analytics data.'
                    );
                }

                $written += $result;
            }

            if (! fflush($handle)) {
                throw new RuntimeException(
                    'Unable to flush analytics data.'
                );
            }

            @chmod($filepath, 0600);
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    /**
     * Return the initial daily document structure.
     */
    private function createDailyDocument(
        string $date,
        DateTimeImmutable $timestamp
    ): array {
        return [
            'metadata' => [
                'date' => $date,
                'timezone' => self::TIMEZONE,
                'version' => 2,
                'created_at' => $timestamp->format(DATE_ATOM),
                'updated_at' => $timestamp->format(DATE_ATOM),
            ],
            'visitors' => [],
            'sessions' => [],
            'daily_summary' => [
                'total_visitors' => 0,
                'new_visitors' => 0,
                'returning_visitors' => 0,
                'total_sessions' => 0,
                'total_pageviews' => 0,
                'total_events' => 0,
                'total_conversions' => 0,
            ],
        ];
    }

    /**
     * Filter an array using an explicit field allowlist.
     */
    private function filterFields(
        array $data,
        array $allowedFields
    ): array {
        $filtered = [];

        foreach ($allowedFields as $field) {
            if (! array_key_exists($field, $data) || ! is_scalar($data[$field])) {
                continue;
            }

            if ($field === 'ip_address') {
                $ipAddress = (string) $data[$field];

                if (
                    filter_var($ipAddress, FILTER_VALIDATE_IP) === false
                    || $ipAddress === '0.0.0.0'
                ) {
                    continue;
                }

                $filtered[$field] = $ipAddress;
                continue;
            }

            if ($field === 'is_bot') {
                $filtered[$field] = (bool) $data[$field];
                continue;
            }

            if ($field === 'device_type') {
                $deviceType = strtolower((string) $data[$field]);

                if (! in_array($deviceType, ['mobile', 'tablet', 'desktop', 'unknown'], true)) {
                    $deviceType = 'unknown';
                }

                $filtered[$field] = $deviceType;
                continue;
            }

            $maximumLength = match ($field) {
                'user_agent', 'accept_language' => 1000,
                'browser_version', 'operating_system_version' => 100,
                'device_name' => 150,
                'country', 'region', 'city' => 120,
                default => 200,
            };

            $filtered[$field] = $this->normaliseText(
                (string) $data[$field],
                $maximumLength
            );
        }

        return $filtered;
    }

    /**
     * Keep only explicitly approved request metadata. Arbitrary GET/POST
     * values, cookies, authorization headers and full query strings are excluded.
     */
    private function filterRequestData(array $data): array
    {
        $filtered = [];

        foreach (self::REQUEST_FIELDS as $field) {
            if (! array_key_exists($field, $data) || ! is_scalar($data[$field])) {
                continue;
            }

            if ($field === 'is_https') {
                $filtered[$field] = (bool) $data[$field];
                continue;
            }

            if ($field === 'port') {
                $port = filter_var($data[$field], FILTER_VALIDATE_INT);

                if ($port !== false && $port >= 1 && $port <= 65535) {
                    $filtered[$field] = $port;
                }

                continue;
            }

            $filtered[$field] = $this->normaliseText(
                (string) $data[$field],
                $field === 'accept_language' ? 1000 : 200
            );
        }

        return $filtered;
    }

    /**
     * Keep event data limited to non-sensitive scalar values.
     */
    private function filterEventData(array $data): array
    {
        $filtered = [];

        foreach ($data as $key => $value) {
            if (
                ! is_string($key)
                || ! preg_match('/^[a-z][a-z0-9_]{0,39}$/', $key)
                || preg_match(
                    '/password|email|phone|mobile|name|birth|dob|address|token|secret/i',
                    $key
                )
                || ! is_scalar($value)
            ) {
                continue;
            }

            $filtered[$key] = is_bool($value)
                ? $value
                : $this->normaliseText((string) $value, 200);
        }

        return $filtered;
    }

    /**
     * Normalise a page URL to its path only.
     */
    private function normalisePage(string $page): string
    {
        $page = trim($page);

        $path = parse_url($page, PHP_URL_PATH);

        if (! is_string($path) || $path === '') {
            return '/';
        }

        $path = $this->normaliseText($path, 500);

        return str_starts_with($path, '/') ? $path : '/' . $path;
    }

    /**
     * Validate visitor and session identifiers.
     */
    private function validateIdentifier(
        string $identifier,
        string $type
    ): void {
        if (! preg_match('/^[a-f0-9]{32}$/i', $identifier)) {
            throw new InvalidArgumentException(
                'Invalid ' . $type . ' identifier.'
            );
        }
    }

    /**
     * Normalise text values.
     */
    private function normaliseText(
        string $value,
        int $maximumLength
    ): string {
        $value = trim(strip_tags($value));

        return substr($value, 0, $maximumLength);
    }

    /**
     * Validate a visitor's original first-visit timestamp.
     */
    private function normaliseFirstVisit(
        mixed $value,
        DateTimeImmutable $fallback
    ): string {
        if (! is_string($value) || trim($value) === '') {
            return $fallback->format(DATE_ATOM);
        }

        try {
            return (new DateTimeImmutable($value))
                ->setTimezone(new DateTimeZone(self::TIMEZONE))
                ->format(DATE_ATOM);
        } catch (Throwable) {
            return $fallback->format(DATE_ATOM);
        }
    }

    /**
     * Normalise timestamps to the analytics timezone.
     */
    private function normaliseTimestamp(
        ?DateTimeImmutable $timestamp
    ): DateTimeImmutable {
        $timezone = new DateTimeZone(self::TIMEZONE);

        return ($timestamp ?? new DateTimeImmutable('now', $timezone))
            ->setTimezone($timezone);
    }
}
