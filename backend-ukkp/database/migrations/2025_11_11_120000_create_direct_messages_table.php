<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create('direct_messages', function (Blueprint $table) {
			$table->id('id_dm');
			$table->foreignId('sender_id')->constrained(table: 'users', column: 'id_user')->cascadeOnDelete();
			$table->foreignId('receiver_id')->constrained(table: 'users', column: 'id_user')->cascadeOnDelete();
			$table->string('type', 40)->default('chat'); // chat | moderasi | notif
			$table->text('body');
			$table->timestamp('read_at')->nullable();
			$table->timestamps();
			$table->index(['receiver_id','type']);
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('direct_messages');
	}
};
