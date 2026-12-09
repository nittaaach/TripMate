<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('staff_code', 30)->nullable()->unique()->after('staff_permissions');
            $table->string('job_title', 80)->nullable()->after('staff_code');
            $table->string('department', 100)->nullable()->after('job_title');
            $table->string('staff_status', 20)->default('active')->after('department'); // active, on_leave, inactive
            $table->timestamp('last_active_at')->nullable()->after('staff_status');
            $table->text('ktp_rejection_reason')->nullable()->after('ktp_status');
            $table->text('sim_rejection_reason')->nullable()->after('sim_status');
            $table->foreignId('documents_verified_by')->nullable()->after('sim_verified_at')->constrained('users')->nullOnDelete();
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('license_plate', 30)->nullable()->after('vehicle_code');
            $table->timestamp('archived_at')->nullable()->after('description');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('transaction_code', 40)->nullable()->unique()->after('id');
            $table->string('payment_type', 20)->default('rental')->after('booking_id'); // rental, deposit
            $table->text('rejection_reason')->nullable()->after('proof_path');
            $table->foreignId('verified_by')->nullable()->after('rejection_reason')->constrained('users')->nullOnDelete();
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dateTime('handover_at')->nullable()->after('status');
            $table->dateTime('returned_at')->nullable()->after('handover_at');
            $table->foreignId('handover_by')->nullable()->after('returned_at')->constrained('users')->nullOnDelete();
            $table->text('handover_notes')->nullable()->after('handover_by');
            $table->unsignedInteger('odometer_start')->nullable()->after('handover_notes');
            $table->unsignedInteger('odometer_end')->nullable()->after('odometer_start');
            $table->string('fuel_level_start', 30)->nullable()->after('odometer_end');
            $table->string('fuel_level_end', 30)->nullable()->after('fuel_level_start');
            $table->text('rejection_reason')->nullable()->after('notes');
        });

        Schema::create('vehicle_inspections', function (Blueprint $table) {
            $table->id();
            $table->string('inspection_code', 40)->unique();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->foreignId('inspector_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 20)->default('pre_rental')->index(); // pre_rental, post_rental
            $table->dateTime('inspected_at');
            $table->string('overall_condition', 20)->default('good'); // good, attention, damaged
            $table->string('status', 20)->default('pending')->index(); // pending, completed, needs_action
            $table->unsignedInteger('odometer_km')->nullable();
            $table->string('fuel_level', 30)->nullable();
            $table->json('checklist')->nullable();
            $table->decimal('estimated_damage_cost', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('vehicle_inspection_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_inspection_id')->constrained('vehicle_inspections')->cascadeOnDelete();
            $table->string('photo_path');
            $table->string('caption', 160)->nullable();
            $table->timestamps();
        });

        Schema::create('rental_settlements', function (Blueprint $table) {
            $table->id();
            $table->string('settlement_code', 40)->unique();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->decimal('deposit_paid', 12, 2)->default(0);
            $table->decimal('late_fee', 12, 2)->default(0);
            $table->decimal('damage_fee', 12, 2)->default(0);
            $table->decimal('other_fee', 12, 2)->default(0);
            $table->decimal('total_deduction', 12, 2)->default(0);
            $table->decimal('refund_amount', 12, 2)->default(0);
            $table->decimal('additional_charge', 12, 2)->default(0);
            $table->string('type', 20)->default('refund')->index(); // refund, additional_charge, settled_zero
            $table->string('status', 20)->default('pending')->index(); // pending, approved, refunded, billed
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('processed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->string('subject', 160)->nullable();
            $table->string('category', 30)->default('booking')->index(); // booking, rental, general
            $table->string('status', 20)->default('open')->index(); // open, resolved
            $table->unsignedInteger('unread_admin_count')->default(0);
            $table->dateTime('last_message_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('conversations')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 50)->index();
            $table->string('key', 100)->unique();
            $table->text('value')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('admin_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('action', 120);
            $table->string('module', 60)->nullable();
            $table->text('description')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_activity_logs');
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
        Schema::dropIfExists('rental_settlements');
        Schema::dropIfExists('vehicle_inspection_photos');
        Schema::dropIfExists('vehicle_inspections');

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('handover_by');
            $table->dropColumn([
                'handover_at',
                'returned_at',
                'handover_notes',
                'odometer_start',
                'odometer_end',
                'fuel_level_start',
                'fuel_level_end',
                'rejection_reason',
            ]);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('verified_by');
            $table->dropColumn(['transaction_code', 'payment_type', 'rejection_reason']);
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn(['license_plate', 'archived_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('documents_verified_by');
            $table->dropColumn([
                'staff_code',
                'job_title',
                'department',
                'staff_status',
                'last_active_at',
                'ktp_rejection_reason',
                'sim_rejection_reason',
            ]);
        });
    }
};
