<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Device;
use App\Services\ReadingService;
use PhpMqtt\Client\Facades\MQTT;
use PhpMqtt\Client\ConnectionSettings;
use Illuminate\Support\Facades\Log;

class SubscribeToMqtt extends Command
{
    protected $signature = 'mqtt:subscribe';
    protected $description = 'Subscribe to MQTT topics and store readings';
    
    private $shouldRun = true;
    private $reconnectAttempts = 0;
    private $maxReconnectAttempts = 10;

    public function handle(ReadingService $readingService)
    {
        $this->info('Starting MQTT subscriber with auto-reconnect...');
        
        // For Windows - handle Ctrl+C differently
        if (PHP_OS_FAMILY === 'Windows') {
            $this->info('Running on Windows - press Ctrl+C to stop');
            // Windows doesn't support pcntl, we'll rely on the loop's internal handling
        } else {
            // Unix/Linux only - add signal handlers
            if (function_exists('pcntl_signal')) {
                pcntl_signal(SIGTERM, function() {
                    $this->shouldRun = false;
                    $this->info('Received SIGTERM, shutting down...');
                });
                
                pcntl_signal(SIGINT, function() {
                    $this->shouldRun = false;
                    $this->info('Received SIGINT, shutting down...');
                });
            }
        }
        
        while ($this->shouldRun) {
            try {
                $this->runSubscriber($readingService);
            } catch (\Exception $e) {
                $this->error("Subscriber error: " . $e->getMessage());
                Log::error('MQTT subscriber error', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                
                $this->reconnectAttempts++;
                
                if ($this->reconnectAttempts > $this->maxReconnectAttempts) {
                    $this->error("Max reconnection attempts reached. Exiting.");
                    break;
                }
                
                $waitTime = min(pow(2, $this->reconnectAttempts), 60);
                $this->info("Waiting {$waitTime} seconds before reconnecting...");
                sleep($waitTime);
            }
        }
        
        $this->info('MQTT subscriber stopped.');
        return 0;
    }
    
    private function runSubscriber(ReadingService $readingService)
    {
        $mqtt = MQTT::connection();
        
        // Configure connection with keep-alive and auto-reconnect
        $connectionSettings = (new ConnectionSettings())
            ->setKeepAliveInterval(60)  // Send ping every 60 seconds
            ->setUseTls(false)
            ->setConnectTimeout(10)
            // setResendAfterMs() may not exist on all client versions; removed for compatibility
          ;
        
        // Connect with settings
        $mqtt->connect($connectionSettings);
        
        $this->info('Connected to broker.emqx.io with keep-alive=60s');
        $this->reconnectAttempts = 0; // Reset reconnect counter on successful connection
        
        // Subscribe with QoS 1 for better reliability
        $mqtt->subscribe('urprod/#', function (string $topic, ?string $message) use ($readingService) {
            
            // Handle empty messages (connection issues)
            if (empty($message)) {
                $this->warn("Empty message received on topic: {$topic}");
                Log::warning('Empty MQTT message received', ['topic' => $topic]);
                return;
            }
            
            $this->info("Received: {$message} on topic: {$topic}");
            
            $topicParts = explode('/', $topic);
            $deviceId = (int) ($topicParts[1] ?? 0);
            
            if (!$deviceId) {
                $this->error('Invalid device id from topic: ' . $topic);
                return;
            }
            
            $device = Device::find($deviceId);
            
            if (!$device) {
                $this->error("Device {$deviceId} not found");
                Log::warning('Device not found', ['device_id' => $deviceId, 'topic' => $topic]);
                return;
            }
            
            $payload = str_getcsv(trim($message));
            
            if (empty($payload)) {
                $this->error('Empty payload after CSV parsing');
                return;
            }
            
            if (count($payload) === 1) {
                $data = [
                    'flow_rate' => (float) $payload[0],
                    'total_volume' => (float) $payload[1],
                ];
            } else {
                $data = [
                    'flow_rate' => (float) $payload[0],
                    'total_volume' => (float) $payload[1],
                ];
            }
            
            try {
                $reading = $readingService->collect($device, $data);
                $this->info("Saved Reading ID {$reading->id} for Device {$device->id}");
                
                // Log success for monitoring
                Log::debug('Reading saved', [
                    'reading_id' => $reading->id,
                    'device_id' => $device->id,
                    'flow_rate' => $data['flow_rate'],
                    'total_volume' => $data['total_volume']
                ]);
                
            } catch (\Exception $e) {
                $this->error("Failed to save reading: " . $e->getMessage());
                Log::error('Reading save failed', [
                    'error' => $e->getMessage(),
                    'topic' => $topic,
                    'message' => $message,
                    'device_id' => $deviceId,
                    'trace' => $e->getTraceAsString()
                ]);
            }
            
        }, 1); // QoS 1 for guaranteed delivery
        
        // Add connection event handlers (Windows compatible)
        try {
            if (method_exists($mqtt, 'registerConnectionEventHandler')) {
                $mqtt->registerConnectionEventHandler(function($client) {
                    $this->info("MQTT connection established");
                    Log::info('MQTT connected', ['client_id' => $client->getClientId()]);
                });
            }
            
            if (method_exists($mqtt, 'registerDisconnectionEventHandler')) {
                $mqtt->registerDisconnectionEventHandler(function($client, $reason) {
                    $this->warn("MQTT disconnected: {$reason}");
                    Log::warning('MQTT disconnected', ['reason' => $reason]);
                });
            }
        } catch (\Exception $e) {
            // Some MQTT client versions might not have these methods
            $this->warn("Event handlers not available: " . $e->getMessage());
        }
        
        // Start the loop (this will block until disconnected)
        // The loop handles reconnection automatically when auto_reconnect is true
        $mqtt->loop(true);
    }
}