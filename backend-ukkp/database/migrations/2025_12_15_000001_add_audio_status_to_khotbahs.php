<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // No-op: we no longer add audio_status/audio_error for simplified flow
    }

    public function down(): void
    {
        // No-op
    }
};
