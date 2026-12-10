<?php

namespace Modules\Pos\Models;

use App\Abstracts\Model;

class Deliverect extends Model
{
    protected $table = 'deliverect_settings';

    protected $fillable = ['company_id', 'client_id', 'client_secret', 'account_id', 'location_id' , 'external_location_id'];
}
