<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;

class ModbusService
{
    private $socket;
    private string $ip = '192.168.118.200';
    private int $port = 8899;
    private int $slaveId = 1;
    private int $transactionId = 1;

    public function readFlowMeter(): array
    {
        $result = [
            'flow_rate' => 0.0,
            'total_volume' => 0.0,
            'success' => false,
            'error' => null,
        ];

        try {
            // Read flow rate from register 1-2
            $flowRateRaw = $this->readRegisters(1, 2);
            if ($flowRateRaw && count($flowRateRaw) >= 2) {
                $result['flow_rate'] = $this->registersToFloat($flowRateRaw[0], $flowRateRaw[1]);
            }

            // Read total volume from register 113-114
            $volumeRaw = $this->readRegisters(113, 2);
            if ($volumeRaw && count($volumeRaw) >= 2) {
                $result['total_volume'] = $this->registersToFloat($volumeRaw[0], $volumeRaw[1]);
            }

            $result['success'] = true;

        } catch (Exception $e) {
            $result['error'] = $e->getMessage();
            Log::error('Modbus error: ' . $e->getMessage());
        }

        return $result;
    }

    /**
     * Read holding registers using raw TCP socket
     * 
     * @param int $startRegister Starting register (1-based)
     * @param int $quantity Number of registers to read
     * @return array|null Array of register values or null on failure
     */
    private function readRegisters(int $startRegister, int $quantity): ?array
    {
        $this->connect();
        
        // Build Modbus TCP packet
        // Transaction ID (2 bytes) + Protocol ID (2 bytes) + Length (2 bytes) + Unit ID (1) + Function (1) + Start Addr (2) + Quantity (2)
        $packet = pack('n', $this->transactionId++) .     // Transaction ID
                  pack('n', 0) .                          // Protocol ID (0 for Modbus)
                  pack('n', 6) .                          // Length (6 bytes after this)
                  chr($this->slaveId) .                   // Unit ID/Slave ID
                  chr(0x03) .                             // Function code 3 (Read Holding Registers)
                  pack('n', $startRegister - 1) .         // Starting address (0-based)
                  pack('n', $quantity);                   // Quantity of registers
        
        // Send packet
        fwrite($this->socket, $packet);
        
        // Read response header (7 bytes)
        $header = fread($this->socket, 7);
        if (strlen($header) < 7) {
            throw new Exception("Failed to read response header");
        }
        
        // Parse header to get byte count
        $headerData = unpack('ntransId/nprotoId/nlength/cunitId/cfunc', $header);
        $byteCount = ord(fread($this->socket, 1));
        
        // Read register data
        $data = fread($this->socket, $byteCount);
        if (strlen($data) < $byteCount) {
            throw new Exception("Failed to read register data");
        }
        
        // Parse registers
        $registers = [];
        for ($i = 0; $i < $byteCount; $i += 2) {
            $registers[] = unpack('n', substr($data, $i, 2))[1];
        }
        
        return $registers;
    }

    private function connect(): void
    {
        $this->socket = fsockopen($this->ip, $this->port, $errno, $errstr, $this->timeout ?? 5);
        if (!$this->socket) {
            throw new Exception("Connection failed: $errstr ($errno)");
        }
        stream_set_timeout($this->socket, $this->timeout ?? 5); // Set a timeout for reading/writing
    }

    private function registersToFloat(int $high, int $low): float
    {
        $binary = pack('n*', $high, $low);
        return unpack('G', $binary)[1] ?? 0.0;
    }
}