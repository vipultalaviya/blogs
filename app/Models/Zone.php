<?php

namespace App\Models;

use Sofa\Eloquence\Eloquence;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Zone
 *
 * @property int $zone_id
 * @property int $country_id
 * @property string $name
 * @property string $code
 * @property int $status
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Zone active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Zone deActive()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Zone whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Zone whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Zone whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Zone whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Zone whereZoneId($value)
 * @mixin \Eloquent
 */
class Zone extends Model
{
	use Eloquence;
	const ACTIVE = 1, DEACTIVE = 0;

	protected $table = 'oc_zone';
	protected $primaryKey = 'zone_id';
	public $timestamps = false;

	protected $fillable = [
		'country_id',
		'name',
		'code',
		'status'
	];

	
	public function scopeActive($query)
	{
		return $query->where('oc_zone.status', self::ACTIVE);
	}
	
	public function scopeDeActive($query)
	{
		return $query->where('oc_zone.status', self::DEACTIVE);
	}
}
