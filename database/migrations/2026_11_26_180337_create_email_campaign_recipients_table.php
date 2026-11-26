
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_campaign_recipients', function (Blueprint $table) {
            $table->id();

            // Relación con la campaña
            $table->foreignId('campaign_id')
                ->constrained('email_campaigns')
                ->cascadeOnDelete();

            // Relación con la suscripción
            $table->foreignId('subscription_id')
                ->nullable()
                ->constrained('email_subscriptions')
                ->nullOnDelete();

            // Datos del destinatario al momento del envío
            $table->string('email', 150);
            $table->string('name', 150)->nullable();

            // Resultado del envío
            $table->enum('status', [
                'pending',
                'sent',
                'delivered',
                'bounced',
                'complained',
                'failed'
            ])->default('pending');

            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            // Identificador y respuesta del proveedor de correo
            $table->string('provider_message_id')->nullable();
            $table->text('error_message')->nullable();

            $table->timestamps();

            // Evitar duplicar un destinatario en la misma campaña
            $table->unique(
                ['campaign_id', 'email'],
                'campaign_recipient_unique'
            );

            $table->index(['campaign_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_campaign_recipients');
    }
};
