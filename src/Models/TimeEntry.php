<?php

namespace Gbl\ReportingModels\Models;

use Illuminate\Database\Eloquent\Model;

class TimeEntry extends Model
{
    protected $table = 'time_entries';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $connection;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->connection = config('reportingmodels.connection', 'mysqlreporting');
    }

    protected $fillable = [
        'ts_id',
        'entry_type',
        'entry_id',

        // Incident meta
        'inc_id',
        'inc_status',
        'inc_number',
        'inc_request',
        'inc_requests',
        'inc_action',
        'inc_attachments',
        'inc_brief_description',
        'inc_external_number',
        'inc_call_date',
        'inc_response_date',
        'inc_responded',
        'inc_completed',
        'inc_completed_date',
        'inc_closed',
        'inc_closed_date',
        'inc_duration_id',
        'inc_duration_name',
        'inc_actual_duration',
        'inc_target_date',
        'inc_creation_date',
        'inc_modification_date',
        'inc_major_call',
        'inc_publish_to_ssd',
        'inc_monitored',
        'inc_onhold',
        'inc_onhold_date',
        'inc_onhold_duration',
        'inc_time_spent_first_line',
        'inc_time_spent_second_line',
        'inc_time_spent_partial',
        'inc_time_spent_linked_partials',
        'inc_time_spent_second_line_and_partials',
        'inc_expected_time_spent',
        'inc_item_costs',
        'inc_object_costs',
        'inc_costs',
        'inc_escalation_status',
        'inc_escalation_operator_id',
        'inc_escalation_operator_name',
        'inc_modifier_id',
        'inc_modifier_name',

        // Call & Entry Type
        'call_type_id',
        'call_type_name',
        'entry_type_id',
        'entry_type_name',

        // Kategória
        'category_id',
        'category_name',
        'subcategory_id',
        'subcategory_name',

        // SLA
        'sla_id',
        'sla_response_target_date',
        'sla_target_date',

        // Hatás, sürgősség, prioritás
        'impact_id',
        'impact_name',
        'urgency_id',
        'urgency_name',
        'priority_id',
        'priority_name',

        // Feldolgozási állapot
        'processing_status_id',
        'processing_status_name',

        // Caller
        'caller_id',
        'caller_name',
        'caller_email',
        'caller_phone_number',
        'caller_mobile_number',
        'caller_department',
        'caller_budget_holder',

        // Caller branch
        'caller_branch_id',
        'caller_branch_name',
        'caller_branch_client_reference_number',
        'caller_branch_timezone',

        // TimeSpent
        'ts_time_spent',
        'ts_notes',
        'ts_status',
        'ts_entry_date',
        'ts_creation_date',
        'ts_operator_id',
        'ts_operator_status',
        'ts_operator_name',
        'ts_operator_group_id',
        'ts_operator_group_name',
        'ts_reason_id',
        'ts_reason_name',
        'ts_extra',
        'time_registration_type',
    ];

}