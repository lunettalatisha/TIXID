<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
// ...existing code...
$table->foreignId('user_id')->constrained('users');
$table->foreignId('schedule_id')->constrained('schedules');
$table->foreignId('promo_id')->nullable()->constrained('promos');
// ...existing code...
            $table->date('date');
            $table->string('rows_of_seats');
            $table->integer('quantity');
            $table->integer('total_price');
            $table->boolean('actived');
            $table->timestamps();
            $table->SoftDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tickets');
    }
}
