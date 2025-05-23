<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('mysqlreporting')->create('time_entries', function (Blueprint $table) {

            $table->uuid('ts_id')->primary(); // timeSpent[n]['id']

            // Alap kapcsolati mezők
            $table->string('entry_type'); // pl. 'incident'
            $table->uuid('entry_id'); // incident['id']

            // Incident meta
            $table->uuid('inc_id')->nullable(); // incident['id']
            $table->string('inc_status')->nullable(); // incident['status']
            $table->string('inc_number')->nullable(); // incident['number']
            $table->longText('inc_request')->nullable(); // incident['request'] - email body/textarea
            $table->longText('inc_requests')->nullable(); // incident['requests']
            $table->text('inc_action')->nullable(); // incident['action']
            $table->text('inc_attachments')->nullable(); // incident['attachments']
            $table->text('inc_brief_description')->nullable(); // incident['briefDescription']
            $table->string('inc_external_number')->nullable(); // incident['externalNumber']
            $table->dateTime('inc_call_date')->nullable(); // incident['callDate']
            $table->dateTime('inc_response_date')->nullable(); // incident['responseDate']
            $table->boolean('inc_responded')->nullable(); // incident['responded']
            $table->boolean('inc_completed')->nullable(); // incident['completed']
            $table->dateTime('inc_completed_date')->nullable(); // incident['completedDate']
            $table->boolean('inc_closed')->nullable(); // incident['closed']
            $table->dateTime('inc_closed_date')->nullable(); // incident['closedDate']
            $table->uuid('inc_duration_id')->nullable(); // incident['duration']['id']
            $table->string('inc_duration_name')->nullable(); // incident['duration']['name']
            $table->integer('inc_actual_duration')->nullable(); // incident['actualDuration']
            $table->dateTime('inc_target_date')->nullable(); // incident['targetDate']
            $table->dateTime('inc_creation_date')->nullable(); // incident['creationDate']
            $table->dateTime('inc_modification_date')->nullable(); // incident['modificationDate']

            $table->boolean('inc_major_call')->nullable(); // incident['majorCall']
            $table->boolean('inc_publish_to_ssd')->nullable(); // incident['publishToSsd']
            $table->boolean('inc_monitored')->nullable(); // incident['monitored']

            $table->boolean('inc_onhold')->nullable(); // incident['onHold']
            $table->dateTime('inc_onhold_date')->nullable(); // incident['onHoldDate']
            $table->integer('inc_onhold_duration')->nullable(); // incident['onHoldDuration']

            $table->integer('inc_time_spent_first_line')->nullable(); // incident['timeSpentFirstLine']
            $table->integer('inc_time_spent_second_line')->nullable(); // incident['timeSpentSecondLine']
            $table->integer('inc_time_spent_partial')->nullable(); // incident['timeSpentPartial']
            $table->integer('inc_time_spent_linked_partials')->nullable(); // incident['timeSpentLinkedPartials']
            $table->integer('inc_time_spent_second_line_and_partials')->nullable(); // incident['timeSpentSecondLineAndPartials']
            $table->integer('inc_expected_time_spent')->nullable(); // incident['expectedTimeSpent']

            $table->decimal('inc_item_costs')->nullable(); // incident['itemCosts']
            $table->decimal('inc_object_costs')->nullable(); // incident['objectCosts']
            $table->decimal('inc_costs')->nullable(); // incident['costs']

            // Escalation:
            $table->string('inc_escalation_status')->nullable(); // incident['escalationStatus']
            $table->uuid('inc_escalation_operator_id')->nullable(); // incident['escalationOperator']['id']
            $table->string('inc_escalation_operator_name')->nullable(); // incident['escalationOperator']['name']

            $table->uuid('inc_modifier_id')->nullable(); // incident['modifier']['id']
            $table->string('inc_modifier_name')->nullable(); // incident['modifier']['name']

            // Call & Entry Type
            $table->uuid('call_type_id')->nullable(); // incident['callType']['id']
            $table->string('call_type_name')->nullable(); // incident['callType']['name']
            $table->uuid('entry_type_id')->nullable(); // incident['entryType']['id']
            $table->string('entry_type_name')->nullable(); // incident['entryType']['name']

            // Kategória
            $table->uuid('category_id')->nullable(); // incident['category']['id']
            $table->string('category_name')->nullable(); // incident['category']['name']
            $table->uuid('subcategory_id')->nullable(); // incident['subcategory']['id']
            $table->string('subcategory_name')->nullable(); // incident['subcategory']['name']

            // SLA
            $table->uuid('sla_id')->nullable(); // incident['sla']['id']
            $table->dateTime('sla_response_target_date')->nullable(); // incident['sla']['responseTargetDate']
            $table->dateTime('sla_target_date')->nullable(); // incident['sla']['targetDate']

            // Hatás, sürgősség, prioritás
            $table->uuid('impact_id')->nullable(); // incident['impact']['id']
            $table->string('impact_name')->nullable(); // incident['impact']['name']
            $table->uuid('urgency_id')->nullable(); // incident['urgency']['id']
            $table->string('urgency_name')->nullable(); // incident['urgency']['name']
            $table->uuid('priority_id')->nullable(); // incident['priority']['id']
            $table->string('priority_name')->nullable(); // incident['priority']['name']

            // Feldolgozási állapot
            $table->uuid('processing_status_id')->nullable(); // incident['processingStatus']['id']
            $table->string('processing_status_name')->nullable(); // incident['processingStatus']['name']

            // Caller teljes adatszett
            $table->uuid('caller_id')->nullable(); // incident['caller']['id']
            $table->string('caller_name')->nullable(); // incident['caller']['dynamicName']
            $table->string('caller_email')->nullable(); // incident['caller']['email']
            $table->string('caller_phone_number')->nullable(); // incident['caller']['phoneNumber']
            $table->string('caller_mobile_number')->nullable(); // incident['caller']['mobileNumber']
            $table->string('caller_department')->nullable(); // incident['caller']['department']
            $table->string('caller_budget_holder')->nullable(); // incident['caller']['budgetHolder']

            // Caller branch
            $table->uuid('caller_branch_id')->nullable(); // incident['callerBranch']['id']
            $table->string('caller_branch_name')->nullable(); // incident['callerBranch']['name']
            $table->string('caller_branch_client_reference_number')->nullable(); // incident['callerBranch']['clientReferenceNumber']
            $table->string('caller_branch_timezone')->nullable(); // incident['callerBranch']['timeZone']


            /*
             * TimeSpent (adatok innen:
            */

            // Időrögzítés
            $table->integer('ts_time_spent')->nullable(); // timeSpent[n]['timeSpent']
            $table->text('ts_notes')->nullable(); // timeSpent[n]['notes']
            $table->integer('ts_status')->nullable(); // timeSpent[n]['status']
            $table->dateTime('ts_entry_date')->nullable(); // timeSpent[n]['entryDate']
            $table->dateTime('ts_creation_date')->nullable(); // timeSpent[n]['creationDate']
            
            // Operator
            $table->uuid('ts_operator_id'); // timeSpent[n]['operator']['id']
            $table->string('ts_operator_status')->nullable(); // timeSpent[n]['operator']['status']
            $table->string('ts_operator_name')->nullable(); // timeSpent[n]['operator']['name']
            // TODO: ezek az adatok nem érhetőek el itt (vagyis innen innen):
            // $table->string('operator_email')->nullable(); // timeSpent[n]['operator']['name']
            // $table->uuid('operator_teams_user_id')->nullable(); // timeSpent[n]['operator']['name']

            // Operator group
            $table->uuid('ts_operator_group_id')->nullable(); // timeSpent[n]['operatorGroup']['id']
            $table->string('ts_operator_group_name')->nullable(); // timeSpent[n]['operatorGroup']['name']

            // Reason
            $table->uuid('ts_reason_id')->nullable(); // timeSpent[n]['reason']['id']
            $table->string('ts_reason_name')->nullable(); // timeSpent[n]['reason']['name']

            // Reporting Custom values:
            $table->boolean('ts_extra')->nullable(); // TODO: extrának számoljuk-e el vagy sem az időbejegyzést? nem biztos h kell
            $table->string('time_registration_type')->default('Incident'); // TODO: ide jöhet majd hogy Incident, Change, CA, OA, stb.

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::connection('mysqlreporting')->dropIfExists('time_entries');
    }
};
