<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();

            $table->string('company_name');
            $table->string('legal_representative_name');
            $table->string('legal_representative_lasttname');
            $table->string('legal_representative_dni');
            $table->string('nit');
            $table->string('person_type');
            $table->string('legal_representative_eamail');
            $table->string('legal_name_company');
            $table->string('bank_name');
            $table->string('acount_type');
            $table->string('billing_address');

            $table->unsignedBigInteger('user_id')->unique();
            $table-> foreign('user_id')
            ->references('id')
            ->on('users')
            ->onDelete('cascade')
            ->onUpdate('cascade');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
