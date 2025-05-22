<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('mysqlreporting')->create('time_entries', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('entry_type');
            $table->uuid('entry_id');

            $table->string('ticket_id')->nullable();
            $table->uuid('ticket_uuid')->nullable();
            $table->string('ticket_status')->nullable();
            $table->string('ticket_description')->nullable();
            $table->dateTime('ticket_start_date')->nullable();
            $table->dateTime('ticket_response_date')->nullable();
            $table->string('sla')->nullable();

            $table->uuid('category_id')->nullable();
            $table->string('category_name')->nullable();
            $table->uuid('subcategory_id')->nullable();
            $table->string('subcategory_name')->nullable();

            $table->uuid('branch_id')->nullable();
            $table->string('branch_name')->nullable();

            $table->uuid('caller_id')->nullable();
            $table->string('caller_name')->nullable();

            $table->uuid('operator_id');
            $table->string('operator_name');
            $table->string('operator_email')->nullable();
            $table->uuid('operator_teams_user_id')->nullable();

            $table->uuid('operator_group_id')->nullable();
            $table->string('operator_group_name')->nullable();

            $table->uuid('reason_id')->nullable();
            $table->string('reason_name')->nullable();

            $table->string('activity_type')->nullable();
            $table->integer('activity_time_minutes')->nullable();
            $table->string('activity_registered_reason')->nullable();

            $table->dateTime('entry_date')->nullable();
            $table->dateTime('creation_date')->nullable();
            $table->integer('status')->nullable();
            $table->text('notes')->nullable();

            $table->boolean('extra')->default(false);
            $table->string('line')->nullable();
            $table->string('time_registration_type')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('mysqlreporting')->dropIfExists('time_entries');
    }
};
