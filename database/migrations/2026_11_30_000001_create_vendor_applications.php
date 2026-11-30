<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('vendor_applications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('business_name'); $t->string('category');
            $t->string('service_type')->default('fixed');
            $t->text('description'); $t->text('address');
            $t->string('phone')->nullable(); $t->string('image_path')->nullable();
            $t->string('status')->default('pending')->index();   // pending, approved, rejected
            $t->text('admin_notes')->nullable();
            $t->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('reviewed_at')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('vendor_applications'); }
};
