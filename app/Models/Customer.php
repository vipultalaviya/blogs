<?php

namespace App\Models;

use Sofa\Eloquence\Eloquence;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * App\Models\Customer
 *
 * @property int $customer_id
 * @property int $customer_group_id
 * @property int $store_id
 * @property int $language_id
 * @property string $firstname
 * @property string $lastname
 * @property string $email
 * @property string $telephone
 * @property string $fax
 * @property string $password
 * @property string $salt
 * @property string|null $cart
 * @property string|null $wishlist
 * @property int $newsletter
 * @property int $address_id
 * @property string $custom_field
 * @property string $ip
 * @property int $status
 * @property int $safe
 * @property string $token
 * @property string $code
 * @property string $date_added
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereCart($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereCustomField($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereCustomerGroupId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereDateAdded($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereFax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereFirstname($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereLanguageId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereLastname($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereNewsletter($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereSafe($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereSalt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereStoreId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereTelephone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Customer whereWishlist($value)
 * @mixin \Eloquent
 */
class Customer extends Authenticatable
{
	use Eloquence;
	use Notifiable;

	protected $table = 'oc_customer';
	protected $primaryKey = 'customer_id';
	public $timestamps = false;

	
	protected $fillable = [
		'customer_group_id',
		'store_id',
		'language_id',
		'firstname',
		'lastname',
		'email',
		'telephone',
		'fax',
		'password',
		'salt',
		'cart',
		'wishlist',
		'newsletter',
		'address_id',
		'custom_field',
		'ip',
		'status',
		'safe',
		'token',
		'code',
		'date_added'
	];


	public function generateApiToken()
	{
		return encrypt([
			'user_id' => $this->id,
			'user_type' => self::class,
		]);
	}
}
