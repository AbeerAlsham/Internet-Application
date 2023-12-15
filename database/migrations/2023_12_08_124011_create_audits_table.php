<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAuditsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('audits', function (Blueprint $table) {
            $table->id();
            $table->string('user_id')->nullable(); // The user foreign key
            $table->string('event'); // The event name
            $table->morphs('auditable'); // The auditable model type and id
            $table->text('old_values')->nullable(); // The old values of the auditable attributes
            $table->text('new_values')->nullable(); // The new values of the auditable attributes
            $table->text('url')->nullable(); // The request URL
            $table->ipAddress('ip_address')->nullable(); // The request IP address
            $table->string('user_agent', 1023)->nullable(); // The request user agent
            $table->string('tags')->nullable(); // The custom tags for the audit
            $table->timestamps();

            $table->index(['auditable_id', 'auditable_type']); // Add an index for the auditable columns
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('audits');
    }
}
