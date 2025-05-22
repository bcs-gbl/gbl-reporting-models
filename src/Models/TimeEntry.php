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
        'id',
        'entry_type',
        'entry_id',
        'ticket_id',
        'ticket_uuid',
        'ticket_status',
        'ticket_description',
        'ticket_start_date',
        'ticket_response_date',
        'sla',
        'category_id',
        'category_name',
        'subcategory_id',
        'subcategory_name',
        'branch_id',
        'branch_name',
        'caller_id',
        'caller_name',
        'operator_id',
        'operator_name',
        'operator_email',
        'operator_teams_user_id',
        'operator_group_id',
        'operator_group_name',
        'reason_id',
        'reason_name',
        'activity_type',
        'activity_time_minutes',
        'activity_registered_reason',
        'entry_date',
        'creation_date',
        'status',
        'notes',
        'extra',
        'line',
        'time_registration_type',
    ];
}