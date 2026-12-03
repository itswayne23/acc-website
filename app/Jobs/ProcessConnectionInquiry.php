<?php

namespace App\Jobs;

use App\Models\Inquiry;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessConnectionInquiry implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public readonly Inquiry $inquiry)
    {
    }

    public function handle(): void
    {
        Log::info('Processed AXOM ISPL connection inquiry', [
            'inquiry_id' => $this->inquiry->id,
            'full_name' => $this->inquiry->full_name,
            'phone' => $this->inquiry->phone,
            'service_type' => $this->inquiry->service_type,
            'plan_id' => $this->inquiry->plan_id,
            'city_area' => $this->inquiry->city_area,
        ]);
    }
}
