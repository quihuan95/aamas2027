<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('registration_id')->nullable()->unique()->after('id');
            $table->string('title')->nullable()->after('txn_ref');
            $table->text('home_address')->nullable()->after('affiliation');
            $table->string('bank_name')->nullable()->after('home_address');
            $table->string('swift_code')->nullable()->after('bank_name');
            $table->string('bank_account_number')->nullable()->after('swift_code');
            $table->string('account_holder_name')->nullable()->after('bank_account_number');
            $table->string('iban')->nullable()->after('account_holder_name');
            $table->string('country')->nullable()->after('iban');
            $table->string('passport_number')->nullable()->after('country');
            $table->string('passport_path')->nullable()->after('passport_number');
            $table->string('student_proof_path')->nullable()->after('passport_path');
            $table->string('dietary_requirement')->nullable()->after('student_proof_path');
            $table->string('dietary_other')->nullable()->after('dietary_requirement');
            $table->string('payment_method')->default('online')->after('amount_vnd');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn([
                'registration_id',
                'title',
                'home_address',
                'bank_name',
                'swift_code',
                'bank_account_number',
                'account_holder_name',
                'iban',
                'country',
                'passport_number',
                'passport_path',
                'student_proof_path',
                'dietary_requirement',
                'dietary_other',
                'payment_method',
            ]);
        });
    }
};
