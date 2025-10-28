<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Financial extends Model
{
    protected $table = 'financials';
    public $timestamps = false;

    protected $fillable = [
        'year','company','revenue_idr','ebitda_idr','net_profit_idr',
        'ebitda_margin_pct','net_profit_margin_pct'
    ];
}
