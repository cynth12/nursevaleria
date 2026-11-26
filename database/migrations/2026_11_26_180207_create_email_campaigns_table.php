
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_campaigns', function (Blueprint $table) {
            $table->id();

            // Información de la campaña
            $table->string('name', 150);
            $table->string('subject', 255);
            $table->longText('content');

            // Estado de la campaña
            $table->enum('status', [
                'draft',
                'scheduled',
                'sending',
                'sent',
                'cancelled'
            ])->default('draft');

            // Programación y envío
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            // Usuario que creó la campaña
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_campaigns');
    }
};
