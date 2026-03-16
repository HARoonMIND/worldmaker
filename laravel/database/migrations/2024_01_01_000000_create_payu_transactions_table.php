<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePayuTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('payu_transactions')) {
            Schema::create('payu_transactions', function (Blueprint $table) {
            $table->increments('id');
            
            // Transaction identifiers
            $table->string('txnid')->unique()->index();
            $table->string('mihpayid')->nullable()->index();
            
            // Amount and product info
            $table->decimal('amount', 10, 2);
            $table->string('productinfo');
            
            // Customer details
            $table->string('firstname');
            $table->string('lastname')->nullable();
            $table->string('email');
            $table->string('phone');
            $table->text('address1')->nullable();
            $table->text('address2')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('zipcode')->nullable();
            
            // Payment details
            $table->string('mode')->nullable(); // CC, DC, NB, UPI, etc.
            $table->string('status')->default('initiated'); // initiated, success, failed, pending
            $table->string('payment_status')->nullable(); // Response from PayU
            $table->string('bank_ref_num')->nullable();
            $table->string('bankcode')->nullable();
            $table->string('cardnum')->nullable();
            $table->string('name_on_card')->nullable();
            
            // Gateway response
            $table->text('gateway_response')->nullable(); // JSON encoded response
            $table->string('error')->nullable();
            $table->text('error_message')->nullable();
            
            // User defined fields
            $table->string('udf1')->nullable();
            $table->string('udf2')->nullable();
            $table->string('udf3')->nullable();
            $table->string('udf4')->nullable();
            $table->string('udf5')->nullable();
            
            // Refund details
            $table->boolean('is_refunded')->default(false);
            $table->decimal('refund_amount', 10, 2)->nullable();
            $table->string('refund_status')->nullable();
            $table->string('refund_request_id')->nullable();
            $table->timestamp('refunded_at')->nullable();
            
            // Additional info
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->unsignedInteger('user_id')->nullable(); // Link to your users table
            
            // Hash for verification
            $table->string('hash')->nullable();
            
            // Timestamps
            $table->timestamp('initiated_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            
            // Indexes for faster queries
            $table->index('status');
            $table->index('payment_status');
            $table->index('email');
            $table->index('created_at');
        });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('payu_transactions');
    }
}
