<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadDetail extends Model
{
    protected $table = 'lead_details';

    protected $fillable = [
        'user_id',
        'name',
        'mobile',
        'email',
        'city',
        'state',
        'country',
        'requirement',
        'campaign',
        'api_sync_status',
        'api_response',
    ];
}
