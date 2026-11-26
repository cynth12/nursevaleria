
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_subscriptions', function (Blueprint $table) {
            $table->id();

            // Datos de contacto
            $table->string('email', 150)->unique();
            $table->string('name', 150)->nullable();

            // Estado de autorización
            $table->enum('status', [
                'pending',
                'subscribed',
                'unsubscribed'
            ])->default('pending');

            // Registro de autorización
            $table->timestamp('consented_at')->nullable();
            $table->string('consent_source')->nullable();

            // Registro de baja
            $table->timestamp('unsubscribed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_subscriptions');
    }
};
