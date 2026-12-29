<?php

namespace App\Jobs;

use App\Models\SystemLog;
use App\Services\GeoIpService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class StoreSystemLogJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private string $actions,
        private int $statusCode,
        private ?int $adminId
    ) {}

    public function handle(GeoIpService $geoIpService): void
    {
        $ip = request()->ip();

        $userInformation = $geoIpService->getUserInformation($ip);

        SystemLog::create([
            'admin_id' => $this->adminId,
            'actions' => $this->actions,
            'status_code' => $this->statusCode,
            'date' => now(),
            'ip_address' => $userInformation['ip'] ?? null,
            'city' => $userInformation['city'] ?? null,
            'country' => $userInformation['country'] ?? null,
        ]);
    }
}
