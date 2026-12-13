<?php



use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();

            // Unique conversation identifier
            $table->uuid('uuid')->unique();

            // Customer information
            $table->foreignId('customer_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Staff assigned to this conversation
            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Conversation information
            $table->string('title')->nullable();

            $table->string('status', 30)->default('open');
            // open, pending, resolved, closed

            $table->string('priority', 20)->default('normal');
            // low, normal, high, urgent

            // Last message preview for chat list
            $table->text('last_message')->nullable();

            $table->timestamp('last_message_at')->nullable();

            $table->timestamps();

            // Indexes for chat management
            $table->index(['status', 'last_message_at']);
            $table->index(['assigned_to', 'status']);
            $table->index(['customer_id', 'last_message_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
