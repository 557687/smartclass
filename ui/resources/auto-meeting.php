<?php
require __DIR__ . '/vendor/autoload.php';

putenv('GOOGLE_APPLICATION_CREDENTIALS=' . __DIR__ . '/config/service-account.json');

$client = new Google_Client();
$client->useApplicationDefaultCredentials();
$client->addScope(Google_Service_Calendar::CALENDAR);

$service = new Google_Service_Calendar($client);     

$calendarId = 'your_calendar_id@group.calendar.google.com';   

$event = new Google_Service_Calendar_Event([
    'summary' => 'Auto Meeting - Project Discussion',
    'location' => 'Google Meet',
    'description' => 'Automatically scheduled meeting using PHP + Google Calendar API.',
    'start' => [
        'dateTime' => '2025-11-08T10:00:00+05:30',
        'timeZone' => 'Asia/Kolkata',
    ],
    'end' => [
        'dateTime' => '2025-11-08T11:00:00+05:30',
        'timeZone' => 'Asia/Kolkata',
    ],
    'conferenceData' => [
        'createRequest' => [
            'conferenceSolutionKey' => ['type' => 'hangoutsMeet'],  
            'requestId' => uniqid(),
        ],

    ],
    'attendees' => [
        ['email' => 'person1@example.com'],
        ['email' => 'person2@example.com'],
    ],
]);

$createdEvent = $service->events->insert($calendarId, $event, ['conferenceDataVersion' => 1]);

echo "✅ Meeting created successfully!<br>";
echo "📅 Event Link: " . $createdEvent->htmlLink . "<br>";
echo "🎥 Google Meet Link: " . $createdEvent->getConferenceData()->getEntryPoints()[0]->getUri();
