<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('type')->default('other'); // appointment, medicine, meeting, work, other
            $t->text('notes')->nullable();
            $t->dateTime('remind_at');
            $t->unsignedInteger('before_minutes')->default(15);
            $t->dateTime('alert_at')->index(); // remind_at - before_minutes
            $t->boolean('shown')->default(false);  // browser notification sent
            $t->boolean('mailed')->default(false); // email sent
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
