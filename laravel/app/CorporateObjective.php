<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CorporateObjective extends Model
{
    // Specify the table if it's not the plural form of the model
    protected $table = 'corporate_objectives';

    // Primary key
    protected $primaryKey = 'objective_id';

    // Fields that can be mass-assigned
    protected $fillable = [
        'bsc_objective',
        'objective',
        'goal',
        'measure',
        'weight',
    ];
}
