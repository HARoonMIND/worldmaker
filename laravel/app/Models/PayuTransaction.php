<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayuTransaction extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'payu_transactions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'txnid',
        'mihpayid',
        'amount',
        'productinfo',
        'firstname',
        'lastname',
        'email',
        'phone',
        'address1',
        'address2',
        'city',
        'state',
        'country',
        'zipcode',
        'mode',
        'status',
        'payment_status',
        'bank_ref_num',
        'bankcode',
        'cardnum',
        'name_on_card',
        'gateway_response',
        'error',
        'error_message',
        'udf1',
        'udf2',
        'udf3',
        'udf4',
        'udf5',
        'is_refunded',
        'refund_amount',
        'refund_status',
        'refund_request_id',
        'refunded_at',
        'ip_address',
        'user_agent',
        'user_id',
        'hash',
        'initiated_at',
        'completed_at',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'is_refunded' => 'boolean',
        'initiated_at' => 'datetime',
        'completed_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'initiated_at',
        'completed_at',
        'refunded_at',
        'created_at',
        'updated_at',
    ];

    /**
     * Get gateway response as array
     *
     * @return array
     */
    public function getGatewayResponseArrayAttribute()
    {
        return json_decode($this->gateway_response, true) ?? [];
    }

    /**
     * Set gateway response from array
     *
     * @param array $value
     */
    public function setGatewayResponseAttribute($value)
    {
        $this->attributes['gateway_response'] = is_array($value) ? json_encode($value) : $value;
    }

    /**
     * Scope to get successful transactions
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success');
    }

    /**
     * Scope to get failed transactions
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope to get pending transactions
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get refunded transactions
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRefunded($query)
    {
        return $query->where('is_refunded', true);
    }

    /**
     * Scope to filter by date range
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $from
     * @param string $to
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDateRange($query, $from, $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    /**
     * Scope to get transactions by email
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $email
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByEmail($query, $email)
    {
        return $query->where('email', $email);
    }

    /**
     * Check if transaction is successful
     *
     * @return bool
     */
    public function isSuccessful()
    {
        return $this->status === 'success';
    }

    /**
     * Check if transaction is failed
     *
     * @return bool
     */
    public function isFailed()
    {
        return $this->status === 'failed';
    }

    /**
     * Check if transaction is pending
     *
     * @return bool
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Mark transaction as successful
     *
     * @param array $response
     * @return bool
     */
    public function markAsSuccessful(array $response)
    {
        return $this->update([
            'status' => 'success',
            'payment_status' => $response['status'] ?? 'success',
            'mihpayid' => $response['mihpayid'] ?? $this->mihpayid,
            'mode' => $response['mode'] ?? $this->mode,
            'bank_ref_num' => $response['bank_ref_num'] ?? $this->bank_ref_num,
            'bankcode' => $response['bankcode'] ?? $this->bankcode,
            'gateway_response' => $response,
            'completed_at' => now(),
        ]);
    }

    /**
     * Mark transaction as failed
     *
     * @param array $response
     * @return bool
     */
    public function markAsFailed(array $response)
    {
        return $this->update([
            'status' => 'failed',
            'payment_status' => $response['status'] ?? 'failed',
            'error' => $response['error'] ?? null,
            'error_message' => $response['error_Message'] ?? null,
            'gateway_response' => $response,
            'completed_at' => now(),
        ]);
    }

    /**
     * Mark transaction as refunded
     *
     * @param float $amount
     * @param string $requestId
     * @return bool
     */
    public function markAsRefunded($amount, $requestId = null)
    {
        return $this->update([
            'is_refunded' => true,
            'refund_amount' => $amount,
            'refund_status' => 'initiated',
            'refund_request_id' => $requestId,
            'refunded_at' => now(),
        ]);
    }

    /**
     * Get the user that owns the transaction
     */
    public function user()
    {
        return $this->belongsTo('App\User');
    }

    /**
     * Get total amount for successful transactions
     *
     * @return float
     */
    public static function getTotalSuccessfulAmount()
    {
        return static::successful()->sum('amount');
    }

    /**
     * Get transaction statistics
     *
     * @return array
     */
    public static function getStatistics()
    {
        return [
            'total_transactions' => static::count(),
            'successful_transactions' => static::successful()->count(),
            'failed_transactions' => static::failed()->count(),
            'pending_transactions' => static::pending()->count(),
            'total_amount' => static::successful()->sum('amount'),
            'total_refunded' => static::refunded()->sum('refund_amount'),
        ];
    }
}
