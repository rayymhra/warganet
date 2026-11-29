<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('businesses', function (Blueprint $t) {
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('availability_status')->default('unavailable')->index();
            $t->boolean('delivery_available')->default(false);
        });
        Schema::table('notifications', function (Blueprint $t) {
            $t->string('related_type')->nullable();
        });
        Schema::create('vendor_check_ins', function (Blueprint $t) {
            $t->id();
            $t->foreignId('business_id')->constrained()->cascadeOnDelete();
            $t->foreignId('vendor_user_id')->constrained('users')->cascadeOnDelete();
            $t->decimal('latitude', 10, 7); $t->decimal('longitude', 10, 7);
            $t->string('location_label')->nullable();
            $t->timestamp('checked_in_at'); $t->timestamp('expires_at')->index();
            $t->timestamps();
        });
        Schema::create('pokes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('business_id')->constrained()->cascadeOnDelete();
            $t->foreignId('resident_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('vendor_user_id')->constrained('users')->cascadeOnDelete();
            $t->string('inquiry_type'); $t->text('message')->nullable();
            $t->string('status')->default('pending')->index();
            $t->timestamp('responded_at')->nullable(); $t->timestamps();
            $t->index('created_at');
        });
        Schema::create('conversations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('poke_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('business_id')->constrained()->cascadeOnDelete();
            $t->foreignId('resident_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('vendor_user_id')->constrained('users')->cascadeOnDelete();
            $t->timestamps();
        });
        Schema::create('messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $t->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $t->text('body'); $t->timestamp('read_at')->nullable(); $t->timestamps();
        });
    }
    public function down(): void {
        foreach (['messages', 'conversations', 'pokes', 'vendor_check_ins'] as $n) Schema::dropIfExists($n);
        Schema::table('notifications', fn (Blueprint $t) => $t->dropColumn('related_type'));
        Schema::table('businesses', function (Blueprint $t) {
            $t->dropConstrainedForeignId('user_id');
            $t->dropColumn(['availability_status', 'delivery_available']);
        });
    }
};
