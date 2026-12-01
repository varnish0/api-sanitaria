<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['paciente', 'medico'])->default('paciente')->after('password');
            $table->string('dni', 20)->nullable()->unique()->after('email');
            $table->string('phone', 20)->nullable()->after('dni');
            $table->date('birth_date')->nullable()->after('phone');
            $table->decimal('weight', 5, 2)->nullable()->comment('kg');
            $table->decimal('height', 5, 2)->nullable()->comment('cm');
            $table->text('allergies')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['dni']);
            $table->dropColumn(['role', 'dni', 'phone', 'birth_date', 'weight', 'height', 'allergies']);
        });
    }
};
