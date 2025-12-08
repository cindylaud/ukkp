<?php

namespace App\Events;

use App\Models\Khotbah;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithBroadcasting;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class KhotbahSummaryFinished implements ShouldBroadcast
{
    use Dispatchable, InteractsWithBroadcasting, SerializesModels;

    public Khotbah $khotbah;
    public string $summary;
    public string $mainMessage;
    public ?string $errorMessage;

    /**
     * Create a new event instance.
     */
    public function __construct(
        Khotbah $khotbah,
        string $summary,
        string $mainMessage,
        ?string $errorMessage = null
    ) {
        $this->khotbah = $khotbah;
        $this->summary = $summary;
        $this->mainMessage = $mainMessage;
        $this->errorMessage = $errorMessage;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('khotbah.' . $this->khotbah->id_khotbah),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'khotbah_id' => $this->khotbah->id_khotbah,
            'summary' => $this->summary,
            'main_message' => $this->mainMessage,
            'error' => $this->errorMessage,
            'completed_at' => now()->toIso8601String(),
        ];
    }

    /**
     * Get the broadcasting event name.
     */
    public function broadcastAs(): string
    {
        return 'summary.finished';
    }
}
