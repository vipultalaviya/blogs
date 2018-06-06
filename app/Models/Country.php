<?php

namespace App\Models;

use Sofa\Eloquence\Eloquence;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Country
 *
 * @property int $country_id
 * @property string $name
 * @property string $iso_code_2
 * @property string $iso_code_3
 * @property string $address_format
 * @property int $postcode_required
 * @property int $status
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Country active()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Country deActive()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Country whereAddressFormat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Country whereCountryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Country whereIsoCode2($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Country whereIsoCode3($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Country whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Country wherePostcodeRequired($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Country whereStatus($value)
 * @mixin \Eloquent
 */
class Country extends Model
{
	use Eloquence;
	const ACTIVE = 1, DEACTIVE = 0;

	protected $table = 'oc_country';
	protected $primaryKey = 'country_id';
	public $timestamps = false;
	protected $fillable = [
		'name',
		'iso_code_2',
		'iso_code_3',
		'address_format',
		'postcode_required',
		'status'
	];

	
	public function scopeActive($query)
	{
		return $query->where('oc_country.status', self::ACTIVE);
	}
	
	public function scopeDeActive($query)
	{
		return $query->where('oc_country.status', self::DEACTIVE);
	}
}
