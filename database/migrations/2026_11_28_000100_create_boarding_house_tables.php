<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->unique();          // e.g. G01, 201
            $table->unsignedTinyInteger('floor');            // 1 = Ground floor, 2 = 2nd floor ...
            $table->string('type', 20);                      // single | shared
            $table->unsignedTinyInteger('capacity')->default(1);
            $table->decimal('monthly_rent', 10, 2);
            $table->string('location_note', 120)->nullable(); // "Garden side"
            $table->text('description')->nullable();
            $table->json('amenities')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('status', 20)->default('available'); // available | reserved | unavailable
            $table->string('status_note')->nullable();
            $table->timestamps();
        });

        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->string('full_name', 120);
            $table->unsignedTinyInteger('age');
            $table->string('contact_number', 30);
            $table->string('email', 150);
            $table->string('current_status', 30);
            $table->string('school_or_work', 150);
            $table->string('home_address');
            $table->date('move_in_date');
            $table->string('emergency_name', 120);
            $table->string('emergency_contact', 30);
            $table->string('status', 20)->default('pending')->index(); // pending | approved | declined
            $table->text('owner_note')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // tenant account created on approval
            $table->timestamps();
        });

        Schema::create('tenancies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->constrained()->restrictOnDelete();
            $table->foreignId('application_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('monthly_rent', 10, 2);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->unsignedTinyInteger('due_day')->default(30);
            $table->string('status', 20)->default('active')->index(); // active | ended
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenancy_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->date('paid_on');
            $table->string('receipt_no', 30)->unique();
            $table->string('method', 30)->default('Walk-in cash');
            $table->string('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('concerns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('subject', 150);
            $table->string('category', 30)->default('General');
            $table->string('status', 20)->default('open')->index(); // open | resolved
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();
        });

        Schema::create('concern_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('concern_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 150);
            $table->text('body');
            $table->boolean('is_pinned')->default(false);
            $table->timestamps();
        });

        Schema::create('house_rules', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->text('body');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('house_rules');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('concern_messages');
        Schema::dropIfExists('concerns');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('tenancies');
        Schema::dropIfExists('applications');
        Schema::dropIfExists('rooms');
    }
};
