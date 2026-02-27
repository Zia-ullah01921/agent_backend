<?php

namespace Database\Seeders;

use App\Models\Call;
use App\Models\Caller;
use App\Models\MaintenanceRoute;
use App\Models\OutboundFollowup;
use App\Models\Ticket;
use App\Models\Transcript;
use Illuminate\Database\Seeder;

class SentinelSeeder extends Seeder
{
    public function run(): void
    {
        // ── Callers ──────────────────────────────────────────────────
        $callers = [
            ['phone_number' => '+92-300-1234567', 'name' => 'Ahmed Khan',      'preferred_language' => 'Urdu',    'last_location' => 'Gulberg, Lahore',      'created_at' => '2026-02-20 08:00:00'],
            ['phone_number' => '+92-321-7654321', 'name' => 'Fatima Bibi',     'preferred_language' => 'Urdu',    'last_location' => 'Saddar, Karachi',      'created_at' => '2026-02-21 10:30:00'],
            ['phone_number' => '+92-333-9876543', 'name' => 'Muhammad Ali',    'preferred_language' => 'Punjabi', 'last_location' => 'Blue Area, Islamabad', 'created_at' => '2026-02-22 14:15:00'],
            ['phone_number' => '+92-345-1112233', 'name' => 'Aisha Siddiqui',  'preferred_language' => 'Urdu',    'last_location' => 'Clifton, Karachi',     'created_at' => '2026-02-22 16:45:00'],
            ['phone_number' => '+92-312-5556677', 'name' => 'Usman Tariq',     'preferred_language' => 'Urdu',    'last_location' => 'Model Town, Lahore',   'created_at' => '2026-02-23 09:00:00'],
            ['phone_number' => '+92-300-8889900', 'name' => 'Zainab Noor',     'preferred_language' => 'Sindhi',  'last_location' => 'Hyderabad',            'created_at' => '2026-02-23 11:20:00'],
            ['phone_number' => '+92-331-4445566', 'name' => 'Hassan Raza',     'preferred_language' => 'Urdu',    'last_location' => 'DHA, Lahore',          'created_at' => '2026-02-24 07:30:00'],
            ['phone_number' => '+92-322-7778899', 'name' => 'Sana Malik',      'preferred_language' => 'Urdu',    'last_location' => 'F-8, Islamabad',       'created_at' => '2026-02-24 08:45:00'],
        ];

        foreach ($callers as $data) {
            Caller::firstOrCreate(['phone_number' => $data['phone_number']], $data);
        }

        // ── Calls ────────────────────────────────────────────────────
        $callsData = [
            ['caller_id' => 1, 'session_id' => 'sess_001', 'status' => 'completed',   'call_type' => 'complaint', 'started_at' => '2026-02-24 08:12:00', 'ended_at' => '2026-02-24 08:18:30'],
            ['caller_id' => 2, 'session_id' => 'sess_002', 'status' => 'active',      'call_type' => 'complaint', 'started_at' => '2026-02-24 09:05:00', 'ended_at' => null],
            ['caller_id' => 3, 'session_id' => 'sess_003', 'status' => 'completed',   'call_type' => 'inquiry',   'started_at' => '2026-02-24 09:30:00', 'ended_at' => '2026-02-24 09:35:45'],
            ['caller_id' => 4, 'session_id' => 'sess_004', 'status' => 'transferred', 'call_type' => 'emergency', 'started_at' => '2026-02-24 10:00:00', 'ended_at' => '2026-02-24 10:02:15'],
            ['caller_id' => 5, 'session_id' => 'sess_005', 'status' => 'active',      'call_type' => 'complaint', 'started_at' => '2026-02-24 10:15:00', 'ended_at' => null],
            ['caller_id' => 6, 'session_id' => 'sess_006', 'status' => 'dropped',     'call_type' => 'complaint', 'started_at' => '2026-02-24 10:30:00', 'ended_at' => '2026-02-24 10:31:00'],
            ['caller_id' => 7, 'session_id' => 'sess_007', 'status' => 'active',      'call_type' => 'complaint', 'started_at' => '2026-02-24 10:45:00', 'ended_at' => null],
            ['caller_id' => 8, 'session_id' => 'sess_008', 'status' => 'completed',   'call_type' => 'inquiry',   'started_at' => '2026-02-24 11:00:00', 'ended_at' => '2026-02-24 11:08:00'],
        ];

        foreach ($callsData as $data) {
            Call::firstOrCreate(['session_id' => $data['session_id']], $data);
        }

        // ── Transcripts ──────────────────────────────────────────────
        $transcripts = [
            ['call_id' => 2, 'speaker_type' => 'bot',    'audio_url' => '/audio/greeting.mp3',       'text_content' => 'Assalam-o-Alaikum! Main apki kya madad kar sakta hoon?',                                                        'sentiment_score' =>  0.80, 'created_at' => '2026-02-24 09:05:00'],
            ['call_id' => 2, 'speaker_type' => 'caller', 'audio_url' => '/audio/caller_1.mp3',       'text_content' => 'Hamari gali mein paani ka pipe toot gaya hai, pani barbaad ho raha hai',                                        'sentiment_score' => -0.30, 'created_at' => '2026-02-24 09:05:15'],
            ['call_id' => 2, 'speaker_type' => 'bot',    'audio_url' => '/audio/response_1.mp3',     'text_content' => 'Main samajh gaya. Aap ka masla paani ke pipe se mutaaliq hai. Kya aap apna naam aur location bata sakte hain?', 'sentiment_score' =>  0.70, 'created_at' => '2026-02-24 09:05:30'],
            ['call_id' => 2, 'speaker_type' => 'caller', 'audio_url' => '/audio/caller_2.mp3',       'text_content' => 'Mera naam Fatima hai, main Saddar Karachi mein rehti hoon',                                                     'sentiment_score' =>  0.10, 'created_at' => '2026-02-24 09:05:45'],
            ['call_id' => 5, 'speaker_type' => 'bot',    'audio_url' => '/audio/greeting_2.mp3',     'text_content' => 'Assalam-o-Alaikum! Main apki kya madad kar sakta hoon?',                                                        'sentiment_score' =>  0.80, 'created_at' => '2026-02-24 10:15:00'],
            ['call_id' => 5, 'speaker_type' => 'caller', 'audio_url' => '/audio/caller_3.mp3',       'text_content' => 'Bus number 42 roz late aati hai, hum office late pohanch te hain',                                              'sentiment_score' => -0.50, 'created_at' => '2026-02-24 10:15:20'],
            ['call_id' => 5, 'speaker_type' => 'bot',    'audio_url' => '/audio/response_2.mp3',     'text_content' => 'Main aap ki shikayat bus route number 42 ke baare mein darj kar raha hoon. Kya aap mujhe apna naam bata sakte hain?', 'sentiment_score' =>  0.60, 'created_at' => '2026-02-24 10:15:40'],
            ['call_id' => 7, 'speaker_type' => 'bot',    'audio_url' => '/audio/greeting_3.mp3',     'text_content' => 'Assalam-o-Alaikum! Main apki kya madad kar sakta hoon?',                                                        'sentiment_score' =>  0.80, 'created_at' => '2026-02-24 10:45:00'],
            ['call_id' => 7, 'speaker_type' => 'caller', 'audio_url' => '/audio/caller_4.mp3',       'text_content' => 'DHA phase 5 mein street lights kharab hain, raat ko andhera ho jata hai',                                       'sentiment_score' => -0.40, 'created_at' => '2026-02-24 10:45:15'],
            ['call_id' => 7, 'speaker_type' => 'bot',    'audio_url' => '/audio/response_3.mp3',     'text_content' => 'Main ne note kar liya. Bijli ke masle ki shikayat darj ho rahi hai. Zara apna naam aur exact location batayein?', 'sentiment_score' =>  0.60, 'created_at' => '2026-02-24 10:45:30'],
            ['call_id' => 4, 'speaker_type' => 'bot',    'audio_url' => '/audio/emergency_greet.mp3','text_content' => 'Assalam-o-Alaikum! Main apki kya madad kar sakta hoon?',                                                        'sentiment_score' =>  0.80, 'created_at' => '2026-02-24 10:00:00'],
            ['call_id' => 4, 'speaker_type' => 'caller', 'audio_url' => '/audio/emergency_call.mp3', 'text_content' => 'Gas leak hai! Bahut tez boo aa rahi hai ghar mein, please jaldi madad bhejein!',                                'sentiment_score' => -0.90, 'created_at' => '2026-02-24 10:00:10'],
            ['call_id' => 4, 'speaker_type' => 'agent',  'audio_url' => '/audio/agent_response.mp3', 'text_content' => 'Aap ki call emergency team ko transfer ki ja rahi hai. Ghabrayein nahi, madad aa rahi hai.',                     'sentiment_score' =>  0.50, 'created_at' => '2026-02-24 10:00:25'],
        ];

        foreach ($transcripts as $data) {
            Transcript::create($data);
        }

        // ── Tickets ──────────────────────────────────────────────────
        $tickets = [
            ['call_id' => 1, 'triage_engine_id' => 'triage_v2.1', 'status' => 'resolved',    'priority' => 'medium',    'category' => 'maintenance', 'description' => 'Road pothole near Gulberg Main Blvd causing traffic issues',          'assigned_agent_id' => 101, 'created_at' => '2026-02-24 08:18:30'],
            ['call_id' => 2, 'triage_engine_id' => 'triage_v2.1', 'status' => 'in_progress', 'priority' => 'high',      'category' => 'water',       'description' => 'Broken water pipe in Saddar area, water wastage reported',              'assigned_agent_id' => 102, 'created_at' => '2026-02-24 09:06:00'],
            ['call_id' => 3, 'triage_engine_id' => 'triage_v2.1', 'status' => 'resolved',    'priority' => 'low',       'category' => 'bus_route',   'description' => 'Inquiry about bus route 15 schedule changes',                          'assigned_agent_id' => null,'created_at' => '2026-02-24 09:35:45'],
            ['call_id' => 4, 'triage_engine_id' => 'triage_v2.1', 'status' => 'escalated',   'priority' => 'emergency', 'category' => 'other',       'description' => 'Gas leak reported in Clifton - immediate response required',          'assigned_agent_id' => 103, 'created_at' => '2026-02-24 10:00:30'],
            ['call_id' => 5, 'triage_engine_id' => 'triage_v2.1', 'status' => 'backlog',     'priority' => 'medium',    'category' => 'bus_route',   'description' => 'Bus 42 consistently late on Model Town route',                         'assigned_agent_id' => null,'created_at' => '2026-02-24 10:16:00'],
            ['call_id' => 6, 'triage_engine_id' => 'triage_v2.1', 'status' => 'backlog',     'priority' => 'medium',    'category' => 'sanitation',  'description' => 'Garbage not collected in Hyderabad sector 7 for 3 days',              'assigned_agent_id' => null,'created_at' => '2026-02-24 10:31:00'],
            ['call_id' => 7, 'triage_engine_id' => 'triage_v2.1', 'status' => 'in_progress', 'priority' => 'high',      'category' => 'electricity', 'description' => 'Street lights not working in DHA Phase 5, safety concern at night',  'assigned_agent_id' => 104, 'created_at' => '2026-02-24 10:46:00'],
            ['call_id' => 8, 'triage_engine_id' => 'triage_v2.1', 'status' => 'resolved',    'priority' => 'low',       'category' => 'bus_route',   'description' => 'Inquiry about new metro bus route from F-8 to Blue Area',             'assigned_agent_id' => null,'created_at' => '2026-02-24 11:08:00'],
        ];

        foreach ($tickets as $data) {
            Ticket::create($data);
        }

        // ── Maintenance Routes ────────────────────────────────────────
        $routes = [
            ['area_name' => 'Gulberg Main Blvd',  'status' => 'active',   'scheduled_date' => '2026-02-25'],
            ['area_name' => 'Saddar Water Line',  'status' => 'active',   'scheduled_date' => '2026-02-24'],
            ['area_name' => 'Blue Area Sewer',    'status' => 'pending',  'scheduled_date' => '2026-02-26'],
            ['area_name' => 'Clifton Gas Line',   'status' => 'active',   'scheduled_date' => '2026-02-24'],
            ['area_name' => 'Model Town Roads',   'status' => 'pending',  'scheduled_date' => '2026-02-27'],
            ['area_name' => 'DHA Street Lights',  'status' => 'pending',  'scheduled_date' => '2026-02-28'],
        ];

        foreach ($routes as $data) {
            MaintenanceRoute::create($data);
        }

        // ── Outbound Followups ────────────────────────────────────────
        $followups = [
            ['original_call_id' => 6, 'status' => 'pending',   'retry_count' => 0, 'created_at' => '2026-02-24 10:32:00'],
            ['original_call_id' => 1, 'status' => 'completed', 'retry_count' => 1, 'created_at' => '2026-02-24 09:00:00'],
            ['original_call_id' => 3, 'status' => 'called',    'retry_count' => 1, 'created_at' => '2026-02-24 10:00:00'],
            ['original_call_id' => 4, 'status' => 'called',    'retry_count' => 0, 'created_at' => '2026-02-24 10:05:00'],
        ];

        foreach ($followups as $data) {
            OutboundFollowup::create($data);
        }
    }
}
